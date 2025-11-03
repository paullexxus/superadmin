<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../include/db_connect.php';

// Handle search and pagination parameters from DataTables
$draw = isset($_GET['draw']) ? (int)$_GET['draw'] : 1;
$start = isset($_GET['start']) ? (int)$_GET['start'] : 0;
$length = isset($_GET['length']) ? (int)$_GET['length'] : 10;
$search = isset($_GET['search']['value']) ? $_GET['search']['value'] : '';

// Base query
$sql = "SELECT SQL_CALC_FOUND_ROWS id, name, host, type, status FROM properties";
$params = [];
$types = "";

// Add search condition if search term exists
if ($search) {
    $sql .= " WHERE name LIKE ? OR host LIKE ? OR type LIKE ? OR status LIKE ?";
    $searchTerm = "%$search%";
    $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
    $types = "ssss";
}

// Add sorting
$sql .= " ORDER BY id DESC";

// Add pagination
$sql .= " LIMIT ?, ?";
$params[] = $start;
$params[] = $length;
$types .= "ii";

// Prepare and execute the main query
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}

$data = [];
if ($stmt->execute()) {
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        // Format the row data
        $data[] = [
            $row['id'],
            htmlspecialchars($row['name']),
            htmlspecialchars($row['host']),
            htmlspecialchars($row['type']),
            '<span class="status ' . $row['status'] . '">' . htmlspecialchars($row['status']) . '</span>',
            '<div class="action-buttons">
                <button class="btn btn-outline btn-sm" onclick="viewListing(' . $row['id'] . ', this)"><i class="fas fa-eye"></i> View</button>
                <button class="btn btn-success btn-sm" onclick="editListing(' . $row['id'] . ', this)"><i class="fas fa-edit"></i> Edit</button>
                <button class="btn btn-outline btn-sm" onclick="viewHistory(' . $row['id'] . ')"><i class="fas fa-clock"></i> History</button>
                <button class="btn btn-danger btn-sm" onclick="deleteListing(' . $row['id'] . ', this)"><i class="fas fa-trash"></i> Delete</button>
            </div>'
        ];
    }
    
    // Get total count
    $result = $conn->query("SELECT FOUND_ROWS() as total");
    $total = $result->fetch_assoc()['total'];
    
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => $total,
        'recordsFiltered' => $total,
        'data' => $data
    ]);
} else {
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => 'Failed to fetch listings'
    ]);
}

$stmt->close();