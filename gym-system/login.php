<?php
require_once 'config/db.php';

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = :email OR username = :email");
        $stmt->execute(['email' => $email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_email'] = $admin['email'];
            redirect('dashboard.php', 'Welcome back, ' . $admin['full_name'] . '!');
        } else {
            $error = "Invalid credentials. Please try again.";
        }
    }
}

$pageTitle = "Admin Login";
$bodyClass = "login-page";
include 'includes/header.php';
?>

<div class="login-card">
    <div class="login-title">
        <h3>Gym System</h3>
        <p class="text-muted">Admin Panel Login</p>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="email" class="form-label text-muted">Email or Username</label>
            <input type="text" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-4">
            <label for="password" class="form-label text-muted">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Login</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
