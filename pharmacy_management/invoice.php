<?php
require_once 'includes/config.php';
require_login();

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("
    SELECT s.*, c.customer_name, c.phone, u.full_name AS staff_name
    FROM sales s
    LEFT JOIN customers c ON s.customer_id = c.customer_id
    LEFT JOIN users u ON s.user_id = u.user_id
    WHERE s.sale_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$sale = $stmt->get_result()->fetch_assoc();

if (!$sale) { die("Invoice not found."); }

$itemsStmt = $conn->prepare("
    SELECT si.*, m.medicine_name
    FROM sale_items si
    LEFT JOIN medicines m ON si.medicine_id = m.medicine_id
    WHERE si.sale_id = ?
");
$itemsStmt->bind_param("i", $id);
$itemsStmt->execute();
$items = $itemsStmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Invoice #INV-<?= str_pad($sale['sale_id'],4,'0',STR_PAD_LEFT) ?></title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; padding: 40px; color:#263238; }
.invoice-box { max-width: 700px; margin: auto; border: 1px solid #eee; padding: 30px; }
.header { display:flex; justify-content:space-between; border-bottom:3px solid #0f9b8e; padding-bottom:15px; margin-bottom:20px; }
.header h2 { color:#0f9b8e; margin:0; }
table { width:100%; }
th { background:#f0f5f4; text-align:left; padding:8px; }
td { padding:8px; border-bottom:1px solid #eee; }
.totals td { border:none; }
@media print { .no-print { display:none; } }
</style>
</head>
<body>
<div class="invoice-box">
    <div class="header">
        <div>
            <h2><i class="fa-solid fa-capsules"></i> MediCare Pharmacy</h2>
            <p class="mb-0 text-muted">123 Health Street, Nagpur, MH<br>Phone: 1800-123-4567</p>
        </div>
        <div class="text-end">
            <h4>INVOICE</h4>
            <p class="mb-0">#INV-<?= str_pad($sale['sale_id'],4,'0',STR_PAD_LEFT) ?></p>
            <p class="mb-0"><?= date('d M Y, h:i A', strtotime($sale['sale_date'])) ?></p>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-6">
            <strong>Billed To:</strong><br>
            <?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in Customer') ?><br>
            <?= htmlspecialchars($sale['phone'] ?? '') ?>
        </div>
        <div class="col-6 text-end">
            <strong>Served By:</strong><br>
            <?= htmlspecialchars($sale['staff_name'] ?? '-') ?><br>
            Payment: <?= htmlspecialchars($sale['payment_method']) ?>
        </div>
    </div>

    <table>
        <thead><tr><th>Medicine</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr></thead>
        <tbody>
        <?php while ($it = $items->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($it['medicine_name']) ?></td>
                <td><?= $it['quantity'] ?></td>
                <td>₹<?= number_format($it['unit_price'],2) ?></td>
                <td>₹<?= number_format($it['subtotal'],2) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <table class="totals mt-3">
        <tr><td class="text-end" colspan="3">Subtotal</td><td class="text-end">₹<?= number_format($sale['total_amount'],2) ?></td></tr>
        <tr><td class="text-end" colspan="3">Discount</td><td class="text-end">-₹<?= number_format($sale['discount'],2) ?></td></tr>
        <tr><td class="text-end" colspan="3">Tax (5%)</td><td class="text-end">₹<?= number_format($sale['tax'],2) ?></td></tr>
        <tr><td class="text-end fw-bold fs-5" colspan="3">Grand Total</td><td class="text-end fw-bold fs-5">₹<?= number_format($sale['grand_total'],2) ?></td></tr>
    </table>

    <p class="text-center text-muted mt-4">Thank you for choosing MediCare Pharmacy — Get well soon!</p>

    <div class="text-center no-print mt-4">
        <button class="btn btn-success" onclick="window.print()"><i class="fa-solid fa-print"></i> Print Invoice</button>
    </div>
</div>
</body>
</html>
