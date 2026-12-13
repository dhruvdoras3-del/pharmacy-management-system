<?php
require_once 'includes/config.php';
require_login();
$page_title = "Reports";

$total_sales = $conn->query("SELECT COALESCE(SUM(grand_total),0) v FROM sales")->fetch_assoc()['v'];
$total_purchases = $conn->query("SELECT COALESCE(SUM(total_cost),0) v FROM purchases")->fetch_assoc()['v'];
$total_orders = $conn->query("SELECT COUNT(*) c FROM sales")->fetch_assoc()['c'];
$avg_order = $total_orders > 0 ? $total_sales / $total_orders : 0;

$top_medicines = $conn->query("
    SELECT m.medicine_name, SUM(si.quantity) total_qty, SUM(si.subtotal) total_revenue
    FROM sale_items si
    JOIN medicines m ON si.medicine_id = m.medicine_id
    GROUP BY si.medicine_id
    ORDER BY total_qty DESC
    LIMIT 10
");

$expiring = $conn->query("
    SELECT medicine_name, batch_no, expiry_date, stock_quantity
    FROM medicines
    WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 90 DAY)
    ORDER BY expiry_date ASC
");

$monthly_sales = $conn->query("
    SELECT DATE_FORMAT(sale_date, '%b %Y') month_label, SUM(grand_total) total
    FROM sales
    GROUP BY YEAR(sale_date), MONTH(sale_date)
    ORDER BY YEAR(sale_date), MONTH(sale_date)
    LIMIT 12
");
$m_labels = []; $m_values = [];
while ($row = $monthly_sales->fetch_assoc()) {
    $m_labels[] = $row['month_label'];
    $m_values[] = $row['total'];
}

include 'includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-box bg-teal"><i class="fa-solid fa-sack-dollar"></i></div>
            <div><h3>₹<?= number_format($total_sales,2) ?></h3><p>Total Revenue</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-box bg-coral"><i class="fa-solid fa-cart-arrow-down"></i></div>
            <div><h3>₹<?= number_format($total_purchases,2) ?></h3><p>Total Purchase Cost</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-box bg-amber"><i class="fa-solid fa-receipt"></i></div>
            <div><h3><?= $total_orders ?></h3><p>Total Orders</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-box bg-purple"><i class="fa-solid fa-chart-simple"></i></div>
            <div><h3>₹<?= number_format($avg_order,2) ?></h3><p>Avg. Order Value</p></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card-custom">
            <h5><i class="fa-solid fa-chart-column me-2" style="color:#0f9b8e;"></i>Monthly Sales Overview</h5>
            <canvas id="monthlyChart" height="130"></canvas>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card-custom">
            <h5><i class="fa-solid fa-ranking-star me-2" style="color:#0f9b8e;"></i>Top Selling Medicines</h5>
            <table class="table table-custom">
                <thead><tr><th>Medicine</th><th>Qty Sold</th><th>Revenue</th></tr></thead>
                <tbody>
                <?php if ($top_medicines->num_rows === 0): ?>
                    <tr><td colspan="3" class="text-center text-muted py-3">No sales data yet.</td></tr>
                <?php else: while ($row = $top_medicines->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['medicine_name']) ?></td>
                        <td><?= $row['total_qty'] ?></td>
                        <td>₹<?= number_format($row['total_revenue'],2) ?></td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-12">
        <div class="card-custom">
            <h5><i class="fa-solid fa-hourglass-half me-2" style="color:#ff6b6b;"></i>Medicines Expiring Within 90 Days</h5>
            <table class="table table-custom">
                <thead><tr><th>Medicine</th><th>Batch No</th><th>Expiry Date</th><th>Stock</th></tr></thead>
                <tbody>
                <?php if ($expiring->num_rows === 0): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">No medicines expiring soon.</td></tr>
                <?php else: while ($row = $expiring->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['medicine_name']) ?></td>
                        <td><?= htmlspecialchars($row['batch_no']) ?></td>
                        <td><?= date('d M Y', strtotime($row['expiry_date'])) ?></td>
                        <td><?= $row['stock_quantity'] ?></td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($m_labels) ?>,
        datasets: [{
            label: 'Revenue (₹)',
            data: <?= json_encode($m_values) ?>,
            backgroundColor: '#0f9b8e',
            borderRadius: 6
        }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>

<?php include 'includes/footer.php'; ?>
