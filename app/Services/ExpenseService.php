<?php
/**
 * Expense Service
 * 
 * Handles expense management business logic
 */

namespace App\Services;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Services\AuditService;
use App\Services\FileService;

class ExpenseService extends Service
{
    private $fileService;
    private $auditService;

    public function __construct()
    {
        parent::__construct();
        $this->fileService = new FileService();
        $this->auditService = new AuditService();
    }

    /**
     * Get all expenses
     */
    public function getAllExpenses($filters = [])
    {
        $query = Expense::query();

        if (isset($filters['branch_id'])) {
            $query->where('branch_id', $filters['branch_id']);
        }

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['start_date'])) {
            $query->where('expense_date', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('expense_date', '<=', $filters['end_date']);
        }

        return $query->orderBy('expense_date', 'DESC')->get();
    }

    /**
     * Get expense by ID
     */
    public function getExpenseById($expenseId)
    {
        return Expense::find($expenseId);
    }

    /**
     * Create new expense
     */
    public function createExpense($data, $userId)
    {
        $expense = new Expense();
        $expense->branch_id = $data['branch_id'];
        $expense->category_id = $data['category_id'];
        $expense->expense_date = $data['expense_date'];
        $expense->amount = $data['amount'];
        $expense->description = $data['description'];
        $expense->is_recurring = $data['is_recurring'] ?? 0;
        $expense->recurring_period = $data['recurring_period'] ?? null;
        $expense->status = 'pending';
        $expense->created_by = $userId;

        // Handle receipt upload
        if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->fileService->uploadFile($_FILES['receipt'], 'expenses');
            if ($uploadResult['success']) {
                $expense->receipt_file = $uploadResult['file_path'];
            }
        }

        // Calculate next recurring date if recurring
        if ($expense->is_recurring && $expense->recurring_period) {
            $expense->next_recurring_date = $this->calculateNextRecurringDate($expense->expense_date, $expense->recurring_period);
        }

        $expenseId = $expense->save();

        // Log audit
        $this->auditService->log(
            $userId,
            'expense_created',
            'Expense',
            $expenseId,
            "Created expense: {$data['description']} - {$data['amount']}"
        );

        return $expenseId;
    }

    /**
     * Update expense
     */
    public function updateExpense($expenseId, $data, $userId)
    {
        $expense = Expense::find($expenseId);
        if (!$expense) {
            return false;
        }

        $expense->branch_id = $data['branch_id'] ?? $expense->branch_id;
        $expense->category_id = $data['category_id'] ?? $expense->category_id;
        $expense->expense_date = $data['expense_date'] ?? $expense->expense_date;
        $expense->amount = $data['amount'] ?? $expense->amount;
        $expense->description = $data['description'] ?? $expense->description;
        $expense->is_recurring = $data['is_recurring'] ?? $expense->is_recurring;
        $expense->recurring_period = $data['recurring_period'] ?? $expense->recurring_period;

        // Handle receipt upload
        if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] === UPLOAD_ERR_OK) {
            // Delete old receipt
            if ($expense->receipt_file) {
                $this->fileService->deleteFile($expense->receipt_file);
            }
            $uploadResult = $this->fileService->uploadFile($_FILES['receipt'], 'expenses');
            if ($uploadResult['success']) {
                $expense->receipt_file = $uploadResult['file_path'];
            }
        }

        // Recalculate next recurring date
        if ($expense->is_recurring && $expense->recurring_period) {
            $expense->next_recurring_date = $this->calculateNextRecurringDate($expense->expense_date, $expense->recurring_period);
        } else {
            $expense->next_recurring_date = null;
        }

        $result = $expense->save();

        // Log audit
        $this->auditService->log(
            $userId,
            'expense_updated',
            'Expense',
            $expenseId,
            "Updated expense: {$expense->description}"
        );

        return $result;
    }

    /**
     * Delete expense
     */
    public function deleteExpense($expenseId, $userId)
    {
        $expense = Expense::find($expenseId);
        if (!$expense) {
            return false;
        }

        // Delete receipt file
        if ($expense->receipt_file) {
            $this->fileService->deleteFile($expense->receipt_file);
        }

        $result = $expense->delete();

        // Log audit
        $this->auditService->log(
            $userId,
            'expense_deleted',
            'Expense',
            $expenseId,
            "Deleted expense: {$expense->description}"
        );

        return $result;
    }

    /**
     * Approve expense
     */
    public function approveExpense($expenseId, $approverId)
    {
        $expense = Expense::find($expenseId);
        if (!$expense) {
            return false;
        }

        $result = $expense->approve($approverId);

        // Log audit
        $this->auditService->log(
            $approverId,
            'expense_approved',
            'Expense',
            $expenseId,
            "Approved expense: {$expense->description} - {$expense->amount}"
        );

        return $result;
    }

    /**
     * Reject expense
     */
    public function rejectExpense($expenseId, $userId)
    {
        $expense = Expense::find($expenseId);
        if (!$expense) {
            return false;
        }

        $result = $expense->reject();

        // Log audit
        $this->auditService->log(
            $userId,
            'expense_rejected',
            'Expense',
            $expenseId,
            "Rejected expense: {$expense->description}"
        );

        return $result;
    }

    /**
     * Get monthly summary
     */
    public function getMonthlySummary($year, $month)
    {
        return Expense::getMonthlySummary($year, $month);
    }

    /**
     * Process recurring expenses
     */
    public function processRecurringExpenses()
    {
        $today = date('Y-m-d');
        $recurringExpenses = Expense::getRecurring();

        foreach ($recurringExpenses as $expense) {
            if ($expense->next_recurring_date && $expense->next_recurring_date <= $today) {
                // Create new expense instance
                $newExpense = new Expense();
                $newExpense->branch_id = $expense->branch_id;
                $newExpense->category_id = $expense->category_id;
                $newExpense->expense_date = $expense->next_recurring_date;
                $newExpense->amount = $expense->amount;
                $newExpense->description = $expense->description . ' (Recurring)';
                $newExpense->is_recurring = 1;
                $newExpense->recurring_period = $expense->recurring_period;
                $newExpense->status = 'pending';
                $newExpense->created_by = $expense->created_by;
                $newExpense->next_recurring_date = $this->calculateNextRecurringDate($expense->next_recurring_date, $expense->recurring_period);
                $newExpense->save();

                // Update original expense next date
                $expense->next_recurring_date = $newExpense->next_recurring_date;
                $expense->save();
            }
        }
    }

    /**
     * Calculate next recurring date
     */
    private function calculateNextRecurringDate($currentDate, $period)
    {
        $date = new \DateTime($currentDate);

        switch ($period) {
            case 'daily':
                $date->add(new \DateInterval('P1D'));
                break;
            case 'weekly':
                $date->add(new \DateInterval('P1W'));
                break;
            case 'monthly':
                $date->add(new \DateInterval('P1M'));
                break;
            case 'quarterly':
                $date->add(new \DateInterval('P3M'));
                break;
            case 'yearly':
                $date->add(new \DateInterval('P1Y'));
                break;
        }

        return $date->format('Y-m-d');
    }

    /**
     * Get expense categories
     */
    public function getCategories()
    {
        return ExpenseCategory::getActive();
    }

    /**
     * Create expense category
     */
    public function createCategory($data, $userId)
    {
        $category = new ExpenseCategory();
        $category->category_name = $data['category_name'];
        $category->description = $data['description'] ?? null;
        $category->is_active = 1;
        $categoryId = $category->save();

        // Log audit
        $this->auditService->log(
            $userId,
            'expense_category_created',
            'ExpenseCategory',
            $categoryId,
            "Created expense category: {$data['category_name']}"
        );

        return $categoryId;
    }

    /**
     * Get total expenses by date range
     */
    public function getTotalByDateRange($startDate, $endDate, $branchId = null)
    {
        $sql = 'SELECT COALESCE(SUM(amount), 0) as total 
                FROM expenses 
                WHERE expense_date >= ? 
                AND expense_date <= ? 
                AND status = "approved"';
        
        $params = [$startDate, $endDate];
        
        if ($branchId) {
            $sql .= ' AND branch_id = ?';
            $params[] = $branchId;
        }
        
        $result = Expense::query($sql, $params);
        return $result[0]->total ?? 0;
    }
}
