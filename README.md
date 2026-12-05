# ✅ TaskFlow

A personal task manager built with **PHP and MySQL**. Each user signs up, then manages their own tasks on a Kanban board with **To Do**, **In Progress** and **Done** columns.

## Features

- **Accounts**: register, log in and log out, with passwords hashed using PHP's `password_hash`
- **Kanban board**: drag and drop tasks between To Do, In Progress and Done
- **Task details**: title, description, priority (low, medium, high) and due date
- **Add, edit and delete** tasks from the dashboard
- **Profile page**: change your display name and password
- **Zero-setup database**: on first run the app creates the `taskflow` database and tables, and adds a demo user with sample tasks

## Tech stack

PHP (MySQLi) · MySQL / MariaDB · JavaScript · HTML · CSS · XAMPP for local development

## Project structure

```
Taskflow/
├── index.php            landing page
├── register.php         sign up
├── login.php / logout.php
├── dashboard.php        Kanban board and task actions
├── profile.php          update name and password
├── api/                 add-task, update-task, delete-task endpoints
├── includes/            config.php (database connection), auth, header, footer
├── assets/              css/style.css, js/main.js (drag and drop), js/auth-validation.js
└── database/setup.sql   schema and sample tasks
```

## Getting started (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Clone the project into the XAMPP web folder:

   ```bash
   # Windows
   cd C:\xampp\htdocs
   # macOS / Linux: /Applications/XAMPP/htdocs or /opt/lampp/htdocs
   git clone https://github.com/JinxWycman/Taskflow.git
   ```

3. Open http://localhost/Taskflow/ in your browser.

The app creates the `taskflow` database and its tables automatically. To create them yourself instead, import `database/setup.sql` in phpMyAdmin.

**Demo login:** `demo@example.com` / `demo123`

### Database settings

The connection is set in `includes/config.php`. It uses XAMPP's defaults:

```php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'taskflow';
```

Change these if your MySQL server uses different credentials.

## Database schema

| Table | Columns |
|---|---|
| `users` | `id`, `email` (unique), `password_hash`, `name`, `profile_pic`, `created_at` |
| `tasks` | `id`, `user_id` → `users.id`, `title`, `description`, `status` (`todo` / `inprogress` / `done`), `priority` (`low` / `medium` / `high`), `due_date`, `created_at` |

## Security notes

TaskFlow is built for local use. Before you put it online:

- Create a dedicated MySQL user with a strong password instead of `root` with no password
- Remove or change the demo account
- Serve it over HTTPS

## Author

[JinxWycman](https://github.com/JinxWycman)
