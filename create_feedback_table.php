<?php
// create_feedback_table.php
require_once 'php/config.php';

$sql = "CREATE TABLE IF NOT EXISTS feedback (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    submitted_at DATETIME NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

try {
    // Check if table exists
    $checkTable = $pdo->query("SHOW TABLES LIKE 'feedback'");
    
    if ($checkTable->rowCount() == 0) {
        // Create table
        $pdo->exec($sql);
        echo "<h2>✅ Feedback Table Created Successfully!</h2>";
        echo "<p>The feedback table has been added to your database.</p>";
        
        // Test insert
        $test_sql = "INSERT INTO feedback (name, email, subject, message, submitted_at) 
                     VALUES ('Test User', 'test@example.com', 'Test Subject', 'This is a test feedback message', NOW())";
        $pdo->exec($test_sql);
        echo "<p>✅ Test feedback entry added.</p>";
    } else {
        echo "<h2>✅ Feedback Table Already Exists</h2>";
        
        // Check if we need to add missing columns
        $columns = $pdo->query("DESCRIBE feedback")->fetchAll(PDO::FETCH_COLUMN);
        
        // Add missing columns if needed
        $requiredColumns = [
            'ip_address' => "ALTER TABLE feedback ADD COLUMN ip_address VARCHAR(45) AFTER submitted_at",
            'user_agent' => "ALTER TABLE feedback ADD COLUMN user_agent TEXT AFTER ip_address",
            'is_read' => "ALTER TABLE feedback ADD COLUMN is_read BOOLEAN DEFAULT FALSE AFTER user_agent"
        ];
        
        foreach ($requiredColumns as $column => $alterSql) {
            if (!in_array($column, $columns)) {
                $pdo->exec($alterSql);
                echo "<p>✅ Added missing column: $column</p>";
            }
        }
        
        // Count existing feedback
        $count = $pdo->query("SELECT COUNT(*) as count FROM feedback")->fetch();
        echo "<p>📊 Existing feedback entries: " . $count['count'] . "</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2>❌ Error</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='check_feedback.php'>Check Feedback System</a></p>";
echo "<p><a href='admin-feedback.php'>Go to Admin Feedback</a></p>";
echo "<p><a href='index.php'>Go to Homepage</a></p>";
?>