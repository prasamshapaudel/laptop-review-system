<?php
require_once 'db.php';
session_start();

// Only destroy the session if the user explicitly clicks the Logout link
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header("Location: /Laptop_Review_System/backend_php/index.php");
    exit();
}

// 1. Fetch raw array from database
$laptops = $pdo->query("SELECT * FROM laptops ORDER BY id DESC")->fetchAll();

// 2. FORCE CUSTOM SORT ORDER: Dell, HP, Asus, Acer, Apple, Lenovo, Xiaomi, MSI
$custom_brand_order = ['dell', 'hp', 'asus', 'acer', 'apple', 'lenovo', 'xiaomi', 'msi'];

usort($laptops, function($a, $b) use ($custom_brand_order) {
    $brandA = isset($a['brand']) ? strtolower(trim($a['brand'])) : '';
    $brandB = isset($b['brand']) ? strtolower(trim($b['brand'])) : '';

    $posA = array_search($brandA, $custom_brand_order);
    $posB = array_search($brandB, $custom_brand_order);

    if ($posA === false) return 1;
    if ($posB === false) return -1;

    return $posA - $posB;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laptop Reviews - Showroom Catalog</title>
    <style>
        :root { --primary: #1a365d; --secondary: #2b6cb0; --bg: #f7fafc; --text: #2d3748; --border: #e2e8f0; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: var(--bg); color: var(--text); padding-bottom: 4rem; }
        
        header { background-color: var(--primary); color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        nav { display: flex; align-items: center; gap: 1rem; }
        nav a { color: white; text-decoration: none; font-weight: 600; padding: 0.4rem 1rem; border-radius: 4px; }
        
        .container { max-width: 1400px; margin: 2rem auto; padding: 0 1rem; }
        .catalog-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 20px; 
        }
        
        .laptop-card { 
            background: white; 
            border: 1px solid var(--border); 
            border-radius: 8px; 
            display: flex; 
            flex-direction: column; 
            transition: transform 0.2s;
            overflow: hidden; 
        }
        
        .image-wrapper { 
            width: 100%; 
            height: 200px; 
            overflow: hidden; 
        }
        .image-wrapper img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
        }
        
        .card-content { 
            padding: 1rem; 
            flex-grow: 1; 
            display: flex; 
            flex-direction: column;
            word-wrap: break-word; 
            word-break: break-word;
            min-width: 0;
        }
        .stars { color: #ecc94b; font-weight: bold; }
        
        /* Box container for the reviews section */
        .reviews-section-box { 
            margin-top: auto; 
            padding: 0.8rem; 
            border: 1px solid var(--border); 
            background-color: #f8fafc; 
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        .review-title-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #2b6cb0;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }
        .review-title-label:hover {
            color: #1a365d;
            text-decoration: underline;
        }
        .review-form { margin-top: 1rem; display: flex; flex-direction: column; gap: 0.5rem; }
    </style>
</head>
<body>

    <header>
        <h1>Laptop Reviews</h1>
        <nav>
    <nav>
    <a href="/Laptop_Review_System/backend_php/index.php">Home</a>
     <?php if(isset($_SESSION['user_id'])): ?>
        <a href="/Laptop_Review_System/backend_php/index.php?action=logout" style="background:#e53e3e;">Logout</a>
    <?php else: ?>
        <a href="/Laptop_Review_System/frontend/login.html">Login</a>
    <?php endif; ?>
    <a href="/Laptop_Review_System/frontend/about.html">About</a>
    <a href="/Laptop_Review_System/frontend/contact.html">Contact</a>
</nav>
</nav>
        </nav>
    </header>

    <div class="container">
        <div class="catalog-grid">
            
            <?php foreach($laptops as $laptop): 
                // Fetch reviews logic
                $rev_stmt = $pdo->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.laptop_id = ? ORDER BY r.id DESC");
                $rev_stmt->execute([$laptop['id']]); 
                $reviews = $rev_stmt->fetchAll();
                $avg = count($reviews) ? round(array_sum(array_column($reviews, 'rating')) / count($reviews), 1) : 0;
                $img_src = !empty($laptop['image_path']) ? htmlspecialchars($laptop['image_path']) : "https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=500&q=80";
            ?>
                <div class="laptop-card">
                    <div class="image-wrapper">
                        <img src="<?php echo $img_src; ?>" alt="Laptop">
                    </div>
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($laptop['brand']); ?></h3>
                        <p style="color:#4a5568; margin-bottom:12px; font-weight: 500;"><?php echo htmlspecialchars($laptop['model']); ?></p>
                        
                        <p style="font-size: 0.85rem; font-weight: 600; color: #2d3748; margin-bottom: 8px; line-height: 1.4; display: block; width: 100%;">
                            <?php 
                            $raw_specs = $laptop['specs'] ?? $laptop['specifications'] ?? 'Specs not listed';
                            echo nl2br(htmlspecialchars(str_replace(', ', ",\n", $raw_specs))); 
                            ?>
                        </p>

                        <p style="font-size: 0.85rem; color: #718096; margin-bottom: 12px; font-style: italic; line-height: 1.4;">
                            <?php echo htmlspecialchars($laptop['Description'] ?? $laptop['description'] ?? 'No description available.'); ?>
                        </p>

                        <div style="margin-bottom: 2px;">
                            <span class="stars"><?php echo str_repeat('★', round($avg)) . str_repeat('☆', 5-round($avg)); ?></span>
                        </div>

                        <p style="font-size: 0.85rem; font-weight: 600; color: #4a5568; margin-bottom: 14px;">
                            rating: <?php echo $avg; ?>/5
                        </p>
                        
                        <div class="reviews-section-box">
                            <a href="/Laptop_Review_System/backend_php/view_reviews.php?laptop_id=<?php echo $laptop['id']; ?>" style="text-decoration: none;">
                                <div class="review-title-label" style="cursor: pointer;">
                                    View Reviews
                                </div>
                            </a>

                            <?php if (count($reviews) > 0): ?>
                                <?php foreach(array_slice($reviews, 0, 2) as $r): ?>
                                    <div style="font-size:0.8rem; margin-bottom:6px; border-bottom:1px solid #edf2f7; padding-bottom:4px; color:#4a5568;">
                                        <strong><?php echo htmlspecialchars($r['username'] ?? 'Anonymous'); ?>:</strong> 
                                        "<?php echo htmlspecialchars($r['review_text'] ?? $r['comment'] ?? ''); ?>"
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div style="font-size:0.8rem; color:#a0aec0;">No reviews yet.</div>
                            <?php endif; ?>
                        </div>

                        <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] !== 'admin'): ?>
                            <form method="POST" action="/Laptop_Review_System/backend_php/submit_review.php" class="review-form">
                                <input type="hidden" name="laptop_id" value="<?php echo $laptop['id']; ?>">
                                
                                <select name="rating" required>
                                    <option value="" disabled selected>Select Rating...</option>
                                    <option value="5">5 ★★★★★</option>
                                    <option value="4">4 ★★★★</option>
                                    <option value="3">3 ★★★</option>
                                    <option value="2">2 ★★</option>
                                    <option value="1">1 ★</option>
                                </select>
                                
                                <input type="text" name="review_text" placeholder="Write your laptop review here..." required autocomplete="off">
                                <button type="submit" name="review_submit">Submit Review</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>