<?php
// ============================================================
//  Bangalore Smiles – Update Appointment Status
//  POST /backend/update.php
// ============================================================
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

// Must be logged-in admin
if (!isset($_SESSION[ADMIN_SESSION_KEY])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$id     = filter_input(INPUT_POST, 'id',     FILTER_VALIDATE_INT);
$status = trim(filter_input(INPUT_POST, 'status', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$allowed = ['pending', 'confirmed', 'cancelled', 'completed'];

if (!$id || !in_array($status, $allowed)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid data.']);
    exit;
}

try {
    $db   = getDB();
    $stmt = $db->prepare("UPDATE appointments SET status=:status, updated_at=datetime('now','localtime') WHERE id=:id");
    $stmt->execute([':status' => $status, ':id' => $id]);

    if ($stmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'Appointment not found.']);
    } else {
        echo json_encode(['success' => true, 'message' => "Status updated to {$status}."]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error.']);
}
