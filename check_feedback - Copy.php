<?php
// check_feedback.php - Enhanced version
require_once 'php/config.php';

echo "<!DOCTYPE html><html><head><title>Feedback System Check</title>";
echo "<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    .success { color: green; }
    .error { color: red; }
    .info { color: blue; }
    .test-box { border: 1px solid #ccc; padding: 15px; margin: 10px 0; }
</style></head><body>";
echo "<h2>📊 Feedback System Diagnostics</h2>";

try {
    // Check database connection
    echo "<p class='info'>🔌 Checking database connection...</p>";
    $pdo->query("SELECT 1");
    echo "<p class='success'>✅ Database connection successful</p>";
    
    // Check if feedback table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'feedback'");
    if ($stmt->rowCount() > 0) {
        echo "<p class='success'>✅ Feedback table exists</p>";
        
        // Check table structure
        echo "<p class='info'>📋 Checking table structure...</p>";
        $columns = $pdo->query("DESCRIBE feedback")->fetchAll();
        
        echo "<div class='test-box'><h3>Table Structure:</h3><ul>";
        foreach ($columns as $col) {
            echo "<li><strong>{$col['Field']}</strong> - {$col['Type']} ({$col['Null']})</li>";
        }
        echo "</ul></div>";
        
        // Count feedback
        $count = $pdo->query("SELECT COUNT(*) as count FROM feedback")->fetch();
        echo "<p class='info'>📊 Total feedback entries: " . $count['count'] . "</p>";
        
        // Show recent feedback
        $recent = $pdo->query("SELECT * FROM feedback ORDER BY id DESC LIMIT 5")->fetchAll();
        if ($recent) {
            echo "<div class='test-box'><h3>Most Recent Feedback:</h3>";
            foreach ($recent as $fb) {
                echo "<div style='border-bottom:1px solid #eee; padding:10px; margin:5px 0;'>";
                echo "<strong>{$fb['name']}</strong> ({$fb['email']})<br>";
                echo "<strong>Subject:</strong> {$fb['subject']}<br>";
                echo "<strong>Message:</strong> " . substr($fb['message'], 0, 100) . "...<br>";
                echo "<small><strong>Date:</strong> {$fb['submitted_at']} | <strong>Read:</strong> " . ($fb['is_read'] ? 'Yes' : 'No') . "</small>";
                echo "</div>";
            }
            echo "</div>";
        } else {
            echo "<p class='info'>ℹ️ No feedback entries found in database</p>";
        }
        
        // Test insert
        echo "<div class='test-box'><h3>Test Form Submission:</h3>";
        echo "<form action='php/process_feedback.php' method='POST' style='background:#f9f9f9; padding:15px;'>";
        echo "<input type='text' name='name' placeholder='Test Name' value='Test User' required><br><br>";
        echo "<input type='email' name='email' placeholder='test@example.com' value='test@example.com' required><br><br>";
        echo "<select name='subject' required><option value='test'>Test Subject</option></select><br><br>";
        echo "<textarea name='message' placeholder='Test message' required>This is a test feedback message</textarea><br><br>";
        echo "<button type='submit'>Submit Test Feedback</button>";
        echo "</form></div>";
        
    } else {
        echo "<p class='error'>❌ Feedback table does NOT exist</p>";
        echo "<p><a href='create_feedback_table.php' style='background:#E85D04; color:white; padding:10px; text-decoration:none;'>Create Feedback Table</a></p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>🔗 Test Links:</h3>";
echo "<ul>";
echo "<li><a href='index.php'>🏠 Homepage (with feedback form)</a></li>";
echo "<li><a href='admin-feedback.php'>📋 Admin Feedback Panel</a></li>";
echo "<li><a href='admin.php'>⚙️ Main Admin Panel</a></li>";
echo "<li><a href='create_feedback_table.php'>🗄️ Create/Migrate Feedback Table</a></li>";
echo "</ul>";

echo "</body></html>";
?>