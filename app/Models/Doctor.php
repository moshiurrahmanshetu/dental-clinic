<?php
/**
 * Doctor Model
 */

namespace App\Models;

class Doctor extends Model
{
    protected string $table = 'doctors';
    protected string $primaryKey = 'doctor_id';
    protected array $fillable = [
        'user_id',
        'branch_id',
        'specialization',
        'license_number',
        'license_expiry_date',
        'education',
        'years_of_experience',
        'bio',
        'consultation_fee',
        'commission_rate',
        'is_available',
        'rating',
        'total_reviews'
    ];

    /**
     * Get user
     *
     * @return User|null
     */
    public function user(): ?User
    {
        return $this->belongsTo(User::class, 'user_id');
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
     * Get appointments
     *
     * @return array
     */
    public function appointments(): array
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    /**
     * Get schedules
     *
     * @return array
     */
    public function schedules(): array
    {
        return $this->hasMany(Schedule::class, 'doctor_id');
    }

    /**
     * Get leaves
     *
     * @return array
     */
    public function leaves(): array
    {
        return $this->hasMany(DoctorLeave::class, 'doctor_id');
    }

    /**
     * Get treatment sessions
     *
     * @return array
     */
    public function treatmentSessions(): array
    {
        return $this->hasMany(TreatmentSession::class, 'doctor_id');
    }

    /**
     * Get medical records
     *
     * @return array
     */
    public function medicalRecords(): array
    {
        return $this->hasMany(MedicalRecord::class, 'doctor_id');
    }

    /**
     * Get treatment plans
     *
     * @return array
     */
    public function treatmentPlans(): array
    {
        return $this->hasMany(TreatmentPlan::class, 'doctor_id');
    }

    /**
     * Get prescriptions
     *
     * @return array
     */
    public function prescriptions(): array
    {
        return $this->hasMany(Prescription::class, 'doctor_id');
    }
}
