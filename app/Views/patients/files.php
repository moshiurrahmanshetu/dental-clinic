<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Patient Files</h3>
                    <div class="card-tools">
                        <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Upload Form -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Upload New File</h5>
                        </div>
                        <div class="card-body">
                            <form action="/patients/<?= $patient->patient_id ?>/files/upload" method="POST" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="file">File <span class="text-danger">*</span></label>
                                            <input type="file" name="file" id="file" class="form-control" required>
                                            <small class="text-muted">Supported formats: PDF, JPG, PNG, DICOM</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="file_category">Category</label>
                                            <select name="file_category" id="file_category" class="form-control">
                                                <option value="reports">Reports</option>
                                                <option value="x-rays">X-Rays</option>
                                                <option value="photos">Photos</option>
                                                <option value="documents">Documents</option>
                                                <option value="insurance">Insurance</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <input type="text" name="description" id="description" class="form-control"
                                           placeholder="Brief description of the file">
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> Upload File
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Files List -->
                    <h5>Uploaded Files</h5>
                    <?php if (empty($uploaded_files)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No files uploaded for this patient.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>File Name</th>
                                        <th>Category</th>
                                        <th>Type</th>
                                        <th>Size</th>
                                        <th>Uploaded Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($uploaded_files as $file): ?>
                                    <tr>
                                        <td>
                                            <i class="fas fa-file mr-2"></i>
                                            <?= htmlspecialchars($file->file_name) ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">
                                                <?= ucfirst($file->file_category) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($file->file_type) ?></td>
                                        <td><?= $this->formatFileSize($file->file_size) ?></td>
                                        <td><?= format_datetime($file->created_at) ?></td>
                                        <td>
                                            <a href="<?= asset($file->file_path) ?>" target="_blank" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= asset($file->file_path) ?>" download class="btn btn-sm btn-secondary" title="Download">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <a href="/patients/<?= $patient->patient_id ?>/files/<?= $file->file_id ?>/delete" 
                                               class="btn btn-sm btn-danger" title="Delete"
                                               onclick="return confirm('Are you sure you want to delete this file?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php startSection('scripts'); ?>
<script>
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}
</script>
<?php endSection(); ?>

<?php endSection(); ?>
