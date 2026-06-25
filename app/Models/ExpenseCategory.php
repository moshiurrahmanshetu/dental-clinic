<?php
/**
 * Expense Category Model
 * 
 * Handles expense categories
 */

namespace App\Models;

class ExpenseCategory extends Model
{
    protected string $table = 'expense_categories';
    protected string $primaryKey = 'category_id';
    protected array $fillable = [
        'category_name',
        'description',
        'is_active'
    ];

    /**
     * Get expenses for this category
     *
     * @return array
     */
    public function expenses(): array
    {
        return $this->hasMany(Expense::class, 'expense_category', 'category_id');
    }

    /**
     * Get active categories
     *
     * @return array
     */
    public static function getActive(): array
    {
        return self::all(['is_active' => 1]);
    }
}
