<?php
$host = 'localhost';
$dbname = 'v3rdict_db';
$username = 'root'; // XAMPP default
$password = '';     // XAMPP default is blank

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>