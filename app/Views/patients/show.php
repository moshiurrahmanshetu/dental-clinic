<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Patient Profile</h3>
                    <div class="card-tools">
                        <a href="/patients" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/patients/<?= $patient->patient_id ?>/edit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="/appointments/create?patient_id=<?= $patient->patient_id ?>" class="btn btn-primary">
                            <i class="fas fa-calendar-plus"></i> Book Appointment
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Patient Info -->
                    <div class="row mb-4">
                        <div class="col-md-3 text-center">
                            <?php if ($patient->photo_path): ?>
                                <img src="<?= asset($patient->photo_path) ?>" 
                                     class="rounded-circle img-thumbnail" width="150" height="150" alt="Patient Photo">
                            <?php else: ?>
                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
                                     style="width: 150px; height: 150px; margin: 0 auto;">
                                    <i class="fas fa-user fa-4x text-white"></i>
                                </div>
                            <?php endif; ?>
                            <h4 class="mt-2"><?= htmlspecialchars($patient->first_name . ' ' . $patient->last_name) ?></h4>
                            <p class="text-muted"><?= htmlspecialchars($patient->patient_number ?? 'N/A') ?></p>
                            <span class="badge badge-<?= $patient->status === 'active' ? 'success' : 'secondary' ?>">
                                <?= ucfirst($patient->status) ?>
                            </span>
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Date of Birth</th>
                                            <td><?= format_date($patient->date_of_birth) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Gender</th>
                                            <td><?= ucfirst($patient->gender) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Blood Type</th>
                                            <td><?= htmlspecialchars($patient->blood_type ?? 'N/A') ?></td>
                                        </tr>
                                        <tr>
                                            <th>Phone</th>
                                            <td><?= htmlspecialchars($patient->phone) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td><?= htmlspecialchars($patient->email ?? 'N/A') ?></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Registration Date</th>
                                            <td><?= format_date($patient->registration_date) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Last Visit</th>
                                            <td><?= $patient->last_visit_date ? format_date($patient->last_visit_date) : 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Emergency Contact</th>
                                            <td>
                                                <?= htmlspecialchars($patient->emergency_contact_name ?? 'N/A') ?><br>
                                                <?= htmlspecialchars($patient->emergency_contact_phone ?? '') ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Insurance</th>
                                            <td>
                                                <?= htmlspecialchars($patient->insurance_provider ?? 'N/A') ?><br>
                                                <?= htmlspecialchars($patient->insurance_policy_number ?? '') ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Medical Alerts -->
                    <?php if ($patient->allergies || $patient->medical_conditions): ?>
                    <div class="alert alert-warning">
                        <h5><i class="fas fa-exclamation-triangle"></i> Medical Alerts</h5>
                        <?php if ($patient->allergies): ?>
                            <p><strong>Allergies:</strong> <?= htmlspecialchars($patient->allergies) ?></p>
                        <?php endif; ?>
                        <?php if ($patient->medical_conditions): ?>
                            <p><strong>Medical Conditions:</strong> <?= htmlspecialchars($patient->medical_conditions) ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Tabs -->
                    <ul class="nav nav-tabs mt-4" id="patientTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#medical-history">Medical History</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#dental-history">Dental History</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#family-history">Family History</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#allergies">Allergies</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#visit-history">Visit History</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#treatment-history">Treatment History</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#prescription-history">Prescriptions</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#invoice-history">Invoices</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#files">Files</a>
                        </li>
                    </ul>

                    <div class="tab-content mt-3">
                        <!-- Medical History -->
                        <div class="tab-pane active" id="medical-history">
                            <div class="d-flex justify-content-between mb-2">
                                <h5>Medical History</h5>
                                <a href="/patients/<?= $patient->patient_id ?>/medical-history" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                            <?php if (empty($medical_history)): ?>
                                <p class="text-muted">No medical history recorded.</p>
                                <a href="/patients/<?= $patient->patient_id ?>/medical-history" class="btn btn-sm btn-outline-primary">
                                    Add Medical History
                                </a>
                            <?php else: ?>
                                <?php $history = json_decode($medical_history[0]->findings, true); ?>
                                <table class="table table-bordered">
                                    <?php foreach ($history as $key => $value): ?>
                                        <?php if ($value && $key !== 'patient_id' && $key !== 'notes'): ?>
                                        <tr>
                                            <th><?= ucfirst(str_replace('_', ' ', $key)) ?></th>
                                            <td><?= htmlspecialchars($value) ?></td>
                                        </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </table>
                            <?php endif; ?>
                        </div>

                        <!-- Dental History -->
                        <div class="tab-pane" id="dental-history">
                            <div class="d-flex justify-content-between mb-2">
                                <h5>Dental History</h5>
                                <a href="/patients/<?= $patient->patient_id ?>/dental-history" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                            <?php if (empty($dental_history)): ?>
                                <p class="text-muted">No dental history recorded.</p>
                                <a href="/patients/<?= $patient->patient_id ?>/dental-history" class="btn btn-sm btn-outline-primary">
                                    Add Dental History
                                </a>
                            <?php else: ?>
                                <?php $history = json_decode($dental_history[0]->findings, true); ?>
                                <table class="table table-bordered">
                                    <?php foreach ($history as $key => $value): ?>
                                        <?php if ($value && $key !== 'patient_id' && $key !== 'notes'): ?>
                                        <tr>
                                            <th><?= ucfirst(str_replace('_', ' ', $key)) ?></th>
                                            <td><?= htmlspecialchars($value) ?></td>
                                        </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </table>
                            <?php endif; ?>
                        </div>

                        <!-- Family History -->
                        <div class="tab-pane" id="family-history">
                            <div class="d-flex justify-content-between mb-2">
                                <h5>Family History</h5>
                                <a href="/patients/<?= $patient->patient_id ?>/family-history" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                            <?php if (empty($family_history)): ?>
                                <p class="text-muted">No family history recorded.</p>
                                <a href="/patients/<?= $patient->patient_id ?>/family-history" class="btn btn-sm btn-outline-primary">
                                    Add Family History
                                </a>
                            <?php else: ?>
                                <?php $history = json_decode($family_history[0]->findings, true); ?>
                                <table class="table table-bordered">
                                    <?php foreach ($history as $key => $value): ?>
                                        <?php if ($value && $key !== 'patient_id' && $key !== 'notes'): ?>
                                        <tr>
                                            <th><?= ucfirst(str_replace('_', ' ', $key)) ?></th>
                                            <td><?= htmlspecialchars($value) ?></td>
                                        </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </table>
                            <?php endif; ?>
                        </div>

                        <!-- Allergies -->
                        <div class="tab-pane" id="allergies">
                            <div class="d-flex justify-content-between mb-2">
                                <h5>Allergies</h5>
                                <a href="/patients/<?= $patient->patient_id ?>/allergies" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                            <?php if (empty($allergies)): ?>
                                <p class="text-muted">No allergies recorded.</p>
                                <a href="/patients/<?= $patient->patient_id ?>/allergies" class="btn btn-sm btn-outline-primary">
                                    Add Allergies
                                </a>
                            <?php else: ?>
                                <?php $allergyData = json_decode($allergies[0]->findings, true); ?>
                                <table class="table table-bordered">
                                    <?php foreach ($allergyData as $key => $value): ?>
                                        <?php if ($value && $key !== 'patient_id' && $key !== 'notes'): ?>
                                        <tr>
                                            <th><?= ucfirst(str_replace('_', ' ', $key)) ?></th>
                                            <td><?= htmlspecialchars($value) ?></td>
                                        </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </table>
                            <?php endif; ?>
                        </div>

                        <!-- Visit History -->
                        <div class="tab-pane" id="visit-history">
                            <div class="d-flex justify-content-between mb-2">
                                <h5>Visit History</h5>
                                <a href="/patients/<?= $patient->patient_id ?>/visit-history" class="btn btn-sm btn-info">
                                    <i class="fas fa-list"></i> View All
                                </a>
                            </div>
                            <?php if (empty($visit_history)): ?>
                                <p class="text-muted">No visit history recorded.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Doctor</th>
                                                <th>Type</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach (array_slice($visit_history, 0, 10) as $visit): ?>
                                            <tr>
                                                <td><?= format_date($visit->appointment_date) ?></td>
                                                <td><?= date('h:i A', strtotime($visit->start_time)) ?></td>
                                                <td><?= htmlspecialchars($visit->doctor_first_name . ' ' . $visit->doctor_last_name) ?></td>
                                                <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $visit->appointment_type))) ?></td>
                                                <td><?= htmlspecialchars($visit->status_id) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Treatment History -->
                        <div class="tab-pane" id="treatment-history">
                            <div class="d-flex justify-content-between mb-2">
                                <h5>Treatment History</h5>
                                <a href="/patients/<?= $patient->patient_id ?>/treatment-history" class="btn btn-sm btn-info">
                                    <i class="fas fa-list"></i> View All
                                </a>
                            </div>
                            <?php if (empty($treatment_history)): ?>
                                <p class="text-muted">No treatment history recorded.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Treatment</th>
                                                <th>Doctor</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach (array_slice($treatment_history, 0, 10) as $treatment): ?>
                                            <tr>
                                                <td><?= format_date($treatment->created_at) ?></td>
                                                <td><?= htmlspecialchars($treatment->treatment_name ?? 'N/A') ?></td>
                                                <td><?= htmlspecialchars($treatment->doctor_first_name . ' ' . $treatment->doctor_last_name) ?></td>
                                                <td><?= htmlspecialchars($treatment->status) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Prescription History -->
                        <div class="tab-pane" id="prescription-history">
                            <div class="d-flex justify-content-between mb-2">
                                <h5>Prescription History</h5>
                                <a href="/patients/<?= $patient->patient_id ?>/prescription-history" class="btn btn-sm btn-info">
                                    <i class="fas fa-list"></i> View All
                                </a>
                            </div>
                            <?php if (empty($prescription_history)): ?>
                                <p class="text-muted">No prescription history recorded.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Doctor</th>
                                                <th>Diagnosis</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach (array_slice($prescription_history, 0, 10) as $prescription): ?>
                                            <tr>
                                                <td><?= format_date($prescription->created_at) ?></td>
                                                <td><?= htmlspecialchars($prescription->doctor_first_name . ' ' . $prescription->doctor_last_name) ?></td>
                                                <td><?= htmlspecialchars($prescription->diagnosis) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Invoice History -->
                        <div class="tab-pane" id="invoice-history">
                            <div class="d-flex justify-content-between mb-2">
                                <h5>Invoice History</h5>
                                <a href="/patients/<?= $patient->patient_id ?>/invoice-history" class="btn btn-sm btn-info">
                                    <i class="fas fa-list"></i> View All
                                </a>
                            </div>
                            <?php if (empty($invoice_history)): ?>
                                <p class="text-muted">No invoice history recorded.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Invoice #</th>
                                                <th>Date</th>
                                                <th>Total</th>
                                                <th>Paid</th>
                                                <th>Balance</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach (array_slice($invoice_history, 0, 10) as $invoice): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($invoice->invoice_number ?? 'N/A') ?></td>
                                                <td><?= format_date($invoice->invoice_date) ?></td>
                                                <td><?= format_currency($invoice->total_amount) ?></td>
                                                <td><?= format_currency($invoice->paid_amount ?? 0) ?></td>
                                                <td><?= format_currency($invoice->balance_amount) ?></td>
                                                <td><?= htmlspecialchars($invoice->status) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Files -->
                        <div class="tab-pane" id="files">
                            <div class="d-flex justify-content-between mb-2">
                                <h5>Uploaded Files</h5>
                                <a href="/patients/<?= $patient->patient_id ?>/files" class="btn btn-sm btn-primary">
                                    <i class="fas fa-upload"></i> Manage Files
                                </a>
                            </div>
                            <?php if (empty($uploaded_files)): ?>
                                <p class="text-muted">No files uploaded.</p>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach ($uploaded_files as $file): ?>
                                    <div class="col-md-3 mb-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <i class="fas fa-file fa-3x text-secondary mb-2"></i>
                                                <p class="small mb-0"><?= htmlspecialchars($file->file_name) ?></p>
                                                <small class="text-muted"><?= $file->file_category ?></small>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
