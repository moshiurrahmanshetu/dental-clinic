<?php
/**
 * Uploaded File Model
 */

namespace App\Models;

class UploadedFile extends Model
{
    protected string $table = 'uploaded_files';
    protected string $primaryKey = 'file_id';
    protected array $fillable = [
        'entity_type',
        'entity_id',
        'file_name',
        'file_path',
        'file_size',
        'file_type',
        'mime_type',
        'file_category',
        'uploaded_by'
    ];

    /**
     * Get uploader
     *
     * @return User|null
     */
    public function uploader(): ?User
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
