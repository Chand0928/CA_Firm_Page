<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_url = '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CA Firm Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="container nav">
            <nav>
                <a href="dashboard.php" class="logo">TaxSafar Admin Panel</a>
                <ul>
                    <?php if(isset($_SESSION['admin_id'])): ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="inquiries.php">Inquiries</a></li>
                        <li><a href="logout.php" class="btn btn-danger" style="padding: 5px 10px; margin-left: 10px;">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Admin Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
