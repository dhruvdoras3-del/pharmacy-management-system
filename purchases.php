<?php
require_once 'includes/config.php';
require_login();
$page_title = "Purchases";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supplier_id = $_POST['supplier_id'];
    $medicine_id = $_POST['medicine_id'];
    $quantity = intval($_POST['quantity']);
    $unit_cost = floatval($_POST['unit_cost']);
    $purchase_date = $_POST['purchase_date'];
    $total_cost = $quantity * $unit_cost;

    $conn->begin_transaction();
    $stmt = $conn->prepare("INSERT INTO purchases (supplier_id, medicine_id, quantity, unit_cost, purchase_date, total_cost) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("iiidsd", $supplier_id, $medicine_id, $quantity, $unit_cost, $purchase_date, $total_cost);
    $stmt->execute();

    $upd = $conn->prepare("UPDATE medicines SET stock_quantity = stock_quantity + ? WHERE medicine_id = ?");
    $upd->bind_param("ii", $quantity, $medicine_id);
    $upd->execute();
    $conn->commit();

    header("Location: purchases.php");
    exit();
}

$purchases = $conn->query("
    SELECT p.*, m.medicine_name, s.supplier_name
    FROM purchases p
    LEFT JOIN medicines m ON p.medicine_id = m.medicine_id
    LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
    ORDER BY p.purchase_date DESC, p.purchase_id DESC
");
$medicines = $conn->query("SELECT medicine_id, medicine_name FROM medicines ORDER BY medicine_name");
$suppliers = $conn->query("SELECT supplier_id, supplier_name FROM suppliers ORDER BY supplier_name");

include 'includes/header.php';
?>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card-custom">
            <h5><i class="fa-solid fa-boxes-packing me-2" style="color:#0f9b8e;"></i>Record New Purchase</h5>
            <form method="POST">
                <div class="mb-3">
                    <label>Supplier</label>
                    <select name="supplier_id" class="form-select" required>
                        <?php while ($s = $suppliers->fetch_assoc()): ?>
                            <option value="<?= $s['supplier_id'] ?>"><?= htmlspecialchars($s['supplier_name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Medicine</label>
                    <select name="medicine_id" class="form-select" required>
                        <?php while ($m = $medicines->fetch_assoc()): ?>
                            <option value="<?= $m['medicine_id'] ?>"><?= htmlspecialchars($m['medicine_name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control" min="1" required>
                </div>
                <div class="mb-3">
                    <label>Unit Cost (₹)</label>
                    <input type="number" step="0.01" name="unit_cost" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Purchase Date</label>
                    <input type="date" name="purchase_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100"><i class="fa-solid fa-plus me-1"></i>Add Purchase & Update Stock</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card-custom">
            <h5><i class="fa-solid fa-clock-rotate-left me-2" style="color:#0f9b8e;"></i>Purchase History</h5>
            <table class="table table-custom">
                <thead><tr><th>Date</th><th>Medicine</th><th>Supplier</th><th>Qty</th><th>Unit Cost</th><th>Total Cost</th></tr></thead>
                <tbody>
                <?php if ($purchases->num_rows === 0): ?>
                    <tr><td colspan="6" class="text-center text-muted py-3">No purchases recorded yet.</td></tr>
                <?php else: while ($row = $purchases->fetch_assoc()): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($row['purchase_date'])) ?></td>
                        <td><?= htmlspecialchars($row['medicine_name']) ?></td>
                        <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td>₹<?= number_format($row['unit_cost'],2) ?></td>
                        <td>₹<?= number_format($row['total_cost'],2) ?></td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
