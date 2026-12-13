<?php
$current = basename($_SERVER['PHP_SELF']);
function nav_active($page, $current) {
    return $page === $current ? 'active' : '';
}
?>
<div class="sidebar">
    <div class="brand">
        <i class="fa-solid fa-capsules"></i> <span>MediCare</span>
    </div>
    <a href="dashboard.php" class="<?= nav_active('dashboard.php', $current) ?>">
        <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span>
    </a>
    <a href="medicines.php" class="<?= nav_active('medicines.php', $current) ?>">
        <i class="fa-solid fa-pills"></i> <span>Medicines</span>
    </a>
    <a href="categories.php" class="<?= nav_active('categories.php', $current) ?>">
        <i class="fa-solid fa-tags"></i> <span>Categories</span>
    </a>
    <a href="suppliers.php" class="<?= nav_active('suppliers.php', $current) ?>">
        <i class="fa-solid fa-truck"></i> <span>Suppliers</span>
    </a>
    <a href="customers.php" class="<?= nav_active('customers.php', $current) ?>">
        <i class="fa-solid fa-users"></i> <span>Customers</span>
    </a>
    <a href="billing.php" class="<?= nav_active('billing.php', $current) ?>">
        <i class="fa-solid fa-cash-register"></i> <span>New Sale / Billing</span>
    </a>
    <a href="sales.php" class="<?= nav_active('sales.php', $current) ?>">
        <i class="fa-solid fa-receipt"></i> <span>Sales History</span>
    </a>
    <a href="purchases.php" class="<?= nav_active('purchases.php', $current) ?>">
        <i class="fa-solid fa-boxes-packing"></i> <span>Purchases</span>
    </a>
    <a href="reports.php" class="<?= nav_active('reports.php', $current) ?>">
        <i class="fa-solid fa-file-lines"></i> <span>Reports</span>
    </a>
    <a href="logout.php">
        <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
    </a>
</div>
