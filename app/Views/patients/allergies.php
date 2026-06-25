<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Allergies</h3>
                    <div class="card-tools">
                        <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/patients/<?= $patient->patient_id ?>/allergies" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> 
                            This information is critical for patient safety. Please ensure accuracy.
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="drug_allergies">Drug Allergies</label>
                                    <textarea name="drug_allergies" id="drug_allergies" class="form-control" rows="3"
                                              placeholder="List any known drug allergies (e.g., penicillin, aspirin, sulfa drugs)"><?php 
                                        if (!empty($allergies)) {
                                            $data = json_decode($allergies[0]->findings, true);
                                            echo htmlspecialchars($data['drug_allergies'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="food_allergies">Food Allergies</label>
                                    <textarea name="food_allergies" id="food_allergies" class="form-control" rows="3"
                                              placeholder="List any known food allergies (e.g., nuts, shellfish, dairy)"><?php 
                                        if (!empty($allergies)) {
                                            $data = json_decode($allergies[0]->findings, true);
                                            echo htmlspecialchars($data['food_allergies'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="environmental_allergies">Environmental Allergies</label>
                                    <textarea name="environmental_allergies" id="environmental_allergies" class="form-control" rows="3"
                                              placeholder="List any environmental allergies (e.g., pollen, dust, pet dander)"><?php 
                                        if (!empty($allergies)) {
                                            $data = json_decode($allergies[0]->findings, true);
                                            echo htmlspecialchars($data['environmental_allergies'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="other_allergies">Other Allergies</label>
                                    <textarea name="other_allergies" id="other_allergies" class="form-control" rows="3"
                                              placeholder="Any other known allergies"><?php 
                                        if (!empty($allergies)) {
                                            $data = json_decode($allergies[0]->findings, true);
                                            echo htmlspecialchars($data['other_allergies'] ?? '');
                                        }
                                    ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="allergy_severity">Overall Allergy Severity</label>
                                    <select name="allergy_severity" id="allergy_severity" class="form-control">
                                        <option value="">Select Severity</option>
                                        <option value="mild" <?= (!empty($allergies) && json_decode($allergies[0]->findings, true)['allergy_severity'] ?? '') === 'mild' ? 'selected' : '' ?>>Mild</option>
                                        <option value="moderate" <?= (!empty($allergies) && json_decode($allergies[0]->findings, true)['allergy_severity'] ?? '') === 'moderate' ? 'selected' : '' ?>>Moderate</option>
                                        <option value="severe" <?= (!empty($allergies) && json_decode($allergies[0]->findings, true)['allergy_severity'] ?? '') === 'severe' ? 'selected' : '' ?>>Severe</option>
                                        <option value="life-threatening" <?= (!empty($allergies) && json_decode($allergies[0]->findings, true)['allergy_severity'] ?? '') === 'life-threatening' ? 'selected' : '' ?>>Life-Threatening</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Additional Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"><?php 
                                if (!empty($allergies)) {
                                    echo htmlspecialchars($allergies[0]->notes ?? '');
                                }
                            ?></textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Allergies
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
