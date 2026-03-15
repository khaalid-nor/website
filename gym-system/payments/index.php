<?php
require_once '../config/db.php';
requireLogin();

$payments = $pdo->query("SELECT p.*, m.full_name FROM payments p JOIN members m ON p.member_id = m.id ORDER BY p.payment_date DESC")->fetchAll();

$totalAmount = 0;
foreach ($payments as $p) {
    $totalAmount += $p['amount'];
}

$pageTitle = "Payments";
$currentPage = "payments";
include '../includes/header.php';
?>

<div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div id="content">
        <?php include '../includes/navbar.php'; ?>
        
        <div class="container-fluid p-0">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-primary mb-1">Payments</h2>
                    <p class="text-muted mb-0">Manage and track all member payments.</p>
                </div>
                <a href="add.php" class="btn btn-primary btn-lg shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i> Record Payment
                </a>
            </div>

            <?php displayFlashMessage(); ?>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                                <i class="fas fa-file-invoice-dollar fa-2x text-primary"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1">Total Transactions</h6>
                                <h3 class="fw-bold mb-0"><?php echo count($payments); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                                <i class="fas fa-coins fa-2x text-success"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1">Total Revenue</h6>
                                <h3 class="fw-bold mb-0 text-success">$<?php echo number_format($totalAmount, 2); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow border-0">
                <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-primary"></i> Payment History</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">#ID</th>
                                    <th>Member</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Date</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($payments) > 0): ?>
                                    <?php foreach($payments as $payment): ?>
                                    <tr>
                                        <td class="ps-4 text-muted">#<?php echo str_pad($payment['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-2 bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-user text-secondary"></i>
                                                </div>
                                                <span class="fw-semibold"><?php echo htmlspecialchars($payment['full_name']); ?></span>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-success">$<?php echo number_format($payment['amount'], 2); ?></td>
                                        <td>
                                            <?php 
                                            $badgeClass = 'bg-secondary';
                                            $icon = 'fa-money-bill';
                                            if ($payment['payment_method'] === 'Cash') { $badgeClass = 'bg-success'; $icon = 'fa-money-bill-wave'; }
                                            elseif ($payment['payment_method'] === 'Card') { $badgeClass = 'bg-info text-dark'; $icon = 'fa-credit-card'; }
                                            elseif ($payment['payment_method'] === 'EVC') { $badgeClass = 'bg-warning text-dark'; $icon = 'fa-mobile-alt'; }
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?> rounded-pill px-3 py-2">
                                                <i class="fas <?php echo $icon; ?> me-1"></i> <?php echo $payment['payment_method']; ?>
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            <?php echo date('M d, Y', strtotime($payment['payment_date'])); ?>
                                            <small class="d-block text-muted ms-4"><?php echo date('h:i A', strtotime($payment['payment_date'])); ?></small>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="invoice.php?id=<?php echo $payment['id']; ?>" class="btn btn-sm btn-outline-primary" target="_blank" title="Print Invoice">
                                                <i class="fas fa-print"></i> Invoice
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-receipt fa-3x mb-3 opacity-50"></i>
                                                <p class="h5">No payments found</p>
                                                <p class="small">Start by recording a new payment.</p>
                                                <a href="add.php" class="btn btn-primary mt-2">Record Payment</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
