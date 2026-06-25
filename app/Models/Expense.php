<?php
/**
 * Expense Model
 * 
 * Handles expense management for the dental clinic
 */

namespace App\Models;

class Expense extends Model
{
    protected string $table = 'expenses';
    protected string $primaryKey = 'expense_id';
    protected array $fillable = [
        'branch_id',
        'expense_category',
        'expense_date',
        'description',
        'amount',
        'payment_method',
        'reference_number',
        'vendor',
        'receipt_path',
        'notes',
        'created_by'
    ];

    /**
     * Get branch
     *
     * @return Branch|null
     */
    public function branch(): ?Branch
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /**
     * Get creator
     *
     * @return User|null
     */
    public function creator(): ?User
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
