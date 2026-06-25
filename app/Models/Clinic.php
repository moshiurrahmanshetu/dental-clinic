<?php
/**
 * Clinic Model
 */

namespace App\Models;

class Clinic extends Model
{
    protected string $table = 'clinics';
    protected string $primaryKey = 'clinic_id';
    protected array $fillable = [
        'clinic_name',
        'clinic_code',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'logo_path',
        'tax_id',
        'license_number',
        'status',
        'subscription_plan',
        'max_branches',
        'max_users'
    ];

    /**
     * Get branches
     *
     * @return array
     */
    public function branches(): array
    {
        return $this->hasMany(Branch::class, 'clinic_id');
    }

    /**
     * Get users
     *
     * @return array
     */
    public function users(): array
    {
        return $this->hasMany(User::class, 'clinic_id');
    }
}
