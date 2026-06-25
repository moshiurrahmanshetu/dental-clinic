<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Medical History</h3>
                    <div class="card-tools">
                        <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/patients/<?= $patient->patient_id ?>/medical-history" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="chronic_diseases">Chronic Diseases</label>
                                    <textarea name="chronic_diseases" id="chronic_diseases" class="form-control" rows="3"
                                              placeholder="List any chronic diseases (e.g., diabetes, hypertension, asthma)"><?php 
                                        if (!empty($medical_history)) {
                                            $data = json_decode($medical_history[0]->findings, true);
                                            echo htmlspecialchars($data['chronic_diseases'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="surgeries">Previous Surgeries</label>
                                    <textarea name="surgeries" id="surgeries" class="form-control" rows="3"
                                              placeholder="List any previous surgeries with dates"><?php 
                                        if (!empty($medical_history)) {
                                            $data = json_decode($medical_history[0]->findings, true);
                                            echo htmlspecialchars($data['surgeries'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="medications">Current Medications</label>
                                    <textarea name="medications" id="medications" class="form-control" rows="3"
                                              placeholder="List current medications and dosages"><?php 
                                        if (!empty($medical_history)) {
                                            $data = json_decode($medical_history[0]->findings, true);
                                            echo htmlspecialchars($data['medications'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="family_medical_history">Family Medical History</label>
                                    <textarea name="family_medical_history" id="family_medical_history" class="form-control" rows="3"
                                              placeholder="Any hereditary conditions in family"><?php 
                                        if (!empty($medical_history)) {
                                            $data = json_decode($medical_history[0]->findings, true);
                                            echo htmlspecialchars($data['family_medical_history'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="lifestyle_habits">Lifestyle Habits</label>
                                    <textarea name="lifestyle_habits" id="lifestyle_habits" class="form-control" rows="3"
                                              placeholder="Smoking, alcohol, exercise habits, etc."><?php 
                                        if (!empty($medical_history)) {
                                            $data = json_decode($medical_history[0]->findings, true);
                                            echo htmlspecialchars($data['lifestyle_habits'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Additional Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"><?php 
                                if (!empty($medical_history)) {
                                    echo htmlspecialchars($medical_history[0]->notes ?? '');
                                }
                            ?></textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Medical History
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
