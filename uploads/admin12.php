<?php

// admin.php - FIXED LINE 2
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'php/config.php';

$admin_password = "admin123";

if (!isset($_SESSION['admin_logged_in'])) {
    if (isset($_POST['password']) && $_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Admin Login - Hara Delivery</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
            <link rel="stylesheet" href="Asset/Css/style.css">
        </head>
        <body>
            <section class="admin-login">
                <div class="login-box">
                    <h2><i class="fas fa-lock"></i> Admin Access</h2>
                    <form method="POST">
                        <div class="form-group">
                            <input type="password" name="password" placeholder="Enter Admin Password" required>
                        </div>
                        <button type="submit" class="btn-admin">Login to Admin Panel</button>
                    </form>
                </div>
            </section>
        </body>
        </html>
        <?php
        exit();
    }
}

// Fetch all orders with user information - FIXED QUERY
// Fetch all orders with user and payment information - UPDATED QUERY
try {
    $stmt = $pdo->query("
        SELECT 
            o.*, 
            u.name as customer_name, 
            u.email as customer_email,
            u.phone as customer_phone,
            p.payment_status,
            p.payment_method
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        LEFT JOIN payments p ON o.id = p.order_id
        ORDER BY o.created_at DESC
    ");
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $orders = [];
    $error = "Error loading orders: " . $e->getMessage();
}

// Fetch order items for each order
$orderItems = [];
foreach ($orders as $order) {
    $itemsStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $itemsStmt->execute([$order['id']]);
    $orderItems[$order['id']] = $itemsStmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Hara Delivery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="Asset/Css/style.css">
</head>
<body>
    <?php include('Includes/header.php'); ?>
    
    <section class="admin-section">
        <div class="container">
            <a href="?logout=1" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            
            <div class="admin-header">
                <h1><i class="fas fa-cog"></i> Hara Delivery Admin Panel</h1>
                <p>Manage orders and view customer information</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Admin Statistics -->
            <div class="admin-stats">
                <div class="stat-card">
                    <span class="stat-number"><?php echo count($orders); ?></span>
                    <h3>Total Orders</h3>
                </div>
                <div class="stat-card">
                    <span class="stat-number">$<?php 
                        $total = 0;
                        foreach ($orders as $order) {
                            $total += $order['total_amount'];
                        }
                        echo number_format($total, 2); 
                    ?></span>
                    <h3>Total Revenue</h3>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php 
                        $user_ids = [];
                        foreach ($orders as $order) {
                            if ($order['user_id']) {
                                $user_ids[] = $order['user_id'];
                            }
                        }
                        echo count(array_unique($user_ids)); 
                    ?></span>
                    <h3>Unique Customers</h3>
                </div>
            </div>
          <i class="fas fa-check"></i> Check System Status
        </a>
    </div>
</div>

                        </div>

            <!-- Payment Overview Section - ADD THIS -->
            <div style="margin: 30px 0;">
                <h3>Payment Overview</h3>
                <?php
                // Fetch payment statistics
                try {
                    $paymentStats = $pdo->query("
                        SELECT 
                            payment_status,
                            COUNT(*) as count,
                            SUM(amount) as total
                        FROM payments 
                        GROUP BY payment_status
                    ")->fetchAll();
                    
                    $totalPayments = $pdo->query("SELECT COUNT(*) as count FROM payments")->fetch();
                } catch (Exception $e) {
                    $paymentStats = [];
                    $totalPayments = ['count' => 0];
                }
                ?>
                
                <div class="admin-stats" style="margin-top: 15px;">
                    <div class="stat-card">
                        <span class="stat-number"><?php echo $totalPayments['count'] ?? 0; ?></span>
                        <h3>Total Payments</h3>
                    </div>
                    <?php 
                    $completedTotal = 0;
                    foreach ($paymentStats as $stat):
                        if ($stat['payment_status'] == 'completed'):
                            $completedTotal = $stat['total'];
                    ?>
                    <div class="stat-card">
                        <span class="stat-number">$<?php echo number_format($stat['total'], 2); ?></span>
                        <h3>Received</h3>
                    </div>
                    <?php endif; endforeach; ?>
                    <div class="stat-card">
                        <span class="stat-number">
                            <?php 
                            $pending = array_filter($paymentStats, function($s) { 
                                return $s['payment_status'] == 'pending'; 
                            });
                            echo count($pending) ? reset($pending)['count'] : 0;
                            ?>
                        </span>
                        <h3>Pending</h3>
                    </div>
                    <div class="stat-card">
                        <a href="admin-payments.php" class="btn" style="display: block; margin-top: 10px;">
                            <i class="fas fa-cog"></i> Manage Payments
                        </a>
                    </div>
                </div>
            </div>

            <div class="orders-table-container">
                <h2>All Customer Orders</h2>
                <!-- Other Admin Functions -->
                <div style="margin-top: 30px; text-align: center;">
                    <h3>Other Admin Functions</h3>
                    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px; flex-wrap: wrap;">
                        <a href="admin-feedback.php" class="btn" style="background: #17a2b8;">
                            <i class="fas fa-comments"></i> View Customer Feedback
                        </a>
                        <a href="check_feedback.php" class="btn" style="background: #28a745;">
                            <i class="fas fa-check"></i> Check System Status
                        </a>
                        <a href="admin-payments.php" class="btn" style="background: #6f42c1;">
                            <i class="fas fa-credit-card"></i> Payment Management
                        </a>
                    </div>
                </div>
  
                <?php if (empty($orders)): ?>

                    <div class="empty-orders">
                        <i class="fas fa-receipt"></i>
                        <h3>No Orders Yet</h3>
                        <p>When customers place orders, they will appear here.</p>
                    </div>
                <?php else: ?>
                    <table class="admin-orders-table">
                                                <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer Information</th>
                                <th>Order Items</th>
                                <th>Delivery Information</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th> <!-- NEW COLUMN -->
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                                        <tr>
                                <td><strong>#<?php echo $order['id']; ?></strong></td>
                                <td>
                                    <div class="customer-info">
                                        <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong><br>
                                        <small><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($order['customer_email']); ?></small><br>
                                        <small><i class="fas fa-phone"></i> <?php echo htmlspecialchars($order['customer_phone']); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <?php if (isset($orderItems[$order['id']])): ?>
                                        <?php foreach ($orderItems[$order['id']] as $item): ?>
                                            <div class="admin-order-item">
                                                <strong><?php echo $item['quantity']; ?>x</strong> <?php echo htmlspecialchars($item['item_name']); ?><br>
                                                <small>$<?php echo number_format($item['price'], 2); ?> each</small>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?><br>
                                    <?php if (!empty($order['special_instructions'])): ?>
                                        <strong>Instructions:</strong> <?php echo htmlspecialchars($order['special_instructions']); ?>
                                    <?php endif; ?>
                                </td>
                                <td><strong style="color: #E85D04; font-size: 1.2rem;">$<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                                <td>
                                    <span class="status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <!-- NEW PAYMENT COLUMN -->
                                <td>
                                    <?php if (!empty($order['payment_status'])): ?>
                                        <span class="status-<?php echo $order['payment_status']; ?>">
                                            <?php echo ucfirst($order['payment_status']); ?>
                                        </span>
                                        <br>
                                        <small><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'] ?? 'Not Paid')); ?></small>
                                    <?php else: ?>
                                        <span style="color: #999;">Not Paid</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php 
    if (isset($_GET['logout'])) {
        session_destroy();
        header("Location: admin.php");
        exit();
    }
    ?>
</body>
</html>