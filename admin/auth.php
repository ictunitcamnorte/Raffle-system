<?php
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple authentication (in production, use secure methods)
    // Use hashed password and session checks
    $admin_user = 'admin';
    $admin_pass_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // Hash for 'password'

    if ($username === $admin_user && password_verify($password, $admin_pass_hash)) {
        $_SESSION['admin'] = true;
        header('Location: index.php');
        exit;
    } else {
        // Redirect back to login with error message
        header('Location: login.php?error=Invalid credentials.');
        exit;
    }
}
?>
