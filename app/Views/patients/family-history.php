<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Family History</h3>
                    <div class="card-tools">
                        <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/patients/<?= $patient->patient_id ?>/family-history" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="father_medical_history">Father's Medical History</label>
                                    <textarea name="father_medical_history" id="father_medical_history" class="form-control" rows="3"
                                              placeholder="Any significant medical conditions in father's side"><?php 
                                        if (!empty($family_history)) {
                                            $data = json_decode($family_history[0]->findings, true);
                                            echo htmlspecialchars($data['father_medical_history'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="mother_medical_history">Mother's Medical History</label>
                                    <textarea name="mother_medical_history" id="mother_medical_history" class="form-control" rows="3"
                                              placeholder="Any significant medical conditions in mother's side"><?php 
                                        if (!empty($family_history)) {
                                            $data = json_decode($family_history[0]->findings, true);
                                            echo htmlspecialchars($data['mother_medical_history'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="siblings_medical_history">Siblings' Medical History</label>
                                    <textarea name="siblings_medical_history" id="siblings_medical_history" class="form-control" rows="3"
                                              placeholder="Any significant medical conditions in siblings"><?php 
                                        if (!empty($family_history)) {
                                            $data = json_decode($family_history[0]->findings, true);
                                            echo htmlspecialchars($data['siblings_medical_history'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="hereditary_conditions">Known Hereditary Conditions</label>
                                    <textarea name="hereditary_conditions" id="hereditary_conditions" class="form-control" rows="3"
                                              placeholder="Any known hereditary conditions in the family"><?php 
                                        if (!empty($family_history)) {
                                            $data = json_decode($family_history[0]->findings, true);
                                            echo htmlspecialchars($data['hereditary_conditions'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Additional Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"><?php 
                                if (!empty($family_history)) {
                                    echo htmlspecialchars($family_history[0]->notes ?? '');
                                }
                            ?></textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Family History
                            </button>
                            <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
