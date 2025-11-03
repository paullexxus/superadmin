<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../include/db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid id']);
    exit;
}

$sql = "SELECT id, name, host, type, status, created_at FROM properties WHERE id = ? LIMIT 1";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Not found']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'DB error']);
}
