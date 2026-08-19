<?php
session_start();
require_once "db.php"; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $selected_role = $_POST['role'] ?? 'user';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 1. Verify Password
    if ($user && password_verify($password, $user['password'])) {
        
        // 2. STRICT ROLE CHECK: Database role must match selected form role
        if ($user['role'] !== $selected_role) {
            echo "<script>alert('Error: You are registered as a " . $user['role'] . ", not a " . $selected_role . ".'); window.location.href = '../frontend/login.html';</script>";
            exit;
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        if ($user['role'] === 'admin') {
            header("Location: ../frontend/admin.php");
        } else {
            header("Location: ../backend_php/index.php");
        }
        exit;
    } else {
        echo "<script>alert('Register Your Account First.'); window.location.href = '../frontend/login.html';</script>";
        exit;
    }
}
?>