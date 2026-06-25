<?php
/**
 * Patient Service
 * 
 * Handles patient business logic
 */

namespace App\Services;

use App\Models\Patient;
use App\Models\PatientAddress;
use App\Models\MedicalRecord;
use App\Models\UploadedFile;
use App\Helpers\Auth;
use App\Services\AuditService;

class PatientService extends Service
{
    private AuditService $auditService;

    public function __construct()
    {
        $this->auditService = new AuditService();
    }

    /**
     * Get all patients
     *
     * @param array $filters
     * @return array
     */
    public function getAllPatients(array $filters = []): array
    {
        $conditions = [];
        
        if (isset($filters['branch_id'])) {
            $conditions['branch_id'] = $filters['branch_id'];
        }
        
        if (isset($filters['status'])) {
            $conditions['status'] = $filters['status'];
        }

        if (isset($filters['search']) && !empty($filters['search'])) {
            return Patient::search($filters['search'], $filters['branch_id'] ?? null);
        }
        
        return Patient::all($conditions, 'last_name', 'ASC');
    }

    /**
     * Get patient by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getPatient(int $id): ?object
    {
        return Patient::find($id);
    }

    /**
     * Register new patient
     *
     * @param array $data
     * @return object
     * @throws \Exception
     */
    public function registerPatient(array $data): object
    {
        // Validate required fields
        $this->validate($data, [
            'first_name' => 'required|min:2',
            'last_name' => 'required|min:2',
            'date_of_birth' => 'required',
            'gender' => 'required',
            'phone' => 'required'
        ]);

        // Check if email already exists
        if (!empty($data['email'])) {
            $existing = Patient::first(['email' => $data['email']]);
            if ($existing) {
                throw new \Exception('Email already registered');
            }
        }

        // Generate patient number
        $data['patient_number'] = $this->generatePatientNumber($data['branch_id']);
        $data['registration_date'] = date('Y-m-d');
        $data['status'] = 'active';

        // Create patient
        $patientId = Patient::create($data);
        $patient = Patient::find($patientId);

        // Audit trail
        $this->auditService->log(
            'create',
            'patient',
            $patientId,
            'Patient registered: ' . $patient->patient_number,
            null,
            $data
        );

        return $patient;
    }

