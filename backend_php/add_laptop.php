<?php
require_once 'db.php';
session_start();

// Ensure only admins can access this script
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /Laptop_Review_System/frontend/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_laptop'])) {
    $brand = trim($_POST['brand']);
    $model = trim($_POST['model']);
    $specs = trim($_POST['specs']);
    $description = trim($_POST['description']);
    $image_path = trim($_POST['image_path']);

    // Set a fallback image if left blank
    if (empty($image_path)) {
        $image_path = "https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=500&q=80";
    }

    if (!empty($brand) && !empty($model)) {
        $stmt = $pdo->prepare("INSERT INTO laptops (brand, model, specs, Description, image_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$brand, $model, $specs, $description, $image_path]);
    }

    // Redirect back to the admin dashboard
    header("Location: /Laptop_Review_System/backend_php/admin_dashboard.php");
    exit();
}