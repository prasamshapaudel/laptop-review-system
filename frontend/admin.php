<?php
session_start();
require_once "../backend_php/db.php";

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* CSS Styling */
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        
        h1 { color: #1a365d; margin-top: 0; }
        .logout-btn { 
            display: inline-block; background-color: #e53e3e; color: white; padding: 8px 16px; 
            border-radius: 5px; text-decoration: none; font-weight: bold; margin-bottom: 20px; 
        }
        .logout-btn:hover { background-color: #c53030; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #1a365d; color: white; padding: 15px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        tr:nth-child(even) { background-color: #f8fafc; }
        tr:hover { background-color: #edf2f7; }
    </style>
</head>
<body>
    <style>
    .admin-form-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 20px;
        border-radius: 8px;
        max-width: 600px;
        margin: 20px 0 40px 0;
    }
    .form-group {
        margin-bottom: 12px;
        display: flex;
        flex-direction: column;
    }
    .form-group label {
        font-size: 0.85rem;
        font-weight: bold;
        color: #4a5568;
        margin-bottom: 4px;
    }
    .form-group input, .form-group textarea {
        padding: 8px;
        border: 1px solid #cbd5e0;
        border-radius: 4px;
        font-family: inherit;
        font-size: 0.9rem;
    }
    .admin-submit-btn {
        background-color: #2b6cb0;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 4px;
        font-weight: bold;
        cursor: pointer;
    }
    .admin-submit-btn:hover {
        background-color: #1a365d;
    }
</style>

<div class="admin-form-box">
    <h2 style="font-size: 1.3rem; margin-bottom: 15px; color: #1a365d;">Add New Laptop to Showroom</h2>
    
    <form action="/Laptop_Review_System/backend_php/add_laptop.php" method="POST">
        <div class="form-group">
            <label>Brand Name</label>
            <input type="text" name="brand" placeholder="e.g., Dell, HP, Apple" required autocomplete="off">
        </div>
        
        <div class="form-group">
            <label>Model Designation</label>
            <input type="text" name="model" placeholder="e.g., XPS 13, Pavilion, MacBook Pro" required autocomplete="off">
        </div>
        
        <div class="form-group">
            <label>Specifications (Comma Separated)</label>
            <input type="text" name="specs" placeholder="e.g., 16GB RAM, 512GB SSD, Intel i7" autocomplete="off">
        </div>
        
        <div class="form-group">
            <label>Product Description</label>
            <textarea name="description" rows="3" placeholder="Write a short summary statement about this device..."></textarea>
        </div>
        
        <div class="form-group">
            <label>Image URL Path (Optional)</label>
            <input type="text" name="image_path" placeholder="Leave blank to use default showroom placeholder image" autocomplete="off">
        </div>
        
        <button type="submit" name="add_laptop" class="admin-submit-btn">Save Laptop to Catalog</button>
    </form>
</div>

    <div class="container">
        <h1>Admin Dashboard</h1>
        <a href="../backend_php/logout.php" class="logout-btn">Logout</a>
        
        <h2>Laptop Catalog Inventory</h2>
        <table>
            <thead>
                <tr>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Specs</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetching data from database
                $stmt = $pdo->query("SELECT * FROM laptops");
                
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    // Using exact case for your column names:
                    $brand = $row['brand'] ?? 'N/A';
                    $model = $row['model'] ?? 'N/A';
                    $specs = $row['specs'] ?? 'N/A';
                    $desc  = $row['Description'] ?? 'No description available'; 
                    
                    echo "<tr>
                        <td>" . htmlspecialchars($brand) . "</td>
                        <td>" . htmlspecialchars($model) . "</td>
                        <td>" . htmlspecialchars($specs) . "</td>
                        <td>" . htmlspecialchars($desc) . "</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <h2 style="margin-top: 40px;">User Reviews Management</h2>
<table>
    <thead>
        <tr>
            <th>User ID</th>
            <th>Laptop ID</th>
            <th>Rating</th>
            <th>Review</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Fetch reviews from the database
        // Note: Replace 'reviews' with your actual table name if it's different
        $stmt = $pdo->query("SELECT * FROM reviews");
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                <td>" . htmlspecialchars($row['user_id']) . "</td>
                <td>" . htmlspecialchars($row['laptop_id']) . "</td>
                <td>" . htmlspecialchars($row['rating']) . "</td>
                <td>" . htmlspecialchars($row['review_text']) . "</td>
                <td>
                    <a href='../backend_php/delete_review.php?id={$row['id']}' 
                       onclick='return confirm(\"Are you sure you want to delete this review?\");'
                       style='color: #e53e3e; font-weight: bold; text-decoration: none;'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>