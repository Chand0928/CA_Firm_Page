<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/db.php';
$base_url = '../'; // For header links

// Fetch counts
try {
    $stmtTotal = $pdo->query("SELECT COUNT(*) as count FROM inquiries");
    $total = $stmtTotal->fetch()['count'];

    $stmtNew = $pdo->query("SELECT COUNT(*) as count FROM inquiries WHERE status = 'New'");
    $new = $stmtNew->fetch()['count'];

    $stmtContacted = $pdo->query("SELECT COUNT(*) as count FROM inquiries WHERE status = 'Contacted'");
    $contacted = $stmtContacted->fetch()['count'];

    $stmtClosed = $pdo->query("SELECT COUNT(*) as count FROM inquiries WHERE status = 'Closed'");
    $closed = $stmtClosed->fetch()['count'];
} catch(PDOException $e) {
    die("Database Error");
}

require_once '../includes/header.php';
?>

<main class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Admin Dashboard</h2>
        <a href="inquiries.php" class="btn btn-primary">Manage Inquiries</a>
    </div>

    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Inquiries</h3>
            <p><?php echo $total; ?></p>
        </div>
        <div class="card">
            <h3>New</h3>
            <p style="color: #3498db;"><?php echo $new; ?></p>
        </div>
        <div class="card">
            <h3>Contacted</h3>
            <p style="color: #f39c12;"><?php echo $contacted; ?></p>
        </div>
        <div class="card">
            <h3>Closed</h3>
            <p style="color: #95a5a6;"><?php echo $closed; ?></p>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 40px;">
        <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['admin_name']); ?></strong>!</p>
    </div>
</main>

<?php require_once '../includes/footer.php'; ?>
