<?php
/**
 * Receptionist Model
 */

namespace App\Models;

class Receptionist extends Model
{
    protected string $table = 'receptionists';
    protected string $primaryKey = 'receptionist_id';
    protected array $fillable = [
        'user_id',
        'branch_id'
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
}
