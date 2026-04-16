<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/db.php';
$base_url = '../';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: inquiries.php");
    exit();
}

$id = $_GET['id'];

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = $_POST['status'];
    $notes = ""; // We can add admin notes later if needed

    try {
        $stmt = $pdo->prepare("UPDATE inquiries SET status = :status WHERE id = :id");
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        if ($stmt->execute()) {
            $_SESSION['msg'] = "Inquiry status updated successfully.";
            header("Location: inquiries.php");
            exit();
        } else {
            $error = "Failed to update inquiry.";
        }
    } catch(PDOException $e) {
        $error = "Database Error: " . $e->getMessage();
    }
}

// Fetch inquiry
try {
    $stmt = $pdo->prepare("SELECT * FROM inquiries WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $inquiry = $stmt->fetch();
    
    if (!$inquiry) {
        $_SESSION['error'] = "Inquiry not found.";
        header("Location: inquiries.php");
        exit();
    }
} catch(PDOException $e) {
    die("Database Error");
}

require_once '../includes/header.php';
?>

<main class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Edit Inquiry #<?php echo $inquiry['id']; ?></h2>
        <a href="inquiries.php" class="btn btn-secondary">Back to List</a>
    </div>

    <?php if(isset($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

    <div class="form-container" style="max-width: 800px;">
        <div style="margin-bottom: 20px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($inquiry['full_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($inquiry['email']); ?></p>
            <p><strong>Mobile:</strong> <?php echo htmlspecialchars($inquiry['mobile']); ?></p>
            <p><strong>City:</strong> <?php echo htmlspecialchars($inquiry['city']); ?></p>
            <p><strong>Service:</strong> <?php echo htmlspecialchars($inquiry['service']); ?></p>
            <p><strong>Date:</strong> <?php echo date('d M Y, H:i', strtotime($inquiry['created_at'])); ?></p>
            <hr style="margin: 15px 0;">
            <p><strong>Message:</strong></p>
            <p style="white-space: pre-wrap;"><?php echo htmlspecialchars($inquiry['message']); ?></p>
        </div>

        <form action="edit.php?id=<?php echo $inquiry['id']; ?>" method="POST">
            <div class="form-group">
                <label for="status">Update Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="New" <?php echo $inquiry['status'] == 'New' ? 'selected' : ''; ?>>New</option>
                    <option value="Contacted" <?php echo $inquiry['status'] == 'Contacted' ? 'selected' : ''; ?>>Contacted</option>
                    <option value="Closed" <?php echo $inquiry['status'] == 'Closed' ? 'selected' : ''; ?>>Closed</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
</main>

<?php require_once '../includes/footer.php'; ?>
