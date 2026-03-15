<?php
require_once '../config/db.php';
requireLogin();

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM trainers WHERE id = ?");
$stmt->execute([$id]);
$trainer = $stmt->fetch();

if (!$trainer) {
    redirect('index.php', 'Trainer not found.', 'error');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $status = $_POST['status'];
    $photo = $trainer['photo']; // Default to existing photo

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
                    // Delete old photo
                    if ($trainer['photo'] && file_exists('../uploads/' . $trainer['photo'])) {
                        unlink('../uploads/' . $trainer['photo']);
                    }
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
                $stmt = $pdo->prepare("UPDATE trainers SET full_name = ?, phone = ?, photo = ?, status = ? WHERE id = ?");
                $stmt->execute([$full_name, $phone, $photo, $status, $id]);
                redirect('index.php', 'Trainer updated successfully.');
            } catch (PDOException $e) {
                $error = "Error updating trainer: " . $e->getMessage();
            }
        }
    }
}

$pageTitle = "Edit Trainer";
$currentPage = "trainers";
include '../includes/header.php';
?>

<div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div id="content">
        <?php include '../includes/navbar.php'; ?>
        <h2>Edit Trainer</h2>
        <div class="card mt-4">
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($trainer['full_name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($trainer['phone']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Active" <?php echo $trainer['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo $trainer['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <?php if($trainer['photo']): ?>
                            <div class="mb-2">
                                <img src="../uploads/<?php echo $trainer['photo']; ?>" class="rounded-circle" width="50" height="50">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="photo" class="form-control">
                        <small class="text-muted">Leave blank to keep existing photo.</small>
                    </div>
                    <button type="submit" class="btn btn-success">Update Trainer</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
