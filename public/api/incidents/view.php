<?php
// public/api/incidents/view.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require_once __DIR__ . '/../../../src/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Valid incident ID is required.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM emergency_incidents WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $incident = $stmt->fetch();

    if (!$incident) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Incident not found.']);
        exit;
    }

    echo json_encode(['status' => 'success', 'data' => $incident]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}