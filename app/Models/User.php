<?php
/**
 * User Model
 */

namespace App\Models;

class User extends Model
{
    protected string $table = 'users';
    protected string $primaryKey = 'user_id';
    protected array $fillable = [
        'clinic_id',
        'branch_id',
        'role_id',
        'username',
        'email',
        'password_hash',
        'first_name',
        'last_name',
        'phone',
        'profile_image',
        'status',
        'email_verified',
        'phone_verified',
        'two_factor_enabled',
        'two_factor_secret',
        'last_login_at',
        'last_login_ip',
        'failed_login_attempts',
        'locked_until',
        'password_changed_at'
    ];

    /**
     * Get role
     *
     * @return Role|null
     */
    public function role(): ?Role
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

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
     * Get branch
     *
     * @return Branch|null
     */
    public function branch(): ?Branch
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /**
     * Get full name
     *
     * @return string
     */
    public function getFullName(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
