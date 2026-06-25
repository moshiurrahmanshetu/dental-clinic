<?php
/**
 * Treatment Session Model
 */

namespace App\Models;

class TreatmentSession extends Model
{
    protected string $table = 'treatment_sessions';
    protected string $primaryKey = 'session_id';
    protected array $fillable = [
        'plan_id',
        'patient_id',
        'doctor_id',
        'assistant_id',
        'appointment_id',
        'treatment_id',
        'session_date',
        'session_time',
        'duration',
        'tooth_number',
        'tooth_position',
        'before_photo',
        'after_photo',
        'notes',
        'clinical_notes',
        'status',
        'actual_cost'
    ];

    /**
     * Get treatment plan
     *
     * @return TreatmentPlan|null
     */
    public function plan(): ?TreatmentPlan
    {
        return $this->belongsTo(TreatmentPlan::class, 'plan_id');
    }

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
     * Get assistant
     *
     * @return Assistant|null
     */
    public function assistant(): ?Assistant
    {
        return $this->belongsTo(Assistant::class, 'assistant_id');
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
     * Get treatment
     *
     * @return Treatment|null
     */
    public function treatment(): ?Treatment
    {
        return $this->belongsTo(Treatment::class, 'treatment_id');
    }
}
