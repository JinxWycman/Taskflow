<?php
// includes/config.php - Corrected MySQLi Connection


// Database configuration for XAMPP
$host = 'localhost';
$username = 'root';
$password = ''; // Default XAMPP password is empty
$database = 'taskflow';

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check if connection failed
if (!$conn) {
    // Try to connect without database first
    $conn_temp = mysqli_connect($host, $username, $password);
    
    if ($conn_temp) {
        // Create database if it doesn't exist
        $create_db_query = "CREATE DATABASE IF NOT EXISTS `$database`";
        if (mysqli_query($conn_temp, $create_db_query)) {
            // Select the database
            mysqli_select_db($conn_temp, $database);
            $conn = $conn_temp;
            
            // Now create the tables
            $create_tables_sql = "
            CREATE TABLE IF NOT EXISTS `users` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `email` VARCHAR(100) UNIQUE NOT NULL,
                `password_hash` VARCHAR(255) NOT NULL,
                `name` VARCHAR(100) NOT NULL,
                `profile_pic` VARCHAR(255) DEFAULT 'default.jpg',
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );
            
            CREATE TABLE IF NOT EXISTS `tasks` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `user_id` INT NOT NULL,
                `title` VARCHAR(200) NOT NULL,
                `description` TEXT,
                `status` ENUM('todo', 'inprogress', 'done') DEFAULT 'todo',
                `priority` ENUM('low', 'medium', 'high') DEFAULT 'medium',
                `due_date` DATE,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
            );
            ";
            
            // Execute table creation queries
            $queries = explode(';', $create_tables_sql);
            foreach ($queries as $query) {
                if (!empty(trim($query))) {
                    mysqli_query($conn, $query);
                }
            }
            
            // Insert sample data if tables are empty
            $check_tasks = "SELECT COUNT(*) as count FROM `tasks`";
            $result = mysqli_query($conn, $check_tasks);
            $row = mysqli_fetch_assoc($result);
            
            if ($row['count'] == 0) {
                // First, create a sample user to satisfy foreign key constraint
                $sample_user_sql = "INSERT INTO `users` (`email`, `password_hash`, `name`) 
                                    VALUES ('demo@example.com', '" . password_hash('demo123', PASSWORD_DEFAULT) . "', 'Demo User')";
                mysqli_query($conn, $sample_user_sql);
                $user_id = mysqli_insert_id($conn);
                
                // Now insert sample tasks
                $sample_tasks_sql = "
                INSERT INTO `tasks` (`user_id`, `title`, `description`, `status`, `priority`) VALUES
                ($user_id, 'Design homepage', 'Create wireframes for landing page', 'todo', 'high'),
                ($user_id, 'Fix login bug', 'Issue with session timeout', 'inprogress', 'high'),
                ($user_id, 'Write documentation', 'API documentation for developers', 'todo', 'medium'),
                ($user_id, 'Update dependencies', 'Check for package updates', 'done', 'low'),
                ($user_id, 'Test mobile layout', 'Responsive design testing', 'inprogress', 'medium')
                ";
                mysqli_query($conn, $sample_tasks_sql);
            }
        } else {
            die("Failed to create database: " . mysqli_error($conn_temp));
        }
    } else {
        // Could not connect to MySQL server at all
        die("Connection failed: Could not connect to MySQL server. Error: " . mysqli_connect_error());
    }
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Optional: Add a helper function to check connection in other files
function getDBConnection() {
    global $conn;
    return $conn;
}

// Success message (hidden comment for debugging)
echo "<!-- Database connection established successfully -->";
?>