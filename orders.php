<?php
session_start();
require_once 'php/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

// Get order items for each order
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
    <title>My Orders - Hara Delivery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="Asset/Css/style.css">
</head>
<body>
    <?php include('Includes/header.php'); ?>
    
    <section class="orders-section">
        <div class="container">
            <h2>My Orders</h2>
            
            <?php if (empty($orders)): ?>
                <div class="empty-orders">
                    <i class="fas fa-receipt"></i>
                    <h3>No Orders Yet</h3>
                    <p>You haven't placed any orders yet.</p>
                    <a href="menu.php" class="btn btn-primary">Start Ordering</a>
                </div>
            <?php else: ?>
                <div class="orders-list">
                    <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-info">
                                <h3>Order #<?php echo $order['id']; ?></h3>
                                <span class="order-date"><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></span>
                            </div>
                            <div class="order-status">
                                <span class="status-badge status-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="order-details">
                            <div class="order-items">
                                <h4>Items:</h4>
                                <?php foreach ($orderItems[$order['id']] as $item): ?>
                                <div class="order-item">
                                    <span><?php echo $item['item_name']; ?> x<?php echo $item['quantity']; ?></span>
                                    <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="order-summary">
                                <div class="summary-item">
                                    <span>Subtotal:</span>
                                    <span>$<?php echo number_format($order['total_amount'] - 2.99, 2); ?></span>
                                </div>
                                <div class="summary-item">
                                    <span>Delivery:</span>
                                    <span>$2.99</span>
                                </div>
                                <div class="summary-item total">
                                    <span>Total:</span>
                                    <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="order-delivery">
                            <p><strong>Delivery to:</strong> <?php echo $order['delivery_address']; ?></p>
                            <?php if (!empty($order['special_instructions'])): ?>
                            <p><strong>Instructions:</strong> <?php echo $order['special_instructions']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <style>
    .orders-section { padding: 40px 0; min-height: 70vh; }
    .empty-orders { text-align: center; padding: 60px 20px; color: #7f8c8d; }
    .empty-orders i { font-size: 4rem; margin-bottom: 20px; color: #bdc3c7; }
    .orders-list { max-width: 800px; margin: 0 auto; }
    .order-card { background: white; border-radius: 10px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .order-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .order-info h3 { margin: 0 0 5px 0; color: #2c3e50; }
    .order-date { color: #7f8c8d; font-size: 0.9rem; }
    .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
    .status-delivered { background: #d4edda; color: #155724; }
    .status-pending { background: #fff3cd; color: #856404; }
    .order-details { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 20px; }
    .order-items h4 { margin: 0 0 10px 0; color: #2c3e50; }
    .order-item { display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #ecf0f1; }
    .summary-item { display: flex; justify-content: space-between; margin-bottom: 8px; }
    .summary-item.total { font-weight: bold; font-size: 1.1rem; border-top: 1px solid #bdc3c7; padding-top: 10px; }
    .order-delivery p { margin: 5px 0; color: #7f8c8d; }
    </style>
</body>
</html>