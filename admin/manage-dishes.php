<?php
require_once '../config/db.php';
$message = "";

// 1. FETCH ALL AVAILABLE CATEGORIES FOR YOUR DROPDOWN MENU
try {
    $categories = $pdo->query("SELECT * FROM categories")->fetchAll();
} catch (PDOException $e) {
    $categories = [];
    $message = "<p style='color: red;'>Error fetching categories list: " . $e->getMessage() . "</p>";
}

// 2. HANDLE FORM SUBMISSION: ADD DISH
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_dish'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $category = $_POST['category']; 
    
    // Image Handling
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $target_dir = "../assets/images/";
    $target_file = $target_dir . basename($image_name);
    
    if (!empty($name) && !empty($price) && !empty($image_name) && !empty($category)) {
        if (move_uploaded_file($image_tmp, $target_file)) {
            
            $sql = "INSERT INTO dishes (name, category, description, price, image) 
                    VALUES (:name, :category, :description, :price, :image)";
            $stmt = $pdo->prepare($sql);
            
            $execution = $stmt->execute([
                'name'        => $name,
                'category'    => $category,
                'description' => $description,
                'price'       => $price,
                'image'       => $image_name
            ]);

            if ($execution) {
                $message = "<p style='color: green;'>Dish added successfully!</p>";
            } else {
                $message = "<p style='color: red;'>Failed to insert dish into database.</p>";
            }
        } else {
            $message = "<p style='color: red;'>Failed to upload image file to system directory.</p>";
        }
    } else {
        $message = "<p style='color: red;'>Please fill out all required fields.</p>";
    }
}

// 3. HANDLE DELETE ACTION
if (isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    
    // Fetch image filename to delete it physically from disk
    $img_stmt = $pdo->prepare("SELECT image FROM dishes WHERE id = :id");
    $img_stmt->execute(['id' => $id_to_delete]);
    $dish_img = $img_stmt->fetchColumn();
    
    if ($dish_img && file_exists("../assets/images/" . $dish_img)) {
        unlink("../assets/images/" . $dish_img);
    }

    $delete_stmt = $pdo->prepare("DELETE FROM dishes WHERE id = :id");
    if ($delete_stmt->execute(['id' => $id_to_delete])) {
        header("Location: manage-dishes.php");
        exit;
    }
}

// 4. FETCH DISHES LIST FOR DISPLAY
$dishes = $pdo->query("SELECT * FROM dishes ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Dishes - Spice Hut Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div class="admin-layout">
    <?php 
        $current_page = 'manage-dishes';
        include 'includes/sidebar.php'; 
    ?>
    <main class="main-content">
        <h1>Manage Dishes Menu</h1>
        <?php echo $message; ?>

        <div class="form-card">
            <h3>Add New Dish</h3>
            <form action="manage-dishes.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Dish Name *</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['title']); ?>">
                                <?php echo htmlspecialchars($cat['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
        
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Rate/Price *</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <div class="form-group">
                    <label>Dish Image *</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>
                <button type="submit" name="add_dish" class="btn-submit">Add Item</button>
            </form>
        </div>

        <h3 class="table-title">Existing Menu Items</h3>
        <table class="dish-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Rate</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($dishes) > 0): ?>
                    <?php foreach ($dishes as $dish): ?>
                        <tr>
                            <td>
                                <img src="../<?php echo htmlspecialchars($dish['image']); ?>" class="dish-img" alt="Dish Image">
                            </td>
                            <td><strong><?php echo htmlspecialchars($dish['name']); ?></strong></td>
                            <td>
                                <span style="background: #e2e8f0; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; color: #4a5568;">
                                    <?php echo htmlspecialchars($dish['category'] ?? $dish['catagories'] ?? 'Uncategorized'); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($dish['description']); ?></td>
                            <td>₹<?php echo htmlspecialchars($dish['price']); ?></td>
                            <td>
                                <a href="manage-dishes.php?delete=<?php echo $dish['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this dish?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #888;">No dishes found. Add your first item above!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>

</body>
</html>