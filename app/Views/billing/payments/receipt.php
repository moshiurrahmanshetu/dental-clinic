<!DOCTYPE html>
<html>
<head>
    <title>Payment Receipt - <?= htmlspecialchars($payment->payment_number ?? 'N/A') ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding: 20px;
            max-width: 600px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .receipt-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .info-box {
            width: 48%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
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
            font-size: 14px;
        }
        .amount-large {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background-color: #f9f9f9;
            border: 2px solid #333;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .status-paid {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>DENTAL CLINIC</h1>
        <p>Payment Receipt</p>
    </div>

    <div class="receipt-title">
        RECEIPT
    </div>

    <div class="info-row">
        <div class="info-box">
            <p><strong>Payment #:</strong> <?= htmlspecialchars($payment->payment_number ?? 'N/A') ?></p>
            <p><strong>Date:</strong> <?= format_date($payment->payment_date) ?></p>
            <p><strong>Time:</strong> <?= date('h:i A', strtotime($payment->payment_time)) ?></p>
        </div>
        <div class="info-box text-right">
            <p><strong>Status:</strong> <span class="status-paid"><?= ucfirst($payment->status) ?></span></p>
            <p><strong>Transaction ID:</strong> <?= htmlspecialchars($payment->transaction_id ?? 'N/A') ?></p>
        </div>
    </div>

    <?php if ($invoice): ?>
    <div class="info-row">
        <div class="info-box">
            <p><strong>Invoice #:</strong> <?= htmlspecialchars($invoice->invoice_number ?? 'N/A') ?></p>
            <p><strong>Patient:</strong> <?= htmlspecialchars($invoice->first_name . ' ' . $invoice->last_name) ?></p>
        </div>
        <div class="info-box text-right">
            <p><strong>Payment Method:</strong> <?= htmlspecialchars($payment->method_name ?? 'N/A') ?></p>
            <p><strong>Reference:</strong> <?= htmlspecialchars($payment->reference_number ?? 'N/A') ?></p>
        </div>
    </div>
    <?php endif; ?>

    <div class="amount-large">
        <?= format_currency($payment->amount) ?>
    </div>

    <?php if ($invoice): ?>
    <table>
        <tr>
            <th>Invoice Total</th>
            <td class="text-right"><?= format_currency($invoice->total_amount) ?></td>
        </tr>
        <tr>
            <th>Previously Paid</th>
            <td class="text-right"><?= format_currency($invoice->paid_amount - $payment->amount) ?></td>
        </tr>
        <tr class="total-row">
            <th>Remaining Balance</th>
            <td class="text-right"><?= format_currency($invoice->balance_amount) ?></td>
        </tr>
    </table>
    <?php endif; ?>

    <?php if ($payment->notes): ?>
    <div style="margin: 20px 0; padding: 15px; background-color: #f9f9f9; border: 1px solid #ddd;">
        <strong>Notes:</strong>
        <p><?= htmlspecialchars($payment->notes) ?></p>
    </div>
    <?php endif; ?>

    <div class="footer">
        <p>Thank you for your payment!</p>
        <p>This receipt serves as proof of payment.</p>
        <p>For questions, please contact us.</p>
        <p><?= date('Y-m-d H:i:s') ?></p>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
