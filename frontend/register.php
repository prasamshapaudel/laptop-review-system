<?php
session_start();
require_once "../backend_php/db.php";

$message = "";
$class = "";

if (isset($_POST['register_submit'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($username && $email && $password) {
        try {
            // Check if email exists
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email=?");
            $stmt->execute([$email]);

            if ($stmt->fetchColumn() > 0) {
                $message = "This email is already registered!";
                $class = "error-banner";
            } else {
                // Securely hash the password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Insert user
                $stmt = $pdo->prepare("INSERT INTO users(username, email, password, role) VALUES(?,?,?,'user')");
                $stmt->execute([$username, $email, $hashedPassword]);

                $message = "Account created successfully! <a href='../frontend/login.html'>Login here</a>";
                $class = "success-banner";
            }
        } catch (PDOException $e) {
            $message = "Registration failed: " . $e->getMessage();
            $class = "error-banner";
        }
    } else {
        $message = "Please fill all fields.";
        $class = "error-banner";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .panel { background: #fff; padding: 25px; width: 350px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; cursor: pointer; }
        .error-banner { background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 10px; text-align: center; }
        .success-banner { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 10px; text-align: center; }
    </style>
</head>
<body>
    <div class="panel">
        <h2>Register</h2>
        <?php if($message) echo "<div class='$class'>$message</div>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register_submit">Register</button>
        </form>
<a href="/Laptop_Review_System/frontend/login.html" style="display:block; text-align:center; margin-top:10px;">Already have an account? Login</a>    </div>
</body>
</html>