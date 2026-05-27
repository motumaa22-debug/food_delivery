<?php

// order-confirmation.php - FIXED LINE 2
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'php/config.php';

if (!isset($_GET['order_id'])) {
    header("Location: menu.php");
    exit();
}

$order_id = $_GET['order_id'];
$stmt = $pdo->prepare("SELECT o.* FROM orders o WHERE o.id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: menu.php");
    exit();
}

// Get order items
$itemsStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemsStmt->execute([$order_id]);
$orderItems = $itemsStmt->fetchAll();

// Generate WhatsApp message
$whatsapp_message = "🚀 *NEW ORDER #$order_id - Hara Delivery*%0A%0A" .
                   "📋 *ORDER DETAILS*%0A" .
                   "Order ID: #$order_id%0A" .
                   "Order Time: " . date('F j, Y g:i A') . "%0A" .
                   "Total Amount: $" . $order['total_amount'] . "%0A%0A" .
                   "👤 *CUSTOMER INFORMATION*%0A" .
                   "Name: " . $order['customer_name'] . "%0A" .
                   "Phone: " . $order['customer_phone'] . "%0A%0A" .
                   "📍 *DELIVERY INFORMATION*%0A" .
                   "Delivery Point: " . $order['delivery_address'] . "%0A" .
                   "Special Instructions: " . ($order['special_instructions'] ?: 'None') . "%0A%0A" .
                   "🍕 *ORDER ITEMS*%0A";

foreach ($orderItems as $item) {
    $whatsapp_message .= "• " . $item['quantity'] . "x " . $item['item_name'] . " - $" . $item['price'] . " each%0A";
}

$whatsapp_message .= "%0A💰 *ORDER SUMMARY*%0A" .
                    "Subtotal: $" . number_format($order['total_amount'] - 2.99, 2) . "%0A" .
                    "Delivery Fee: $2.99%0A" .
                    "Total: $" . $order['total_amount'] . "%0A%0A" .
                    "Please confirm this order!";

$your_whatsapp_number = "251993169029";
$whatsapp_link = "https://wa.me/" . $your_whatsapp_number . "?text=" . $whatsapp_message;

// Save order to file
$order_file_content = "
==================================
🚀 NEW ORDER #$order_id - Hara Delivery
==================================

📋 ORDER DETAILS:
Order ID: #$order_id
Order Time: " . date('F j, Y g:i A') . "
Total Amount: $" . $order['total_amount'] . "

👤 CUSTOMER INFORMATION:
Name: " . $order['customer_name'] . "
Phone: " . $order['customer_phone'] . "

📍 DELIVERY INFORMATION:
Delivery Point: " . $order['delivery_address'] . "
Special Instructions: " . ($order['special_instructions'] ?: 'None') . "

🍕 ORDER ITEMS:";

foreach ($orderItems as $item) {
    $order_file_content .= "\n• " . $item['quantity'] . "x " . $item['item_name'] . " - $" . $item['price'] . " each";
}

$order_file_content .= "

💰 ORDER SUMMARY:
Subtotal: $" . number_format($order['total_amount'] - 2.99, 2) . "
Delivery Fee: $2.99
Total: $" . $order['total_amount'] . "

==================================
";

// Save to file
if (!is_dir('orders')) {
    mkdir('orders', 0777, true);
}
file_put_contents("orders/order_$order_id.txt", $order_file_content);
file_put_contents("orders/latest_order.txt", $order_file_content);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Hara Delivery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="Asset/Css/style.css">
</head>
<body>
    <?php include('Includes/header.php'); ?>
    
    <section class="confirmation-section">
        <div class="container">
            <div class="confirmation-card">
                <div class="confirmation-header">
                    <i class="fas fa-check-circle success-icon"></i>
                    <h1>Order Confirmed!</h1>
                    <p>Thank you for your order. We're preparing your food.</p>
                </div>
                
                <div class="order-details">
                    <div class="detail-group">
                        <h3>Order Information</h3>
                        <div class="detail-item">
                            <span>Order ID:</span>
                            <strong>#<?php echo $order_id; ?></strong>
                        </div>
                        <div class="detail-item">
                            <span>Order Total:</span>
                            <strong>$<?php echo $order['total_amount']; ?></strong>
                        </div>
                    </div>
                    
                    <div class="detail-group">
                        <h3>Delivery Information</h3>
                        <div class="detail-item">
                            <span>Delivery Point:</span>
                            <strong><?php echo $order['delivery_address']; ?></strong>
                        </div>
                        <div class="detail-item">
                            <span>Customer:</span>
                            <strong><?php echo $order['customer_name']; ?></strong>
                        </div>
                    </div>
                    
                    <!-- Order Items -->
                    <div class="detail-group">
                        <h3>Order Items</h3>
                        <?php foreach ($orderItems as $item): ?>
                        <div class="detail-item">
                            <span><?php echo $item['quantity']; ?>x <?php echo $item['item_name']; ?>:</span>
                            <strong>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- WhatsApp Notification -->
                    <div class="notification-section">
                        <h3><i class="fab fa-whatsapp"></i> Quick Notification</h3>
                        <p>Click the button below to send this order to our WhatsApp.</p>
                        
                        <a href="<?php echo $whatsapp_link; ?>" class="btn-whatsapp" target="_blank">
                            <i class="fab fa-whatsapp"></i> Send Order via WhatsApp
                        </a>
                    </div>
                </div>
                
                <div class="confirmation-actions">
                    <a href="menu.php" class="btn btn-secondary">Order Again</a>
                    <a href="index.php" class="btn btn-primary">Back to Home</a>
                </div>
            </div>
        </div>
    </section>
</body>
</html>