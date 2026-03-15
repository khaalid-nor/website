<?php
require_once '../config/db.php';
requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $plan_name = sanitize($_POST['plan_name']);
    $duration = (int)$_POST['duration'];
    $price = (float)$_POST['price'];

    if (empty($plan_name) || empty($duration) || empty($price)) {
        $error = "All fields are required.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO membership_plans (plan_name, duration_days, price) VALUES (?, ?, ?)");
            $stmt->execute([$plan_name, $duration, $price]);
            redirect('index.php', 'Plan added successfully.');
        } catch (PDOException $e) {
            $error = "Error adding plan: " . $e->getMessage();
        }
    }
}

$pageTitle = "Add Plan";
$currentPage = "plans";
include '../includes/header.php';
?>

<div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div id="content">
        <?php include '../includes/navbar.php'; ?>
        <h2>Add Membership Plan</h2>
        <div class="card mt-4">
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Plan Name</label>
                        <input type="text" name="plan_name" class="form-control" required placeholder="e.g. Monthly Standard">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Duration (Days)</label>
                        <input type="number" name="duration" class="form-control" required placeholder="30">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required placeholder="50.00">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Plan</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
