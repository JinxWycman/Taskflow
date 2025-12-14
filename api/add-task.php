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

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (empty($data['title'])) {
    echo json_encode(['success' => false, 'error' => 'Title is required']);
    exit();
}

// Sanitize and validate
$title = trim($data['title']);
$description = trim($data['description'] ?? '');
$priority = in_array($data['priority'] ?? 'medium', ['low', 'medium', 'high']) 
    ? $data['priority'] 
    : 'medium';
$status = in_array($data['status'] ?? 'todo', ['todo', 'inprogress', 'done']) 
    ? $data['status'] 
    : 'todo';
$due_date = !empty($data['due_date']) ? $data['due_date'] : null;

// Insert task
$stmt = $conn->prepare("
    INSERT INTO tasks (user_id, title, description, priority, status, due_date) 
    VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("isssss", 
    $_SESSION['user_id'], 
    $title, 
    $description, 
    $priority, 
    $status, 
    $due_date
);

if ($stmt->execute()) {
    $task_id = $stmt->insert_id;
    
    // Get the created task
    $result = $conn->query("SELECT * FROM tasks WHERE id = $task_id");
    $task = $result->fetch_assoc();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Task added successfully',
        'task' => $task
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to add task']);
}
?>