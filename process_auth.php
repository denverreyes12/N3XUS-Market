<?php
session_start();
require 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $email = trim($_POST['email']);
    
    // Safely get password (the 'forgot' form doesn't send a password, so this prevents errors)
    $password = $_POST['password'] ?? '';

    // --- 1. REGISTER LOGIC ---
    if ($action == 'register') {
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$first_name, $last_name, $email, $hashed_password]);
            
            // Automatically log them in after registering
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_fname'] = strtoupper($first_name); // Save name for the "HI, NAME" header
            $_SESSION['toast_msg'] = "REGISTRATION SUCCESSFUL. WELCOME TO V3RDICT.";
            
            header("Location: index.php");
            exit();
        } catch(PDOException $e) {
            $_SESSION['toast_msg'] = "ERROR: EMAIL ALREADY REGISTERED.";
            header("Location: auth.php");
            exit();
        }
    } 
    
    // --- 2. LOGIN LOGIC ---
    elseif ($action == 'login') {
        $stmt = $pdo->prepare("SELECT id, first_name, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_fname'] = strtoupper($user['first_name']); // Save name for header
            $_SESSION['toast_msg'] = "LOGIN SUCCESSFUL. WELCOME BACK.";
        } else {
            $_SESSION['toast_msg'] = "ACCESS DENIED. INVALID CREDENTIALS.";
        }
        
        $referrer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: " . $referrer);
        exit();
    }
    
    // --- 3. FORGOT PASSWORD LOGIC ---
    elseif ($action == 'forgot') {
        // Simulates the email reset process for XAMPP environments
        $_SESSION['toast_msg'] = "IF YOUR EMAIL EXISTS, A RESET LINK HAS BEEN SENT.";
        header("Location: auth.php"); // Bounce back to the auth page
        exit();
    }
}
?>