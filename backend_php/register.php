<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($email) && !empty($password)) {
        // Securely hash the user's password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        // Default new registrations to a 'user' role
        $role = 'user'; 

        try {
            // Insert user into the users table
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $hashed_password, $role]);

            // Registration successful -> Fire alert and redirect to login page
            echo "<script>
                alert('Registration successful! Please login to review laptops.');
                window.location.href = '../frontend/login.html';
            </script>";
            exit;

        } catch (PDOException $e) {
            // Handle duplicate email or database issues gracefully
            echo "<script>
                alert('Error: Email or Username already exists!');
                window.location.href = '../frontend/register.html';
            </script>";
            exit;
        }
    }
}
?>