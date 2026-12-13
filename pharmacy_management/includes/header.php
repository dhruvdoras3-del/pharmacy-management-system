<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= isset($page_title) ? htmlspecialchars($page_title) . ' | ' : '' ?>MediCare Pharmacy</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <h4><?= isset($page_title) ? htmlspecialchars($page_title) : 'Dashboard' ?></h4>
        <div class="user-chip">
            <i class="fa-solid fa-user-circle" style="font-size:1.4rem;color:#0f9b8e;"></i>
            <div>
                <div style="font-weight:600;font-size:0.9rem;"><?= htmlspecialchars($_SESSION['full_name'] ?? '') ?></div>
                <div style="font-size:0.75rem;color:#78909c;"><?= htmlspecialchars($_SESSION['role'] ?? '') ?></div>
            </div>
        </div>
    </div>
