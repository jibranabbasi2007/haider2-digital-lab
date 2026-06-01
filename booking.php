<?php
// ==============================================
// HAIDER-2 DIGITAL LAB — BOOKING FORM HANDLER
// ==============================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

function clean(string $val): string {
    return htmlspecialchars(strip_tags(trim($val)), ENT_QUOTES, 'UTF-8');
}

// ── Collect & Validate Fields ──
$client_name      = clean($_POST['client_name']      ?? '');
$client_phone     = clean($_POST['client_phone']     ?? '');
$client_email     = clean($_POST['client_email']     ?? '');
$event_type       = clean($_POST['event_type']       ?? '');
$event_date       = clean($_POST['event_date']       ?? '');
$event_location   = clean($_POST['event_location']   ?? '');
$package          = clean($_POST['package']          ?? '');
$guest_count      = intval($_POST['guest_count']     ?? 0);
$special_requests = clean($_POST['special_requests'] ?? '');
$referral_source  = clean($_POST['referral_source']  ?? '');

// Services is a multi-value checkbox
$services_raw = $_POST['services'] ?? [];
$services = [];
$allowed_services = ['photography', 'videography', 'drone', 'album'];
foreach ($services_raw as $s) {
    if (in_array($s, $allowed_services)) {
        $services[] = $s;
    }
}
$services_str = implode(',', $services);

// Validation
if (empty($client_name) || strlen($client_name) < 2) {
    echo json_encode(['success' => false, 'message' => 'Please enter your full name.']);
    exit;
}
if (empty($client_phone) || strlen($client_phone) < 7) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid phone number.']);
    exit;
}
if (empty($event_type)) {
    echo json_encode(['success' => false, 'message' => 'Please select an event type.']);
    exit;
}
if (empty($event_date)) {
    echo json_encode(['success' => false, 'message' => 'Please select your event date.']);
    exit;
}
// Ensure date is in the future
$eventTimestamp = strtotime($event_date);
if ($eventTimestamp === false || $eventTimestamp < strtotime('today')) {
    echo json_encode(['success' => false, 'message' => 'Event date must be today or in the future.']);
    exit;
}
if (empty($event_location)) {
    echo json_encode(['success' => false, 'message' => 'Please enter the event location.']);
    exit;
}
if (empty($services)) {
    echo json_encode(['success' => false, 'message' => 'Please select at least one service.']);
    exit;
}
if (!empty($client_email) && !filter_var($client_email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

try {
    $pdo = getDB();

    // Generate a unique booking reference
    $booking_ref = 'H2DL-' . strtoupper(substr(md5(uniqid()), 0, 6));

    $stmt = $pdo->prepare("
        INSERT INTO bookings (
            booking_ref, client_name, client_phone, client_email,
            event_type, event_date, event_location, services,
            package, guest_count, special_requests, referral_source,
            submitted_at, status
        ) VALUES (
            :booking_ref, :client_name, :client_phone, :client_email,
            :event_type, :event_date, :event_location, :services,
            :package, :guest_count, :special_requests, :referral_source,
            NOW(), 'pending'
        )
    ");

    $stmt->execute([
        ':booking_ref'      => $booking_ref,
        ':client_name'      => $client_name,
        ':client_phone'     => $client_phone,
        ':client_email'     => $client_email,
        ':event_type'       => $event_type,
        ':event_date'       => $event_date,
        ':event_location'   => $event_location,
        ':services'         => $services_str,
        ':package'          => $package,
        ':guest_count'      => $guest_count > 0 ? $guest_count : null,
        ':special_requests' => $special_requests,
        ':referral_source'  => $referral_source,
    ]);

    // Optional: email notification to studio
    /*
    $to      = 'info@haider2lab.pk';
    $subject = "New Booking Request: $booking_ref — $client_name ($event_date)";
    $body    = "Name: $client_name\nPhone: $client_phone\nDate: $event_date\nEvent: $event_type\nLocation: $event_location\nServices: $services_str\nPackage: $package";
    mail($to, $subject, $body);
    */

    echo json_encode([
        'success'     => true,
        'booking_ref' => $booking_ref,
        'message'     => "Booking request received! Your reference is $booking_ref. We will call you within 24 hours to confirm."
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save booking. Please WhatsApp us directly.']);
}
?>
