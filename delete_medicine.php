<?php
require_once 'includes/config.php';
require_login();

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM medicines WHERE medicine_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: medicines.php");
exit();
?>
