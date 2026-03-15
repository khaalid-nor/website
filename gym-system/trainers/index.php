<?php
require_once '../config/db.php';
requireLogin();

$trainers = $pdo->query("SELECT * FROM trainers ORDER BY id DESC")->fetchAll();

$pageTitle = "Trainers";
$currentPage = "trainers";
include '../includes/header.php';
?>

<div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div id="content">
        <?php include '../includes/navbar.php'; ?>
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <h2>Trainers</h2>
            <a href="add.php" class="btn btn-primary text-nowrap"><i class="fas fa-plus"></i> Add New Trainer</a>
        </div>

        <?php displayFlashMessage(); ?>

        <div class="row">
            <?php if(count($trainers) > 0): ?>
                <?php foreach($trainers as $trainer): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center p-3">
                        <div class="card-body">
                            <?php 
                                $photoPath = !empty($trainer['photo']) ? '/haadi/gym-system/uploads/' . $trainer['photo'] : 'https://via.placeholder.com/150';
                            ?>
                            <img src="<?php echo $photoPath; ?>" class="rounded-circle mb-3 object-fit-cover" style="width: 100px; height: 100px; object-fit: cover;" alt="Trainer Photo">
                            <h5 class="card-title"><?php echo htmlspecialchars($trainer['full_name']); ?></h5>
                            <p class="card-text text-muted mb-2"><i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($trainer['phone']); ?></p>
                            <span class="badge bg-<?php echo $trainer['status'] == 'Active' ? 'success' : 'secondary'; ?>"><?php echo $trainer['status']; ?></span>
                        </div>
                        <div class="card-footer bg-transparent border-0">
                            <a href="edit.php?id=<?php echo $trainer['id']; ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-edit"></i> Edit</a>
                            <a href="delete.php?id=<?php echo $trainer['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i> Delete</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted py-5">
                    No trainers found.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
