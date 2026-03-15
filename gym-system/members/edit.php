<?php
require_once '../config/db.php';
requireLogin();

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
    redirect('index.php', 'Member not found.', 'error');
}

// Fetch Plans and Trainers
$plans = $pdo->query("SELECT * FROM membership_plans ORDER BY price ASC")->fetchAll();
$trainers = $pdo->query("SELECT * FROM trainers WHERE status = 'Active'")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $gender = $_POST['gender'];
    $age = (int)$_POST['age'];
    $plan_id = (int)$_POST['plan_id'];
    $trainer_id = !empty($_POST['trainer_id']) ? (int)$_POST['trainer_id'] : null;
    $start_date = $_POST['start_date'];
    $status = $_POST['status'];
    $photo = $member['photo'];

    // Update End Date if Plan or Start Date changed
    // For simplicity, we assume if they change the plan, the end date is recalculated from START date.
    // In a real app, you might want more complex logic (pro-rating, etc), but here we keep it simple.
    $stmt = $pdo->prepare("SELECT duration_days FROM membership_plans WHERE id = ?");
    $stmt->execute([$plan_id]);
    $plan = $stmt->fetch();
    $duration = $plan['duration_days'];
    $end_date = date('Y-m-d', strtotime($start_date . " + $duration days"));


    if (empty($full_name) || empty($phone) || empty($plan_id) || empty($start_date)) {
        $error = "Please fill in all required fields.";
    } else {
        // Handle File Upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filetype = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            if (in_array(strtolower($filetype), $allowed)) {
                $newFilename = uniqid('member_') . '.' . $filetype;
                if (move_uploaded_file($_FILES['photo']['tmp_name'], '../uploads/' . $newFilename)) {
                    if ($member['photo'] && file_exists('../uploads/' . $member['photo'])) {
                        unlink('../uploads/' . $member['photo']);
                    }
                    $photo = $newFilename;
                }
            }
        }

        try {
            $sql = "UPDATE members SET full_name=?, phone=?, gender=?, age=?, photo=?, plan_id=?, trainer_id=?, start_date=?, end_date=?, status=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$full_name, $phone, $gender, $age, $photo, $plan_id, $trainer_id, $start_date, $end_date, $status, $id]);
            redirect('index.php', 'Member updated successfully.');
        } catch (PDOException $e) {
            $error = "Error updating member: " . $e->getMessage();
        }
    }
}

$pageTitle = "Edit Member";
$currentPage = "members";
include '../includes/header.php';
?>

<div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div id="content">
        <?php include '../includes/navbar.php'; ?>
        <h2>Edit Member</h2>
        <div class="card mt-4">
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($member['full_name']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone *</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($member['phone']); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="Male" <?php echo $member['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo $member['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo $member['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Age</label>
                            <input type="number" name="age" class="form-control" value="<?php echo $member['age']; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="Active" <?php echo $member['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                                <option value="Expired" <?php echo $member['status'] == 'Expired' ? 'selected' : ''; ?>>Expired</option>
                            </select>
                        </div>
                    </div>

                    <h5 class="mt-3 text-muted">Membership Details</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Plan *</label>
                            <select name="plan_id" class="form-select" required>
                                <?php foreach($plans as $p): ?>
                                    <option value="<?php echo $p['id']; ?>" <?php echo $member['plan_id'] == $p['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($p['plan_name']) . " ($" . $p['price'] . ")"; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date *</label>
                            <input type="date" name="start_date" class="form-control" value="<?php echo $member['start_date']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Assign Trainer</label>
                            <select name="trainer_id" class="form-select">
                                <option value="">No Trainer</option>
                                <?php foreach($trainers as $t): ?>
                                    <option value="<?php echo $t['id']; ?>" <?php echo $member['trainer_id'] == $t['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($t['full_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Photo</label>
                            <?php if($member['photo']): ?>
                                <div class="mb-2">
                                    <img src="../uploads/<?php echo $member['photo']; ?>" class="rounded-circle" width="50" height="50">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="photo" class="form-control">
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-success">Update Member</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
