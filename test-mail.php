<?php
$to = "ephremsikor@gmail.com";
$subject = "Test Email";
$message = "If you get this, email works!";
$headers = "From: test@haradelivery.com";

if(mail($to, $subject, $message, $headers)) {
    echo "Email sent! Check your inbox.";
} else {
    echo "Email failed. Hosting might not support mail().";
}
?>