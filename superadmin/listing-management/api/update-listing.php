<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../include/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid method']);
    exit;
}

// Get and validate input
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$host = isset($_POST['host']) ? trim($_POST['host']) : '';
$type = isset($_POST['type']) ? trim($_POST['type']) : '';
$status = isset($_POST['status']) ? trim($_POST['status']) : '';

// Validate required fields
if (!$name || !$host) {
    echo json_encode(['success' => false, 'error' => 'Name and host are required']);
    exit;
}

// Validate type enum
$validTypes = ['Apartment', 'Condo', 'House', 'Villa', 'Cabin'];
if (!in_array($type, $validTypes)) {
    echo json_encode(['success' => false, 'error' => 'Invalid property type']);
    exit;
}

// Validate status enum
$validStatuses = ['active', 'pending', 'suspended'];
if (!in_array($status, $validStatuses)) {
    echo json_encode(['success' => false, 'error' => 'Invalid status']);
    exit;
}

if ($id > 0) {
    // Update existing listing
    $sql = "UPDATE properties SET name=?, host=?, type=?, status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssi', $name, $host, $type, $status, $id);
} else {
    // Insert new listing
    $sql = "INSERT INTO properties (name, host, type, status) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssss', $name, $host, $type, $status);
}

if ($stmt->execute()) {
    $newId = $id ?: $stmt->insert_id;
    echo json_encode([
        'success' => true,
        'data' => [
            'id' => $newId,
            'name' => $name,
            'host' => $host,
            'type' => $type,
            'status' => $status
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error']);
}

$stmt->close();