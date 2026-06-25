<?php
/**
 * Treatment Plan Model
 */

namespace App\Models;

class TreatmentPlan extends Model
{
    protected string $table = 'treatment_plans';
    protected string $primaryKey = 'plan_id';
    protected array $fillable = [
        'patient_id',
        'doctor_id',
        'plan_name',
        'diagnosis',
        'total_estimated_cost',
        'total_actual_cost',
        'discount_amount',
        'discount_percentage',
        'status',
        'start_date',
        'estimated_completion_date',
        'actual_completion_date',
        'notes',
        'patient_approval',
        'patient_approved_at',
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
     * Get doctor
     *
     * @return Doctor|null
     */
    public function doctor(): ?Doctor
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    /**
     * Get treatment sessions
     *
     * @return array
     */
    public function sessions(): array
    {
        return $this->hasMany(TreatmentSession::class, 'plan_id');
    }
}
