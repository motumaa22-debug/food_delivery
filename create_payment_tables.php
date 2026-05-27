<?php
// create_payment_tables.php
require_once 'php/config.php';

echo "<!DOCTYPE html><html><head><title>Create Payment Tables</title>";
echo "<style>
    body {font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5;}
    .container {max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1);}
    .success {color: #28a745; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0;}
    .error {color: #dc3545; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0;}
    .warning {color: #856404; background: #fff3cd; padding: 10px; border-radius: 5px; margin: 10px 0;}
    .info {color: #0c5460; background: #d1ecf1; padding: 10px; border-radius: 5px; margin: 10px 0;}
    h2 {color: #E85D04; border-bottom: 2px solid #E85D04; padding-bottom: 10px;}
    table {width: 100%; border-collapse: collapse; margin: 20px 0;}
    th, td {padding: 12px; text-align: left; border: 1px solid #ddd;}
    th {background: #f8f9fa;}
    .btn {display: inline-block; padding: 10px 20px; background: #E85D04; color: white; text-decoration: none; border-radius: 5px; margin: 5px;}
    .btn-secondary {background: #6c757d;}
</style>";
echo "</head><body>";
echo "<div class='container'>";
echo "<h2><i class='fas fa-credit-card'></i> Creating Payment System Tables</h2>";

try {
    // Check if required tables exist
    $checkOrders = $pdo->query("SHOW TABLES LIKE 'orders'")->rowCount();
    $checkUsers = $pdo->query("SHOW TABLES LIKE 'users'")->rowCount();
    
    if ($checkOrders == 0 || $checkUsers == 0) {
        echo "<div class='warning'>⚠️ Required tables (orders/users) not found. Payment tables require these tables to exist first.</div>";
        
        if ($checkOrders == 0) {
            echo "<p>❌ 'orders' table not found. Run your order system first.</p>";
        }
        if ($checkUsers == 0) {
            echo "<p>❌ 'users' table not found. Run your user registration system first.</p>";
        }
        
        echo "<p>Please set up your basic system (orders and users) before adding payment functionality.</p>";
    } else {
        echo "<div class='info'>✅ Found required tables: orders and users</div>";
        
        // Get some sample data for testing
        $sampleOrders = $pdo->query("SELECT id, user_id, total_amount FROM orders LIMIT 3")->fetchAll();
        $sampleUsers = $pdo->query("SELECT id, name, email FROM users LIMIT 3")->fetchAll();
        
        echo "<div class='info'>📊 Found " . count($sampleOrders) . " orders and " . count($sampleUsers) . " users</div>";
    }

    // Table 1: payments
    echo "<h3>Step 1: Creating Payments Table</h3>";
    $sql1 = "CREATE TABLE IF NOT EXISTS payments (
        id INT PRIMARY KEY AUTO_INCREMENT,
        order_id INT NOT NULL,
        user_id INT NOT NULL,
        payment_method VARCHAR(50) NOT NULL,
        payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
        transaction_id VARCHAR(100) UNIQUE,
        amount DECIMAL(10,2) NOT NULL,
        currency VARCHAR(10) DEFAULT 'USD',
        payment_date DATETIME,
        payment_details TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_payment_status (payment_status),
        INDEX idx_payment_date (payment_date),
        INDEX idx_user_id (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql1);
    echo "<div class='success'>✅ Payments table created successfully</div>";
    
    // Table 2: payment_verifications
    echo "<h3>Step 2: Creating Payment Verifications Table</h3>";
    $sql2 = "CREATE TABLE IF NOT EXISTS payment_verifications (
        id INT PRIMARY KEY AUTO_INCREMENT,
        payment_id INT NOT NULL,
        verification_code VARCHAR(50),
        verified_by_admin INT,
        verification_method ENUM('auto', 'manual', 'mobile_money', 'bank_transfer', 'cash') DEFAULT 'manual',
        verification_status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
        verification_date DATETIME,
        admin_notes TEXT,
        screenshot_url VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE CASCADE,
        FOREIGN KEY (verified_by_admin) REFERENCES users(id) ON DELETE SET NULL,
        INDEX idx_verification_status (verification_status),
        INDEX idx_payment_id (payment_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql2);
    echo "<div class='success'>✅ Payment verifications table created successfully</div>";
    
    // Table 3: payment_methods
    echo "<h3>Step 3: Creating Payment Methods Table</h3>";
    $sql3 = "CREATE TABLE IF NOT EXISTS payment_methods (
        id INT PRIMARY KEY AUTO_INCREMENT,
        method_name VARCHAR(50) NOT NULL,
        method_code VARCHAR(50) UNIQUE NOT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        requires_verification BOOLEAN DEFAULT FALSE,
        processing_fee DECIMAL(5,2) DEFAULT 0.00,
        icon_class VARCHAR(50),
        description TEXT,
        instructions TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql3);
    echo "<div class='success'>✅ Payment methods table created successfully</div>";
    
    // Insert default payment methods
    echo "<h3>Step 4: Inserting Default Payment Methods</h3>";
    $defaultMethods = [
        [
            'Cash on Delivery', 
            'cash_on_delivery', 
            TRUE, 
            FALSE, 
            0.00, 
            'fas fa-money-bill-wave', 
            'Pay when your order arrives at your doorstep. No online payment required.',
            'Pay with cash when the delivery person arrives. Please have exact change ready.'
        ],
        [
            'Mobile Money', 
            'mobile_money', 
            TRUE, 
            TRUE, 
            1.50, 
            'fas fa-mobile-alt', 
            'Pay via mobile money (M-Pesa, CBE Birr, TeleBirr, etc.). Requires verification.',
            '1. Send money to 0911-223344<br>2. Use order ID as reference<br>3. Upload screenshot after payment'
        ],
        [
            'Bank Transfer', 
            'bank_transfer', 
            TRUE, 
            TRUE, 
            0.00, 
            'fas fa-university', 
            'Direct bank transfer to our account. Requires manual verification.',
            'Bank: Commercial Bank of Ethiopia<br>Account: 1000-2345-6789<br>Name: Hara Delivery<br>Reference: Order ID'
        ],
        [
            'Credit/Debit Card', 
            'credit_card', 
            TRUE, 
            FALSE, 
            2.50, 
            'fas fa-credit-card', 
            'Pay securely with your Visa or MasterCard.',
            'Enter your card details securely. Your information is encrypted.'
        ],
        [
            'PayPal', 
            'paypal', 
            FALSE, 
            FALSE, 
            3.00, 
            'fab fa-paypal', 
            'Pay using your PayPal account (Coming Soon).',
            'Currently unavailable in Ethiopia. Coming soon for international orders.'
        ]
    ];
    
    $insertedMethods = 0;
    foreach ($defaultMethods as $method) {
        $stmt = $pdo->prepare("
            INSERT IGNORE INTO payment_methods 
            (method_name, method_code, is_active, requires_verification, processing_fee, icon_class, description, instructions) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        try {
            $stmt->execute($method);
            if ($stmt->rowCount() > 0) {
                $insertedMethods++;
                echo "<div class='success'>✅ Added: {$method[0]}</div>";
            }
        } catch (PDOException $e) {
            // Ignore duplicate errors due to INSERT IGNORE
        }
    }
    echo "<div class='success'>✅ {$insertedMethods} payment methods inserted</div>";
    
    // Insert sample payment data if we have orders and users
    if (!empty($sampleOrders) && !empty($sampleUsers)) {
        echo "<h3>Step 5: Inserting Sample Payment Data</h3>";
        
        // Sample payment data for demonstration
        $samplePayments = [
            // Format: [order_id, user_id, payment_method, payment_status, transaction_id, amount]
            [$sampleOrders[0]['id'] ?? 1, $sampleOrders[0]['user_id'] ?? 1, 'mobile_money', 'pending', 'MM-' . time() . '-001', $sampleOrders[0]['total_amount'] ?? 25.99],
            [$sampleOrders[1]['id'] ?? 2, $sampleOrders[1]['user_id'] ?? 2, 'cash_on_delivery', 'completed', 'CASH-' . time() . '-002', $sampleOrders[1]['total_amount'] ?? 18.50],
            [$sampleOrders[2]['id'] ?? 3, $sampleOrders[2]['user_id'] ?? 3, 'bank_transfer', 'pending', 'BT-' . time() . '-003', $sampleOrders[2]['total_amount'] ?? 32.75],
            [1, 1, 'credit_card', 'completed', 'CC-' . time() . '-004', 42.99],
            [2, 2, 'mobile_money', 'failed', 'MM-' . time() . '-005', 15.25]
        ];
        
        $insertedPayments = 0;
        foreach ($samplePayments as $payment) {
            // Check if order exists
            $checkOrder = $pdo->prepare("SELECT id FROM orders WHERE id = ?");
            $checkOrder->execute([$payment[0]]);
            
            if ($checkOrder->rowCount() > 0) {
                $stmt = $pdo->prepare("
                    INSERT IGNORE INTO payments 
                    (order_id, user_id, payment_method, payment_status, transaction_id, amount, payment_date, payment_details) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)
                ");
                
                $details = json_encode([
                    'customer_note' => 'Sample payment for testing',
                    'payment_channel' => 'website',
                    'ip_address' => '127.0.0.1'
                ]);
                
                try {
                    $stmt->execute([
                        $payment[0], 
                        $payment[1], 
                        $payment[2], 
                        $payment[3], 
                        $payment[4], 
                        $payment[5],
                        $details
                    ]);
                    $paymentId = $pdo->lastInsertId();
                    $insertedPayments++;
                    
                    echo "<div class='success'>✅ Added payment #{$paymentId}: Order #{$payment[0]} - {$payment[2]} - \${$payment[5]} - {$payment[3]}</div>";
                    
                    // For pending mobile_money/bank_transfer payments, add verification records
                    if (($payment[2] == 'mobile_money' || $payment[2] == 'bank_transfer') && $payment[3] == 'pending') {
                        $verifStmt = $pdo->prepare("
                            INSERT INTO payment_verifications 
                            (payment_id, verification_code, verification_method, verification_status, admin_notes) 
                            VALUES (?, ?, ?, 'pending', ?)
                        ");
                        $verifCode = 'VER' . rand(1000, 9999) . time();
                        $notes = "Payment requires manual verification. Method: {$payment[2]}";
                        $verifStmt->execute([$paymentId, $verifCode, $payment[2], $notes]);
                        echo "<div class='info'>   ↳ Added verification record (Status: pending)</div>";
                    }
                    
                    // For completed payments, add verification records
                    if ($payment[3] == 'completed') {
                        $verifStmt = $pdo->prepare("
                            INSERT INTO payment_verifications 
                            (payment_id, verification_code, verification_method, verification_status, verification_date, admin_notes) 
                            VALUES (?, ?, ?, 'verified', NOW(), ?)
                        ");
                        $verifCode = 'VER' . rand(1000, 9999) . time();
                        $notes = "Payment verified automatically. Method: {$payment[2]}";
                        $verifStmt->execute([$paymentId, $verifCode, $payment[2], $notes]);
                        echo "<div class='info'>   ↳ Added verification record (Status: verified)</div>";
                    }
                    
                } catch (PDOException $e) {
                    echo "<div class='warning'>⚠️ Skipped duplicate payment for Order #{$payment[0]}</div>";
                }
            } else {
                echo "<div class='warning'>⚠️ Order #{$payment[0]} not found. Skipping payment.</div>";
            }
        }
        
        echo "<div class='success'>✅ {$insertedPayments} sample payments inserted</div>";
    } else {
        echo "<div class='warning'>⚠️ No sample orders/users found. Skipping sample payment data.</div>";
        echo "<div class='info'>ℹ️ To test payments, first create some orders through your system.</div>";
    }
    
    // Display created data
    echo "<h3>Step 6: Verification - Display Created Data</h3>";
    
    // Check payment methods
    $methods = $pdo->query("SELECT * FROM payment_methods WHERE is_active = TRUE")->fetchAll();
    echo "<h4>Active Payment Methods:</h4>";
    echo "<table>";
    echo "<tr><th>ID</th><th>Method</th><th>Code</th><th>Fee</th><th>Verification Required</th><th>Status</th></tr>";
    foreach ($methods as $method) {
        echo "<tr>";
        echo "<td>{$method['id']}</td>";
        echo "<td><i class='{$method['icon_class']}'></i> {$method['method_name']}</td>";
        echo "<td>{$method['method_code']}</td>";
        echo "<td>\${$method['processing_fee']}</td>";
        echo "<td>" . ($method['requires_verification'] ? 'Yes' : 'No') . "</td>";
        echo "<td>" . ($method['is_active'] ? 'Active' : 'Inactive') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check payments
    $payments = $pdo->query("
        SELECT p.*, o.total_amount as order_total, u.name as customer_name 
        FROM payments p 
        LEFT JOIN orders o ON p.order_id = o.id 
        LEFT JOIN users u ON p.user_id = u.id 
        ORDER BY p.created_at DESC LIMIT 5
    ")->fetchAll();
    
    echo "<h4>Recent Payments (Sample):</h4>";
    if (!empty($payments)) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Order</th><th>Customer</th><th>Method</th><th>Amount</th><th>Status</th><th>Date</th></tr>";
        foreach ($payments as $payment) {
            echo "<tr>";
            echo "<td>{$payment['id']}</td>";
            echo "<td>#{$payment['order_id']}</td>";
            echo "<td>" . ($payment['customer_name'] ?? 'N/A') . "</td>";
            echo "<td>{$payment['payment_method']}</td>";
            echo "<td>\${$payment['amount']}</td>";
            echo "<td><span style='color: " . 
                 ($payment['payment_status'] == 'completed' ? 'green' : 
                  ($payment['payment_status'] == 'pending' ? 'orange' : 'red')) . 
                 "'>{$payment['payment_status']}</span></td>";
            echo "<td>" . date('M d, H:i', strtotime($payment['created_at'])) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<div class='info'>No payments found. Payments will appear when customers make orders.</div>";
    }
    
    // Summary statistics
    echo "<h3>Step 7: System Summary</h3>";
    $totalPayments = $pdo->query("SELECT COUNT(*) as count, SUM(amount) as total FROM payments")->fetch();
    $pendingPayments = $pdo->query("SELECT COUNT(*) as count FROM payments WHERE payment_status = 'pending'")->fetch();
    $completedPayments = $pdo->query("SELECT COUNT(*) as count FROM payments WHERE payment_status = 'completed'")->fetch();
    
    echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 20px 0;'>";
    echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;'>";
    echo "<div style='font-size: 2rem; color: #E85D04;'>{$totalPayments['count']}</div>";
    echo "<div>Total Payments</div>";
    echo "</div>";
    
    echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;'>";
    echo "<div style='font-size: 2rem; color: #28a745;'>\$" . number_format($totalPayments['total'] ?? 0, 2) . "</div>";
    echo "<div>Total Revenue</div>";
    echo "</div>";
    
    echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;'>";
    echo "<div style='font-size: 2rem; color: #ffc107;'>{$pendingPayments['count']}</div>";
    echo "<div>Pending Payments</div>";
    echo "</div>";
    
    echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;'>";
    echo "<div style='font-size: 2rem; color: #17a2b8;'>{$completedPayments['count']}</div>";
    echo "<div>Completed Payments</div>";
    echo "</div>";
    echo "</div>";
    
    echo "<div class='success' style='text-align: center; font-size: 1.2rem; padding: 20px;'>";
    echo "🎉 Payment System Setup Complete!";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='error'>❌ Error: " . $e->getMessage() . "</div>";
    echo "<div class='info'>Debug Info: " . $e->getTraceAsString() . "</div>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px; margin: 20px 0;'>";
echo "<a href='admin-payments.php' class='btn'><i class='fas fa-credit-card'></i> Go to Payment Admin Panel</a>";
echo "<a href='check_feedback.php' class='btn btn-secondary'><i class='fas fa-check'></i> Check System Status</a>";
echo "<a href='admin.php' class='btn' style='background: #17a2b8;'><i class='fas fa-cog'></i> Go to Main Admin</a>";
echo "<a href='index.php' class='btn btn-secondary'><i class='fas fa-home'></i> Go to Homepage</a>";
echo "</div>";

echo "<h3>Testing Instructions:</h3>";
echo "<ol>";
echo "<li>1. Create an order through the website</li>";
echo "<li>2. Payment will be recorded in the payments table</li>";
echo "<li>3. Go to <strong>admin-payments.php</strong> to manage payments</li>";
echo "<li>4. For mobile money/bank transfer, use verification system</li>";
echo "<li>5. Test different payment statuses (pending, completed, failed)</li>";
echo "</ol>";

echo "</div>"; // Close container
echo "</body></html>";
?>