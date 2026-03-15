<?php
require_once '../config/db.php';
requireLogin();

$success = '';
$error = '';

// Fetch current admin data
$stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($full_name) || empty($email) || empty($username)) {
        $error = "All fields are required.";
    } else {
        // Update Password if provided
        if (!empty($password)) {
            if ($password !== $confirm_password) {
                $error = "Passwords do not match.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE admins SET full_name = ?, email = ?, username = ?, password = ? WHERE id = ?");
                if ($stmt->execute([$full_name, $email, $username, $hashed_password, $_SESSION['admin_id']])) {
                    $success = "Profile updated successfully.";
                } else {
                    $error = "Failed to update profile.";
                }
            }
        } else {
            // Update without password
            $stmt = $pdo->prepare("UPDATE admins SET full_name = ?, email = ?, username = ? WHERE id = ?");
            if ($stmt->execute([$full_name, $email, $username, $_SESSION['admin_id']])) {
                $success = "Profile updated successfully.";
            } else {
                $error = "Failed to update profile.";
            }
        }
        
        // Refresh data
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch();
        
        // Update Session Name
        $_SESSION['admin_name'] = $admin['full_name'];
    }
}

$pageTitle = "Settings";
$currentPage = "settings";
include '../includes/header.php';
?>

<div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div id="content">
        <?php include '../includes/navbar.php'; ?>
        <h2>Settings</h2>
        
        <div class="row mt-4">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        Profile Settings
                    </div>
                    <div class="card-body">
                        <?php if($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($admin['full_name']); ?>" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($admin['username']); ?>" required>
                                </div>
                            </div>
                            
                            <hr class="my-4 border-secondary">
                            
                            <h5 class="mb-3">Change Password <small class="text-muted">(Leave blank to keep current)</small></h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="password" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" name="confirm_password" class="form-control">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        Appearance
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Dark Mode</span>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="themeToggle" checked>
                            </div>
                        </div>
                        <p class="text-muted small mt-2">Toggle between Dark and Light themes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
