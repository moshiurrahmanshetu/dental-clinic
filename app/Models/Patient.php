<?php
/**
 * Patient Model
 */

namespace App\Models;

class Patient extends Model
{
    protected string $table = 'patients';
    protected string $primaryKey = 'patient_id';
    protected array $fillable = [
        'branch_id',
        'patient_number',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'email',
        'phone',
        'emergency_contact_name',
        'emergency_contact_phone',
        'blood_type',
        'allergies',
        'medical_conditions',
        'insurance_provider',
        'insurance_policy_number',
        'photo_path',
        'status',
        'registration_date',
        'last_visit_date',
        'notes'
    ];

    /**
     * Get addresses
     *
     * @return array
     */
    public function addresses(): array
    {
        return $this->hasMany(PatientAddress::class, 'patient_id');
    }

    /**
     * Get appointments
     *
     * @return array
     */
    public function appointments(): array
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    /**
     * Get medical records
     *
     * @return array
     */
    public function medicalRecords(): array
    {
        return $this->hasMany(MedicalRecord::class, 'patient_id');
    }

    /**
     * Get treatment plans
     *
     * @return array
     */
    public function treatmentPlans(): array
    {
        return $this->hasMany(TreatmentPlan::class, 'patient_id');
    }

    /**
     * Get invoices
     *
     * @return array
     */
    public function invoices(): array
    {
        return $this->hasMany(Invoice::class, 'patient_id');
    }

    /**
     * Get prescriptions
     *
     * @return array
     */
    public function prescriptions(): array
    {
        return $this->hasMany(Prescription::class, 'patient_id');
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
     * Search patients
     *
     * @param string $search
     * @param int|null $branchId
     * @return array
     */
    public static function search(string $search, ?int $branchId = null): array
    {
        $instance = new static();
        $sql = sprintf(
            'SELECT * FROM %s 
             WHERE (first_name LIKE ? OR last_name LIKE ? OR patient_number LIKE ? OR phone LIKE ? OR email LIKE ?)',
            $instance->table
        );
        
        $searchTerm = '%' . $search . '%';
        $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm];
        
        if ($branchId) {
            $sql .= ' AND branch_id = ?';
            $params[] = $branchId;
        }
        
        $sql .= ' AND status = "active" ORDER BY first_name, last_name LIMIT 50';
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }

    /**
     * Get full name
     *
     * @return string
     */
    public function getFullName(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
