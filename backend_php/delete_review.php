<?php
session_start();
require_once "db.php";

// Security: Only allow admins to delete
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

// Get the review ID from the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$id]);
}

// Send them back to the admin dashboard
header("Location: ../frontend/admin.php");
exit;
?>