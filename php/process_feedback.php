<?php
// php/process_feedback.php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($message)) $errors[] = "Message is required";
    
    if (empty($errors)) {
        try {
            // Save to database
            $stmt = $pdo->prepare("
                INSERT INTO feedback (name, email, subject, message, submitted_at, ip_address, user_agent) 
                VALUES (?, ?, ?, ?, NOW(), ?, ?)
            ");
            $stmt->execute([$name, $email, $subject, $message, $ip_address, $user_agent]);
            
            $_SESSION['feedback_success'] = "Thank you for your feedback!";
            $_SESSION['old_input'] = []; // Clear old input
        } catch (PDOException $e) {
            $errors[] = "Error saving feedback: " . $e->getMessage();
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['feedback_errors'] = $errors;
        $_SESSION['old_input'] = [
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message
        ];
    }
    
    header("Location: ../index.php");
    exit();
} else {
    header("Location: ../index.php");
    exit();
}
?>