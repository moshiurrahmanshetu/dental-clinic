<?php
$pageTitle = 'Create Invoice';
$breadcrumbs = ['Billing', 'Invoices', 'Create'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Create Invoice</h3>
                    <a href="/billing/invoices" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="/billing/invoices/store" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                                    <select name="patient_id" id="patient_id" class="form-select" required>
                                        <option value="">Select Patient</option>
                                        <!-- Patients will be populated dynamically -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="invoice_date" class="form-label">Invoice Date <span class="text-danger">*</span></label>
                                    <input type="date" name="invoice_date" id="invoice_date" class="form-control" required
                                           value="<?= date('Y-m-d') ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="due_date" class="form-label">Due Date</label>
                                    <input type="date" name="due_date" id="due_date" class="form-control"
                                           value="<?= date('Y-m-d', strtotime('+30 days')) ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="appointment_id" class="form-label">Appointment</label>
                                    <select name="appointment_id" id="appointment_id" class="form-select">
                                        <option value="">Select Appointment (Optional)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="treatment_plan_id" class="form-label">Treatment Plan</label>
                                    <select name="treatment_plan_id" id="treatment_plan_id" class="form-select">
                                        <option value="">Select Treatment Plan (Optional)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Invoice Items -->
                        <div class="mb-3">
                            <label class="form-label">Invoice Items <span class="text-danger">*</span></label>
                            <div id="invoice-items">
                                <div class="invoice-item row mb-2">
                                    <div class="col-md-5">
                                        <input type="text" name="items[0][description]" class="form-control" 
                                               placeholder="Description" required>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" name="items[0][quantity]" class="form-control" 
                                               placeholder="Qty" value="1" min="1" required>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" name="items[0][unit_price]" class="form-control" 
                                               placeholder="Price" step="0.01" min="0" required>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" name="items[0][discount_amount]" class="form-control" 
                                               placeholder="Discount" step="0.01" min="0" value="0">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger btn-sm remove-item" style="display: none;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="add-item" class="btn btn-sm btn-secondary">
                                <i class="fas fa-plus"></i> Add Item
                            </button>
                        </div>

                        <!-- Totals -->
                        <div class="row mt-3">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Subtotal</label>
                                    <input type="text" id="subtotal" class="form-control" readonly value="0.00">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="tax_percentage" class="form-label">Tax %</label>
                                    <input type="number" name="tax_percentage" id="tax_percentage" class="form-control" 
                                           value="0" min="0" max="100" step="0.1">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="discount_percentage" class="form-label">Discount %</label>
                                    <input type="number" name="discount_percentage" id="discount_percentage" class="form-control" 
                                           value="0" min="0" max="100" step="0.1">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label class="form-label">Tax Amount</label>
                                    <input type="text" id="tax_amount" class="form-control" readonly value="0.00">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Total</label>
                                    <input type="text" id="total_amount" class="form-control" readonly value="0.00">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Invoice
                            </button>
                            <a href="/billing/invoices" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php startSection('scripts'); ?>
<script>
$(document).ready(function() {
    let itemCount = 1;

    $('#add-item').click(function() {
        const newItem = `
            <div class="invoice-item row mb-2">
                <div class="col-md-5">
                    <input type="text" name="items[${itemCount}][description]" class="form-control" 
                           placeholder="Description" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="items[${itemCount}][quantity]" class="form-control" 
                           placeholder="Qty" value="1" min="1" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="items[${itemCount}][unit_price]" class="form-control" 
                           placeholder="Price" step="0.01" min="0" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="items[${itemCount}][discount_amount]" class="form-control" 
                           placeholder="Discount" step="0.01" min="0" value="0">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-item">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        $('#invoice-items').append(newItem);
        itemCount++;
    });

    $(document).on('click', '.remove-item', function() {
        $(this).closest('.invoice-item').remove();
        calculateTotals();
    });

    $(document).on('input', '.invoice-item input', calculateTotals);
    $('#tax_percentage').on('input', calculateTotals);
    $('#discount_percentage').on('input', calculateTotals);

    function calculateTotals() {
        let subtotal = 0;
        
        $('.invoice-item').each(function() {
            const qty = parseFloat($(this).find('input[name$="[quantity]"]').val()) || 0;
            const price = parseFloat($(this).find('input[name$="[unit_price]"]').val()) || 0;
            const discount = parseFloat($(this).find('input[name$="[discount_amount]"]').val()) || 0;
            
            subtotal += (qty * price) - discount;
        });

        const taxPercent = parseFloat($('#tax_percentage').val()) || 0;
        const discountPercent = parseFloat($('#discount_percentage').val()) || 0;
        
        const taxAmount = subtotal * (taxPercent / 100);
        const discountAmount = subtotal * (discountPercent / 100);
        const total = subtotal + taxAmount - discountAmount;

        $('#subtotal').val(subtotal.toFixed(2));
        $('#tax_amount').val(taxAmount.toFixed(2));
        $('#total_amount').val(total.toFixed(2));
    }

    // Load patients
    $.get('/api/v1/patients', function(data) {
        if (data.success) {
            data.data.forEach(function(patient) {
                $('#patient_id').append('<option value="' + patient.patient_id + '">' + 
                    patient.first_name + ' ' + patient.last_name + ' (' + patient.patient_number + ')</option>');
            });
        }
    });
});
</script>
<?php endSection(); ?>

<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
