<?php
require_once 'includes/config.php';
require_login();
$page_title = "Suppliers";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['supplier_name']);
    $contact = trim($_POST['contact_person']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    if (!empty($_POST['supplier_id'])) {
        $stmt = $conn->prepare("UPDATE suppliers SET supplier_name=?, contact_person=?, phone=?, email=?, address=? WHERE supplier_id=?");
        $stmt->bind_param("sssssi", $name, $contact, $phone, $email, $address, $_POST['supplier_id']);
    } else {
        $stmt = $conn->prepare("INSERT INTO suppliers (supplier_name, contact_person, phone, email, address) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $name, $contact, $phone, $email, $address);
    }
    $stmt->execute();
    header("Location: suppliers.php");
    exit();
}

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM suppliers WHERE supplier_id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: suppliers.php");
    exit();
}

$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY supplier_name");
include 'includes/header.php';
?>

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><i class="fa-solid fa-truck me-2" style="color:#0f9b8e;"></i>Suppliers</h5>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#supModal" onclick="openAdd()"><i class="fa-solid fa-plus me-1"></i>Add Supplier</button>
    </div>
    <table class="table table-custom">
        <thead><tr><th>#</th><th>Name</th><th>Contact Person</th><th>Phone</th><th>Email</th><th>Address</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = $suppliers->fetch_assoc()): ?>
            <tr>
                <td><?= $row['supplier_id'] ?></td>
                <td><strong><?= htmlspecialchars($row['supplier_name']) ?></strong></td>
                <td><?= htmlspecialchars($row['contact_person']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td>
                    <button class="btn-action btn-edit" onclick='openEdit(<?= json_encode($row) ?>)' data-bs-toggle="modal" data-bs-target="#supModal"><i class="fa-solid fa-pen"></i></button>
                    <a href="?delete=<?= $row['supplier_id'] ?>" class="btn-action btn-delete" onclick="return confirm('Delete this supplier?')"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="supModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius:14px;">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Add Supplier</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="supplier_id" id="supplier_id">
          <div class="mb-3"><label>Supplier Name</label><input type="text" name="supplier_name" id="supplier_name" class="form-control" required></div>
          <div class="mb-3"><label>Contact Person</label><input type="text" name="contact_person" id="contact_person" class="form-control"></div>
          <div class="mb-3"><label>Phone</label><input type="text" name="phone" id="phone" class="form-control"></div>
          <div class="mb-3"><label>Email</label><input type="email" name="email" id="email" class="form-control"></div>
          <div class="mb-3"><label>Address</label><textarea name="address" id="address" class="form-control" rows="2"></textarea></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary-custom">Save</button></div>
      </form>
    </div>
  </div>
</div>

<script>
function openAdd() {
    document.getElementById('modalTitle').innerText = 'Add Supplier';
    ['supplier_id','supplier_name','contact_person','phone','email','address'].forEach(id => document.getElementById(id).value = '');
}
function openEdit(s) {
    document.getElementById('modalTitle').innerText = 'Edit Supplier';
    document.getElementById('supplier_id').value = s.supplier_id;
    document.getElementById('supplier_name').value = s.supplier_name;
    document.getElementById('contact_person').value = s.contact_person ?? '';
    document.getElementById('phone').value = s.phone ?? '';
    document.getElementById('email').value = s.email ?? '';
    document.getElementById('address').value = s.address ?? '';
}
</script>

<?php include 'includes/footer.php'; ?>
