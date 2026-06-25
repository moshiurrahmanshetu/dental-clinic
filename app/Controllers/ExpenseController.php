<?php
/**
 * Expense Controller
 * 
 * Handles expense management
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Services\ExpenseService;

class ExpenseController extends Controller
{
    private $expenseService;

    public function __construct()
    {
        $this->expenseService = new ExpenseService();
    }

    /**
     * Display list of expenses
     */
    public function index(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin', 'receptionist']);

        $filters = [
            'branch_id' => $_GET['branch_id'] ?? null,
            'category_id' => $_GET['category_id'] ?? null,
            'status' => $_GET['status'] ?? null,
            'start_date' => $_GET['start_date'] ?? null,
            'end_date' => $_GET['end_date'] ?? null
        ];

        $expenses = $this->expenseService->getAllExpenses($filters);
        $categories = $this->expenseService->getCategories();

        $pageTitle = 'Expenses';
        $breadcrumbs = ['Billing', 'Expenses'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/billing/expenses/index.php';
    }

    /**
     * Display create expense form
     */
    public function create(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin', 'receptionist']);

        $categories = $this->expenseService->getCategories();

        $pageTitle = 'Create Expense';
        $breadcrumbs = ['Billing', 'Expenses', 'Create'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/billing/expenses/create.php';
    }

    /**
     * Store new expense
     */
    public function store(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin', 'receptionist']);

        $user = Auth::user();

        $data = [
            'branch_id' => $_POST['branch_id'],
            'category_id' => $_POST['category_id'],
            'expense_date' => $_POST['expense_date'],
            'amount' => $_POST['amount'],
            'description' => $_POST['description'],
            'is_recurring' => isset($_POST['is_recurring']) ? 1 : 0,
            'recurring_period' => $_POST['recurring_period'] ?? null
        ];

        // Validation
        if (empty($data['branch_id']) || empty($data['category_id']) || empty($data['expense_date']) || empty($data['amount']) || empty($data['description'])) {
            $_SESSION['error'] = 'All required fields must be filled';
            header('Location: /billing/expenses/create');
            return;
        }

        if ($data['is_recurring'] && empty($data['recurring_period'])) {
            $_SESSION['error'] = 'Recurring period is required for recurring expenses';
            header('Location: /billing/expenses/create');
            return;
        }

        $expenseId = $this->expenseService->createExpense($data, $user->user_id);

        if ($expenseId) {
            $_SESSION['success'] = 'Expense created successfully';
            header('Location: /billing/expenses');
        } else {
            $_SESSION['error'] = 'Failed to create expense';
            header('Location: /billing/expenses/create');
        }
    }

    /**
     * Display expense details
     */
    public function show(int $id): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin', 'receptionist']);

        $expense = $this->expenseService->getExpenseById($id);

        if (!$expense) {
            $_SESSION['error'] = 'Expense not found';
            header('Location: /billing/expenses');
            return;
        }

        $pageTitle = 'Expense Details';
        $breadcrumbs = ['Billing', 'Expenses', 'Details'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/billing/expenses/show.php';
    }

    /**
     * Display edit expense form
     */
    public function edit(int $id): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin', 'receptionist']);

        $expense = $this->expenseService->getExpenseById($id);
        $categories = $this->expenseService->getCategories();

        if (!$expense) {
            $_SESSION['error'] = 'Expense not found';
            header('Location: /billing/expenses');
            return;
        }

        $pageTitle = 'Edit Expense';
        $breadcrumbs = ['Billing', 'Expenses', 'Edit'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/billing/expenses/edit.php';
    }

    /**
     * Update expense
     */
    public function update($id): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin', 'receptionist']);

        $user = Auth::user();

        $data = [
            'branch_id' => $_POST['branch_id'],
            'category_id' => $_POST['category_id'],
            'expense_date' => $_POST['expense_date'],
            'amount' => $_POST['amount'],
            'description' => $_POST['description'],
            'is_recurring' => isset($_POST['is_recurring']) ? 1 : 0,
            'recurring_period' => $_POST['recurring_period'] ?? null
        ];

        $result = $this->expenseService->updateExpense($id, $data, $user->user_id);

        if ($result) {
            $_SESSION['success'] = 'Expense updated successfully';
            header('Location: /billing/expenses');
        } else {
            $_SESSION['error'] = 'Failed to update expense';
            header('Location: /billing/expenses/' . $id . '/edit');
        }
    }

    /**
     * Delete expense
     */
    public function delete(int $id): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $user = Auth::user();

        $result = $this->expenseService->deleteExpense($id, $user->user_id);

        if ($result) {
            $_SESSION['success'] = 'Expense deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete expense';
        }

        header('Location: /billing/expenses');
    }

    /**
     * Approve expense
     */
    public function approve($id): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $user = Auth::user();

        $result = $this->expenseService->approveExpense($id, $user->user_id);

        if ($result) {
            $_SESSION['success'] = 'Expense approved successfully';
        } else {
            $_SESSION['error'] = 'Failed to approve expense';
        }

        header('Location: /billing/expenses');
    }

    /**
     * Reject expense
     */
    public function reject($id): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $user = Auth::user();

        $result = $this->expenseService->rejectExpense($id, $user->user_id);

        if ($result) {
            $_SESSION['success'] = 'Expense rejected successfully';
        } else {
            $_SESSION['error'] = 'Failed to reject expense';
        }

        header('Location: /billing/expenses');
    }

    /**
     * Get monthly summary
     */
    public function monthlySummary(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $year = $_GET['year'] ?? date('Y');
        $month = $_GET['month'] ?? date('m');

        $summary = $this->expenseService->getMonthlySummary($year, $month);

        header('Content-Type: application/json');
        echo json_encode($summary);
    }

    /**
     * Process recurring expenses
     */
    public function processRecurring(): void
    {
        $this->requireAuth(['super_admin']);

        $this->expenseService->processRecurringExpenses();

        $_SESSION['success'] = 'Recurring expenses processed successfully';
        header('Location: /billing/expenses');
    }
}
