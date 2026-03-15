<?php
require_once '../config/db.php';
requireLogin();

// Fetch Active Members
$members = $pdo->query("SELECT id, full_name, photo FROM members WHERE status = 'Active' ORDER BY full_name ASC")->fetchAll();

// Fetch Recent Payments for Sidebar
$recentPayments = $pdo->query("SELECT p.*, m.full_name FROM payments p JOIN members m ON p.member_id = m.id ORDER BY p.payment_date DESC LIMIT 5")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = (int)$_POST['member_id'];
    $amount = (float)$_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $date = date('Y-m-d H:i:s');

    if (empty($member_id) || empty($amount)) {
        $error = "Member and Amount are required.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO payments (member_id, amount, payment_method, payment_date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$member_id, $amount, $payment_method, $date]);
            
            // Redirect to Invoice or List
            $lastId = $pdo->lastInsertId();
            header("Location: invoice.php?id=$lastId");
            exit();
        } catch (PDOException $e) {
            $error = "Error recording payment: " . $e->getMessage();
        }
    }
}

$pageTitle = "Record Payment";
$currentPage = "payments";
include '../includes/header.php';
?>

<div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div id="content">
        <?php include '../includes/navbar.php'; ?>
        
        <div class="container-fluid p-0">
            <!-- Page Header -->
            <div class="mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Payments</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Record Payment</li>
                    </ol>
                </nav>
                <h2 class="fw-bold">Record New Payment</h2>
                <p class="text-muted">Process a new financial transaction for a member.</p>
            </div>

            <div class="row">
                <!-- Main Payment Form -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-transparent py-3 border-bottom">
                            <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-credit-card me-2"></i> Transaction Details</h5>
                        </div>
                        <div class="card-body p-4">
                            <?php if($error): ?>
                                <div class="alert alert-danger d-flex align-items-center mb-4">
                                    <i class="fas fa-exclamation-circle me-3 fa-2x"></i>
                                    <div><?php echo $error; ?></div>
                                </div>
                            <?php endif; ?>

                            <form method="POST" id="paymentForm">
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Select Member</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user-circle text-muted"></i></span>
                                        <select name="member_id" id="member_select" class="form-select border-start-0 ps-0 py-2" required>
                                            <option value="">-- Search or Select Member --</option>
                                            <?php foreach($members as $m): ?>
                                                <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['full_name']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-text text-muted">Plan fees will be automatically loaded upon selection.</div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Payment Amount</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-dollar-sign text-muted"></i></span>
                                            <input type="number" step="0.01" name="amount" id="amount_input" class="form-control border-start-0 ps-0 py-2" required placeholder="0.00">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Payment Method</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-money-check-alt text-muted"></i></span>
                                            <select name="payment_method" class="form-select border-start-0 ps-0 py-2">
                                                <option value="Cash">Cash Payment</option>
                                                <option value="Card">Credit/Debit Card</option>
                                                <option value="EVC">EVC / Mobile Money</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-start gap-2 mt-5">
                                    <button type="submit" class="btn btn-primary px-4 py-2 fw-bold shadow-sm">
                                        <i class="fas fa-paper-plane me-2"></i> Process Payment
                                    </button>
                                    <a href="index.php" class="btn btn-outline-secondary px-4 py-2">
                                        Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Info / Context -->
                <div class="col-lg-4">
                    <!-- Guidelines Card -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Recent Transactions</h6>
                            <div class="list-group list-group-flush">
                                <?php foreach($recentPayments as $rp): ?>
                                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center border-bottom-0 pb-2 bg-transparent">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-secondary bg-opacity-10 rounded-circle align-items-center justify-content-center d-flex me-2" style="width: 32px; height: 32px;">
                                                <small class="fw-bold text-primary"><?php echo strtoupper(substr($rp['full_name'], 0, 1)); ?></small>
                                            </div>
                                            <div style="line-height:1.2;">
                                                <span class="d-block small fw-bold"><?php echo htmlspecialchars($rp['full_name']); ?></span>
                                                <small class="text-muted" style="font-size: 0.75rem;"><?php echo date('M d', strtotime($rp['payment_date'])); ?></small>
                                            </div>
                                        </div>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill">$<?php echo number_format($rp['amount'], 2); ?></span>
                                    </div>
                                <?php endforeach; ?>
                                <?php if(empty($recentPayments)): ?>
                                    <div class="text-center text-muted small py-3">No recent payments.</div>
                                <?php endif; ?>
                            </div>
                            <div class="mt-3 pt-3 border-top text-center">
                                <a href="index.php" class="small text-decoration-none fw-bold">View All History <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Help Card -->
                    <div class="card bg-primary text-white border-0 shadow-sm">
                        <div class="card-body p-4 position-relative overflow-hidden">
                            <i class="fas fa-question-circle fa-4x position-absolute top-0 end-0 opacity-25" style="margin-right: -10px; margin-top: -10px;"></i>
                            <h5 class="fw-bold mb-2">Need Help?</h5>
                            <p class="small opacity-75 mb-0">Ensure to select the correct member. The system auto-fills the amount based on their assigned plan. For manual adjustments, simply type over the amount.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('member_select').addEventListener('change', function() {
        var memberId = this.value;
        var amountInput = document.getElementById('amount_input');
        
        if (memberId) {
            // Visual feedback for loading
            amountInput.parentElement.classList.add('opacity-50');
            
            var baseUrl = "<?php echo str_replace('/payments/add.php', '', $_SERVER['PHP_SELF']); ?>";
            fetch(baseUrl + '/ajax/get_member_plan.php?member_id=' + memberId)
                .then(response => response.json())
                .then(data => {
                    amountInput.parentElement.classList.remove('opacity-50');
                    if (data.success) {
                        amountInput.value = data.price;
                        // Focus on the amount to show it changed
                        amountInput.focus();
                    } else {
                        console.error('Error:', data.error);
                        amountInput.value = ''; 
                    }
                })
                .catch(error => {
                    amountInput.parentElement.classList.remove('opacity-50');
                    console.error('Fetch Error:', error);
                });
        } else {
            amountInput.value = ''; 
        }
    });
</script>

<?php include '../includes/footer.php'; ?>
