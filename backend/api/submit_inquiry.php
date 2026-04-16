<?php
// backend/api/submit_inquiry.php
header("Access-Control-Allow-Origin: *"); // Allow all origins for local development
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get JSON input
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!$data) {
        $data = $_POST; // Fallback to standard form post
    }

    // Sanitize and validate
    $full_name = trim($data['full_name'] ?? '');
    $email = trim($data['email'] ?? '');
    $mobile = trim($data['mobile'] ?? '');
    $city = trim($data['city'] ?? '');
    $service = trim($data['service'] ?? '');
    $message = trim($data['message'] ?? '');

    $errors = [];

    if (empty($full_name)) $errors[] = "Full Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid Email is required.";
    if (empty($mobile) || !preg_match('/^[0-9]{10,15}$/', $mobile)) $errors[] = "Valid Mobile number is required.";
    if (empty($city)) $errors[] = "City is required.";
    if (empty($service)) $errors[] = "Service selection is required.";
    if (empty($message)) $errors[] = "Message is required.";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO inquiries (full_name, email, mobile, city, service, message, status) VALUES (:full_name, :email, :mobile, :city, :service, :message, 'New')");
            $stmt->bindParam(':full_name', $full_name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':mobile', $mobile);
            $stmt->bindParam(':city', $city);
            $stmt->bindParam(':service', $service);
            $stmt->bindParam(':message', $message);
            
            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(["success" => true, "message" => "Your inquiry has been submitted successfully! We will contact you soon."]);
            } else {
                http_response_code(500);
                echo json_encode(["success" => false, "message" => "Failed to save inquiry."]);
            }
        } catch(PDOException $e) {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Database error.", "error" => $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Validation errors.", "errors" => $errors]);
    }
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed. Use POST."]);
}
?>
