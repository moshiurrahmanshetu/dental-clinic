<?php
/**
 * Role Model
 */

namespace App\Models;

class Role extends Model
{
    protected string $table = 'roles';
    protected string $primaryKey = 'role_id';
    protected array $fillable = [
        'role_name',
        'role_slug',
        'description',
        'permissions',
        'is_system',
        'is_active'
    ];

    /**
     * Get users
     *
     * @return array
     */
    public function users(): array
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
