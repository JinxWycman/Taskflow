<?php
// dashboard.php - Complete Task Management Dashboard

// Start session
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'taskflow';

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection and create database if needed
if (!$conn) {
    $conn = mysqli_connect($host, $username, $password);
    if ($conn) {
        mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $database");
        mysqli_select_db($conn, $database);
        
        // Create tables
        $sql = "
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(100) UNIQUE,
            password_hash VARCHAR(255),
            name VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        
        CREATE TABLE IF NOT EXISTS tasks (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            title VARCHAR(200),
            description TEXT,
            status VARCHAR(20) DEFAULT 'todo',
            priority VARCHAR(20) DEFAULT 'medium',
            due_date DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        ";
        
        $queries = explode(';', $sql);
        foreach ($queries as $query) {
            if (!empty(trim($query))) {
                mysqli_query($conn, $query);
            }
        }
        
        // Insert demo user if not exists
        $demo_password = password_hash('demo123', PASSWORD_DEFAULT);
        $demo_sql = "INSERT INTO users (email, password_hash, name) 
                     VALUES ('demo@example.com', '$demo_password', 'Demo User')
                     ON DUPLICATE KEY UPDATE name='Demo User'";
        mysqli_query($conn, $demo_sql);
        
        // Check if tasks table is empty
        $check_tasks = mysqli_query($conn, "SELECT COUNT(*) as count FROM tasks");
        $task_count = mysqli_fetch_assoc($check_tasks)['count'];
        
        if ($task_count == 0) {
            // Get user ID
            $user_result = mysqli_query($conn, "SELECT id FROM users WHERE email='demo@example.com'");
            $user = mysqli_fetch_assoc($user_result);
            $user_id = $user['id'];
            
            // Insert sample tasks
            $sample_tasks = "INSERT INTO tasks (user_id, title, description, status, priority) VALUES
                ($user_id, 'Design homepage', 'Create wireframes for landing page', 'todo', 'high'),
                ($user_id, 'Fix login bug', 'Issue with session timeout', 'inprogress', 'high'),
                ($user_id, 'Write documentation', 'API documentation for developers', 'todo', 'medium'),
                ($user_id, 'Update dependencies', 'Check for package updates', 'done', 'low'),
                ($user_id, 'Test mobile layout', 'Responsive design testing', 'inprogress', 'medium')";
            
            mysqli_query($conn, $sample_tasks);
        }
    }
}

// ============================================
// HANDLE AJAX REQUESTS
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // Set JSON header and prevent any other output
    header('Content-Type: application/json');
    
    $response = ['success' => false];
    
    switch ($_POST['action']) {
        case 'add_task':
            if (!empty($_POST['title'])) {
                $title = mysqli_real_escape_string($conn, $_POST['title']);
                $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
                $priority = mysqli_real_escape_string($conn, $_POST['priority'] ?? 'medium');
                $status = mysqli_real_escape_string($conn, $_POST['status'] ?? 'todo');
                $due_date = !empty($_POST['due_date']) ? mysqli_real_escape_string($conn, $_POST['due_date']) : null;
                
                $sql = "INSERT INTO tasks (user_id, title, description, priority, status, due_date) 
                        VALUES ({$_SESSION['user_id']}, '$title', '$description', '$priority', '$status', " . 
                        ($due_date ? "'$due_date'" : "NULL") . ")";
                
                if (mysqli_query($conn, $sql)) {
                    $response = ['success' => true, 'id' => mysqli_insert_id($conn)];
                } else {
                    $response = ['success' => false, 'error' => 'Database error'];
                }
            } else {
                $response = ['success' => false, 'error' => 'Title is required'];
            }
            echo json_encode($response);
            exit;
            
        case 'update_task':
            if (!empty($_POST['task_id']) && !empty($_POST['status'])) {
                $task_id = intval($_POST['task_id']);
                $status = mysqli_real_escape_string($conn, $_POST['status']);
                
                $sql = "UPDATE tasks SET status = '$status' 
                        WHERE id = $task_id AND user_id = {$_SESSION['user_id']}";
                
                if (mysqli_query($conn, $sql)) {
                    $response = ['success' => true];
                } else {
                    $response = ['success' => false, 'error' => 'Update failed'];
                }
            }
            echo json_encode($response);
            exit;
            
        case 'edit_task':
            if (!empty($_POST['task_id']) && !empty($_POST['title'])) {
                $task_id = intval($_POST['task_id']);
                $title = mysqli_real_escape_string($conn, $_POST['title']);
                $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
                $priority = mysqli_real_escape_string($conn, $_POST['priority'] ?? 'medium');
                $status = mysqli_real_escape_string($conn, $_POST['status'] ?? 'todo');
                $due_date = !empty($_POST['due_date']) ? mysqli_real_escape_string($conn, $_POST['due_date']) : null;
                
                $sql = "UPDATE tasks SET 
                        title = '$title',
                        description = '$description',
                        priority = '$priority',
                        status = '$status',
                        due_date = " . ($due_date ? "'$due_date'" : "NULL") . "
                        WHERE id = $task_id AND user_id = {$_SESSION['user_id']}";
                
                if (mysqli_query($conn, $sql)) {
                    $response = ['success' => true];
                } else {
                    $response = ['success' => false, 'error' => mysqli_error($conn)];
                }
            } else {
                $response = ['success' => false, 'error' => 'Title is required'];
            }
            echo json_encode($response);
            exit;
            
        case 'delete_task':
            if (!empty($_POST['task_id'])) {
                $task_id = intval($_POST['task_id']);
                
                $sql = "DELETE FROM tasks WHERE id = $task_id AND user_id = {$_SESSION['user_id']}";
                
                if (mysqli_query($conn, $sql)) {
                    $response = ['success' => true];
                } else {
                    $response = ['success' => false, 'error' => mysqli_error($conn)];
                }
            }
            echo json_encode($response);
            exit;
    }
}

// ============================================
// GET USER TASKS FOR DISPLAY
// ============================================
$user_id = $_SESSION['user_id'];
$tasks_result = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id = $user_id ORDER BY created_at DESC");

// Group tasks by status
$tasks_by_status = ['todo' => [], 'inprogress' => [], 'done' => []];
while ($task = mysqli_fetch_assoc($tasks_result)) {
    $tasks_by_status[$task['status']][] = $task;
}

// Calculate progress
$result = mysqli_query($conn, "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) as completed
    FROM tasks WHERE user_id = $user_id");
    
$progress_data = mysqli_fetch_assoc($result);
$progress = 0;
if ($progress_data['total'] > 0) {
    $progress = round(($progress_data['completed'] / $progress_data['total']) * 100);
}

// Get task counts
$todo_count = count($tasks_by_status['todo']);
$inprogress_count = count($tasks_by_status['inprogress']);
$done_count = count($tasks_by_status['done']);
$total_count = $todo_count + $inprogress_count + $done_count;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="dashboard.php" class="logo">
                <i class="fas fa-tasks"></i> TaskFlow
            </a>
            <div class="nav-right">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1>Task Dashboard</h1>
        
        <div class="progress-section">
            <div class="progress-header">
                <h3>Overall Progress</h3>
                <span id="progressPercent"><?php echo $progress; ?>%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill" style="width: <?php echo $progress; ?>%"></div>
            </div>
        </div>
        
        <!-- CONTROLS SECTION -->
        <div class="controls-section">
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">All Tasks</button>
                <button class="filter-btn" data-filter="high">
                    <i class="fas fa-exclamation-circle"></i> High
                </button>
                <button class="filter-btn" data-filter="medium">
                    <i class="fas fa-exclamation-triangle"></i> Medium
                </button>
                <button class="filter-btn" data-filter="low">
                    <i class="fas fa-info-circle"></i> Low
                </button>
            </div>
            
            <!-- ADD TASK BUTTON -->
            <button class="add-task-btn" id="addTaskBtn">
                <i class="fas fa-plus"></i> Add New Task
            </button>
        </div>

        <div class="kanban-board">
            <!-- To Do Column -->
            <div class="kanban-column" id="todo-column" data-status="todo">
                <div class="column-header">
                    <h3>To Do</h3>
                    <span class="task-count" id="todoCount"><?php echo $todo_count; ?></span>
                </div>
                <div class="task-list" id="todo-tasks">
                    <?php foreach($tasks_by_status['todo'] as $task): ?>
                    <div class="task-card" draggable="true" 
                         data-task-id="<?php echo $task['id']; ?>" 
                         data-priority="<?php echo $task['priority']; ?>">
                        <div class="task-header">
                            <span class="task-priority priority-<?php echo $task['priority']; ?>">
                                <?php echo ucfirst($task['priority']); ?>
                            </span>
                            <div class="task-actions">
                                <button class="edit-task" data-task-id="<?php echo $task['id']; ?>" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </div>
                        <div class="task-body">
                            <h4 class="task-title"><?php echo htmlspecialchars($task['title']); ?></h4>
                            <?php if(!empty($task['description'])): ?>
                            <p class="task-description"><?php echo htmlspecialchars($task['description']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="task-footer">
                            <?php if(!empty($task['due_date'])): ?>
                            <div class="task-due">
                                <i class="far fa-calendar-alt"></i>
                                <?php echo date('M d, Y', strtotime($task['due_date'])); ?>
                            </div>
                            <?php endif; ?>
                            <div class="task-date">
                                <i class="far fa-clock"></i>
                                <?php echo date('M d', strtotime($task['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if(empty($tasks_by_status['todo'])): ?>
                        <p class="empty-message">No tasks in To Do</p>
                    <?php endif; ?>
                </div>
                <div class="column-footer">
                    <div class="drop-zone" data-status="todo">Drop tasks here</div>
                </div>
            </div>

            <!-- In Progress Column -->
            <div class="kanban-column" id="inprogress-column" data-status="inprogress">
                <div class="column-header">
                    <h3>In Progress</h3>
                    <span class="task-count" id="inprogressCount"><?php echo $inprogress_count; ?></span>
                </div>
                <div class="task-list" id="inprogress-tasks">
                    <?php foreach($tasks_by_status['inprogress'] as $task): ?>
                    <div class="task-card" draggable="true" 
                         data-task-id="<?php echo $task['id']; ?>" 
                         data-priority="<?php echo $task['priority']; ?>">
                        <div class="task-header">
                            <span class="task-priority priority-<?php echo $task['priority']; ?>">
                                <?php echo ucfirst($task['priority']); ?>
                            </span>
                            <div class="task-actions">
                                <button class="edit-task" data-task-id="<?php echo $task['id']; ?>" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </div>
                        <div class="task-body">
                            <h4 class="task-title"><?php echo htmlspecialchars($task['title']); ?></h4>
                            <?php if(!empty($task['description'])): ?>
                            <p class="task-description"><?php echo htmlspecialchars($task['description']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="task-footer">
                            <?php if(!empty($task['due_date'])): ?>
                            <div class="task-due">
                                <i class="far fa-calendar-alt"></i>
                                <?php echo date('M d, Y', strtotime($task['due_date'])); ?>
                            </div>
                            <?php endif; ?>
                            <div class="task-date">
                                <i class="far fa-clock"></i>
                                <?php echo date('M d', strtotime($task['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if(empty($tasks_by_status['inprogress'])): ?>
                        <p class="empty-message">No tasks in Progress</p>
                    <?php endif; ?>
                </div>
                <div class="column-footer">
                    <div class="drop-zone" data-status="inprogress">Drop tasks here</div>
                </div>
            </div>

            <!-- Done Column -->
            <div class="kanban-column" id="done-column" data-status="done">
                <div class="column-header">
                    <h3>Done</h3>
                    <span class="task-count" id="doneCount"><?php echo $done_count; ?></span>
                </div>
                <div class="task-list" id="done-tasks">
                    <?php foreach($tasks_by_status['done'] as $task): ?>
                    <div class="task-card" draggable="true" 
                         data-task-id="<?php echo $task['id']; ?>" 
                         data-priority="<?php echo $task['priority']; ?>">
                        <div class="task-header">
                            <span class="task-priority priority-<?php echo $task['priority']; ?>">
                                <?php echo ucfirst($task['priority']); ?>
                            </span>
                            <div class="task-actions">
                                <button class="edit-task" data-task-id="<?php echo $task['id']; ?>" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </div>
                        <div class="task-body">
                            <h4 class="task-title"><?php echo htmlspecialchars($task['title']); ?></h4>
                            <?php if(!empty($task['description'])): ?>
                            <p class="task-description"><?php echo htmlspecialchars($task['description']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="task-footer">
                            <?php if(!empty($task['due_date'])): ?>
                            <div class="task-due">
                                <i class="far fa-calendar-alt"></i>
                                <?php echo date('M d, Y', strtotime($task['due_date'])); ?>
                            </div>
                            <?php endif; ?>
                            <div class="task-date">
                                <i class="far fa-clock"></i>
                                <?php echo date('M d', strtotime($task['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if(empty($tasks_by_status['done'])): ?>
                        <p class="empty-message">No tasks completed</p>
                    <?php endif; ?>
                </div>
                <div class="column-footer">
                    <div class="drop-zone" data-status="done">Drop tasks here</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ADD TASK MODAL -->
    <div class="modal" id="addTaskModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Task</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="addTaskForm">
                    <div class="form-group">
                        <label for="taskTitle">Title *</label>
                        <input type="text" id="taskTitle" name="title" required placeholder="Enter task title">
                        <div class="char-counter">
                            <span id="titleChars">0</span>/200
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="taskDescription">Description</label>
                        <textarea id="taskDescription" name="description" rows="4" placeholder="Enter task description"></textarea>
                        <div class="char-counter">
                            <span id="descChars">0</span>/1000
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="taskPriority">Priority</label>
                            <select id="taskPriority" name="priority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="taskStatus">Status</label>
                            <select id="taskStatus" name="status">
                                <option value="todo">To Do</option>
                                <option value="inprogress">In Progress</option>
                                <option value="done">Done</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="taskDueDate">Due Date</label>
                        <input type="date" id="taskDueDate" name="due_date">
                    </div>
                    
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary close-modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- EDIT TASK MODAL -->
    <div class="modal" id="editTaskModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Task</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editTaskForm">
                    <input type="hidden" id="editTaskId" name="task_id">
                    
                    <div class="form-group">
                        <label for="editTaskTitle">Title *</label>
                        <input type="text" id="editTaskTitle" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="editTaskDescription">Description</label>
                        <textarea id="editTaskDescription" name="description" rows="4"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="editTaskPriority">Priority</label>
                            <select id="editTaskPriority" name="priority">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="editTaskStatus">Status</label>
                            <select id="editTaskStatus" name="status">
                                <option value="todo">To Do</option>
                                <option value="inprogress">In Progress</option>
                                <option value="done">Done</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="editTaskDueDate">Due Date</label>
                        <input type="date" id="editTaskDueDate" name="due_date">
                    </div>
                    
                    <div class="modal-actions">
                        <button type="button" class="btn btn-danger" id="deleteTaskBtn">
                            <i class="fas fa-trash"></i> Delete Task
                        </button>
                        <div>
                            <button type="button" class="btn btn-secondary close-modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
    // TaskFlow JavaScript - Complete Working Version
    
    document.addEventListener('DOMContentLoaded', function() {
        console.log('TaskFlow Dashboard loaded successfully');
        
        // Initialize all features
        initModal();
        initFilters();
        initDragDrop();
        initCharacterCounters();
        initEditDelete();
        
        // Force tasks to be draggable
        makeTasksDraggable();
    });
    
    // 1. MODAL SYSTEM
    function initModal() {
        const addTaskBtn = document.getElementById('addTaskBtn');
        const addTaskModal = document.getElementById('addTaskModal');
        const closeButtons = document.querySelectorAll('.close-modal');
        
        // Open modal
        if (addTaskBtn && addTaskModal) {
            addTaskBtn.addEventListener('click', function() {
                console.log('Opening add task modal');
                addTaskModal.classList.add('active');
                document.body.style.overflow = 'hidden';
                
                // Set minimum date to today
                const today = new Date().toISOString().split('T')[0];
                const dueDateInput = document.getElementById('taskDueDate');
                if (dueDateInput) {
                    dueDateInput.min = today;
                }
            });
        }
        
        // Close buttons
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const modal = this.closest('.modal');
                modal.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
        
        // Close when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
        
        // Add Task Form submission
        const addTaskForm = document.getElementById('addTaskForm');
        if (addTaskForm) {
            addTaskForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                console.log('Submitting task form...');
                
                // Get form data
                const formData = new FormData(this);
                formData.append('action', 'add_task');
                
                // Validate
                const title = document.getElementById('taskTitle').value;
                if (!title.trim()) {
                    showNotification('Task title is required', 'error');
                    return;
                }
                
                // Show loading
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
                submitBtn.disabled = true;
                
                try {
                    // Send to server
                    const response = await fetch('dashboard.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    console.log('Server response:', result);
                    
                    if (result.success) {
                        // Close modal
                        addTaskModal.classList.remove('active');
                        document.body.style.overflow = '';
                        
                        // Reset form
                        addTaskForm.reset();
                        document.getElementById('titleChars').textContent = '0';
                        document.getElementById('descChars').textContent = '0';
                        
                        // Show success
                        showNotification('Task added successfully!', 'success');
                        
                        // Reload page to show new task
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        showNotification(result.error || 'Failed to add task', 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showNotification('Network error. Please try again.', 'error');
                } finally {
                    // Reset button
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            });
        }
    }
    
    // 2. FILTER SYSTEM
    function initFilters() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const filter = this.dataset.filter;
                console.log('Filtering by:', filter);
                
                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                // Filter tasks
                const taskCards = document.querySelectorAll('.task-card');
                taskCards.forEach(card => {
                    if (filter === 'all' || card.dataset.priority === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
                
                // Update task counts
                updateTaskCounters();
            });
        });
    }
    
    // 3. DRAG & DROP SYSTEM
    function initDragDrop() {
        console.log('Initializing drag and drop...');
        
        // Make sure tasks are draggable
        makeTasksDraggable();
        
        // Setup drop zones
        setupDropZones();
    }
    
    function makeTasksDraggable() {
        console.log('Making tasks draggable...');
        const taskCards = document.querySelectorAll('.task-card');
        
        taskCards.forEach(card => {
            // Remove any existing event listeners
            const newCard = card.cloneNode(true);
            card.parentNode.replaceChild(newCard, card);
            
            // Add drag events
            newCard.addEventListener('dragstart', handleDragStart);
            newCard.addEventListener('dragend', handleDragEnd);
            
            // Make sure draggable attribute is set
            newCard.setAttribute('draggable', 'true');
        });
    }
    
    function setupDropZones() {
        console.log('Setting up drop zones...');
        
        // Clear existing listeners first
        const dropZones = document.querySelectorAll('.task-list, .drop-zone');
        dropZones.forEach(zone => {
            zone.replaceWith(zone.cloneNode(true));
        });
        
        // Add events to refreshed drop zones
        document.querySelectorAll('.task-list, .drop-zone').forEach(zone => {
            zone.addEventListener('dragover', handleDragOver);
            zone.addEventListener('dragenter', handleDragEnter);
            zone.addEventListener('dragleave', handleDragLeave);
            zone.addEventListener('drop', handleDrop);
        });
    }
    
    // Drag event handlers
    function handleDragStart(e) {
        console.log('Drag started on:', this.dataset.taskId);
        this.classList.add('dragging');
        e.dataTransfer.setData('text/plain', this.dataset.taskId);
        e.dataTransfer.effectAllowed = 'move';
        
        // Store reference
        window.currentlyDragged = this;
    }
    
    function handleDragEnd() {
        console.log('Drag ended');
        this.classList.remove('dragging');
        
        // Remove all drag-over classes
        document.querySelectorAll('.drag-over').forEach(el => {
            el.classList.remove('drag-over');
        });
        
        window.currentlyDragged = null;
    }
    
    function handleDragOver(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
    }
    
    function handleDragEnter(e) {
        e.preventDefault();
        this.classList.add('drag-over');
    }
    
    function handleDragLeave() {
        this.classList.remove('drag-over');
    }
    
    async function handleDrop(e) {
        e.preventDefault();
        this.classList.remove('drag-over');
        
        const taskId = e.dataTransfer.getData('text/plain');
        console.log('Dropped task:', taskId);
        
        if (!taskId || !window.currentlyDragged) return;
        
        let newStatus;
        
        // Determine new status based on where we dropped
        if (this.classList.contains('drop-zone')) {
            newStatus = this.dataset.status;
        } else if (this.classList.contains('task-list')) {
            const column = this.closest('.kanban-column');
            newStatus = column.dataset.status;
        } else {
            return;
        }
        
        console.log(`Moving task ${taskId} to ${newStatus}`);
        
        // Get the task element
        const taskElement = window.currentlyDragged;
        
        try {
            const formData = new FormData();
            formData.append('action', 'update_task');
            formData.append('task_id', taskId);
            formData.append('status', newStatus);
            
            const response = await fetch('dashboard.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                // Move the task visually
                const targetList = document.querySelector(`#${newStatus}-tasks`);
                if (targetList) {
                    targetList.appendChild(taskElement);
                    
                    // Add animation
                    taskElement.style.animation = 'popIn 0.3s ease';
                    setTimeout(() => {
                        taskElement.style.animation = '';
                    }, 300);
                }
                
                // Update UI
                updateTaskCounters();
                updateProgressBar();
                
                showNotification('Task moved successfully!', 'success');
            } else {
                showNotification('Failed to move task', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showNotification('Failed to move task', 'error');
        }
    }
    
    // 4. EDIT & DELETE FUNCTIONALITY
    function initEditDelete() {
        console.log('Initializing edit/delete functionality...');
        
        // Edit button click handler (using event delegation)
        document.addEventListener('click', function(e) {
            // Check if edit button was clicked
            const editBtn = e.target.closest('.edit-task');
            if (editBtn) {
                e.preventDefault();
                const taskId = editBtn.getAttribute('data-task-id');
                if (taskId) {
                    openEditModal(taskId);
                }
            }
        });
        
        // Edit Form Submission
        const editForm = document.getElementById('editTaskForm');
        if (editForm) {
            editForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                console.log('Saving edited task...');
                
                // Get form data
                const formData = new FormData(this);
                formData.append('action', 'edit_task');
                
                // Validate
                const title = document.getElementById('editTaskTitle').value;
                if (!title.trim()) {
                    showNotification('Task title is required', 'error');
                    return;
                }
                
                // Show loading
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                submitBtn.disabled = true;
                
                try {
                    // Send to server
                    const response = await fetch('dashboard.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    console.log('Edit response:', result);
                    
                    if (result.success) {
                        // Close modal
                        const editModal = document.getElementById('editTaskModal');
                        editModal.classList.remove('active');
                        document.body.style.overflow = '';
                        
                        // Show success and reload
                        showNotification('Task updated successfully!', 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        showNotification(result.error || 'Failed to update task', 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showNotification('Network error. Please try again.', 'error');
                } finally {
                    // Reset button
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            });
        }
        
        // Delete Button
        const deleteBtn = document.getElementById('deleteTaskBtn');
        if (deleteBtn) {
            deleteBtn.addEventListener('click', async function() {
                const taskId = document.getElementById('editTaskId').value;
                
                if (!taskId) {
                    showNotification('No task selected', 'error');
                    return;
                }
                
                if (!confirm('Are you sure you want to delete this task? This action cannot be undone.')) {
                    return;
                }
                
                console.log('Deleting task:', taskId);
                
                try {
                    const formData = new FormData();
                    formData.append('action', 'delete_task');
                    formData.append('task_id', taskId);
                    
                    const response = await fetch('dashboard.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        // Close modal
                        const editModal = document.getElementById('editTaskModal');
                        editModal.classList.remove('active');
                        document.body.style.overflow = '';
                        
                        // Show success and reload
                        showNotification('Task deleted successfully!', 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        showNotification(result.error || 'Failed to delete task', 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showNotification('Failed to delete task', 'error');
                }
            });
        }
    }
    
    // Open Edit Modal with task data
    function openEditModal(taskId) {
        console.log('Opening edit modal for task:', taskId);
        
        // Find the task card
        const taskCard = document.querySelector(`[data-task-id="${taskId}"]`);
        if (!taskCard) {
            showNotification('Task not found', 'error');
            return;
        }
        
        // Extract data from task card
        const title = taskCard.querySelector('.task-title').textContent;
        const descriptionElement = taskCard.querySelector('.task-description');
        const description = descriptionElement ? descriptionElement.textContent : '';
        const priority = taskCard.dataset.priority;
        
        // Get column to determine status
        const column = taskCard.closest('.kanban-column');
        const status = column ? column.dataset.status : 'todo';
        
        // Get due date if exists
        let dueDate = '';
        const dueElement = taskCard.querySelector('.task-due');
        if (dueElement) {
            const dateText = dueElement.textContent.trim();
            // Remove icon text and parse date
            const dateMatch = dateText.match(/(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)\s+\d{1,2},\s+\d{4}/);
            if (dateMatch) {
                const date = new Date(dateMatch[0]);
                if (!isNaN(date)) {
                    dueDate = date.toISOString().split('T')[0];
                }
            }
        }
        
        // Populate edit form
        document.getElementById('editTaskId').value = taskId;
        document.getElementById('editTaskTitle').value = title;
        document.getElementById('editTaskDescription').value = description;
        document.getElementById('editTaskPriority').value = priority;
        document.getElementById('editTaskStatus').value = status;
        
        if (dueDate) {
            document.getElementById('editTaskDueDate').value = dueDate;
        } else {
            document.getElementById('editTaskDueDate').value = '';
        }
        
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('editTaskDueDate').min = today;
        
        // Open modal
        const editModal = document.getElementById('editTaskModal');
        editModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    // 5. CHARACTER COUNTERS
    function initCharacterCounters() {
        const titleInput = document.getElementById('taskTitle');
        const descInput = document.getElementById('taskDescription');
        
        if (titleInput) {
            titleInput.addEventListener('input', function() {
                const count = this.value.length;
                const counter = document.getElementById('titleChars');
                if (counter) {
                    counter.textContent = count;
                }
            });
        }
        
        if (descInput) {
            descInput.addEventListener('input', function() {
                const count = this.value.length;
                const counter = document.getElementById('descChars');
                if (counter) {
                    counter.textContent = count;
                }
            });
        }
    }
    
    // HELPER FUNCTIONS
    
    function updateTaskCounters() {
        const columns = ['todo', 'inprogress', 'done'];
        
        columns.forEach(status => {
            const taskList = document.querySelector(`#${status}-tasks`);
            const countElement = document.querySelector(`#${status}Count`);
            
            if (taskList && countElement) {
                // Count visible tasks only
                const visibleTasks = Array.from(taskList.querySelectorAll('.task-card'))
                    .filter(task => task.style.display !== 'none');
                
                countElement.textContent = visibleTasks.length;
            }
        });
    }
    
    function updateProgressBar() {
        const doneTasks = document.querySelectorAll('#done-tasks .task-card').length;
        const allTasks = document.querySelectorAll('.task-card').length;
        
        let progress = 0;
        if (allTasks > 0) {
            progress = Math.round((doneTasks / allTasks) * 100);
        }
        
        const progressFill = document.getElementById('progressFill');
        const progressPercent = document.getElementById('progressPercent');
        
        if (progressFill) {
            progressFill.style.width = `${progress}%`;
            progressFill.style.transition = 'width 0.5s ease';
        }
        
        if (progressPercent) {
            progressPercent.textContent = `${progress}%`;
        }
    }
    
    function showNotification(message, type = 'info') {
        console.log(`[${type.toUpperCase()}] ${message}`);
        
        // Create notification
        const notification = document.createElement('div');
        notification.className = 'notification';
        
        // Set icon and color
        let icon = 'info-circle';
        let bgColor = '#3B82F6';
        
        if (type === 'success') {
            icon = 'check-circle';
            bgColor = '#10B981';
        } else if (type === 'error') {
            icon = 'exclamation-circle';
            bgColor = '#EF4444';
        }
        
        notification.innerHTML = `
            <i class="fas fa-${icon}"></i>
            <span>${message}</span>
        `;
        
        // Style it
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 20px;
            background: ${bgColor};
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
        `;
        
        // Add to page
        document.body.appendChild(notification);
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Add CSS animations if not already added
    if (!document.getElementById('notification-animations')) {
        const style = document.createElement('style');
        style.id = 'notification-animations';
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
            @keyframes popIn {
                0% { transform: scale(0.9); opacity: 0.8; }
                100% { transform: scale(1); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    }
    
    // Debug helper
    console.log('=== DASHBOARD READY ===');
    console.log('Task cards:', document.querySelectorAll('.task-card').length);
    console.log('Edit buttons:', document.querySelectorAll('.edit-task').length);
    </script>
</body>
</html>