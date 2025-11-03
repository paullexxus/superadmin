<?php
require_once('../../include/db_connect.php');

session_start();

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($data['id']) || !is_numeric($data['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$branch_id = (int)$data['id'];

try {
    // Start transaction
    if (!method_exists($conn, 'begin_transaction')) {
        // Fallback for older mysqli versions
        $conn->query('START TRANSACTION');
    } else {
        $conn->begin_transaction();
    }

    // First, check if the branch has any active properties or staff
    $check_sql = "SELECT 
                    (SELECT COUNT(*) FROM properties WHERE branch_id = ?) as property_count,
                    (SELECT COUNT(*) FROM branch_assignments WHERE branch_id = ? AND status = 'Active') as staff_count";
    
    $check_stmt = $conn->prepare($check_sql);
    if (!$check_stmt) {
        throw new Exception('Failed to prepare check statement: ' . $conn->error);
    }
    $check_stmt->bind_param('ii', $branch_id, $branch_id);
    $check_stmt->execute();

    // Use bind_result/fetch for compatibility when get_result is not available
    $check_stmt->bind_result($property_count, $staff_count);
    $check_stmt->fetch();
    $check_stmt->close();

    $property_count = (int)($property_count ?? 0);
    $staff_count = (int)($staff_count ?? 0);

    if ($property_count > 0 || $staff_count > 0) {
        throw new Exception('Cannot delete branch with active properties or staff. Please reassign or remove them first.');
    }

    // Delete the branch
    $delete_sql = "DELETE FROM branches WHERE id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    if (!$delete_stmt) {
        throw new Exception('Failed to prepare delete statement: ' . $conn->error);
    }
    $delete_stmt->bind_param('i', $branch_id);
    
    if ($delete_stmt->execute()) {
        // Commit transaction
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Branch and all related records deleted successfully']);
    } else {
        throw new Exception("Error deleting branch: " . $delete_stmt->error);
    }
} catch (Exception $e) {
    // Rollback transaction on error
    if (method_exists($conn, 'rollback')) {
        $conn->rollback();
    } else {
        $conn->query('ROLLBACK');
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}