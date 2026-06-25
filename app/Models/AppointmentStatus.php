<?php
/**
 * Appointment Status Model
 */

namespace App\Models;

class AppointmentStatus extends Model
{
    protected string $table = 'appointment_status';
    protected string $primaryKey = 'status_id';
    protected array $fillable = [
        'status_name',
        'status_slug',
        'description',
        'color_code',
        'is_cancellable',
        'sort_order'
    ];
}
