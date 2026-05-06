<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$biz_name = $_POST['biz_name'] ?? '';
$biz_address = $_POST['biz_address'] ?? '';
$biz_phone = $_POST['biz_phone'] ?? '';
$biz_email = $_POST['biz_email'] ?? '';

$client_name = $_POST['client_name'] ?? '';
$client_address = $_POST['client_address'] ?? '';
$client_email = $_POST['client_email'] ?? '';
$invoice_number = $_POST['invoice_number'] ?? '';

$items = $_POST['items'] ?? [];

$subtotal = 0;
$total_tax = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice <?php echo htmlspecialchars($invoice_number); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { padding: 0; background: white; }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            font-size: 16px;
            line-height: 24px;
            color: #555;
        }
        @media print {
            .invoice-box {
                box-shadow: none;
                border: none;
                max-width: 100%;
                padding: 0;
            }
            .print-btn { display: none; }
        }
        .invoice-header { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .biz-info h2 { margin: 0; color: #333; }
        .invoice-details { text-align: right; }
        .invoice-details h1 { margin: 0; color: #6366f1; font-size: 2.5rem; }
        .billing-info { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .billing-info div { flex: 1; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .items-table th { background: #f8fafc; border-bottom: 2px solid #e2e8f0; padding: 12px; text-align: left; }
        .items-table td { padding: 12px; border-bottom: 1px solid #e2e8f0; }
        .totals-box { display: flex; flex-direction: column; align-items: flex-end; }
        .total-row { display: flex; justify-content: space-between; width: 250px; padding: 5px 0; }
        .grand-total { border-top: 2px solid #6366f1; margin-top: 10px; padding-top: 10px; font-weight: bold; color: #333; font-size: 1.2rem; }
        .print-btn-container { text-align: center; margin-top: 20px; }
    </style>
</head>
<body onload="window.print()">
    <div class="print-btn-container no-print">
        <button onclick="window.print()" class="btn btn-primary">Download / Print PDF</button>
        <a href="index.php" class="btn" style="background: #f1f5f9; color: #475569; margin-left: 10px;">Back to Editor</a>
    </div>

    <div class="invoice-box">
        <div class="invoice-header">
            <div class="biz-info">
                <h2><?php echo htmlspecialchars($biz_name); ?></h2>
                <p><?php echo nl2br(htmlspecialchars($biz_address)); ?></p>
                <p><?php echo htmlspecialchars($biz_phone); ?></p>
                <p><?php echo htmlspecialchars($biz_email); ?></p>
            </div>
            <div class="invoice-details">
                <h1>INVOICE</h1>
                <p><strong>Invoice #:</strong> <?php echo htmlspecialchars($invoice_number); ?></p>
                <p><strong>Date:</strong> <?php echo date('F d, Y'); ?></p>
            </div>
        </div>

        <div class="billing-info">
            <div>
                <p style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; font-weight: bold; margin-bottom: 5px;">Bill To:</p>
                <strong><?php echo htmlspecialchars($client_name); ?></strong><br>
                <?php echo nl2br(htmlspecialchars($client_address)); ?><br>
                <?php echo htmlspecialchars($client_email); ?>
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Price</th>
                    <th style="text-align: center;">Tax %</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): 
                    $qty = floatval($item['qty'] ?? 0);
                    $price = floatval($item['price'] ?? 0);
                    $tax_rate = floatval($item['tax'] ?? 0);
                    
                    $row_subtotal = $qty * $price;
                    $row_tax = $row_subtotal * ($tax_rate / 100);
                    $row_total = $row_subtotal + $row_tax;
                    
                    $subtotal += $row_subtotal;
                    $total_tax += $row_tax;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['desc']); ?></td>
                    <td style="text-align: center;"><?php echo $qty; ?></td>
                    <td style="text-align: right;"><?php echo number_format($price, 2); ?></td>
                    <td style="text-align: center;"><?php echo $tax_rate; ?>%</td>
                    <td style="text-align: right;"><?php echo number_format($row_subtotal, 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totals-box">
            <div class="total-row">
                <span>Subtotal:</span>
                <span><?php echo number_format($subtotal, 2); ?></span>
            </div>
            <div class="total-row">
                <span>Tax:</span>
                <span><?php echo number_format($total_tax, 2); ?></span>
            </div>
            <div class="total-row grand-total">
                <span>Total Amount:</span>
                <span><?php echo number_format($subtotal + $total_tax, 2); ?></span>
            </div>
        </div>

        <div style="margin-top: 100px; border-top: 1px solid #eee; padding-top: 20px; font-size: 0.8rem; text-align: center; color: #94a3b8;">
            Thank you for your business!
        </div>
    </div>
</body>
</html>
