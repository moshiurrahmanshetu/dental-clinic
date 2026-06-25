<?php
/**
 * Ledger Entry Model
 */

namespace App\Models;

class LedgerEntry extends Model
{
    protected string $table = 'ledger_entries';
    protected string $primaryKey = 'entry_id';
    protected array $fillable = [
        'invoice_id',
        'payment_id',
        'entry_type',
        'debit_amount',
        'credit_amount',
        'description',
        'entry_date',
        'entry_time',
        'reference_entry_id',
        'created_by'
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
     * Get payment
     *
     * @return Payment|null
     */
    public function payment(): ?Payment
    {
        return $this->belongsTo(Payment::class, 'payment_id');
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

    /**
     * Get reference entry
     *
     * @return LedgerEntry|null
     */
    public function referenceEntry(): ?LedgerEntry
    {
        return $this->belongsTo(LedgerEntry::class, 'reference_entry_id');
    }
}
