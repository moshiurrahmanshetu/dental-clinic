<?php
/**
 * Patient Controller
 * 
 * Handles patient management operations
 */

namespace App\Controllers;

use App\Services\PatientService;
use App\Services\FileService;
use App\Helpers\Request;
use App\Helpers\Response;
use App\Helpers\Auth;

class PatientController extends Controller
{
    private PatientService $patientService;
    private FileService $fileService;

    public function __construct()
    {
        $this->patientService = new PatientService();
        $this->fileService = new FileService();
    }

    /**
     * Display patients list
     *
     * @return void
     */
    public function index(): void
    {
        $filters = [
            'branch_id' => Auth::user()->branch_id,
            'search' => $this->input('search'),
            'status' => $this->input('status', 'active')
        ];

        $patients = $this->patientService->getAllPatients($filters);

        $this->view('patients.index', [
            'patients' => $patients,
            'filters' => $filters
        ]);
    }

    /**
     * Display registration form
     *
     * @return void
     */
    public function create(): void
    {
        $this->view('patients.create');
    }

    /**
     * Store new patient
     *
     * @return void
     */
    public function store(): void
    {
        if (!$this->isPost()) {
            Response::redirect('/patients');
        }

        try {
            $data = [
                'branch_id' => Auth::user()->branch_id,
                'first_name' => $this->input('first_name'),
                'last_name' => $this->input('last_name'),
                'date_of_birth' => $this->input('date_of_birth'),
                'gender' => $this->input('gender'),
                'email' => $this->input('email'),
                'phone' => $this->input('phone'),
                'emergency_contact_name' => $this->input('emergency_contact_name'),
                'emergency_contact_phone' => $this->input('emergency_contact_phone'),
                'blood_type' => $this->input('blood_type'),
                'allergies' => $this->input('allergies'),
                'medical_conditions' => $this->input('medical_conditions'),
                'insurance_provider' => $this->input('insurance_provider'),
                'insurance_policy_number' => $this->input('insurance_policy_number'),
                'notes' => $this->input('notes')
            ];

            $patient = $this->patientService->registerPatient($data);

            // Handle address
            if ($this->input('address_line1')) {
                $addressData = [
                    'patient_id' => $patient->patient_id,
                    'address_type' => 'primary',
                    'address_line1' => $this->input('address_line1'),
                    'address_line2' => $this->input('address_line2'),
                    'city' => $this->input('city'),
                    'state' => $this->input('state'),
                    'zip_code' => $this->input('zip_code'),
                    'country' => $this->input('country', 'USA'),
                    'is_default' => true
                ];
                $this->patientService->addAddress($addressData);
            }

            // Handle photo upload
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $photoPath = $this->fileService->uploadFile($_FILES['photo'], 'patients/photos');
                $this->patientService->updatePatient($patient->patient_id, ['photo_path' => $photoPath]);
            }

            $this->setFlash('success', 'Patient registered successfully');
            Response::redirect('/patients/' . $patient->patient_id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Display patient profile
     *
     * @param int $id
     * @return void
     */
    public function show(int $id): void
    {
        $patient = $this->patientService->getPatient($id);

        if (!$patient) {
            $this->abort(404, 'Patient not found');
        }

        $medicalHistory = $this->patientService->getMedicalHistory($id);
        $dentalHistory = $this->patientService->getDentalHistory($id);
        $familyHistory = $this->patientService->getFamilyHistory($id);
        $allergies = $this->patientService->getAllergies($id);
        $visitHistory = $this->patientService->getVisitHistory($id);
        $treatmentHistory = $this->patientService->getTreatmentHistory($id);
        $prescriptionHistory = $this->patientService->getPrescriptionHistory($id);
        $invoiceHistory = $this->patientService->getInvoiceHistory($id);
        $uploadedFiles = $this->patientService->getUploadedFiles($id);

        $this->view('patients.show', [
            'patient' => $patient,
            'medical_history' => $medicalHistory,
            'dental_history' => $dentalHistory,
            'family_history' => $familyHistory,
            'allergies' => $allergies,
            'visit_history' => $visitHistory,
            'treatment_history' => $treatmentHistory,
            'prescription_history' => $prescriptionHistory,
            'invoice_history' => $invoiceHistory,
            'uploaded_files' => $uploadedFiles
        ]);
    }

    /**
     * Display edit form
     *
     * @param int $id
     * @return void
     */
    public function edit(int $id): void
    {
        $patient = $this->patientService->getPatient($id);

        if (!$patient) {
            $this->abort(404, 'Patient not found');
        }

        $addresses = $this->patientService->getAddresses($id);

        $this->view('patients.edit', [
            'patient' => $patient,
            'addresses' => $addresses
        ]);
    }

    /**
     * Update patient
     *
     * @param int $id
     * @return void
     */
    public function update(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/patients/' . $id);
        }

        try {
            $data = [
                'first_name' => $this->input('first_name'),
                'last_name' => $this->input('last_name'),
                'date_of_birth' => $this->input('date_of_birth'),
                'gender' => $this->input('gender'),
                'email' => $this->input('email'),
                'phone' => $this->input('phone'),
                'emergency_contact_name' => $this->input('emergency_contact_name'),
                'emergency_contact_phone' => $this->input('emergency_contact_phone'),
                'blood_type' => $this->input('blood_type'),
                'allergies' => $this->input('allergies'),
                'medical_conditions' => $this->input('medical_conditions'),
                'insurance_provider' => $this->input('insurance_provider'),
                'insurance_policy_number' => $this->input('insurance_policy_number'),
                'notes' => $this->input('notes'),
                'status' => $this->input('status')
            ];

            $this->patientService->updatePatient($id, $data);

            // Handle photo upload
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $photoPath = $this->fileService->uploadFile($_FILES['photo'], 'patients/photos');
                $this->patientService->updatePatient($id, ['photo_path' => $photoPath]);
            }

            $this->setFlash('success', 'Patient updated successfully');
            Response::redirect('/patients/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Delete patient
     *
     * @param int $id
     * @return void
     */
    public function delete(int $id): void
    {
        try {
            $this->patientService->deletePatient($id);
            $this->setFlash('success', 'Patient deleted successfully');
            Response::redirect('/patients');
        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Display medical history form
     *
     * @param int $id
     * @return void
     */
    public function medicalHistory(int $id): void
    {
        $patient = $this->patientService->getPatient($id);
        $medicalHistory = $this->patientService->getMedicalHistory($id);

        $this->view('patients.medical-history', [
            'patient' => $patient,
            'medical_history' => $medicalHistory
        ]);
    }

    /**
     * Update medical history
     *
     * @param int $id
     * @return void
     */
    public function updateMedicalHistory(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/patients/' . $id . '/medical-history');
        }

        try {
            $data = [
                'patient_id' => $id,
                'chronic_diseases' => $this->input('chronic_diseases'),
                'surgeries' => $this->input('surgeries'),
                'medications' => $this->input('medications'),
                'family_medical_history' => $this->input('family_medical_history'),
                'lifestyle_habits' => $this->input('lifestyle_habits'),
                'notes' => $this->input('notes')
            ];

            $this->patientService->updateMedicalHistory($id, $data);

            $this->setFlash('success', 'Medical history updated successfully');
            Response::redirect('/patients/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Display dental history form
     *
     * @param int $id
     * @return void
     */
    public function dentalHistory(int $id): void
    {
        $patient = $this->patientService->getPatient($id);
        $dentalHistory = $this->patientService->getDentalHistory($id);

        $this->view('patients.dental-history', [
            'patient' => $patient,
            'dental_history' => $dentalHistory
        ]);
    }

    /**
     * Update dental history
     *
     * @param int $id
     * @return void
     */
    public function updateDentalHistory(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/patients/' . $id . '/dental-history');
        }

        try {
            $data = [
                'patient_id' => $id,
                'previous_dental_treatments' => $this->input('previous_dental_treatments'),
                'dental_habits' => $this->input('dental_habits'),
                'oral_hygiene' => $this->input('oral_hygiene'),
                'dental_anxiety' => $this->input('dental_anxiety'),
                'notes' => $this->input('notes')
            ];

            $this->patientService->updateDentalHistory($id, $data);

            $this->setFlash('success', 'Dental history updated successfully');
            Response::redirect('/patients/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Display family history form
     *
     * @param int $id
     * @return void
     */
    public function familyHistory(int $id): void
    {
        $patient = $this->patientService->getPatient($id);
        $familyHistory = $this->patientService->getFamilyHistory($id);

        $this->view('patients.family-history', [
            'patient' => $patient,
            'family_history' => $familyHistory
        ]);
    }

    /**
     * Update family history
     *
     * @param int $id
     * @return void
     */
    public function updateFamilyHistory(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/patients/' . $id . '/family-history');
        }

        try {
            $data = [
                'patient_id' => $id,
                'father_medical_history' => $this->input('father_medical_history'),
                'mother_medical_history' => $this->input('mother_medical_history'),
                'siblings_medical_history' => $this->input('siblings_medical_history'),
                'hereditary_conditions' => $this->input('hereditary_conditions'),
                'notes' => $this->input('notes')
            ];

            $this->patientService->updateFamilyHistory($id, $data);

            $this->setFlash('success', 'Family history updated successfully');
            Response::redirect('/patients/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Display allergies form
     *
     * @param int $id
     * @return void
     */
    public function allergies(int $id): void
    {
        $patient = $this->patientService->getPatient($id);
        $allergies = $this->patientService->getAllergies($id);

        $this->view('patients.allergies', [
            'patient' => $patient,
            'allergies' => $allergies
        ]);
    }

    /**
     * Update allergies
     *
     * @param int $id
     * @return void
     */
    public function updateAllergies(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/patients/' . $id . '/allergies');
        }

        try {
            $data = [
                'patient_id' => $id,
                'drug_allergies' => $this->input('drug_allergies'),
                'food_allergies' => $this->input('food_allergies'),
                'environmental_allergies' => $this->input('environmental_allergies'),
                'other_allergies' => $this->input('other_allergies'),
                'allergy_severity' => $this->input('allergy_severity'),
                'notes' => $this->input('notes')
            ];

            $this->patientService->updateAllergies($id, $data);

            $this->setFlash('success', 'Allergies updated successfully');
            Response::redirect('/patients/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Display uploaded files
     *
     * @param int $id
     * @return void
     */
    public function files(int $id): void
    {
        $patient = $this->patientService->getPatient($id);
        $uploadedFiles = $this->patientService->getUploadedFiles($id);

        $this->view('patients.files', [
            'patient' => $patient,
            'uploaded_files' => $uploadedFiles
        ]);
    }

    /**
     * Upload file
     *
     * @param int $id
     * @return void
     */
    public function uploadFile(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/patients/' . $id . '/files');
        }

        try {
            if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                throw new \Exception('No file uploaded');
            }

            $fileCategory = $this->input('file_category', 'document');
            $description = $this->input('description', '');

            $filePath = $this->fileService->uploadFile($_FILES['file'], 'patients/' . $fileCategory);

            $fileData = [
                'entity_type' => 'patient',
                'entity_id' => $id,
                'file_name' => $_FILES['file']['name'],
                'file_path' => $filePath,
                'file_size' => $_FILES['file']['size'],
                'file_type' => $_FILES['file']['type'],
                'mime_type' => $_FILES['file']['type'],
                'file_category' => $fileCategory,
                'uploaded_by' => Auth::id()
            ];

            $this->patientService->addUploadedFile($fileData);

            $this->setFlash('success', 'File uploaded successfully');
            Response::redirect('/patients/' . $id . '/files');

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Delete file
     *
     * @param int $id
     * @param int $fileId
     * @return void
     */
    public function deleteFile(int $id, int $fileId): void
    {
        try {
            $this->patientService->deleteUploadedFile($fileId);
            $this->setFlash('success', 'File deleted successfully');
            Response::redirect('/patients/' . $id . '/files');
        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Display visit history
     *
     * @param int $id
     * @return void
     */
    public function visitHistory(int $id): void
    {
        $patient = $this->patientService->getPatient($id);
        $visitHistory = $this->patientService->getVisitHistory($id);

        $this->view('patients.visit-history', [
            'patient' => $patient,
            'visit_history' => $visitHistory
        ]);
    }

    /**
     * Display treatment history
     *
     * @param int $id
     * @return void
     */
    public function treatmentHistory(int $id): void
    {
        $patient = $this->patientService->getPatient($id);
        $treatmentHistory = $this->patientService->getTreatmentHistory($id);

        $this->view('patients.treatment-history', [
            'patient' => $patient,
            'treatment_history' => $treatmentHistory
        ]);
    }

    /**
     * Display prescription history
     *
     * @param int $id
     * @return void
     */
    public function prescriptionHistory(int $id): void
    {
        $patient = $this->patientService->getPatient($id);
        $prescriptionHistory = $this->patientService->getPrescriptionHistory($id);

        $this->view('patients.prescription-history', [
            'patient' => $patient,
            'prescription_history' => $prescriptionHistory
        ]);
    }

    /**
     * Display invoice history
     *
     * @param int $id
     * @return void
     */
    public function invoiceHistory(int $id): void
    {
        $patient = $this->patientService->getPatient($id);
        $invoiceHistory = $this->patientService->getInvoiceHistory($id);

        $this->view('patients.invoice-history', [
            'patient' => $patient,
            'invoice_history' => $invoiceHistory
        ]);
    }

    /**
     * Search patients (AJAX)
     *
     * @return void
     */
    public function search(): void
    {
        if (!$this->isAjax()) {
            $this->abort(403);
        }

        $query = $this->input('q');
        $branchId = Auth::user()->branch_id;

        try {
            $patients = $this->patientService->searchPatients($query, $branchId);

            $this->json([
                'success' => true,
                'patients' => $patients
            ]);

        } catch (\Exception $e) {
            $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
