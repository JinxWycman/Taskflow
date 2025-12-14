-- Create database
CREATE DATABASE IF NOT EXISTS taskflow;
USE taskflow;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    profile_pic VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tasks table
CREATE TABLE tasks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    status ENUM('todo', 'inprogress', 'done') DEFAULT 'todo',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample data
INSERT INTO tasks (user_id, title, description, status, priority) VALUES
(1, 'Design homepage', 'Create wireframes for landing page', 'todo', 'high'),
(1, 'Fix login bug', 'Issue with session timeout', 'inprogress', 'high'),
(1, 'Write documentation', 'API documentation for developers', 'todo', 'medium'),
(1, 'Update dependencies', 'Check for package updates', 'done', 'low'),
(1, 'Test mobile layout', 'Responsive design testing', 'inprogress', 'medium');