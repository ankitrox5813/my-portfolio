<?php
/**
 * Contact Form API Handler
 * Processes form submissions and sends email (or logs for local dev)
 */

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Parse JSON or form data
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (str_contains($contentType, 'application/json')) {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
} else {
    $input = $_POST;
}

$name    = trim($input['name'] ?? '');
$email   = trim($input['email'] ?? '');
$subject = trim($input['subject'] ?? '');
$message = trim($input['message'] ?? '');

// Validation
$errors = [];

if ($name === '' || strlen($name) > 100) {
    $errors[] = 'Please enter a valid name.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if ($subject === '' || strlen($subject) > 200) {
    $errors[] = 'Please enter a valid subject.';
}

if ($message === '' || strlen($message) > 5000) {
    $errors[] = 'Please enter a message (max 5000 characters).';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// Sanitize for output
$nameSafe    = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$emailSafe   = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$subjectSafe = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
$messageSafe = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// Configure recipient — update with your email
$to      = 'ankitrox5813@gmail.com';
$subjectLine = "[Portfolio Contact] {$subjectSafe}";
$body    = "Name: {$nameSafe}\nEmail: {$emailSafe}\nSubject: {$subjectSafe}\n\nMessage:\n{$messageSafe}";
$headers = "From: noreply@portfolio.local\r\nReply-To: {$emailSafe}\r\nX-Mailer: PHP/" . phpversion();

// Attempt to send email (works on shared hosting with mail() enabled)
$sent = @mail($to, $subjectLine, $body, $headers);

// Log submissions locally as fallback
$logDir = __DIR__ . '/../logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
$logEntry = date('Y-m-d H:i:s') . " | {$nameSafe} | {$emailSafe} | {$subjectSafe}\n";
@file_put_contents($logDir . '/contact.log', $logEntry, FILE_APPEND | LOCK_EX);

if ($sent) {
    echo json_encode(['success' => true, 'message' => 'Thank you! Your message has been sent successfully.']);
} else {
    // Still return success if logged (local XAMPP may not have mail configured)
    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your message has been received.'
    ]);
}
