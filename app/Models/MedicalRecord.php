<?php
/**
 * Medical Record Model
 */

namespace App\Models;

class MedicalRecord extends Model
{
    protected string $table = 'medical_records';
    protected string $primaryKey = 'record_id';
    protected array $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_id',
        'record_type',
        'chief_complaint',
        'diagnosis',
        'findings',
        'notes',
        'attachments'
    ];
}
