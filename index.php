<?php
// index.php - Landing Page
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Welcome</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .landing-container {
            width: 100%;
            max-width: 1200px;
            padding: 20px;
            text-align: center;
            color: white;
        }
        
        .logo {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .logo i {
            color: white;
        }
        
        h1 {
            font-size: 48px;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .tagline {
            font-size: 24px;
            margin-bottom: 40px;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .features {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin: 60px 0;
            flex-wrap: wrap;
        }
        
        .feature {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            width: 250px;
            transition: transform 0.3s;
        }
        
        .feature:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.2);
        }
        
        .feature i {
            font-size: 48px;
            margin-bottom: 20px;
            color: #4ade80;
        }
        
        .feature h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }
        
        .feature p {
            font-size: 14px;
            opacity: 0.8;
        }
        
        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
        }
        
        .btn {
            padding: 15px 40px;
            font-size: 18px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-primary {
            background: white;
            color: #667eea;
        }
        
        .btn-primary:hover {
            background: #f0f0f0;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .demo-note {
            margin-top: 40px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            display: inline-block;
        }
        
        .demo-note p {
            margin: 5px 0;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            h1 {
                font-size: 36px;
            }
            
            .tagline {
                font-size: 20px;
            }
            
            .features {
                flex-direction: column;
                align-items: center;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="landing-container">
        <div class="logo">
            <i class="fas fa-tasks"></i>
        </div>
        
        <h1>TaskFlow</h1>
        <p class="tagline">Organize, track, and complete your tasks efficiently with our intuitive task management system</p>
        
        <div class="features">
            <div class="feature">
                <i class="fas fa-drag-drop"></i>
                <h3>Drag & Drop</h3>
                <p>Easily organize tasks with intuitive drag and drop interface</p>
            </div>
            
            <div class="feature">
                <i class="fas fa-chart-line"></i>
                <h3>Track Progress</h3>
                <p>Monitor your productivity with visual progress tracking</p>
            </div>
            
            <div class="feature">
                <i class="fas fa-layer-group"></i>
                <h3>Prioritize</h3>
                <p>Categorize tasks by priority to focus on what matters</p>
            </div>
        </div>
        
        <div class="cta-buttons">
            <a href="login.php" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            <a href="register.php" class="btn btn-secondary">
                <i class="fas fa-user-plus"></i> Register
            </a>
        </div>
        
        <div class="demo-note">
            <p><strong>For quick testing:</strong></p>
            <p><strong>Email:</strong> demo@example.com</p>
            <p><strong>Password:</strong> demo123</p>
        </div>
    </div>
</body>
</html>