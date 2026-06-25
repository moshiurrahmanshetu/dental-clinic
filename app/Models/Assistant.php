<?php
/**
 * Assistant Model
 */

namespace App\Models;

class Assistant extends Model
{
    protected string $table = 'assistants';
    protected string $primaryKey = 'assistant_id';
    protected array $fillable = [
        'user_id',
        'branch_id',
        'license_number',
        'certification',
        'specialization',
        'years_of_experience',
        'is_available'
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
        return $this->hasMany(Appointment::class, 'assistant_id');
    }

    /**
     * Get treatment sessions
     *
     * @return array
     */
    public function treatmentSessions(): array
    {
        return $this->hasMany(TreatmentSession::class, 'assistant_id');
    }
}
