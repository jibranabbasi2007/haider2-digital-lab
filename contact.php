<?php
// ==============================================
// HAIDER-2 DIGITAL LAB — CONTACT FORM HANDLER
// ==============================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// ── Sanitize & Validate ──
function clean(string $val): string {
    return htmlspecialchars(strip_tags(trim($val)), ENT_QUOTES, 'UTF-8');
}

$name    = clean($_POST['name']    ?? '');
$phone   = clean($_POST['phone']   ?? '');
$email   = clean($_POST['email']   ?? '');
$service = clean($_POST['service'] ?? '');
$message = clean($_POST['message'] ?? '');

if (empty($name) || strlen($name) < 2) {
    echo json_encode(['success' => false, 'message' => 'Please enter your full name.']);
    exit;
}
if (empty($phone) || strlen($phone) < 7) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid phone number.']);
    exit;
}
if (empty($message) || strlen($message) < 10) {
    echo json_encode(['success' => false, 'message' => 'Please enter a message (at least 10 characters).']);
    exit;
}
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

try {
    $pdo = getDB();

    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (name, phone, email, service, message, submitted_at, status)
        VALUES (:name, :phone, :email, :service, :message, NOW(), 'new')
    ");
    $stmt->execute([
        ':name'    => $name,
        ':phone'   => $phone,
        ':email'   => $email,
        ':service' => $service,
        ':message' => $message,
    ]);

    // Optional: send email notification
    // mail('info@haider2lab.pk', 'New Contact from '.$name, $message, 'From: '.$email);

    echo json_encode([
        'success' => true,
        'message' => 'Your message has been received! We will contact you within 24 hours.'
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save your message. Please call us directly.']);
}
?>
