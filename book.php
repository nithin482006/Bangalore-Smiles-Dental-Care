<?php
// ============================================================
//  Bangalore Smiles – Appointment Booking Endpoint
//  POST /backend/book.php
// ============================================================
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Sanitise inputs
$name    = trim(filter_input(INPUT_POST, 'name',    FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$phone   = trim(filter_input(INPUT_POST, 'phone',   FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$email   = trim(filter_input(INPUT_POST, 'email',   FILTER_SANITIZE_EMAIL)         ?? '');
$service = trim(filter_input(INPUT_POST, 'service', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$date    = trim(filter_input(INPUT_POST, 'date',    FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$time    = trim(filter_input(INPUT_POST, 'time',    FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');

// Validation
$errors = [];
if (strlen($name) < 2)         $errors[] = 'Full name is required.';
if (!preg_match('/^[\d\s\+\-\(\)]{7,15}$/', $phone))
                                $errors[] = 'Valid phone number is required.';
if (empty($date))               $errors[] = 'Preferred date is required.';
if (empty($time))               $errors[] = 'Preferred time is required.';

// Date: today or future
if (!empty($date) && strtotime($date) < strtotime(date('Y-m-d')))
    $errors[] = 'Date must be today or in the future.';

// Validate time slot is in allowed list
$allowedSlots = unserialize(BOOKING_SLOTS);
if (!empty($time) && !array_key_exists($time, $allowedSlots))
    $errors[] = 'Please select a valid appointment time.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

try {
    $db = getDB();

    // Check slot availability (max MAX_PER_SLOT per slot)
    $slotCount = $db->prepare("SELECT COUNT(*) FROM appointments WHERE date=:date AND time=:time AND status NOT IN ('cancelled')");
    $slotCount->execute([':date' => $date, ':time' => $time]);
    if ($slotCount->fetchColumn() >= MAX_PER_SLOT) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'This time slot is fully booked. Please choose another time.']);
        exit;
    }

    $stmt = $db->prepare("
        INSERT INTO appointments (name, phone, email, service, date, time, message)
        VALUES (:name, :phone, :email, :service, :date, :time, :message)
    ");
    $stmt->execute([
        ':name'    => $name,
        ':phone'   => $phone,
        ':email'   => $email,
        ':service' => $service,
        ':date'    => $date,
        ':time'    => $time,
        ':message' => $message,
    ]);

    $displayTime = $allowedSlots[$time] ?? $time;
    $displayDate = date('d M Y', strtotime($date));

    echo json_encode([
        'success' => true,
        'message' => "Thank you, {$name}! Your appointment request for {$displayDate} at {$displayTime} has been received. We'll call you within a few hours to confirm.",
        'id'      => $db->lastInsertId(),
        'whatsapp'=> "https://wa.me/" . CLINIC_WHATSAPP . "?text=" . rawurlencode("Hi! I just booked an appointment at Bangalore Smiles Dental Care for {$displayDate} at {$displayTime}. Please confirm my booking. My name is {$name}."),
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error. Please call us directly at ' . CLINIC_PHONE . '.']);
}
