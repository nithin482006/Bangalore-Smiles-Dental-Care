<?php
// ============================================================
//  Bangalore Smiles – Available Slots Endpoint
//  GET /backend/available_slots.php?date=YYYY-MM-DD
// ============================================================
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache');

$date = trim(filter_input(INPUT_GET, 'date', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');

if (empty($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid date format.']);
    exit;
}

$allSlots    = unserialize(BOOKING_SLOTS);
$isToday     = $date === date('Y-m-d');
$currentTime = date('H:i');

try {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT time, COUNT(*) as booked
        FROM appointments
        WHERE date = :date AND status NOT IN ('cancelled')
        GROUP BY time
    ");
    $stmt->execute([':date' => $date]);
    $bookedMap = [];
    foreach ($stmt->fetchAll() as $row) {
        $bookedMap[$row['time']] = (int)$row['booked'];
    }

    $result = [];
    foreach ($allSlots as $val => $label) {
        $booked = $bookedMap[$val] ?? 0;
        $full   = $booked >= MAX_PER_SLOT;
        $past   = $isToday && $val <= $currentTime;
        $result[] = [
            'value'     => $val,
            'label'     => $label,
            'available' => !$full && !$past,
            'reason'    => $full ? 'fully_booked' : ($past ? 'past' : null),
        ];
    }
    echo json_encode(['success' => true, 'date' => $date, 'slots' => $result]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error.']);
}
