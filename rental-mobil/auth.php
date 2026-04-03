<?php
session_start();
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        header('Location: index.php?error=empty_fields');
        exit();
    }

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Validasi password (hash atau plain text)
        $valid = false;

        if (password_verify($password, $user['password'])) {
            $valid = true;
        } else if ($password === $user['password']) {
            $valid = true;
        }

        if ($valid) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // Redirect by role
            if ($user['role'] == 'admin') {
                header('Location: admin/dashboard.php');
            } elseif ($user['role'] == 'user') {
                header('Location: user/beranda.php');
            } elseif ($user['role'] == 'owner') {
                header('Location: owner/kategori.php');
            }
            exit();
        } else {
            header('Location: index.php?error=invalid_credentials');
            exit();
        }
    } else {
        header('Location: index.php?error=user_not_found');
        exit();
    }
}
?>
