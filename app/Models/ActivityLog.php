<?php
/**
 * Activity Log Model
 */

namespace App\Models;

class ActivityLog extends Model
{
    protected string $table = 'activity_logs';
    protected string $primaryKey = 'log_id';
    protected array $fillable = [
        'user_id',
        'user_type',
        'action',
        'entity_type',
        'entity_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent'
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
     * Get old values as array
     *
     * @return array
     */
    public function getOldValues(): array
    {
        return json_decode($this->old_values, true) ?? [];
    }

    /**
     * Get new values as array
     *
     * @return array
     */
    public function getNewValues(): array
    {
        return json_decode($this->new_values, true) ?? [];
    }
}
