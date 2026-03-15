<?php
require_once 'config/db.php';
requireLogin();

// Fetch Stats
$totalMembers = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$activeMembers = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'Active'")->fetchColumn();
$monthlyIncome = $pdo->query("SELECT SUM(amount) FROM payments WHERE MONTH(payment_date) = MONTH(CURRENT_DATE()) AND YEAR(payment_date) = YEAR(CURRENT_DATE())")->fetchColumn() ?: 0;
$totalTrainers = $pdo->query("SELECT COUNT(*) FROM trainers")->fetchColumn();

// Fetch Recent Payments
$recentPayments = $pdo->query("SELECT p.*, m.full_name FROM payments p JOIN members m ON p.member_id = m.id ORDER BY p.payment_date DESC LIMIT 5")->fetchAll();

$pageTitle = "Dashboard";
$currentPage = "dashboard";
include 'includes/header.php';
?>

<div class="wrapper">
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Page Content -->
    <div id="content">
        <?php include 'includes/navbar.php'; ?>

        <?php displayFlashMessage(); ?>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Members</h6>
                            <h3 class="text-light fw-bold mb-0"><?php echo number_format($totalMembers); ?></h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Active Members</h6>
                            <h3 class="text-success fw-bold mb-0"><?php echo number_format($activeMembers); ?></h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                            <i class="fas fa-user-check fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Monthly Income</h6>
                            <h3 class="text-warning fw-bold mb-0">$<?php echo number_format($monthlyIncome, 2); ?></h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning">
                            <i class="fas fa-dollar-sign fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Trainers</h6>
                            <h3 class="text-info fw-bold mb-0"><?php echo number_format($totalTrainers); ?></h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle text-info">
                            <i class="fas fa-dumbbell fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts & Recent Activity -->
        <div class="row g-4">
            <!-- Chart -->
            <div class="col-md-8">
                <div class="card h-100">
                    <div class="card-header pb-0 border-0 bg-transparent">
                        <h5 class="mb-0">Revenue Overview</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" height="150"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Payments -->
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-header pb-0 border-0 bg-transparent">
                        <h5 class="mb-0">Recent Payments</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover mb-0 align-middle">
                                <tbody>
                                    <?php if (count($recentPayments) > 0): ?>
                                        <?php foreach($recentPayments as $payment): ?>
                                        <tr>
                                            <td class="ps-3">
                                                <div class="fw-bold"><?php echo htmlspecialchars($payment['full_name']); ?></div>
                                                <small class="text-muted"><?php echo date('M d', strtotime($payment['payment_date'])); ?></small>
                                            </td>
                                            <td class="text-end pe-3">
                                                <div class="text-success fw-bold">+$<?php echo number_format($payment['amount'], 2); ?></div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td class="text-center text-muted py-4">No recent payments</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<!-- Chart Script -->
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            datasets: [{
                label: 'Income',
                data: [0, 0, 0, 0, 0, 0, <?php echo $monthlyIncome; ?>], // Dummy data mostly
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#9ca3af' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#9ca3af' }
                }
            }
        }
    });
</script>
