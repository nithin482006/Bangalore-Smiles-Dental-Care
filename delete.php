<?php
// ============================================================
//  Bangalore Smiles – Delete Appointment
//  POST /backend/delete.php
// ============================================================
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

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

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid ID.']);
    exit;
}

try {
    $db   = getDB();
    $stmt = $db->prepare("DELETE FROM appointments WHERE id=:id");
    $stmt->execute([':id' => $id]);
    echo json_encode(['success' => true, 'message' => 'Appointment deleted.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error.']);
}
