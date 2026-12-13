<?php
require_once 'includes/config.php';
require_login();
$page_title = "Customers";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    if (!empty($_POST['customer_id'])) {
        $stmt = $conn->prepare("UPDATE customers SET customer_name=?, phone=?, email=?, address=? WHERE customer_id=?");
        $stmt->bind_param("ssssi", $name, $phone, $email, $address, $_POST['customer_id']);
    } else {
        $stmt = $conn->prepare("INSERT INTO customers (customer_name, phone, email, address) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $phone, $email, $address);
    }
    $stmt->execute();
    header("Location: customers.php");
    exit();
}

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: customers.php");
    exit();
}

$customers = $conn->query("SELECT * FROM customers ORDER BY customer_name");
include 'includes/header.php';
?>

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><i class="fa-solid fa-users me-2" style="color:#0f9b8e;"></i>Customers</h5>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#custModal" onclick="openAdd()"><i class="fa-solid fa-plus me-1"></i>Add Customer</button>
    </div>
    <table class="table table-custom">
        <thead><tr><th>#</th><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = $customers->fetch_assoc()): ?>
            <tr>
                <td><?= $row['customer_id'] ?></td>
                <td><strong><?= htmlspecialchars($row['customer_name']) ?></strong></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td>
                    <button class="btn-action btn-edit" onclick='openEdit(<?= json_encode($row) ?>)' data-bs-toggle="modal" data-bs-target="#custModal"><i class="fa-solid fa-pen"></i></button>
                    <a href="?delete=<?= $row['customer_id'] ?>" class="btn-action btn-delete" onclick="return confirm('Delete this customer?')"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="custModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius:14px;">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Add Customer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="customer_id" id="customer_id">
          <div class="mb-3"><label>Customer Name</label><input type="text" name="customer_name" id="customer_name" class="form-control" required></div>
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
    document.getElementById('modalTitle').innerText = 'Add Customer';
    ['customer_id','customer_name','phone','email','address'].forEach(id => document.getElementById(id).value = '');
}
function openEdit(c) {
    document.getElementById('modalTitle').innerText = 'Edit Customer';
    document.getElementById('customer_id').value = c.customer_id;
    document.getElementById('customer_name').value = c.customer_name;
    document.getElementById('phone').value = c.phone ?? '';
    document.getElementById('email').value = c.email ?? '';
    document.getElementById('address').value = c.address ?? '';
}
</script>

<?php include 'includes/footer.php'; ?>
