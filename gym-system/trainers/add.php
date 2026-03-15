<?php
require_once '../config/db.php';
requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $status = $_POST['status'];
    $photo = '';

    if (empty($full_name) || empty($phone)) {
        $error = "Name and Phone are required.";
    } else {
        // Handle File Upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['photo']['name'];
            $filetype = pathinfo($filename, PATHINFO_EXTENSION);
            
            if (in_array(strtolower($filetype), $allowed)) {
                $newFilename = uniqid('trainer_') . '.' . $filetype;
                if (move_uploaded_file($_FILES['photo']['tmp_name'], '../uploads/' . $newFilename)) {
                    $photo = $newFilename;
                } else {
                    $error = "Failed to upload photo.";
                }
            } else {
                $error = "Invalid file type. Only JPG, PNG, GIF allowed.";
            }
        }

        if (!$error) {
            try {
                $stmt = $pdo->prepare("INSERT INTO trainers (full_name, phone, photo, status) VALUES (?, ?, ?, ?)");
                $stmt->execute([$full_name, $phone, $photo, $status]);
                redirect('index.php', 'Trainer added successfully.');
            } catch (PDOException $e) {
                $error = "Error adding trainer: " . $e->getMessage();
            }
        }
    }
}

$pageTitle = "Add Trainer";
$currentPage = "trainers";
include '../includes/header.php';
?>

<div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div id="content">
        <?php include '../includes/navbar.php'; ?>
        <h2>Add Trainer</h2>
        <div class="card mt-4">
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control">
                        <small class="text-muted">Optional. JPG, PNG, GIF allowed.</small>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Trainer</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
