<?php
require_once 'includes/config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = md5(trim($_POST['password']));

    $stmt = $conn->prepare("SELECT user_id, full_name, username, role FROM users WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pharmacy Management System | Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-left">
            <i class="fa-solid fa-capsules"></i>
            <h1>MediCare Pharmacy</h1>
            <p>Manage medicines, suppliers, billing and sales all in one place — fast, simple and reliable.</p>
            <ul class="list-unstyled mt-4">
                <li class="mb-2"><i class="fa-solid fa-circle-check me-2"></i> Real-time stock tracking</li>
                <li class="mb-2"><i class="fa-solid fa-circle-check me-2"></i> Expiry & low-stock alerts</li>
                <li class="mb-2"><i class="fa-solid fa-circle-check me-2"></i> Instant billing & reports</li>
            </ul>
        </div>
        <div class="login-right">
            <h3>Welcome back</h3>
            <p class="subtitle">Sign in to your pharmacy dashboard</p>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Enter username" required autofocus>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100 mt-2">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>Login
                </button>
            </form>
            <p class="text-muted mt-4 mb-0" style="font-size:0.85rem;">
                Demo login — Username: <b>admin</b> &nbsp; Password: <b>123</b>
            </p>
        </div>
    </div>
</div>

</body>
</html>
