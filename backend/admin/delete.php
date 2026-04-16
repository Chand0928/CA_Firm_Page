<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: inquiries.php");
    exit();
}

$id = $_GET['id'];

try {
    $stmt = $pdo->prepare("DELETE FROM inquiries WHERE id = :id");
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Inquiry deleted successfully.";
    } else {
        $_SESSION['error'] = "Failed to delete inquiry.";
    }
} catch(PDOException $e) {
    $_SESSION['error'] = "Database Error: " . $e->getMessage();
}

header("Location: inquiries.php");
exit();
?>
