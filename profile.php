<?php
require_once 'includes/auth.php';
requireLogin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    
    if (empty($name)) {
        $error = 'Name is required';
    } else {
        // Update name
        $stmt = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $_SESSION['name'] = $name;
            $success = 'Profile updated successfully';
        } else {
            $error = 'Failed to update profile';
        }
        
        // Update password if provided
        if (!empty($new_password)) {
            // Verify current password
            $check_stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
            $check_stmt->bind_param("i", $_SESSION['user_id']);
            $check_stmt->execute();
            $result = $check_stmt->get_result()->fetch_assoc();
            
            if (password_verify($current_password, $result['password_hash'])) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                $update_stmt->bind_param("si", $hashed_password, $_SESSION['user_id']);
                
                if ($update_stmt->execute()) {
                    $success = ($success ?? '') . ' Password updated successfully';
                } else {
                    $error = ($error ?? '') . ' Failed to update password';
                }
            } else {
                $error = ($error ?? '') . ' Current password is incorrect';
            }
        }
    }
}

// Get current user data
$stmt = $conn->prepare("SELECT name, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

include 'includes/header.php';
?>

<div class="profile-container">
    <h1>My Profile</h1>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="profile-card">
        <div class="profile-header">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&background=3B82F6&color=fff&size=100" 
                 alt="Profile" class="profile-avatar">
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($user['name']); ?></h2>
                <p class="profile-email"><?php echo htmlspecialchars($user['email']); ?></p>
                <p class="profile-joined">Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
            </div>
        </div>
        
        <form method="POST" class="profile-form">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                <small>Email cannot be changed</small>
            </div>
            
            <h3>Change Password</h3>
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password">
            </div>
            
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password">
                <small>Leave blank to keep current password</small>
            </div>
            
            <div class="form-actions">
                <a href="index.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>