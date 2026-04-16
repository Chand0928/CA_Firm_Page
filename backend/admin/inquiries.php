<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/db.php';
$base_url = '../';

// Search and Filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

$query = "SELECT * FROM inquiries WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (full_name LIKE :search OR email LIKE :search OR mobile LIKE :search)";
    $params[':search'] = "%$search%";
}

if (!empty($status_filter)) {
    $query .= " AND status = :status";
    $params[':status'] = $status_filter;
}

$query .= " ORDER BY created_at DESC";

try {
    $stmt = $pdo->prepare($query);
    foreach($params as $key => &$val) {
        $stmt->bindParam($key, $val);
    }
    $stmt->execute();
    $inquiries = $stmt->fetchAll();
} catch(PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

require_once '../includes/header.php';
?>

<main class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Manage Inquiries</h2>
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <?php
    if (isset($_SESSION['msg'])) {
        echo '<div class="alert alert-success">' . $_SESSION['msg'] . '</div>';
        unset($_SESSION['msg']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
    ?>

    <div class="filter-section">
        <form action="inquiries.php" method="GET">
            <input type="text" name="search" placeholder="Search by name, email, mobile..." value="<?php echo htmlspecialchars($search); ?>" class="form-control" style="width: 300px;">
            <select name="status" class="form-control">
                <option value="">All Status</option>
                <option value="New" <?php echo $status_filter == 'New' ? 'selected' : ''; ?>>New</option>
                <option value="Contacted" <?php echo $status_filter == 'Contacted' ? 'selected' : ''; ?>>Contacted</option>
                <option value="Closed" <?php echo $status_filter == 'Closed' ? 'selected' : ''; ?>>Closed</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="inquiries.php" class="btn" style="background:#bdc3c7;">Reset</a>
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email / Mobile</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($inquiries) > 0): ?>
                    <?php foreach($inquiries as $inq): ?>
                        <tr>
                            <td><?php echo $inq['id']; ?></td>
                            <td><?php echo date('d M Y, H:i', strtotime($inq['created_at'])); ?></td>
                            <td><?php echo htmlspecialchars($inq['full_name']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($inq['email']); ?><br>
                                <small><?php echo htmlspecialchars($inq['mobile']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($inq['service']); ?></td>
                            <td>
                                <?php
                                $badge_class = 'badge-new';
                                if($inq['status'] == 'Contacted') $badge_class = 'badge-contacted';
                                if($inq['status'] == 'Closed') $badge_class = 'badge-closed';
                                ?>
                                <span class="badge <?php echo $badge_class; ?>"><?php echo $inq['status']; ?></span>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo $inq['id']; ?>" class="btn" style="background: #3498db; padding: 5px 10px; font-size: 0.9em;">Edit</a>
                                <a href="delete.php?id=<?php echo $inq['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.9em;" onclick="return confirm('Are you sure you want to delete this inquiry?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No inquiries found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require_once '../includes/footer.php'; ?>
