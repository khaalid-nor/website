<?php
require_once '../config/db.php';
requireLogin();

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT p.*, m.full_name, m.phone, mp.plan_name 
                      FROM payments p 
                      JOIN members m ON p.member_id = m.id 
                      LEFT JOIN membership_plans mp ON m.plan_id = mp.id 
                      WHERE p.id = ?");
$stmt->execute([$id]);
$payment = $stmt->fetch();

if (!$payment) {
    redirect('index.php', 'Payment not found.', 'error');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $payment['id']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6;
            font-family: 'Inter', sans-serif;
            color: #1f2937;
        }
        .invoice-container {
            max-width: 850px;
            margin: 3rem auto;
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .invoice-header {
            background: #f9fafb;
            padding: 3rem;
            border-bottom: 1px solid #e5e7eb;
        }
        .invoice-body {
            padding: 3rem;
        }
        .invoice-footer {
            background: #f9fafb;
            padding: 2rem 3rem;
            border-top: 1px solid #e5e7eb;
            text-align: center;
        }
        .table thead th {
            border-bottom: 2px solid #e5e7eb;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.875rem;
        }
        .table tbody td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
        }
        .status-badge {
            background: #def7ec;
            color: #03543f;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        @media print {
            body { 
                background: white; 
                margin: 0;
                padding: 0;
            }
            .invoice-container {
                box-shadow: none;
                margin: 0;
                max-width: 100%;
                border-radius: 0;
            }
            .no-print {
                display: none !important;
            }
            .invoice-header, .invoice-footer {
                background: white;
            }
        }
    </style>
</head>
<body>

    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-dumbbell fa-2x text-primary me-2"></i>
                        <h2 class="fw-bold mb-0 text-dark">GYM SYSTEM</h2>
                    </div>
                    <p class="text-muted mb-0">123 Fitness Boulevard</p>
                    <p class="text-muted mb-0">Cityville, ST 12345</p>
                    <p class="text-muted">contact@gymsystem.com</p>
                </div>
                <div class="text-end">
                    <h1 class="fw-bold text-dark mb-1">INVOICE</h1>
                    <p class="text-muted mb-3">#INV-<?php echo str_pad($payment['id'], 6, '0', STR_PAD_LEFT); ?></p>
                    
                    <div class="mt-4">
                        <p class="text-muted mb-1 small uppercase fw-bold">Date Issued</p>
                        <h5 class="fw-bold"><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="invoice-body">
            <div class="row mb-5">
                <div class="col-sm-6">
                    <h6 class="text-muted text-uppercase fw-bold mb-3 small">Bill To</h6>
                    <h4 class="fw-bold text-dark"><?php echo htmlspecialchars($payment['full_name']); ?></h4>
                    <p class="text-muted mb-0"><i class="fas fa-phone me-2"></i> <?php echo htmlspecialchars($payment['phone'] ?? 'N/A'); ?></p>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <h6 class="text-muted text-uppercase fw-bold mb-3 small">Payment Method</h6>
                    <span class="status-badge">
                        <i class="fas fa-check-circle me-1"></i> Paid via <?php echo $payment['payment_method']; ?>
                    </span>
                </div>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th style="width: 60%">Description</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">Membership Payment</div>
                                <div class="text-muted small">Plan: <?php echo htmlspecialchars($payment['plan_name'] ?? 'General Membership'); ?></div>
                            </td>
                            <td class="text-end fw-bold text-dark">$<?php echo number_format($payment['amount'], 2); ?></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="border-top">
                            <td class="text-end pe-4 pt-4 text-muted fw-bold">Total</td>
                            <td class="text-end pt-4"><h3 class="fw-bold text-primary">$<?php echo number_format($payment['amount'], 2); ?></h3></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="invoice-footer">
            <p class="text-muted mb-0">Thank you for your business!</p>
            <p class="text-muted small">For any questions, please contact support@gymsystem.com</p>
        </div>

        <!-- Actions -->
        <div class="p-4 bg-light d-flex justify-content-center gap-3 no-print rounded-bottom"> <!-- Added rounded-bottom -->
            <button onclick="window.print()" class="btn btn-primary px-4">
                <i class="fas fa-print me-2"></i> Print Invoice
            </button>
            <a href="index.php" class="btn btn-outline-secondary px-4">
                <i class="fas fa-arrow-left me-2"></i> Back to Payments
            </a>
        </div>
    </div>

</body>
</html>
