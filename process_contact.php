<?php
session_start();
require 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $stmt = $pdo->prepare("INSERT INTO inquiries (name, email, subject, message) VALUES (?, ?, ?, ?)");
    
    if ($stmt->execute([$name, $email, $subject, $message])) {
        $_SESSION['toast_msg'] = "TRANSMISSION SUCCESSFUL. SAVED TO DATABASE.";
    } else {
        $_SESSION['toast_msg'] = "SYSTEM ERROR. TRANSMISSION FAILED.";
    }
    
    header("Location: contact.php");
    exit();
}
?>