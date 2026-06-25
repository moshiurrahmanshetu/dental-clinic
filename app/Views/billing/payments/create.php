<?php
$pageTitle = 'Record Payment';
$breadcrumbs = ['Billing', 'Payments', 'Record'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Record Payment</h3>
                    <a href="/billing/payments" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="/billing/payments/store" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="invoice_id" class="form-label">Invoice <span class="text-danger">*</span></label>
                                    <select name="invoice_id" id="invoice_id" class="form-select" required onchange="loadInvoiceBalance()">
                                        <option value="">Select Invoice</option>
                                        <?php if ($invoice): ?>
                                            <option value="<?= $invoice->invoice_id ?>" selected>
                                                <?= htmlspecialchars($invoice->invoice_number ?? 'N/A') ?> - 
                                                <?= format_currency($invoice->total_amount) ?>
                                            </option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Balance Due</label>
                                    <input type="text" id="balance_due" class="form-control" readonly value="0.00">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="payment_method_id" class="form-label">Payment Method <span class="text-danger">*</span></label>
                                    <select name="payment_method_id" id="payment_method_id" class="form-select" required>
                                        <option value="">Select Method</option>
                                        <option value="1">Cash</option>
                                        <option value="2">Credit Card</option>
                                        <option value="3">Debit Card</option>
                                        <option value="4">Bank Transfer</option>
                                        <option value="5">Check</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                                    <input type="number" name="amount" id="amount" class="form-control" 
                                           step="0.01" min="0.01" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="payment_date" class="form-label">Payment Date <span class="text-danger">*</span></label>
                                    <input type="date" name="payment_date" id="payment_date" class="form-control" required
                                           value="<?= date('Y-m-d') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="payment_time" class="form-label">Payment Time</label>
                                    <input type="time" name="payment_time" id="payment_time" class="form-control"
                                           value="<?= date('H:i:s') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="reference_number" class="form-label">Reference Number</label>
                            <input type="text" name="reference_number" id="reference_number" class="form-control"
                                   placeholder="Check number, transaction ID, etc.">
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Record Payment
                            </button>
                            <a href="/billing/payments" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php startSection('scripts'); ?>
<script>
function loadInvoiceBalance() {
    const invoiceId = $('#invoice_id').val();
    
    if (!invoiceId) {
        $('#balance_due').val('0.00');
        return;
    }

    $.get('/billing/payments/balance/' + invoiceId, function(data) {
        if (data.success) {
            $('#balance_due').val(data.balance.toFixed(2));
            $('#amount').attr('max', data.balance);
        }
    });
}

$(document).ready(function() {
    <?php if ($invoice): ?>
    loadInvoiceBalance();
    <?php endif; ?>
});
</script>
<?php endSection(); ?>

<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
