<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['id'])) {
    echo json_encode(['success' => false, 'error' => 'Task ID is required']);
    exit();
}

// Check ownership
$task_id = intval($data['id']);
$user_id = $_SESSION['user_id'];

$check_stmt = $conn->prepare("SELECT id FROM tasks WHERE id = ? AND user_id = ?");
$check_stmt->bind_param("ii", $task_id, $user_id);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Task not found or access denied']);
    exit();
}

// Build update query dynamically based on provided fields
$update_fields = [];
$update_values = [];
$types = '';

if (isset($data['title'])) {
    $update_fields[] = "title = ?";
    $update_values[] = trim($data['title']);
    $types .= 's';
}

if (isset($data['description'])) {
    $update_fields[] = "description = ?";
    $update_values[] = trim($data['description']);
    $types .= 's';
}

if (isset($data['priority']) && in_array($data['priority'], ['low', 'medium', 'high'])) {
    $update_fields[] = "priority = ?";
    $update_values[] = $data['priority'];
    $types .= 's';
}

if (isset($data['status']) && in_array($data['status'], ['todo', 'inprogress', 'done'])) {
    $update_fields[] = "status = ?";
    $update_values[] = $data['status'];
    $types .= 's';
}

if (isset($data['due_date'])) {
    $update_fields[] = "due_date = ?";
    $update_values[] = $data['due_date'] ?: null;
    $types .= 's';
}

if (empty($update_fields)) {
    echo json_encode(['success' => false, 'error' => 'No fields to update']);
    exit();
}

// Add task_id to values
$update_values[] = $task_id;
$types .= 'i';

// Build and execute query
$sql = "UPDATE tasks SET " . implode(', ', $update_fields) . " WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$update_values);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Task updated successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to update task']);
}
?>