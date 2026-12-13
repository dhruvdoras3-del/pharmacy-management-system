<?php
require_once 'includes/config.php';
require_login();
$page_title = "Medicines";

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = "SELECT m.*, c.category_name, s.supplier_name FROM medicines m
        LEFT JOIN categories c ON m.category_id = c.category_id
        LEFT JOIN suppliers s ON m.supplier_id = s.supplier_id";
if ($search !== '') {
    $searchEsc = $conn->real_escape_string($search);
    $sql .= " WHERE m.medicine_name LIKE '%$searchEsc%' OR m.batch_no LIKE '%$searchEsc%'";
}
$sql .= " ORDER BY m.medicine_id DESC";
$medicines = $conn->query($sql);

include 'includes/header.php';
?>

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="mb-0"><i class="fa-solid fa-pills me-2" style="color:#0f9b8e;"></i>Medicine Inventory</h5>
        <div class="d-flex gap-2">
            <form class="d-flex" method="GET">
                <input type="text" name="search" class="form-control" placeholder="Search medicine or batch..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-outline-secondary ms-2"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <a href="add_medicine.php" class="btn btn-primary-custom text-nowrap"><i class="fa-solid fa-plus me-1"></i>Add Medicine</a>
        </div>
    </div>

    <div class="table-responsive">
    <table class="table table-custom">
        <thead>
        <tr>
            <th>#</th><th>Name</th><th>Category</th><th>Supplier</th><th>Batch</th>
            <th>Price</th><th>Stock</th><th>Expiry</th><th>Status</th><th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($medicines->num_rows === 0): ?>
            <tr><td colspan="10" class="text-center text-muted py-4">No medicines found.</td></tr>
        <?php else: while ($row = $medicines->fetch_assoc()):
            $isLow = $row['stock_quantity'] <= $row['reorder_level'];
            $isExpiring = strtotime($row['expiry_date']) <= strtotime('+90 days');
        ?>
            <tr>
                <td><?= $row['medicine_id'] ?></td>
                <td><strong><?= htmlspecialchars($row['medicine_name']) ?></strong><br>
                    <small class="text-muted"><?= htmlspecialchars($row['manufacturer']) ?></small></td>
                <td><?= htmlspecialchars($row['category_name'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['supplier_name'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['batch_no']) ?></td>
                <td>₹<?= number_format($row['unit_price'], 2) ?></td>
                <td><?= $row['stock_quantity'] ?></td>
                <td><?= date('d M Y', strtotime($row['expiry_date'])) ?></td>
                <td>
                    <?php if ($isLow): ?>
                        <span class="badge-low">Low Stock</span>
                    <?php elseif ($isExpiring): ?>
                        <span class="badge-expiring">Expiring Soon</span>
                    <?php else: ?>
                        <span class="badge-ok">In Stock</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="edit_medicine.php?id=<?= $row['medicine_id'] ?>" class="btn-action btn-edit"><i class="fa-solid fa-pen"></i></a>
                    <a href="delete_medicine.php?id=<?= $row['medicine_id'] ?>" class="btn-action btn-delete" onclick="return confirm('Delete this medicine?')"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
        <?php endwhile; endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
