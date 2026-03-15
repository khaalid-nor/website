<?php
require_once '../config/db.php';
requireLogin();

// Pagination & Search
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

$whereSQL = "";
$params = [];

if ($search) {
    $whereSQL = "WHERE m.full_name LIKE ? OR m.phone LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Get Total Count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM members m $whereSQL");
$countStmt->execute($params);
$totalMembers = $countStmt->fetchColumn();
$totalPages = ceil($totalMembers / $limit);

// Get Members
$sql = "SELECT m.*, p.plan_name, t.full_name as trainer_name 
        FROM members m 
        LEFT JOIN membership_plans p ON m.plan_id = p.id 
        LEFT JOIN trainers t ON m.trainer_id = t.id 
        $whereSQL 
        ORDER BY m.id DESC 
        LIMIT $start, $limit";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$members = $stmt->fetchAll();

$pageTitle = "Members";
$currentPage = "members";
include '../includes/header.php';
?>

<div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div id="content">
        <?php include '../includes/navbar.php'; ?>
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <h2>Members</h2>
            <a href="add.php" class="btn btn-primary text-nowrap"><i class="fas fa-plus"></i> Add New Member</a>
        </div>

        <?php displayFlashMessage(); ?>

        <!-- Search Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="d-flex flex-wrap gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Search by Name or Phone" value="<?php echo htmlspecialchars($search); ?>">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-secondary text-nowrap"><i class="fas fa-search"></i> Search</button>
                        <?php if($search): ?>
                            <a href="index.php" class="btn btn-outline-secondary text-nowrap">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Name / Phone</th>
                                <th>Plan</th>
                                <th>Trainer</th>
                                <th>Status</th>
                                <th>Expiry</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($members) > 0): ?>
                                <?php foreach($members as $member): ?>
                                <tr>
                                    <td>
                                        <?php $photo = $member['photo'] ? '/haadi/gym-system/uploads/' . $member['photo'] : 'https://via.placeholder.com/40'; ?>
                                        <img src="<?php echo $photo; ?>" class="rounded-circle object-fit-cover" width="40" height="40">
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?php echo htmlspecialchars($member['full_name']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($member['phone']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($member['plan_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($member['trainer_name'] ?? 'None'); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $member['status'] == 'Active' ? 'success' : 'danger'; ?>">
                                            <?php echo $member['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                            $expiryDate = new DateTime($member['end_date']);
                                            $today = new DateTime();
                                            $daysLeft = $today->diff($expiryDate)->format("%r%a");
                                            
                                            echo $expiryDate->format('M d, Y');
                                            if ($daysLeft < 0) echo ' <span class="text-danger small">(Expired)</span>';
                                            elseif ($daysLeft < 7) echo ' <span class="text-warning small">(' . $daysLeft . ' days left)</span>';
                                        ?>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-edit"></i></a>
                                        <a href="delete.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center py-4 text-muted">No members found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php for($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
