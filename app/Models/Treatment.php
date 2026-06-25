<?php
/**
 * Treatment Model
 */

namespace App\Models;

class Treatment extends Model
{
    protected string $table = 'treatments';
    protected string $primaryKey = 'treatment_id';
    protected array $fillable = [
        'category_id',
        'treatment_code',
        'treatment_name',
        'description',
        'default_price',
        'default_duration',
        'is_active',
        'requires_doctor',
        'requires_assistant',
        'requires_anesthesia'
    ];

    /**
     * Get category
     *
     * @return TreatmentCategory|null
     */
    public function category(): ?TreatmentCategory
    {
        return $this->belongsTo(TreatmentCategory::class, 'category_id');
    }

    /**
     * Get treatment sessions
     *
     * @return array
     */
    public function sessions(): array
    {
        return $this->hasMany(TreatmentSession::class, 'treatment_id');
    }
}
