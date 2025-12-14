<?php
require_once 'config.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function getUserTasks($user_id, $priority_filter = 'all') {
    global $conn;
    
    $sql = "SELECT * FROM tasks WHERE user_id = ?";
    $params = [$user_id];
    
    if ($priority_filter !== 'all') {
        $sql .= " AND priority = ?";
        $params[] = $priority_filter;
    }
    
    $sql .= " ORDER BY FIELD(priority, 'high', 'medium', 'low'), created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    $stmt->execute();
    return $stmt->get_result();
}

function calculateProgress($user_id) {
    global $conn;
    
    $sql = "SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) as completed
        FROM tasks WHERE user_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    if ($result['total'] > 0) {
        return round(($result['completed'] / $result['total']) * 100);
    }
    return 0;
}
?>