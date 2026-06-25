<?php
/**
 * Invoice Item Model
 */

namespace App\Models;

class InvoiceItem extends Model
{
    protected string $table = 'invoice_items';
    protected string $primaryKey = 'item_id';
    protected array $fillable = [
        'invoice_id',
        'treatment_id',
        'description',
        'quantity',
        'unit_price',
        'discount_amount',
        'subtotal'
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
     * Get treatment
     *
     * @return Treatment|null
     */
    public function treatment(): ?Treatment
    {
        return $this->belongsTo(Treatment::class, 'treatment_id');
    }
}
