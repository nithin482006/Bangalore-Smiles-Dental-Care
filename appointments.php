<?php
// ============================================================
//  Bangalore Smiles – Admin: Get All Appointments (JSON)
// ============================================================
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION[ADMIN_SESSION_KEY])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$status    = $_GET['status']     ?? '';
$dateFrom  = $_GET['date_from']  ?? '';
$dateTo    = $_GET['date_to']    ?? '';

try {
    $db  = getDB();
    $sql = "SELECT * FROM appointments WHERE 1=1";
    $params = [];

    if (!empty($status)) {
        $sql .= " AND status = :status";
        $params[':status'] = $status;
    }
    if (!empty($dateFrom)) {
        $sql .= " AND date >= :date_from";
        $params[':date_from'] = $dateFrom;
    }
    if (!empty($dateTo)) {
        $sql .= " AND date <= :date_to";
        $params[':date_to'] = $dateTo;
    }

    $sql .= " ORDER BY date ASC, time ASC";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    // Summary counts
    $counts = $db->query("
        SELECT status, COUNT(*) as cnt FROM appointments GROUP BY status
    ")->fetchAll();
    $summary = [];
    foreach ($counts as $c) $summary[$c['status']] = $c['cnt'];

    echo json_encode([
        'success'     => true,
        'appointments'=> $rows,
        'summary'     => $summary,
        'total'       => array_sum(array_column($counts, 'cnt')),
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'DB error']);
}
