<?php
require_once 'includes/config.php';
require_login();
$page_title = "Sales History";

$sales = $conn->query("
    SELECT s.*, c.customer_name, u.full_name AS staff_name
    FROM sales s
    LEFT JOIN customers c ON s.customer_id = c.customer_id
    LEFT JOIN users u ON s.user_id = u.user_id
    ORDER BY s.sale_date DESC
");

include 'includes/header.php';
?>

<?php if (isset($_GET['success'])): ?>
<div class="alert alert-success d-flex align-items-center">
    <i class="fa-solid fa-circle-check me-2"></i> Sale #<?= intval($_GET['sale_id']) ?> completed successfully!
</div>
<?php endif; ?>

<div class="card-custom">
    <h5><i class="fa-solid fa-receipt me-2" style="color:#0f9b8e;"></i>All Sales / Invoices</h5>
    <div class="table-responsive">
    <table class="table table-custom">
        <thead>
        <tr><th>Invoice #</th><th>Date</th><th>Customer</th><th>Staff</th><th>Subtotal</th><th>Discount</th><th>Tax</th><th>Grand Total</th><th>Payment</th><th></th></tr>
        </thead>
        <tbody>
        <?php if ($sales->num_rows === 0): ?>
            <tr><td colspan="10" class="text-center text-muted py-4">No sales recorded yet.</td></tr>
        <?php else: while ($row = $sales->fetch_assoc()): ?>
            <tr>
                <td>#INV-<?= str_pad($row['sale_id'], 4, '0', STR_PAD_LEFT) ?></td>
                <td><?= date('d M Y, h:i A', strtotime($row['sale_date'])) ?></td>
                <td><?= htmlspecialchars($row['customer_name'] ?? 'Walk-in') ?></td>
                <td><?= htmlspecialchars($row['staff_name'] ?? '-') ?></td>
                <td>₹<?= number_format($row['total_amount'],2) ?></td>
                <td>₹<?= number_format($row['discount'],2) ?></td>
                <td>₹<?= number_format($row['tax'],2) ?></td>
                <td><strong>₹<?= number_format($row['grand_total'],2) ?></strong></td>
                <td><span class="badge-ok"><?= htmlspecialchars($row['payment_method']) ?></span></td>
                <td><a href="invoice.php?id=<?= $row['sale_id'] ?>" class="btn-action btn-edit" target="_blank"><i class="fa-solid fa-print"></i></a></td>
            </tr>
        <?php endwhile; endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
