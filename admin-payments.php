<?php
// admin-payments.php - Payment Management System
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'php/config.php';

// Check if admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin.php");
    exit();
}

// Handle actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $paymentId = intval($_GET['id'] ?? 0);
    
    if ($action == 'verify' && $paymentId > 0) {
        $verificationCode = $_POST['verification_code'] ?? '';
        $adminNotes = $_POST['admin_notes'] ?? '';
        $status = $_POST['verification_status'] ?? 'verified';
        
        try {
            // Update payment status
            $stmt = $pdo->prepare("
                UPDATE payments 
                SET payment_status = ? 
                WHERE id = ?
            ");
            $newPaymentStatus = ($status == 'verified') ? 'completed' : 'failed';
            $stmt->execute([$newPaymentStatus, $paymentId]);
            
            // Check if payment_verifications table exists
            $checkTable = $pdo->query("SHOW TABLES LIKE 'payment_verifications'");
            if ($checkTable->rowCount() > 0) {
                // Create verification record
                $stmt = $pdo->prepare("
                    INSERT INTO payment_verifications 
                    (payment_id, verification_code, verified_by_admin, verification_status, admin_notes, verification_date) 
                    VALUES (?, ?, ?, ?, ?, NOW())
                ");
                $adminId = 1; // In real system, get from session
                $stmt->execute([$paymentId, $verificationCode, $adminId, $status, $adminNotes]);
            }
            
            $_SESSION['payment_message'] = "Payment #$paymentId verified successfully!";
        } catch (PDOException $e) {
            $_SESSION['payment_error'] = "Error: " . $e->getMessage();
        }
    } elseif ($action == 'refund' && $paymentId > 0) {
        try {
            $stmt = $pdo->prepare("UPDATE payments SET payment_status = 'refunded' WHERE id = ?");
            $stmt->execute([$paymentId]);
            $_SESSION['payment_message'] = "Payment #$paymentId marked as refunded!";
        } catch (PDOException $e) {
            $_SESSION['payment_error'] = "Error: " . $e->getMessage();
        }
    }
    
    header("Location: admin-payments.php");
    exit();
}

// Initialize variables
$payments = [];
$paymentMethods = [];
$pendingVerifications = ['count' => 0];
$error = null;

try {
    // Check if payments table exists
    $checkTable = $pdo->query("SHOW TABLES LIKE 'payments'");
    
    if ($checkTable->rowCount() > 0) {
        // Fetch payments with user and order info
        $stmt = $pdo->query("
            SELECT 
                p.*,
                u.name as customer_name,
                u.email as customer_email,
                u.phone as customer_phone,
                o.total_amount as order_total,
                o.status as order_status
            FROM payments p
            LEFT JOIN users u ON p.user_id = u.id
            LEFT JOIN orders o ON p.order_id = o.id
            ORDER BY p.created_at DESC
        ");
        $payments = $stmt->fetchAll();
        
        // Fetch payment methods
        $checkMethodsTable = $pdo->query("SHOW TABLES LIKE 'payment_methods'");
        if ($checkMethodsTable->rowCount() > 0) {
            $paymentMethods = $pdo->query("SELECT * FROM payment_methods WHERE is_active = TRUE")->fetchAll();
        } else {
            // Default payment methods if table doesn't exist
            $paymentMethods = [
                ['method_code' => 'cash_on_delivery', 'method_name' => 'Cash on Delivery', 'icon_class' => 'fas fa-money-bill-wave'],
                ['method_code' => 'mobile_money', 'method_name' => 'Mobile Money', 'icon_class' => 'fas fa-mobile-alt'],
                ['method_code' => 'bank_transfer', 'method_name' => 'Bank Transfer', 'icon_class' => 'fas fa-university']
            ];
        }
        
        // Fetch pending verifications
        $checkVerificationsTable = $pdo->query("SHOW TABLES LIKE 'payment_verifications'");
        if ($checkVerificationsTable->rowCount() > 0) {
            $pendingVerifications = $pdo->query("
                SELECT COUNT(*) as count FROM payments 
                WHERE payment_status = 'pending' 
                AND payment_method IN ('mobile_money', 'bank_transfer')
            ")->fetch();
        }
    } else {
        $error = "Payment tables are not set up. Please run the setup script.";
    }
} catch (PDOException $e) {
    $error = "Error loading payments: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Admin - Hara Delivery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="Asset/Css/style.css">
    <style>
        .payment-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 30px 0; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stat-number { font-size: 2.5rem; font-weight: bold; display: block; }
        .status-pending { color: #ffc107; background: #fff3cd; padding: 3px 8px; border-radius: 4px; }
        .status-completed { color: #28a745; background: #d4edda; padding: 3px 8px; border-radius: 4px; }
        .status-failed { color: #dc3545; background: #f8d7da; padding: 3px 8px; border-radius: 4px; }
        .status-refunded { color: #6c757d; background: #e2e3e5; padding: 3px 8px; border-radius: 4px; }
        .payment-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .payment-table th, .payment-table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .payment-table th { background: #f8f9fa; font-weight: bold; }
        .verification-form { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .btn-payment { padding: 8px 15px; border-radius: 5px; border: none; cursor: pointer; color: white; margin: 2px; }
        .btn-verify { background: #28a745; }
        .btn-refund { background: #6c757d; }
        .btn-view { background: #17a2b8; }
        .btn-setup { background: #E85D04; }
        .tab-container { display: flex; border-bottom: 1px solid #ddd; margin: 20px 0; }
        .tab { padding: 10px 20px; cursor: pointer; border: 1px solid transparent; }
        .tab.active { border: 1px solid #ddd; border-bottom: 2px solid #E85D04; background: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .setup-notice {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php include('Includes/header.php'); ?>
    
    <section class="admin-section">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div>
                    <a href="admin.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Admin</a>
                    <a href="admin-feedback.php" class="btn" style="background: #17a2b8;"><i class="fas fa-comments"></i> Feedback</a>
                </div>
                <h1><i class="fas fa-credit-card"></i> Payment Management</h1>
            </div>

            <?php if (isset($_SESSION['payment_message'])): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;">
                    <?php echo $_SESSION['payment_message']; unset($_SESSION['payment_message']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['payment_error'])): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px 0;">
                    <?php echo $_SESSION['payment_error']; unset($_SESSION['payment_error']); ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="setup-notice">
                    <i class="fas fa-exclamation-triangle" style="font-size: 2rem;"></i>
                    <h3>Payment System Not Setup</h3>
                    <p><?php echo $error; ?></p>
                    <a href="create_payment_tables.php" class="btn btn-setup" style="margin-top: 15px;">
                        <i class="fas fa-database"></i> Setup Payment Tables
                    </a>
                </div>
            <?php else: ?>

            <!-- Payment Statistics -->
            <?php
            $totalRevenue = 0;
            $completedPayments = 0;
            $pendingPayments = 0;
            
            foreach ($payments as $payment) {
                if ($payment['payment_status'] == 'completed') {
                    $totalRevenue += $payment['amount'];
                    $completedPayments++;
                } elseif ($payment['payment_status'] == 'pending') {
                    $pendingPayments++;
                }
            }
            ?>
            
            <div class="payment-stats">
                <div class="stat-card">
                    <span class="stat-number" style="color: #E85D04;">$<?php echo number_format($totalRevenue, 2); ?></span>
                    <h3>Total Revenue</h3>
                </div>
                <div class="stat-card">
                    <span class="stat-number" style="color: #28a745;"><?php echo $completedPayments; ?></span>
                    <h3>Completed Payments</h3>
                </div>
                <div class="stat-card">
                    <span class="stat-number" style="color: #ffc107;"><?php echo $pendingPayments; ?></span>
                    <h3>Pending Payments</h3>
                </div>
                <div class="stat-card">
                    <span class="stat-number" style="color: #dc3545;"><?php echo $pendingVerifications['count']; ?></span>
                    <h3>Need Verification</h3>
                </div>
            </div>

            <!-- Tabs -->
            <div class="tab-container">
                <div class="tab active" onclick="switchTab('all')">All Payments</div>
                <div class="tab" onclick="switchTab('pending')">Pending Verification</div>
                <div class="tab" onclick="switchTab('methods')">Payment Methods</div>
                <div class="tab" onclick="switchTab('setup')">Setup</div>
            </div>

            <!-- All Payments Tab -->
            <div id="tab-all" class="tab-content active">
                <h2>All Payment Transactions</h2>
                
                <?php if (empty($payments)): ?>
                    <div style="text-align: center; padding: 40px; background: white; border-radius: 8px;">
                        <i class="fas fa-credit-card" style="font-size: 4rem; color: #ddd;"></i>
                        <h3>No Payments Yet</h3>
                        <p>When customers make payments, they will appear here.</p>
                    </div>
                <?php else: ?>
                    <table class="payment-table">
                        <thead>
                            <tr>
                                <th>Payment ID</th>
                                <th>Customer</th>
                                <th>Order</th>
                                <th>Method</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><strong>#<?php echo $payment['id']; ?></strong></td>
                                <td>
                                    <?php if (!empty($payment['customer_name'])): ?>
                                        <strong><?php echo htmlspecialchars($payment['customer_name']); ?></strong><br>
                                        <small><?php echo htmlspecialchars($payment['customer_email'] ?? 'N/A'); ?></small>
                                    <?php else: ?>
                                        <em>User not found</em>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($payment['order_id'])): ?>
                                        Order #<?php echo $payment['order_id']; ?><br>
                                        <small><?php echo $payment['order_status'] ?? 'N/A'; ?></small>
                                    <?php else: ?>
                                        <em>No order</em>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $methodIcon = '';
                                    $methodName = ucfirst(str_replace('_', ' ', $payment['payment_method']));
                                    
                                    foreach ($paymentMethods as $method) {
                                        if (is_array($method) && $method['method_code'] == $payment['payment_method']) {
                                            $methodIcon = $method['icon_class'];
                                            $methodName = $method['method_name'];
                                            break;
                                        }
                                    }
                                    ?>
                                    <?php if ($methodIcon): ?>
                                        <i class="<?php echo $methodIcon; ?>"></i>
                                    <?php endif; ?>
                                    <?php echo $methodName; ?>
                                </td>
                                <td><strong>$<?php echo number_format($payment['amount'], 2); ?></strong></td>
                                <td>
                                    <span class="status-<?php echo $payment['payment_status']; ?>">
                                        <?php echo ucfirst($payment['payment_status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($payment['created_at'])); ?></td>
                                <td>
                                    <button class="btn-payment btn-view" onclick="viewPayment(<?php echo $payment['id']; ?>)">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <?php if ($payment['payment_status'] == 'pending' && in_array($payment['payment_method'], ['mobile_money', 'bank_transfer'])): ?>
                                        <button class="btn-payment btn-verify" onclick="verifyPayment(<?php echo $payment['id']; ?>)">
                                            <i class="fas fa-check"></i> Verify
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($payment['payment_status'] == 'completed'): ?>
                                        <button class="btn-payment btn-refund" onclick="refundPayment(<?php echo $payment['id']; ?>)">
                                            <i class="fas fa-undo"></i> Refund
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Pending Verification Tab -->
            <div id="tab-pending" class="tab-content">
                <h2>Pending Verification</h2>
                <?php
                $pendingPaymentsList = array_filter($payments, function($p) {
                    return $p['payment_status'] == 'pending' && 
                           in_array($p['payment_method'], ['mobile_money', 'bank_transfer']);
                });
                
                if (empty($pendingPaymentsList)): ?>
                    <div style="text-align: center; padding: 40px; background: white; border-radius: 8px;">
                        <i class="fas fa-check-circle" style="font-size: 4rem; color: #28a745;"></i>
                        <h3>No Pending Verifications</h3>
                        <p>All payments are verified.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($pendingPaymentsList as $payment): ?>
                    <div class="verification-form">
                        <h3>Verify Payment #<?php echo $payment['id']; ?></h3>
                        <p><strong>Customer:</strong> <?php echo htmlspecialchars($payment['customer_name'] ?? 'N/A'); ?></p>
                        <p><strong>Amount:</strong> $<?php echo number_format($payment['amount'], 2); ?></p>
                        <p><strong>Method:</strong> <?php echo ucfirst(str_replace('_', ' ', $payment['payment_method'])); ?></p>
                        <p><strong>Order:</strong> #<?php echo $payment['order_id']; ?></p>
                        
                        <form action="admin-payments.php?action=verify&id=<?php echo $payment['id']; ?>" method="POST">
                            <div style="margin: 15px 0;">
                                <label>Verification Code/Reference:</label>
                                <input type="text" name="verification_code" placeholder="Enter transaction code" required style="width: 100%; padding: 8px; margin: 5px 0;">
                            </div>
                            
                            <div style="margin: 15px 0;">
                                <label>Admin Notes:</label>
                                <textarea name="admin_notes" placeholder="Add verification notes..." style="width: 100%; padding: 8px; margin: 5px 0;" rows="3"></textarea>
                            </div>
                            
                            <div style="margin: 15px 0;">
                                <label>Status:</label><br>
                                <label><input type="radio" name="verification_status" value="verified" checked> Verify Payment</label>
                                <label><input type="radio" name="verification_status" value="rejected" style="margin-left: 20px;"> Reject Payment</label>
                            </div>
                            
                            <button type="submit" class="btn-payment btn-verify">
                                <i class="fas fa-check"></i> Submit Verification
                            </button>
                        </form>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Payment Methods Tab -->
            <div id="tab-methods" class="tab-content">
                <h2>Payment Methods Configuration</h2>
                <?php if (empty($paymentMethods)): ?>
                    <div class="setup-notice">
                        <p>No payment methods configured. Default methods are being used.</p>
                        <a href="create_payment_tables.php" class="btn btn-setup">
                            <i class="fas fa-database"></i> Setup Payment Methods
                        </a>
                    </div>
                <?php else: ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 20px 0;">
                        <?php foreach ($paymentMethods as $method): 
                            // Handle both array and object formats
                            $methodCode = is_array($method) ? $method['method_code'] : $method->method_code;
                            $methodName = is_array($method) ? $method['method_name'] : $method->method_name;
                            $iconClass = is_array($method) ? $method['icon_class'] : $method->icon_class;
                            $description = is_array($method) ? $method['description'] : $method->description;
                            $isActive = is_array($method) ? $method['is_active'] : $method->is_active;
                            $requiresVerification = is_array($method) ? $method['requires_verification'] : $method->requires_verification;
                        ?>
                        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                            <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                <i class="<?php echo $iconClass; ?>" style="font-size: 2rem; color: #E85D04; margin-right: 15px;"></i>
                                <div>
                                    <h3 style="margin: 0;"><?php echo $methodName; ?></h3>
                                    <small><?php echo $methodCode; ?></small>
                                </div>
                            </div>
                            <p><?php echo $description ?? 'No description available'; ?></p>
                            <div style="display: flex; justify-content: space-between; margin-top: 15px;">
                                <span style="padding: 5px 10px; background: <?php echo $isActive ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $isActive ? '#155724' : '#721c24'; ?>; border-radius: 4px;">
                                    <?php echo $isActive ? 'Active' : 'Inactive'; ?>
                                </span>
                                <span style="padding: 5px 10px; background: <?php echo $requiresVerification ? '#fff3cd' : '#d1ecf1'; ?>; color: <?php echo $requiresVerification ? '#856404' : '#0c5460'; ?>; border-radius: 4px;">
                                    <?php echo $requiresVerification ? 'Requires Verification' : 'Auto Process'; ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Setup Tab -->
            <div id="tab-setup" class="tab-content">
                <h2>Payment System Setup</h2>
                <div class="setup-notice">
                    <h3><i class="fas fa-cogs"></i> Setup Required</h3>
                    <p>The payment system needs to be set up before you can use it.</p>
                    <p>Click the button below to create the necessary database tables.</p>
                    
                    <div style="margin: 20px 0;">
                        <a href="create_payment_tables.php" class="btn btn-setup" style="font-size: 1.2rem;">
                            <i class="fas fa-database"></i> Create Payment Tables
                        </a>
                    </div>
                    
                    <div style="text-align: left; background: white; padding: 15px; border-radius: 5px; margin-top: 20px;">
                        <h4><i class="fas fa-info-circle"></i> What will be created:</h4>
                        <ul>
                            <li><strong>payments</strong> table - Stores all payment transactions</li>
                            <li><strong>payment_verifications</strong> table - Tracks manual verifications</li>
                            <li><strong>payment_methods</strong> table - Available payment options</li>
                        </ul>
                        
                        <h4><i class="fas fa-exclamation-triangle"></i> Important:</h4>
                        <p>Make sure you have already run the basic setup for orders and users.</p>
                        <p>If you haven't, please run your existing order system first.</p>
                    </div>
                </div>
            </div>
            
            <?php endif; // End of if(!$error) ?>
        </div>
    </section>

    <!-- Payment Details Modal -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <h2>Payment Details</h2>
            <div id="paymentDetails"></div>
            <button onclick="closeModal()" style="margin-top: 20px; padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer;">Close</button>
        </div>
    </div>

    <script>
    function switchTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Remove active from all tab headers
        document.querySelectorAll('.tab').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Show selected tab
        document.getElementById('tab-' + tabName).classList.add('active');
        
        // Activate tab header
        event.target.classList.add('active');
    }
    
    function viewPayment(paymentId) {
        // In a real system, fetch payment details via AJAX
        // For now, show basic info
        document.getElementById('paymentDetails').innerHTML = `
            <p><strong>Loading payment details...</strong></p>
            <p>Payment ID: ${paymentId}</p>
            <p>Full details would be fetched from server.</p>
        `;
        document.getElementById('paymentModal').style.display = 'block';
    }
    
    function verifyPayment(paymentId) {
        // Scroll to verification form
        switchTab('pending');
        document.getElementById('paymentModal').style.display = 'none';
    }
    
    function refundPayment(paymentId) {
        if (confirm('Are you sure you want to refund this payment?')) {
            window.location.href = `admin-payments.php?action=refund&id=${paymentId}`;
        }
    }
    
    function closeModal() {
        document.getElementById('paymentModal').style.display = 'none';
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('paymentModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
    
    // Initialize first tab
    document.addEventListener('DOMContentLoaded', function() {
        switchTab('all');
    });
    </script>
</body>
</html>