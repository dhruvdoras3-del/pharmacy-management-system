<?php
require_once 'includes/config.php';
require_login();
$page_title = "Dashboard";

// --- Stats ---
$total_medicines = $conn->query("SELECT COUNT(*) c FROM medicines")->fetch_assoc()['c'];
$total_stock_value = $conn->query("SELECT SUM(unit_price*stock_quantity) v FROM medicines")->fetch_assoc()['v'] ?? 0;
$low_stock = $conn->query("SELECT COUNT(*) c FROM medicines WHERE stock_quantity <= reorder_level")->fetch_assoc()['c'];
$total_suppliers = $conn->query("SELECT COUNT(*) c FROM suppliers")->fetch_assoc()['c'];
$total_customers = $conn->query("SELECT COUNT(*) c FROM customers")->fetch_assoc()['c'];
$today_sales = $conn->query("SELECT COALESCE(SUM(grand_total),0) v FROM sales WHERE DATE(sale_date)=CURDATE()")->fetch_assoc()['v'];
$expiring_soon = $conn->query("SELECT COUNT(*) c FROM medicines WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 90 DAY)")->fetch_assoc()['c'];

// --- Sales trend (last 7 days) ---
$trend = $conn->query("
    SELECT DATE(sale_date) d, SUM(grand_total) total
    FROM sales
    WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(sale_date)
    ORDER BY d
");
$trend_labels = [];
$trend_values = [];
while ($row = $trend->fetch_assoc()) {
    $trend_labels[] = date('d M', strtotime($row['d']));
    $trend_values[] = $row['total'];
}

// --- Low stock list ---
$low_stock_list = $conn->query("SELECT medicine_name, stock_quantity, reorder_level FROM medicines WHERE stock_quantity <= reorder_level ORDER BY stock_quantity ASC LIMIT 5");

// --- Category distribution ---
$cat_dist = $conn->query("
    SELECT c.category_name, COUNT(m.medicine_id) cnt
    FROM categories c LEFT JOIN medicines m ON m.category_id = c.category_id
    GROUP BY c.category_id
");
$cat_labels = []; $cat_values = [];
while ($row = $cat_dist->fetch_assoc()) {
    $cat_labels[] = $row['category_name'];
    $cat_values[] = $row['cnt'];
}

include 'includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-box bg-teal"><i class="fa-solid fa-pills"></i></div>
            <div><h3><?= $total_medicines ?></h3><p>Total Medicines</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-box bg-purple"><i class="fa-solid fa-sack-dollar"></i></div>
            <div><h3>₹<?= number_format($total_stock_value, 2) ?></h3><p>Stock Value</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-box bg-coral"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <div><h3><?= $low_stock ?></h3><p>Low Stock Items</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-box bg-amber"><i class="fa-solid fa-cart-shopping"></i></div>
            <div><h3>₹<?= number_format($today_sales, 2) ?></h3><p>Today's Sales</p></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-box bg-teal"><i class="fa-solid fa-truck"></i></div>
            <div><h3><?= $total_suppliers ?></h3><p>Suppliers</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-box bg-purple"><i class="fa-solid fa-users"></i></div>
            <div><h3><?= $total_customers ?></h3><p>Customers</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-box bg-coral"><i class="fa-solid fa-hourglass-half"></i></div>
            <div><h3><?= $expiring_soon ?></h3><p>Expiring in 90 days</p></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card-custom">
            <h5><i class="fa-solid fa-chart-line me-2" style="color:#0f9b8e;"></i>Sales Trend (Last 7 Days)</h5>
            <canvas id="salesTrendChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card-custom">
            <h5><i class="fa-solid fa-chart-pie me-2" style="color:#0f9b8e;"></i>Medicines by Category</h5>
            <canvas id="categoryChart" height="200"></canvas>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-12">
        <div class="card-custom">
            <h5><i class="fa-solid fa-triangle-exclamation me-2" style="color:#ff6b6b;"></i>Low Stock Alerts</h5>
            <table class="table table-custom">
                <thead><tr><th>Medicine</th><th>Current Stock</th><th>Reorder Level</th><th>Status</th></tr></thead>
                <tbody>
                <?php if ($low_stock_list->num_rows === 0): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">All stock levels are healthy 🎉</td></tr>
                <?php else: while ($row = $low_stock_list->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['medicine_name']) ?></td>
                        <td><?= $row['stock_quantity'] ?></td>
                        <td><?= $row['reorder_level'] ?></td>
                        <td><span class="badge-low">Reorder Now</span></td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('salesTrendChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($trend_labels) ?>,
        datasets: [{
            label: 'Sales (₹)',
            data: <?= json_encode($trend_values) ?>,
            borderColor: '#0f9b8e',
            backgroundColor: 'rgba(15,155,142,0.15)',
            fill: true,
            tension: 0.35,
            pointBackgroundColor: '#0f9b8e'
        }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($cat_labels) ?>,
        datasets: [{
            data: <?= json_encode($cat_values) ?>,
            backgroundColor: ['#0f9b8e','#ff6b6b','#ffa726','#7e57c2','#42a5f5','#66bb6a','#ec407a']
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});
</script>

<?php include 'includes/footer.php'; ?>
