<?php
// admin-feedback.php - FIXED VERSION (Database)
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
    if ($_GET['action'] == 'mark_read' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $pdo->prepare("UPDATE feedback SET is_read = TRUE WHERE id = ?");
        $stmt->execute([$id]);
    } elseif ($_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $pdo->prepare("DELETE FROM feedback WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: admin-feedback.php");
    exit();
}

// Fetch feedback from database
try {
    $stmt = $pdo->query("
        SELECT * FROM feedback 
        ORDER BY submitted_at DESC, created_at DESC
    ");
    $feedbacks = $stmt->fetchAll();
} catch (PDOException $e) {
    $feedbacks = [];
    $error = "Error loading feedback: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Admin - Hara Delivery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="Asset/Css/style.css">
    <style>
        .feedback-list { display: grid; gap: 20px; margin-top: 30px; }
        .feedback-card { 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            border-left: 4px solid #007bff;
            position: relative;
        }
        .feedback-card.unread { 
            border-left-color: #dc3545;
            background: #fff5f5;
        }
        .feedback-header { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .feedback-meta { color: #666; font-size: 0.9rem; margin-top: 5px; }
        .feedback-message { 
            line-height: 1.6; 
            margin: 15px 0; 
            padding: 15px; 
            background: #f8f9fa; 
            border-radius: 5px; 
        }
        .btn { 
            display: inline-block; 
            padding: 8px 15px; 
            background: #E85D04; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
            margin: 5px;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
        }
        .btn-secondary { background: #6c757d; }
        .btn-success { background: #28a745; }
        .btn-danger { background: #dc3545; }
        .btn-info { background: #17a2b8; }
        .empty-state { 
            text-align: center; 
            padding: 60px 20px; 
            background: white; 
            border-radius: 8px; 
            margin: 40px 0;
        }
        .empty-state i { font-size: 4rem; color: #ddd; margin-bottom: 20px; }
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            margin-left: 10px;
        }
        .status-unread { background: #dc3545; color: white; }
        .status-read { background: #28a745; color: white; }
        .feedback-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #E85D04;
            display: block;
        }
    </style>
</head>
<body>
    <?php include('Includes/header.php'); ?>
    
    <section class="admin-section">
        <div class="container">
            <a href="admin.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Admin Panel</a>
            <a href="?refresh=1" class="btn btn-info"><i class="fas fa-sync-alt"></i> Refresh</a>
            
            <div class="admin-header">
                <h1><i class="fas fa-comments"></i> Customer Feedback - Admin Panel</h1>
                <p>View and manage all customer feedback submissions</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Feedback Statistics -->
            <?php 
            $total_feedbacks = count($feedbacks);
            $unread_count = 0;
            $today_count = 0;
            $today = date('Y-m-d');
            
            foreach ($feedbacks as $fb) {
                if (!$fb['is_read']) $unread_count++;
                if (date('Y-m-d', strtotime($fb['submitted_at'])) === $today) $today_count++;
            }
            ?>
            
            <div class="admin-stats">
                <div class="stat-card">
                    <span class="stat-number"><?php echo $total_feedbacks; ?></span>
                    <h3>Total Feedback</h3>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $unread_count; ?></span>
                    <h3>Unread Feedback</h3>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $today_count; ?></span>
                    <h3>Today's Feedback</h3>
                </div>
                <div class="stat-card">
                    <span class="stat-number">
                        <?php 
                        $unique_emails = [];
                        foreach ($feedbacks as $fb) {
                            $unique_emails[$fb['email']] = true;
                        }
                        echo count($unique_emails); 
                        ?>
                    </span>
                    <h3>Unique Users</h3>
                </div>
            </div>

            <?php if (empty($feedbacks)): ?>
                <div class="empty-state">
                    <i class="fas fa-comments"></i>
                    <h2>No Feedback Yet</h2>
                    <p>No feedback has been submitted yet.</p>
                    <p>Customers can submit feedback from the homepage.</p>
                    <a href="index.php" class="btn">Go to Homepage</a>
                    <a href="check_feedback.php" class="btn btn-secondary">Check System</a>
                </div>
            <?php else: ?>
                <div class="orders-table-container">
                    <h2>All Customer Feedback (<?php echo $total_feedbacks; ?>)</h2>
                    <?php if ($unread_count > 0): ?>
                        <p style="color: #dc3545; font-weight: bold;">
                            <i class="fas fa-exclamation-circle"></i> 
                            You have <?php echo $unread_count; ?> unread feedback message(s)
                        </p>
                    <?php endif; ?>
                    
                    <div class="feedback-list">
                        <?php foreach ($feedbacks as $feedback): ?>
                        <div class="feedback-card <?php echo $feedback['is_read'] ? '' : 'unread'; ?>">
                            <div class="feedback-header">
                                <div>
                                    <h3>
                                        <?php echo htmlspecialchars($feedback['name']); ?>
                                        <span class="status-badge status-<?php echo $feedback['is_read'] ? 'read' : 'unread'; ?>">
                                            <?php echo $feedback['is_read'] ? 'READ' : 'NEW'; ?>
                                        </span>
                                    </h3>
                                    <div class="feedback-meta">
                                        <i class="fas fa-envelope"></i> 
                                        <?php echo htmlspecialchars($feedback['email']); ?>
                                        | 
                                        <i class="fas fa-tag"></i> 
                                        <?php echo htmlspecialchars($feedback['subject']); ?>
                                        | 
                                        <i class="fas fa-clock"></i> 
                                        <?php echo date('M j, Y g:i A', strtotime($feedback['submitted_at'])); ?>
                                        <?php if ($feedback['ip_address']): ?>
                                        | 
                                        <i class="fas fa-globe"></i> 
                                        <?php echo htmlspecialchars($feedback['ip_address']); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="feedback-message">
                                <strong>Message:</strong><br>
                                <?php echo nl2br(htmlspecialchars($feedback['message'])); ?>
                            </div>
                            
                            <div class="feedback-actions">
                                <a href="mailto:<?php echo htmlspecialchars($feedback['email']); ?>" class="btn btn-info">
                                    <i class="fas fa-reply"></i> Reply via Email
                                </a>
                                
                                <?php if (!$feedback['is_read']): ?>
                                <a href="?action=mark_read&id=<?php echo $feedback['id']; ?>" class="btn btn-success">
                                    <i class="fas fa-check"></i> Mark as Read
                                </a>
                                <?php else: ?>
                                <a href="?action=mark_unread&id=<?php echo $feedback['id']; ?>" class="btn btn-secondary">
                                    <i class="fas fa-envelope"></i> Mark as Unread
                                </a>
                                <?php endif; ?>
                                
                                <a href="?action=delete&id=<?php echo $feedback['id']; ?>" 
                                   class="btn btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this feedback?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                                
                                <button class="btn" onclick="copyToClipboard(this, '<?php echo htmlspecialchars(addslashes($feedback['email'])); ?>')">
                                    <i class="fas fa-copy"></i> Copy Email
                                </button>
                            </div>
                            
                            <?php if ($feedback['user_agent']): ?>
                            <div style="margin-top: 10px; font-size: 0.8rem; color: #666;">
                                <i class="fas fa-info-circle"></i> 
                                User Agent: <?php echo htmlspecialchars(substr($feedback['user_agent'], 0, 100)); ?>...
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
    function copyToClipboard(button, email) {
        navigator.clipboard.writeText(email).then(function() {
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i> Copied!';
            button.style.background = '#28a745';
            
            setTimeout(function() {
                button.innerHTML = originalText;
                button.style.background = '';
            }, 2000);
        });
    }
    
    // Auto-refresh every 60 seconds
    setTimeout(function() {
        location.reload();
    }, 60000);
    </script>
</body>
</html>