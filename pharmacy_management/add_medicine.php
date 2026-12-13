<?php
require_once 'includes/config.php';
require_login();
$page_title = "Add Medicine";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['medicine_name']);
    $category_id = $_POST['category_id'] ?: NULL;
    $supplier_id = $_POST['supplier_id'] ?: NULL;
    $batch_no = trim($_POST['batch_no']);
    $manufacturer = trim($_POST['manufacturer']);
    $unit_price = $_POST['unit_price'];
    $stock_quantity = $_POST['stock_quantity'];
    $reorder_level = $_POST['reorder_level'];
    $mfg_date = $_POST['mfg_date'];
    $expiry_date = $_POST['expiry_date'];
    $rack_no = trim($_POST['rack_no']);

    if ($name === '' || $unit_price === '' || $expiry_date === '') {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO medicines (medicine_name, category_id, supplier_id, batch_no, manufacturer, unit_price, stock_quantity, reorder_level, mfg_date, expiry_date, rack_no) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("siisssiisss", $name, $category_id, $supplier_id, $batch_no, $manufacturer, $unit_price, $stock_quantity, $reorder_level, $mfg_date, $expiry_date, $rack_no);
        if ($stmt->execute()) {
            header("Location: medicines.php");
            exit();
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY category_name");
$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY supplier_name");

include 'includes/header.php';
?>

<div class="card-custom" style="max-width:900px;">
    <h5><i class="fa-solid fa-plus me-2" style="color:#0f9b8e;"></i>Add New Medicine</h5>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label>Medicine Name *</label>
                <input type="text" name="medicine_name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Manufacturer</label>
                <input type="text" name="manufacturer" class="form-control">
            </div>
            <div class="col-md-6">
                <label>Category</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Select --</option>
                    <?php while ($c = $categories->fetch_assoc()): ?>
                        <option value="<?= $c['category_id'] ?>"><?= htmlspecialchars($c['category_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label>Supplier</label>
                <select name="supplier_id" class="form-select">
                    <option value="">-- Select --</option>
                    <?php while ($s = $suppliers->fetch_assoc()): ?>
                        <option value="<?= $s['supplier_id'] ?>"><?= htmlspecialchars($s['supplier_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label>Batch No</label>
                <input type="text" name="batch_no" class="form-control">
            </div>
            <div class="col-md-4">
                <label>Unit Price (₹) *</label>
                <input type="number" step="0.01" name="unit_price" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Rack No</label>
                <input type="text" name="rack_no" class="form-control">
            </div>
            <div class="col-md-4">
                <label>Stock Quantity</label>
                <input type="number" name="stock_quantity" class="form-control" value="0">
            </div>
            <div class="col-md-4">
                <label>Reorder Level</label>
                <input type="number" name="reorder_level" class="form-control" value="10">
            </div>
            <div class="col-md-4"></div>
            <div class="col-md-6">
                <label>Manufacture Date</label>
                <input type="date" name="mfg_date" class="form-control">
            </div>
            <div class="col-md-6">
                <label>Expiry Date *</label>
                <input type="date" name="expiry_date" class="form-control" required>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary-custom"><i class="fa-solid fa-check me-1"></i>Save Medicine</button>
            <a href="medicines.php" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
