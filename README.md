# **TaskFlow - Modern Task Management Application** 📋

[![PHP Version](https://img.shields.io/badge/PHP-8.0+-8892BF.svg?style=for-the-badge&logo=php&logoColor=white)](https://php.net/)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E.svg?style=for-the-badge&logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
[![XAMPP Required](https://img.shields.io/badge/XAMPP-Required-FB7A24.svg?style=for-the-badge&logo=xampp&logoColor=white)](https://www.apachefriends.org/)

A feature-rich, interactive task management web application with real-time updates and intuitive drag-and-drop interface. Built for local development with XAMPP stack.

## ✨ **Key Features**

### 🎯 **Core Functionality**
- **Drag & Drop Interface**: Intuitive card-based task management between columns
- **Real-time Auto-reload**: Automatic page updates without manual refresh
- **Persistent Storage**: MySQL database for permanent task storage
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices
- **Task Categories**: Organize tasks by priority, status, or custom labels

### 🚀 **Advanced Features**
- **Instant Task Updates**: Changes reflect immediately across all users
- **Priority System**: Color-coded priority levels (Critical, High, Medium, Low)
- **Due Date Management**: Visual indicators for upcoming deadlines
- **Progress Tracking**: Visual progress bars and completion statistics
- **Search & Filter**: Quickly find tasks by title, description, or tags

## 🛠️ **Technology Stack**

| Technology | Purpose | Version |
|------------|---------|---------|
| **PHP** | Backend logic & database operations | 8.0+ |
| **MySQL** | Database storage | 8.0+ |
| **JavaScript** | Frontend interactivity & drag-drop | ES6+ |
| **HTML5** | Semantic structure & markup | HTML5 |
| **CSS3** | Styling & animations | CSS3 |
| **jQuery** | DOM manipulation & AJAX calls | 3.6+ |
| **XAMPP** | Local development environment | Latest |

## 📦 **Installation Guide**

### **Step 1: Prerequisites**
1. Download and install [XAMPP](https://www.apachefriends.org/)
2. Ensure XAMPP Control Panel is running
3. Start **Apache** and **MySQL** services

### **Step 2: Project Setup**
```bash
# Clone the repository
git clone https://github.com/yourusername/taskflow-app.git

# Move to XAMPP htdocs directory
# Windows:
copy taskflow-app C:\xampp\htdocs\
# Linux/Mac:
cp -r taskflow-app /opt/lampp/htdocs/
```

### **Step 3: Database Configuration**
1. Open **phpMyAdmin** (http://localhost/phpmyadmin)
2. Create a new database:
   ```sql
   CREATE DATABASE taskflow_db;
   ```
3. Import the database schema:
   ```sql
   USE taskflow_db;
   -- Run the SQL file from /database/taskflow_schema.sql
   ```

### **Step 4: Environment Setup**
1. Navigate to project folder:
   ```
   cd C:\xampp\htdocs\taskflow-app
   ```
2. Configure database connection:
   ```bash
   # Copy the configuration template
   copy config/database.example.php config/database.php
   ```
3. Edit `config/database.php`:
   ```php
   <?php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');      // Default XAMPP username
   define('DB_PASS', '');          // Default XAMPP password (empty)
   define('DB_NAME', 'taskflow_db');
   ?>
   ```

### **Step 5: Launch Application**
1. Open your browser
2. Navigate to: `http://localhost/taskflow-app/`
3. You should see the TaskFlow dashboard

## 🎮 **Usage Instructions**

### **Creating Tasks**
1. Click **"+ Add Task"** button
2. Fill in task details (title, description, priority, due date)
3. Click **Create** - task appears instantly in the backlog

### **Drag & Drop**
1. **Click & Hold** any task card
2. **Drag** to desired column (To Do, In Progress, Completed)
3. **Release** to drop - changes save automatically

### **Managing Tasks**
- **Edit**: Click the pencil icon on any task
- **Delete**: Click the trash icon (with confirmation)
- **Change Priority**: Use the priority dropdown in edit mode
- **Add Comments**: Click on task to open detail view

### **Auto-Reload Feature**
- No need to refresh page manually
- Changes from other users/browsers appear automatically
- Configurable refresh interval in settings

## 🔧 **Configuration Options**

### **Auto-Reload Settings**
Edit `js/auto-reload.js` to customize:
```javascript
const config = {
    refreshInterval: 5000,     // 5 seconds (milliseconds)
    enableAudioAlert: true,    // Play sound on new task
    showNotifications: true    // Browser notifications
};
```

### **Theming**
Customize colors in `css/custom.css`:
```css
:root {
    --primary-color: #4361ee;
    --success-color: #4cc9f0;
    --warning-color: #f72585;
    --column-bg: #f8f9fa;
}
```

## 🗂️ **Project Structure**
```
taskflow-app/
├── assets/
│   ├── css/
│   │   ├── main.css          # Core styles
│   │   ├── drag-drop.css     # Drag-drop specific styles
│   │   └── responsive.css    # Media queries
│   ├── js/
│   │   ├── main.js           # Main JavaScript logic
│   │   ├── drag-drop.js      # Drag & drop functionality
│   │   └── auto-reload.js    # Real-time updates
│   └── images/               # Icons & graphics
├── includes/
│   ├── database.php          # Database connection
│   ├── functions.php         # Helper functions
│   └── header.php            # Common header
├── api/
│   ├── tasks.php             # CRUD operations for tasks
│   ├── update.php            # Update task status
│   └── reload.php            # Check for updates
├── database/
│   └── taskflow_schema.sql   # Database structure
├── config/
│   └── database.php          # Database configuration
├── index.php                 # Main dashboard
├── add-task.php              # Add new task page
├── edit-task.php             # Edit task page
└── README.md                 # This file
```

## 🚀 **Performance Tips**

1. **Enable Caching**: For better performance, enable browser caching
2. **Optimize Images**: Use compressed images in `assets/images/`
3. **Database Indexing**: Ensure proper indexing on frequently queried columns
4. **Limit Tasks**: Consider pagination for large task lists

## 🔒 **Security Notes**

### **For Production Use**
⚠️ **Important**: This app is configured for **local development only**. For production deployment:

1. **Change Default Credentials**:
   ```php
   // Never use 'root' with empty password in production
   define('DB_USER', 'custom_user');
   define('DB_PASS', 'StrongPassword123!');
   ```

2. **Enable HTTPS**: Configure SSL certificates
3. **Input Validation**: Add additional validation in PHP files
4. **SQL Injection**: Always use prepared statements (already implemented)
5. **XSS Protection**: Output escaping for user-generated content

## 🐛 **Troubleshooting**

### **Common Issues & Solutions**

| Issue | Solution |
|-------|----------|
| **Page not loading** | Ensure Apache is running in XAMPP |
| **Database connection failed** | Check MySQL service and credentials |
| **Drag-drop not working** | Check browser console for JavaScript errors |
| **Auto-reload not updating** | Check browser's console for AJAX errors |
| **Styles not loading** | Clear browser cache (Ctrl+F5) |

### **Debug Mode**
Enable debug mode in `config/database.php`:
```php
define('DEBUG_MODE', true);
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 📊 **Database Schema**

```sql
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('backlog', 'todo', 'progress', 'done') DEFAULT 'todo',
    priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX status_idx (status),
    INDEX priority_idx (priority)
);
```

## 🤝 **Contributing**

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### **Coding Standards**
- Follow PSR-12 for PHP code
- Use meaningful variable names
- Comment complex logic
- Test changes locally before committing

## 📝 **License**

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👏 **Acknowledgements**

- **Drag & Drop**: Inspired by HTML5 Drag & Drop API
- **Icons**: [Font Awesome](https://fontawesome.com/)
- **Color Scheme**: [Tailwind CSS Colors](https://tailwindcss.com/docs/customizing-colors)
- **Development Tools**: XAMPP by Apache Friends

## 📞 **Support**

For support:
1. Check the [Issues](https://github.com/yourusername/taskflow-app/issues) page
2. Create a new issue with detailed description
3. Include PHP version and error logs if applicable

---

<div align="center">
  
### **Ready to boost your productivity?** 🚀

Start managing your tasks efficiently with TaskFlow!

![TaskFlow Demo](https://img.shields.io/badge/TRY_TASKFLOW_NOW-Localhost:8080/taskflow--app-blue?style=for-the-badge)

</div>

---
*Note: This application requires XAMPP or similar LAMP/WAMP stack for local development.*
