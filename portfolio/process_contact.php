<?php
session_start();
require_once 'config/database.php';

// Set headers for AJAX requests
header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Validate required fields
$required_fields = ['name', 'email', 'subject', 'message'];
$errors = [];

foreach ($required_fields as $field) {
    if (empty($_POST[$field])) {
        $errors[] = ucfirst($field) . ' is required';
    }
}

// Validate email
if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address';
}

// If there are validation errors, return them
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Validation failed', 'errors' => $errors]);
    exit;
}

try {
    // Sanitize input data
    $name = htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8');
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject']), ENT_QUOTES, 'UTF-8');
    $project_type = isset($_POST['project-type']) ? htmlspecialchars(trim($_POST['project-type']), ENT_QUOTES, 'UTF-8') : '';
    $budget = isset($_POST['budget']) ? htmlspecialchars(trim($_POST['budget']), ENT_QUOTES, 'UTF-8') : '';
    $timeline = isset($_POST['timeline']) ? htmlspecialchars(trim($_POST['timeline']), ENT_QUOTES, 'UTF-8') : '';
    $message = htmlspecialchars(trim($_POST['message']), ENT_QUOTES, 'UTF-8');
    $newsletter = isset($_POST['newsletter']) && $_POST['newsletter'] === 'yes' ? 1 : 0;
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';

    // Insert message into database
    $sql = "INSERT INTO messages (name, email, subject, project_type, budget, timeline, message, newsletter, ip_address) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $email, $subject, $project_type, $budget, $timeline, $message, $newsletter, $ip_address]);

    // Send email notification (optional - requires mail server configuration)
    $to = 'asifulislam7777@gmail.com';
    $email_subject = "New Portfolio Contact: " . $subject;
    $email_body = "You have received a new message from your portfolio website:\n\n";
    $email_body .= "Name: " . $name . "\n";
    $email_body .= "Email: " . $email . "\n";
    $email_body .= "Subject: " . $subject . "\n";
    $email_body .= "Project Type: " . $project_type . "\n";
    $email_body .= "Budget: " . $budget . "\n";
    $email_body .= "Timeline: " . $timeline . "\n";
    $email_body .= "Message: " . $message . "\n";
    $email_body .= "Newsletter: " . ($newsletter ? 'Yes' : 'No') . "\n";
    $email_body .= "IP Address: " . $ip_address . "\n";
    $email_body .= "Date: " . date('Y-m-d H:i:s') . "\n";

    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Uncomment the line below if you have mail server configured
    // mail($to, $email_subject, $email_body, $headers);

    // Return success response
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you for your message! I will get back to you within 24 hours.',
        'message_id' => $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Sorry, there was an error sending your message. Please try again later.']);
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Sorry, there was an error sending your message. Please try again later.']);
}
?>
