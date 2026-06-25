<?php
/**
 * Treatment Category Model
 */

namespace App\Models;

class TreatmentCategory extends Model
{
    protected string $table = 'treatment_categories';
    protected string $primaryKey = 'category_id';
    protected array $fillable = [
        'category_name',
        'category_slug',
        'description',
        'parent_category_id',
        'icon',
        'color_code',
        'sort_order',
        'is_active'
    ];

    /**
     * Get treatments
     *
     * @return array
     */
    public function treatments(): array
    {
        return $this->hasMany(Treatment::class, 'category_id');
    }

    /**
     * Get parent category
     *
     * @return TreatmentCategory|null
     */
    public function parent(): ?TreatmentCategory
    {
        return $this->belongsTo(TreatmentCategory::class, 'parent_category_id');
    }

    /**
     * Get subcategories
     *
     * @return array
     */
    public function subcategories(): array
    {
        return $this->hasMany(TreatmentCategory::class, 'parent_category_id');
    }
}
