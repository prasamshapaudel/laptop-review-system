<?php
// admin_reviews.php
require_once __DIR__ . '/../backend_php/db.php';

// --- DELETION LOGIC ---
// This checks if a "delete_id" was clicked in the URL link query string
if (isset($_GET['delete_id'])) {
    try {
        $delete_id = $_GET['delete_id'];
        
        // Prepare a simple SQL query to delete the matching review entry
        $delete_stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        $delete_stmt->execute([$delete_id]);
        
        // FIXED: Redirect securely back to admin_reviews.php instead of admin_reviews_view.php
        header("Location: admin_reviews.php");
        exit;
    } catch (PDOException $e) {
        echo "<script>alert('Failed to delete review entry.');</script>";
    }
}
// --- END DELETION LOGIC ---

try {
    // Added "r.id" to pull the unique reference number from the database for each review row
    $query = "SELECT r.id, r.rating, r.review_text, u.username, l.brand, l.model 
              FROM reviews r 
              LEFT JOIN users u ON r.user_id = u.id 
              LEFT JOIN laptops l ON r.laptop_id = l.id 
              ORDER BY r.created_at DESC";
    
    $reviews = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);

    echo "<h3>User Review Logs</h3>";
    foreach ($reviews as $row) {
        echo "<div style='border-bottom:1px solid #ccc; margin-bottom:10px; padding-bottom:10px;'>
                <p><b>User:</b> " . htmlspecialchars($row['username']) . "<br>
                <b>Laptop:</b> " . htmlspecialchars($row['brand']) . " " . htmlspecialchars($row['model']) . "<br>
                <b>Rating:</b> " . htmlspecialchars($row['rating']) . "/5<br>
                <b>Comment:</b> " . htmlspecialchars($row['review_text']) . "</p>
                
                <a href='admin_reviews.php?delete_id=" . $row['id'] . "' 
                   onclick='return confirm(\"Are you sure you want to delete this review permanently?\")' 
                   style='color: #e53e3e; font-weight: bold; text-decoration: none; font-size: 0.9rem;'>
                   [Delete Review]
                </a>
              </div>";
    }
} catch (PDOException $e) {
    echo "Could not load reviews.";
}
?>