<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Dental History</h3>
                    <div class="card-tools">
                        <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/patients/<?= $patient->patient_id ?>/dental-history" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="previous_dental_treatments">Previous Dental Treatments</label>
                                    <textarea name="previous_dental_treatments" id="previous_dental_treatments" class="form-control" rows="3"
                                              placeholder="List previous dental treatments with dates"><?php 
                                        if (!empty($dental_history)) {
                                            $data = json_decode($dental_history[0]->findings, true);
                                            echo htmlspecialchars($data['previous_dental_treatments'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="dental_habits">Dental Habits</label>
                                    <textarea name="dental_habits" id="dental_habits" class="form-control" rows="3"
                                              placeholder="Brushing frequency, flossing habits, teeth grinding, etc."><?php 
                                        if (!empty($dental_history)) {
                                            $data = json_decode($dental_history[0]->findings, true);
                                            echo htmlspecialchars($data['dental_habits'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="oral_hygiene">Oral Hygiene</label>
                                    <textarea name="oral_hygiene" id="oral_hygiene" class="form-control" rows="3"
                                              placeholder="Current oral hygiene routine, products used"><?php 
                                        if (!empty($dental_history)) {
                                            $data = json_decode($dental_history[0]->findings, true);
                                            echo htmlspecialchars($data['oral_hygiene'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dental_anxiety">Dental Anxiety Level</label>
                                    <select name="dental_anxiety" id="dental_anxiety" class="form-control">
                                        <option value="">Select Level</option>
                                        <option value="none" <?= (!empty($dental_history) && json_decode($dental_history[0]->findings, true)['dental_anxiety'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
                                        <option value="mild" <?= (!empty($dental_history) && json_decode($dental_history[0]->findings, true)['dental_anxiety'] ?? '') === 'mild' ? 'selected' : '' ?>>Mild</option>
                                        <option value="moderate" <?= (!empty($dental_history) && json_decode($dental_history[0]->findings, true)['dental_anxiety'] ?? '') === 'moderate' ? 'selected' : '' ?>>Moderate</option>
                                        <option value="severe" <?= (!empty($dental_history) && json_decode($dental_history[0]->findings, true)['dental_anxiety'] ?? '') === 'severe' ? 'selected' : '' ?>>Severe</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Additional Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"><?php 
                                if (!empty($dental_history)) {
                                    echo htmlspecialchars($dental_history[0]->notes ?? '');
                                }
                            ?></textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Dental History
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
