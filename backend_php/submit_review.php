<?php
require_once 'db.php';
session_start();
// Force-reset session if it's stuck on the old invalid ID
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == 777) {
    unset($_SESSION['user_id']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $laptop_id = intval($_POST['laptop_id']);
    $rating = intval($_POST['rating']);
    $review_text = trim($_POST['review_text']);

    // REPLACE '2' WITH THE ID YOU FOUND IN STEP 1
    // Use the ID from the session, or default to 2 (test_user) if session is missing
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 2;

    try {
        // Verify the user exists before inserting
        $checkUser = $pdo->prepare("SELECT id FROM users WHERE id = ?");
        $checkUser->execute([$user_id]);
        
        if ($checkUser->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO reviews (laptop_id, user_id, rating, review_text, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$laptop_id, $user_id, $rating, $review_text]);
            header("Location: /Laptop_Review_System/backend_php/index.php");
        } else {
            die("Error: The User ID '$user_id' does not exist in your users table.");
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}
?>