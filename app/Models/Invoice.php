<?php
/**
 * Invoice Model
 */

namespace App\Models;

class Invoice extends Model
{
    protected string $table = 'invoices';
    protected string $primaryKey = 'invoice_id';
    protected array $fillable = [
        'branch_id',
        'patient_id',
        'appointment_id',
        'treatment_plan_id',
        'invoice_number',
        'invoice_date',
        'due_date',
        'subtotal',
        'tax_amount',
        'tax_percentage',
        'discount_amount',
        'discount_percentage',
        'discount_reason',
        'total_amount',
        'paid_amount',
        'balance_amount',
        'status',
        'notes',
        'created_by',
        'updated_by'
    ];

    /**
     * Get patient
     *
     * @return Patient|null
     */
    public function patient(): ?Patient
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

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
     * Get appointment
     *
     * @return Appointment|null
     */
    public function appointment(): ?Appointment
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }

    /**
     * Get treatment plan
     *
     * @return TreatmentPlan|null
     */
    public function treatmentPlan(): ?TreatmentPlan
    {
        return $this->belongsTo(TreatmentPlan::class, 'treatment_plan_id');
    }

    /**
     * Get invoice items
     *
     * @return array
     */
    public function items(): array
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id');
    }

    /**
     * Get payments
     *
     * @return array
     */
    public function payments(): array
    {
        return $this->hasMany(Payment::class, 'invoice_id');
    }
}
