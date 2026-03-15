<?php
require_once '../config/db.php';
requireLogin();

$plans = $pdo->query("SELECT * FROM membership_plans ORDER BY id DESC")->fetchAll();

$pageTitle = "Membership Plans";
$currentPage = "plans";
include '../includes/header.php';
?>

<div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div id="content">
        <?php include '../includes/navbar.php'; ?>
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <h2>Membership Plans</h2>
            <a href="add.php" class="btn btn-primary text-nowrap"><i class="fas fa-plus"></i> Add New Plan</a>
        </div>

        <?php displayFlashMessage(); ?>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Plan Name</th>
                                <th>Duration (Days)</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($plans) > 0): ?>
                                <?php foreach($plans as $plan): ?>
                                <tr>
                                    <td><?php echo $plan['id']; ?></td>
                                    <td><?php echo htmlspecialchars($plan['plan_name']); ?></td>
                                    <td><?php echo $plan['duration_days']; ?> Days</td>
                                    <td>$<?php echo number_format($plan['price'], 2); ?></td>
                                    <td>
                                        <a href="edit.php?id=<?php echo $plan['id']; ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-edit"></i></a>
                                        <a href="delete.php?id=<?php echo $plan['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No plans found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
