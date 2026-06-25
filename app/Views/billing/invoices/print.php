<?php require APP_PATH . '/Views/layouts/print.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice - <?= htmlspecialchars($invoice->invoice_number ?? 'N/A') ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .info-box {
            width: 48%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            font-weight: bold;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>DENTAL CLINIC</h1>
        <p>Invoice</p>
    </div>

    <div class="info-row">
        <div class="info-box">
            <h3>Invoice Details</h3>
            <p><strong>Invoice #:</strong> <?= htmlspecialchars($invoice->invoice_number ?? 'N/A') ?></p>
            <p><strong>Date:</strong> <?= format_date($invoice->invoice_date) ?></p>
            <p><strong>Due Date:</strong> <?= format_date($invoice->due_date) ?></p>
            <p><strong>Status:</strong> <?= ucfirst($invoice->status) ?></p>
        </div>
        <div class="info-box">
            <h3>Patient Details</h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($invoice->first_name . ' ' . $invoice->last_name) ?></p>
            <p><strong>Patient #:</strong> <?= htmlspecialchars($invoice->patient_number ?? 'N/A') ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($invoice->phone ?? 'N/A') ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($invoice->email ?? 'N/A') ?></p>
        </div>
    </div>

    <h3>Invoice Items</h3>
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Discount</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item->description) ?></td>
                <td><?= $item->quantity ?></td>
                <td><?= format_currency($item->unit_price) ?></td>
                <td><?= format_currency($item->discount_amount) ?></td>
                <td class="text-right"><?= format_currency($item->subtotal) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right">Subtotal:</td>
                <td class="text-right"><?= format_currency($invoice->subtotal) ?></td>
            </tr>
            <tr>
                <td colspan="4" class="text-right">Tax (<?= $invoice->tax_percentage ?>%):</td>
                <td class="text-right"><?= format_currency($invoice->tax_amount) ?></td>
            </tr>
            <tr>
                <td colspan="4" class="text-right">Discount (<?= $invoice->discount_percentage ?>%):</td>
                <td class="text-right"><?= format_currency($invoice->discount_amount) ?></td>
            </tr>
            <tr class="total-row">
                <td colspan="4" class="text-right">Total:</td>
                <td class="text-right"><?= format_currency($invoice->total_amount) ?></td>
            </tr>
        </tfoot>
    </table>

    <h3>Payment Summary</h3>
    <table>
        <tr>
            <td>Total Amount</td>
            <td class="text-right"><?= format_currency($invoice->total_amount) ?></td>
        </tr>
        <tr>
            <td>Paid Amount</td>
            <td class="text-right"><?= format_currency($invoice->paid_amount ?? 0) ?></td>
        </tr>
        <tr class="total-row">
            <td>Balance Due</td>
            <td class="text-right"><?= format_currency($invoice->balance_amount ?? $invoice->total_amount) ?></td>
        </tr>
    </table>

    <?php if (!empty($payments)): ?>
    <h3>Payment History</h3>
    <table>
        <thead>
            <tr>
                <th>Payment #</th>
                <th>Date</th>
                <th>Method</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($payments as $payment): ?>
            <tr>
                <td><?= htmlspecialchars($payment->payment_number ?? 'N/A') ?></td>
                <td><?= format_date($payment->payment_date) ?></td>
                <td><?= htmlspecialchars($payment->payment_method_id) ?></td>
                <td class="text-right"><?= format_currency($payment->amount) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <div class="footer">
        <p>Thank you for your business!</p>
        <p>For questions, please contact us.</p>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
