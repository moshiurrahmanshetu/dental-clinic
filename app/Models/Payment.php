<?php
/**
 * Payment Model
 */

namespace App\Models;

class Payment extends Model
{
    protected string $table = 'payments';
    protected string $primaryKey = 'payment_id';
    protected array $fillable = [
        'invoice_id',
        'payment_method_id',
        'transaction_id',
        'amount',
        'payment_date',
        'payment_time',
        'reference_number',
        'notes',
        'status',
        'received_by'
    ];

    /**
     * Get invoice
     *
     * @return Invoice|null
     */
    public function invoice(): ?Invoice
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    /**
     * Get payment method
     *
     * @return PaymentMethod|null
     */
    public function paymentMethod(): ?PaymentMethod
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }
}
