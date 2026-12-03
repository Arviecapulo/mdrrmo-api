<?php
// public/api/incidents/create.php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../../src/db.php';

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$emergency_type = trim($input['emergency_type'] ?? '');
$description = trim($input['description'] ?? '');
$persons_affected = (int)($input['persons_affected'] ?? 0);
$latitude = isset($input['latitude']) && $input['latitude'] !== '' ? (float)$input['latitude'] : null;
$longitude = isset($input['longitude']) && $input['longitude'] !== '' ? (float)$input['longitude'] : null;
$accuracy = isset($input['accuracy']) && $input['accuracy'] !== '' ? (float)$input['accuracy'] : null;
$photo_url = trim($input['photo_url'] ?? '') ?: null;

if ($emergency_type === '' || $description === '') {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'emergency_type and description are required.']);
    exit;
}

// Optional file upload handling
if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/../../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $fileName = uniqid('incident_', true) . '.' . $ext;
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $fileName)) {
        $photo_url = '/uploads/' . $fileName;
    }
}

try {
    $sql = "INSERT INTO emergency_incidents 
            (emergency_type, description, persons_affected, latitude, longitude, accuracy, photo_url) 
            VALUES (:emergency_type, :description, :persons_affected, :latitude, :longitude, :accuracy, :photo_url) 
            RETURNING id, created_at";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':emergency_type' => $emergency_type,
        ':description' => $description,
        ':persons_affected' => $persons_affected,
        ':latitude' => $latitude,
        ':longitude' => $longitude,
        ':accuracy' => $accuracy,
        ':photo_url' => $photo_url,
    ]);

    $created = $stmt->fetch();

    http_response_code(201);
    echo json_encode([
        'status' => 'success',
        'message' => 'Incident reported successfully.',
        'data' => $created
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to save incident: ' . $e->getMessage()]);
}