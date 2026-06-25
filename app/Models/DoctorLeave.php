<?php
/**
 * Doctor Leave Model
 */

namespace App\Models;

class DoctorLeave extends Model
{
    protected string $table = 'doctor_leaves';
    protected string $primaryKey = 'leave_id';
    protected array $fillable = [
        'doctor_id',
        'leave_type',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason'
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
     * Get approver
     *
     * @return User|null
     */
    public function approver(): ?User
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
