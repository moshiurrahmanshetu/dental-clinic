<?php
/**
 * Payment Method Model
 */

namespace App\Models;

class PaymentMethod extends Model
{
    protected string $table = 'payment_methods';
    protected string $primaryKey = 'method_id';
    protected array $fillable = [
        'method_name',
        'method_slug',
        'description',
        'is_active',
        'processing_fee_percentage',
        'sort_order'
    ];

    /**
     * Get payments
     *
     * @return array
     */
    public function payments(): array
    {
        return $this->hasMany(Payment::class, 'payment_method_id');
    }
}
