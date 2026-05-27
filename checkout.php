<?php 
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Store cart data in session for redirect back
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cart_data'])) {
        $_SESSION['cart_data'] = $_POST['cart_data'];
        $_SESSION['login_message'] = "Please login to complete your order.";
    } else {
        $_SESSION['error'] = "Please add items to your cart first.";
        header("Location: cart.php");
        exit();
    }
    
    // Redirect to login
    header("Location: login.php?redirect=checkout");
    exit();
}

require_once 'php/config.php';

// Get cart data
$cart = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cart_data'])) {
    $cart = json_decode($_POST['cart_data'], true);
} elseif (isset($_SESSION['cart_data'])) {
    $cart = json_decode($_SESSION['cart_data'], true);
}

// Validate cart
if (empty($cart)) {
    $_SESSION['error'] = "Your cart is empty. Please add items first.";
    header("Location: cart.php");
    exit();
}

// Calculate minimum order
$subtotal = 0;
foreach ($cart as $item) {
    $price = floatval(str_replace('$', '', $item['price']));
    $subtotal += $price * $item['quantity'];
}

if ($subtotal < 10) {
    $_SESSION['error'] = "Minimum order is $10.00. Your current subtotal is $" . number_format($subtotal, 2);
    header("Location: cart.php");
    exit();
}

// Fetch delivery points
try {
    $pointsStmt = $pdo->query("SELECT * FROM delivery_points WHERE is_active = 1");
    $deliveryPoints = $pointsStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $deliveryPoints = [
        ['id' => 1, 'name' => 'Main Campus', 'area' => 'Gate 1'],
        ['id' => 2, 'name' => 'Student Center', 'area' => 'Jimma University'],
        ['id' => 3, 'name' => 'Technology Campus', 'area' => 'Gate 3']
    ];
}