    /**
     * Update patient
     *
     * @param int $id
     * @param array $data
     * @return bool
     * @throws \Exception
     */
    public function updatePatient(int $id, array $data): bool
    {
        $patient = Patient::find($id);
        
        if (!$patient) {
            throw new \Exception('Patient not found');
        }

        // Check email uniqueness if changed
        if (isset($data['email']) && $data['email'] !== $patient->email) {
            $existing = Patient::first(['email' => $data['email']]);
            if ($existing && $existing->patient_id !== $id) {
                throw new \Exception('Email already registered');
            }
        }

        $oldValues = (array) $patient;
        $result = Patient::update($id, $data);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'update',
                'patient',
                $id,
                'Patient updated',
                $oldValues,
                $data
            );
        }

        return $result;
    }

    /**
     * Delete patient
     *
     * @param int $id
     * @return bool
     * @throws \Exception
     */
    public function deletePatient(int $id): bool
    {
        $patient = Patient::find($id);
        
        if (!$patient) {
            throw new \Exception('Patient not found');
        }

        // Check if patient has appointments
        $appointments = $patient->appointments();
        if (!empty($appointments)) {
            throw new \Exception('Cannot delete patient with existing appointments');
        }

        $oldValues = (array) $patient;
        $result = Patient::delete($id);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'delete',
                'patient',
                $id,
                'Patient deleted',
                $oldValues,
                null
            );
        }

        return $result;
    }

    /**
     * Generate patient number
     *
     * @param int $branchId
     * @return string
     */
    private function generatePatientNumber(int $branchId): string
    {
        $date = date('Ymd');
        $prefix = 'PAT-' . $branchId . '-' . $date . '-';
        
        $sql = 'SELECT COUNT(*) as count FROM patients 
                WHERE patient_number LIKE ?';
        
        $stmt = Patient::db()->prepare($sql);
        $stmt->execute([$prefix . '%']);
        $result = $stmt->fetch();
        
        $sequence = str_pad($result->count + 1, 4, '0', STR_PAD_LEFT);
        
        return $prefix . $sequence;
    }

    /**
     * Add address
     *
     * @param array $data
     * @return bool
     */
    public function addAddress(array $data): bool
    {
        return PatientAddress::create($data) > 0;
    }

    /**
     * Get addresses
     *
     * @param int $patientId
     * @return array
     */
    public function getAddresses(int $patientId): array
    {
        return PatientAddress::all(['patient_id' => $patientId]);
    }

    /**
     * Get medical history
     *
     * @param int $patientId
     * @return array
     */
    public function getMedicalHistory(int $patientId): array
    {
        return MedicalRecord::query(
            'SELECT * FROM medical_records 
             WHERE patient_id = ? AND record_type = "medical_history" 
             ORDER BY created_at DESC LIMIT 1',
            [$patientId]
        );
    }

    /**
     * Update medical history
     *
     * @param int $patientId
     * @param array $data
     * @return bool
     */
    public function updateMedicalHistory(int $patientId, array $data): bool
    {
        $existing = $this->getMedicalHistory($patientId);
        
        $recordData = [
            'patient_id' => $patientId,
            'record_type' => 'medical_history',
            'chief_complaint' => 'Medical History Update',
            'diagnosis' => json_encode($data),
            'findings' => json_encode($data),
            'notes' => $data['notes'] ?? null
        ];

        if (!empty($existing)) {
            $record = $existing[0];
            return MedicalRecord::update($record->record_id, $recordData);
        }

        return MedicalRecord::create($recordData) > 0;
    }

    /**
     * Get dental history
     *
     * @param int $patientId
     * @return array
     */
    public function getDentalHistory(int $patientId): array
    {
        return MedicalRecord::query(
            'SELECT * FROM medical_records 
             WHERE patient_id = ? AND record_type = "dental_history" 
             ORDER BY created_at DESC LIMIT 1',
            [$patientId]
        );
    }

    /**
     * Update dental history
     *
     * @param int $patientId
     * @param array $data
     * @return bool
     */
    public function updateDentalHistory(int $patientId, array $data): bool
    {
        $existing = $this->getDentalHistory($patientId);
        
        $recordData = [
            'patient_id' => $patientId,
            'record_type' => 'dental_history',
            'chief_complaint' => 'Dental History Update',
            'diagnosis' => json_encode($data),
            'findings' => json_encode($data),
            'notes' => $data['notes'] ?? null
        ];

        if (!empty($existing)) {
            $record = $existing[0];
            return MedicalRecord::update($record->record_id, $recordData);
        }

        return MedicalRecord::create($recordData) > 0;
    }

    /**
     * Get family history
     *
     * @param int $patientId
     * @return array
     */
    public function getFamilyHistory(int $patientId): array
    {
        return MedicalRecord::query(
            'SELECT * FROM medical_records 
             WHERE patient_id = ? AND record_type = "family_history" 
             ORDER BY created_at DESC LIMIT 1',
            [$patientId]
        );
    }

    /**
     * Update family history
     *
     * @param int $patientId
     * @param array $data
     * @return bool
     */
    public function updateFamilyHistory(int $patientId, array $data): bool
    {
        $existing = $this->getFamilyHistory($patientId);
        
        $recordData = [
            'patient_id' => $patientId,
            'record_type' => 'family_history',
            'chief_complaint' => 'Family History Update',
            'diagnosis' => json_encode($data),
            'findings' => json_encode($data),
            'notes' => $data['notes'] ?? null
        ];

        if (!empty($existing)) {
            $record = $existing[0];
            return MedicalRecord::update($record->record_id, $recordData);
        }

        return MedicalRecord::create($recordData) > 0;
    }

    /**
     * Get allergies
     *
     * @param int $patientId
     * @return array
     */
    public function getAllergies(int $patientId): array
    {
        return MedicalRecord::query(
            'SELECT * FROM medical_records 
             WHERE patient_id = ? AND record_type = "allergies" 
             ORDER BY created_at DESC LIMIT 1',
            [$patientId]
        );
    }

    /**
     * Update allergies
     *
     * @param int $patientId
     * @param array $data
     * @return bool
     */
    public function updateAllergies(int $patientId, array $data): bool
    {
        $existing = $this->getAllergies($patientId);
        
        $recordData = [
            'patient_id' => $patientId,
            'record_type' => 'allergies',
            'chief_complaint' => 'Allergies Update',
            'diagnosis' => json_encode($data),
            'findings' => json_encode($data),
            'notes' => $data['notes'] ?? null
        ];

        if (!empty($existing)) {
            $record = $existing[0];
            return MedicalRecord::update($record->record_id, $recordData);
        }

        return MedicalRecord::create($recordData) > 0;
    }

    /**
     * Get visit history
     *
     * @param int $patientId
     * @return array
     */
    public function getVisitHistory(int $patientId): array
    {
        return Patient::query(
            'SELECT a.*, d.first_name as doctor_first_name, d.last_name as doctor_last_name 
             FROM appointments a 
             LEFT JOIN doctors d ON a.doctor_id = d.doctor_id 
             WHERE a.patient_id = ? 
             ORDER BY a.appointment_date DESC, a.start_time DESC 
             LIMIT 50',
            [$patientId]
        );
    }

    /**
     * Get treatment history
     *
     * @param int $patientId
     * @return array
     */
    public function getTreatmentHistory(int $patientId): array
    {
        return Patient::query(
            'SELECT tp.*, t.treatment_name, d.first_name as doctor_first_name, d.last_name as doctor_last_name 
             FROM treatment_plans tp 
             LEFT JOIN treatments t ON tp.treatment_id = t.treatment_id 
             LEFT JOIN doctors d ON tp.doctor_id = d.doctor_id 
             WHERE tp.patient_id = ? 
             ORDER BY tp.created_at DESC 
             LIMIT 50',
            [$patientId]
        );
    }

    /**
     * Get prescription history
     *
     * @param int $patientId
     * @return array
     */
    public function getPrescriptionHistory(int $patientId): array
    {
        return Patient::query(
            'SELECT p.*, d.first_name as doctor_first_name, d.last_name as doctor_last_name 
             FROM prescriptions p 
             LEFT JOIN doctors d ON p.doctor_id = d.doctor_id 
             WHERE p.patient_id = ? 
             ORDER BY p.created_at DESC 
             LIMIT 50',
            [$patientId]
        );
    }

    /**
     * Get invoice history
     *
     * @param int $patientId
     * @return array
     */
    public function getInvoiceHistory(int $patientId): array
    {
        return Patient::query(
            'SELECT i.*, 
                    (SELECT SUM(amount) FROM payments WHERE invoice_id = i.invoice_id) as paid_amount 
             FROM invoices i 
             WHERE i.patient_id = ? 
             ORDER BY i.invoice_date DESC 
             LIMIT 50',
            [$patientId]
        );
    }

    /**
     * Get uploaded files
     *
     * @param int $patientId
     * @return array
     */
    public function getUploadedFiles(int $patientId): array
    {
        return UploadedFile::all(['entity_type' => 'patient', 'entity_id' => $patientId], 'created_at', 'DESC');
    }

    /**
     * Add uploaded file
     *
     * @param array $data
     * @return bool
     */
    public function addUploadedFile(array $data): bool
    {
        return UploadedFile::create($data) > 0;
    }

    /**
     * Delete uploaded file
     *
     * @param int $fileId
     * @return bool
     */
    public function deleteUploadedFile(int $fileId): bool
    {
        $file = UploadedFile::find($fileId);
        
        if (!$file) {
            return false;
        }

        // Delete physical file
        if (file_exists(PUBLIC_PATH . '/' . $file->file_path)) {
            unlink(PUBLIC_PATH . '/' . $file->file_path);
        }

        return UploadedFile::delete($fileId);
    }

    /**
     * Search patients
     *
     * @param string $query
     * @param int|null $branchId
     * @return array
     */
    public function searchPatients(string $query, ?int $branchId = null): array
    {
        return Patient::search($query, $branchId);
    }

    /**
     * Get patient statistics
     *
     * @param int $patientId
     * @return array
     */
    public function getPatientStatistics(int $patientId): array
    {
        $visits = count($this->getVisitHistory($patientId));
        $treatments = count($this->getTreatmentHistory($patientId));
        $prescriptions = count($this->getPrescriptionHistory($patientId));
        $invoices = count($this->getInvoiceHistory($patientId));

        return [
            'total_visits' => $visits,
            'total_treatments' => $treatments,
            'total_prescriptions' => $prescriptions,
            'total_invoices' => $invoices
        ];
    }
}
