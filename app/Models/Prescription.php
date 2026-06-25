<?php
/**
 * Prescription Model
 */

namespace App\Models;

class Prescription extends Model
{
    protected string $table = 'prescriptions';
    protected string $primaryKey = 'prescription_id';
    protected array $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_id',
        'diagnosis',
        'notes',
        'is_active'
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
     * Get appointment
     *
     * @return Appointment|null
     */
    public function appointment(): ?Appointment
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }
}
