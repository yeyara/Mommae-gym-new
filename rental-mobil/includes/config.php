<?php
session_start();

// Database configuration
$host = 'localhost';
$dbname = 'rental_mobil';
$username = 'root';
$password = ''; // Biasanya kosong di Laragon

try {
    // Create connection
    $conn = new mysqli($host, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset
    $conn->set_charset("utf8");
    
} catch (Exception $e) {
    // Jika database tidak ada, create dummy session untuk testing
    if (isset($_POST['email']) && $_POST['email'] === 'admin@rental.com' && $_POST['password'] === 'password') {
        $_SESSION['user_id'] = 1;
        $_SESSION['user_name'] = 'Admin Rental';
        $_SESSION['user_email'] = 'admin@rental.com';
        header('Location: dashboard.php');
        exit();
    } else {
        die("Database error: " . $e->getMessage() . ". <br><br>Silakan buat database 'rental_mobil' di phpMyAdmin.");
    }
}
?>