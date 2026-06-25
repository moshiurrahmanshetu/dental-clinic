<?php
$pageTitle = 'Invoice Settings';
$breadcrumbs = ['Settings', 'Invoice'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Invoice Settings</h3>
                </div>
                <div class="card-body">
                    <form action="/settings/invoice/update" method="POST">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Invoice Prefix</label>
                                <input type="text" name="invoice_prefix" class="form-control" value="<?= htmlspecialchars($settings['invoice_prefix'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Start Number</label>
                                <input type="number" name="invoice_start_number" class="form-control" value="<?= htmlspecialchars($settings['invoice_start_number'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Payment Terms (Days)</label>
                                <input type="number" name="payment_terms" class="form-control" value="<?= htmlspecialchars($settings['payment_terms'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tax Rate (%)</label>
                                <input type="number" step="0.01" name="tax_rate" class="form-control" value="<?= htmlspecialchars($settings['tax_rate'] ?? '') ?>">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Invoice Terms</label>
                                <textarea name="invoice_terms" class="form-control" rows="3"><?= htmlspecialchars($settings['invoice_terms'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