// Process checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $user_id = $_SESSION['user_id'];
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $delivery_point_id = intval($_POST['delivery_point']);
    $special_instructions = trim($_POST['instructions'] ?? '');

    // Get delivery point
    $delivery_address = "Jimma University - Main Gate";
    $delivery_point_name = "Jimma University";
    
    foreach ($deliveryPoints as $point) {
        if ($point['id'] == $delivery_point_id) {
            $delivery_address = $point['area'];
            $delivery_point_name = $point['name'];
            break;
        }
    }

    // Calculate total
    $total_amount = 0;
    $order_items_text = "";
    
    foreach ($cart as $item) {
        $itemPrice = floatval(str_replace('$', '', $item['price']));
        $itemTotal = $itemPrice * $item['quantity'];
        $total_amount += $itemTotal;
        $order_items_text .= "{$item['quantity']}x {$item['name']} @ {$item['price']} = $" . number_format($itemTotal, 2) . "\n";
    }
    
    $delivery_fee = $subtotal >= 30 ? 0 : 2.99;
    $total_amount += $delivery_fee;

    try {
        // Insert order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, delivery_address, customer_name, customer_phone, special_instructions, delivery_point_id, delivery_point_name, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$user_id, $total_amount, $delivery_address, $full_name, $phone, $special_instructions, $delivery_point_id, $delivery_point_name]);
        $order_id = $pdo->lastInsertId();

        // Insert order items
        foreach ($cart as $item) {
            $itemPrice = floatval(str_replace('$', '', $item['price']));
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, item_name, price, quantity) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['name'], $itemPrice, $item['quantity']]);
        }

        // Create order directory
        if (!is_dir('orders')) {
            mkdir('orders', 0777, true);
        }

        // Save order details
        $order_message = "Order #$order_id\nCustomer: $full_name\nPhone: $phone\nTotal: $$total_amount\nDelivery: $delivery_address";
        file_put_contents("orders/order_$order_id.txt", $order_message);

        // Clear session cart
        unset($_SESSION['cart_data']);

        // Redirect to confirmation
        header("Location: order-confirmation.php?order_id=$order_id");
        exit();

    } catch (PDOException $e) {
        $error = "Error processing order: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Hara Delivery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="Asset/Css/style.css">
    <style>
        .checkout-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
        }
        .checkout-form, .order-summary {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        .checkout-form h3, .order-summary h3 {
            color: #E85D04;
            border-bottom: 2px solid #E85D04;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .checkout-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .checkout-total {
            margin-top: 20px;
        }
        .total-line {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
        }
        .grand-total {
            font-weight: bold;
            font-size: 1.2rem;
            color: #E85D04;
            border-top: 2px solid #E85D04;
            margin-top: 10px;
            padding-top: 15px;
        }
        .btn-primary {
            width: 100%;
            padding: 15px;
            background: #E85D04;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }
        .btn-primary:hover {
            background: #d35400;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <?php include('Includes/header.php'); ?>
    
    <section class="checkout-section">
        <div class="container">
            <h2>Checkout</h2>
            
            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            
            <div class="checkout-container">
                <div class="checkout-form">
                    <h3>Delivery Information</h3>
                    <form method="POST" id="checkout-form">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="full_name" 
                                   value="<?php echo $_SESSION['full_name'] ?? ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="phone" 
                                   placeholder="0911-223344" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label>Select Delivery Point *</label>
                            <select name="delivery_point" required>
                                <option value="">-- Choose delivery point --</option>
                                <?php foreach ($deliveryPoints as $point): ?>
                                    <option value="<?php echo $point['id']; ?>">
                                        <?php echo $point['name']; ?> - <?php echo $point['area']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Special Instructions (Optional)</label>
                            <textarea name="instructions" 
                                      placeholder="Any special delivery instructions..." 
                                      rows="3"></textarea>
                        </div>
                        
                        <input type="hidden" name="place_order" value="1">
                        <input type="hidden" name="cart_data" value="<?php echo htmlspecialchars(json_encode($cart)); ?>">
                        
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-shopping-bag"></i> Place Order
                        </button>
                    </form>
                </div>
                
                <div class="order-summary">
                    <h3>Order Summary</h3>
                    <div id="checkout-items">
                        <?php 
                        $subtotal = 0;
                        $delivery_fee = 2.99;
                        
                        if (!empty($cart)): 
                            foreach ($cart as $item): 
                                $price = floatval(str_replace('$', '', $item['price']));
                                $total = $price * $item['quantity'];
                                $subtotal += $total;
                        ?>
                            <div class="checkout-item">
                                <div>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                                    <small><?php echo $item['quantity']; ?> x <?php echo $item['price']; ?></small>
                                </div>
                                <div>$<?php echo number_format($total, 2); ?></div>
                            </div>
                        <?php 
                            endforeach; 
                            
                            // Check for free delivery
                            if ($subtotal >= 30) {
                                $delivery_fee = 0;
                            }
                            
                            $grand_total = $subtotal + $delivery_fee;
                        ?>
                            <div class="checkout-total">
                                <div class="total-line">
                                    <span>Subtotal:</span>
                                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                                </div>
                                <div class="total-line">
                                    <span>Delivery Fee:</span>
                                    <span>
                                        <?php if ($delivery_fee == 0): ?>
                                            <span style="color:#28a745;">FREE</span>
                                        <?php else: ?>
                                            $<?php echo number_format($delivery_fee, 2); ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <div class="total-line grand-total">
                                    <span>Total:</span>
                                    <span>$<?php echo number_format($grand_total, 2); ?></span>
                                </div>
                            </div>
                        <?php else: ?>
                            <p>Your cart is empty.</p>
                        <?php endif; ?>
                    </div>
                    
                    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <p><i class="fas fa-info-circle"></i> <strong>Delivery Time:</strong> 30-45 minutes</p>
                        <p><i class="fas fa-phone"></i> <strong>Support:</strong> 0911-223344</p>
                    </div>
                    
                    <div style="margin-top: 20px; text-align: center;">
                        <a href="cart.php" style="color: #E85D04; text-decoration: none;">
                            <i class="fas fa-arrow-left"></i> Back to Cart
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
    // Form validation
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const name = document.querySelector('input[name="full_name"]').value.trim();
            const phone = document.querySelector('input[name="phone"]').value.trim();
            const deliveryPoint = document.querySelector('select[name="delivery_point"]').value;
            
            if (!name || !phone || !deliveryPoint) {
                e.preventDefault();
                alert('Please fill in all required fields (*).');
                return false;
            }
            
            // Phone validation (basic)
            if (phone.length < 10) {
                e.preventDefault();
                alert('Please enter a valid phone number.');
                return false;
            }
            
            // Show processing
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            submitBtn.disabled = true;
            
            return true;
        });
    }
    </script>
    
    <?php include('Includes/footer.php'); ?>
</body>
</html>