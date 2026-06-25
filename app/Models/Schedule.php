<?php
/**
 * Schedule Model
 */

namespace App\Models;

class Schedule extends Model
{
    protected string $table = 'schedules';
    protected string $primaryKey = 'schedule_id';
    protected array $fillable = [
        'doctor_id',
        'branch_id',
        'day_of_week',
        'start_time',
        'end_time',
        'break_start_time',
        'break_end_time',
        'is_available',
        'max_appointments'
    ];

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
     * Get branch
     *
     * @return Branch|null
     */
    public function branch(): ?Branch
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
