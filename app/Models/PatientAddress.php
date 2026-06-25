<?php
/**
 * Patient Address Model
 */

namespace App\Models;

class PatientAddress extends Model
{
    protected string $table = 'patient_addresses';
    protected string $primaryKey = 'address_id';
    protected array $fillable = [
        'patient_id',
        'address_type',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'zip_code',
        'country',
        'is_default'
    ];
}
