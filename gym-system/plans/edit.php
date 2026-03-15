<?php
require_once '../config/db.php';
requireLogin();

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM membership_plans WHERE id = ?");
$stmt->execute([$id]);
$plan = $stmt->fetch();

if (!$plan) {
    redirect('index.php', 'Plan not found.', 'error');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $plan_name = sanitize($_POST['plan_name']);
    $duration = (int)$_POST['duration'];
    $price = (float)$_POST['price'];

    if (empty($plan_name) || empty($duration) || empty($price)) {
        $error = "All fields are required.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE membership_plans SET plan_name = ?, duration_days = ?, price = ? WHERE id = ?");
            $stmt->execute([$plan_name, $duration, $price, $id]);
            redirect('index.php', 'Plan updated successfully.');
        } catch (PDOException $e) {
            $error = "Error updating plan: " . $e->getMessage();
        }
    }
}

$pageTitle = "Edit Plan";
$currentPage = "plans";
include '../includes/header.php';
?>

<div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div id="content">
        <?php include '../includes/navbar.php'; ?>
        <h2>Edit Membership Plan</h2>
        <div class="card mt-4">
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Plan Name</label>
                        <input type="text" name="plan_name" class="form-control" value="<?php echo htmlspecialchars($plan['plan_name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Duration (Days)</label>
                        <input type="number" name="duration" class="form-control" value="<?php echo $plan['duration_days']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $plan['price']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success">Update Plan</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
