<?php
/**
 * Branch Model
 */

namespace App\Models;

class Branch extends Model
{
    protected string $table = 'branches';
    protected string $primaryKey = 'branch_id';
    protected array $fillable = [
        'clinic_id',
        'branch_name',
        'branch_code',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'latitude',
        'longitude',
        'opening_time',
        'closing_time',
        'timezone',
        'status'
    ];

    /**
     * Get clinic
     *
     * @return Clinic|null
     */
    public function clinic(): ?Clinic
    {
        return $this->belongsTo(Clinic::class, 'clinic_id');
    }

    /**
     * Get patients
     *
     * @return array
     */
    public function patients(): array
    {
        return $this->hasMany(Patient::class, 'branch_id');
    }

    /**
     * Get doctors
     *
     * @return array
     */
    public function doctors(): array
    {
        return $this->hasMany(Doctor::class, 'branch_id');
    }

    /**
     * Get assistants
     *
     * @return array
     */
    public function assistants(): array
    {
        return $this->hasMany(Assistant::class, 'branch_id');
    }

    /**
     * Get appointments
     *
     * @return array
     */
    public function appointments(): array
    {
        return $this->hasMany(Appointment::class, 'branch_id');
    }

    /**
     * Get schedules
     *
     * @return array
     */
    public function schedules(): array
    {
        return $this->hasMany(Schedule::class, 'branch_id');
    }
}
