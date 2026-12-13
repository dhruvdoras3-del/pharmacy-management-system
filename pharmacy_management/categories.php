<?php
require_once 'includes/config.php';
require_login();
$page_title = "Categories";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['category_name']);
    $desc = trim($_POST['description']);
    if (!empty($_POST['category_id'])) {
        $stmt = $conn->prepare("UPDATE categories SET category_name=?, description=? WHERE category_id=?");
        $stmt->bind_param("ssi", $name, $desc, $_POST['category_id']);
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (category_name, description) VALUES (?,?)");
        $stmt->bind_param("ss", $name, $desc);
    }
    $stmt->execute();
    header("Location: categories.php");
    exit();
}

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM categories WHERE category_id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: categories.php");
    exit();
}

$categories = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM medicines m WHERE m.category_id=c.category_id) med_count FROM categories c ORDER BY category_name");
include 'includes/header.php';
?>

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><i class="fa-solid fa-tags me-2" style="color:#0f9b8e;"></i>Medicine Categories</h5>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#catModal" onclick="openAdd()"><i class="fa-solid fa-plus me-1"></i>Add Category</button>
    </div>
    <table class="table table-custom">
        <thead><tr><th>#</th><th>Category</th><th>Description</th><th>Medicines</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = $categories->fetch_assoc()): ?>
            <tr>
                <td><?= $row['category_id'] ?></td>
                <td><strong><?= htmlspecialchars($row['category_name']) ?></strong></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td><?= $row['med_count'] ?></td>
                <td>
                    <button class="btn-action btn-edit" onclick='openEdit(<?= json_encode($row) ?>)' data-bs-toggle="modal" data-bs-target="#catModal"><i class="fa-solid fa-pen"></i></button>
                    <a href="?delete=<?= $row['category_id'] ?>" class="btn-action btn-delete" onclick="return confirm('Delete this category?')"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="catModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius:14px;">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Add Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="category_id" id="category_id">
          <div class="mb-3">
            <label>Category Name</label>
            <input type="text" name="category_name" id="category_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Description</label>
            <textarea name="description" id="description" class="form-control" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary-custom">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function openAdd() {
    document.getElementById('modalTitle').innerText = 'Add Category';
    document.getElementById('category_id').value = '';
    document.getElementById('category_name').value = '';
    document.getElementById('description').value = '';
}
function openEdit(cat) {
    document.getElementById('modalTitle').innerText = 'Edit Category';
    document.getElementById('category_id').value = cat.category_id;
    document.getElementById('category_name').value = cat.category_name;
    document.getElementById('description').value = cat.description ?? '';
}
</script>

<?php include 'includes/footer.php'; ?>
