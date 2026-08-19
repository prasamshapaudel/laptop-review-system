<?php
require_once 'db.php';

$laptop_id = $_GET['laptop_id'] ?? 0;

// 1. Fetch laptop details
$stmt = $pdo->prepare("SELECT * FROM laptops WHERE id = ?");
$stmt->execute([$laptop_id]);
$laptop = $stmt->fetch(PDO::FETCH_ASSOC);

// 2. Fetch reviews
$reviews_stmt = $pdo->prepare("SELECT * FROM reviews WHERE laptop_id = ? ORDER BY id DESC");
$reviews_stmt->execute([$laptop_id]);
$reviews = $reviews_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reviews</title>
    <style>
        /* Simple layout setups */
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            background-color: #f7fafc; 
            color: #2d3748; 
            padding: 40px 20px;
        }
        .container { 
            max-width: 700px; 
            margin: 0 auto; 
            background: #ffffff; 
            padding: 25px; 
            border: 1px solid #e2e8f0; 
            border-radius: 8px; 
        }
        h1 { font-size: 1.6rem; color: #1a365d; margin-bottom: 10px; }
        
        /* Clean back button */
        .back-btn { 
            display: inline-block; 
            color: #2b6cb0; 
            text-decoration: none; 
            font-weight: bold; 
            margin-bottom: 20px; 
        }
        .back-btn:hover { text-decoration: underline; }
        
        hr { border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0; }

        /* Review entry boxes */
        .review-card { 
            border: 1px solid #e2e8f0; 
            padding: 15px; 
            margin-bottom: 15px; 
            border-radius: 6px; 
            background: #f8fafc;
        }
        .rating { color: #ecc94b; font-weight: bold; margin-bottom: 5px; }
        .text { color: #4a5568; line-height: 1.5; }
    </style>
</head>
<body>

<div class="container">
    <a href="/Laptop_Review_System/backend_php/index.php" class="back-btn">&larr; Back to Catalog</a>

    <?php if ($laptop): ?>
        <h1>Reviews for <?php echo htmlspecialchars($laptop['brand'] . ' ' . $laptop['model']); ?></h1>
        <hr>

        <?php if (count($reviews) > 0): ?>
            <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <div class="rating">
                        Rating: <?php echo str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']); ?>
                    </div>
                    <p class="text">"<?php echo htmlspecialchars($review['review_text'] ?? $review['comment'] ?? ''); ?>"</p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: #a0aec0;">No reviews yet for this laptop.</p>
        <?php endif; ?>

    <?php else: ?>
        <h1>Laptop Not Found</h1>
        <p>The laptop you are looking for does not exist.</p>
    <?php endif; ?>
</div>

</body>
</html>