<?php
require_once '../config/db.php';
$message = "";

// 1. HANDLE FORM SUBMISSION: ADD NEW INVENTORY ITEM
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_store_item'])) {
    $item_name      = trim($_POST['item_name']);
    $per_unit_price = trim($_POST['per_unit_price']);
    $quantity       = trim($_POST['quantity']);
    $unit           = trim($_POST['unit']);

    if (!empty($item_name) && !empty($per_unit_price) && isset($_POST['quantity']) && !empty($unit)) {
        $sql = "INSERT INTO store (item_name, per_unit_price, quantity, unit) 
                VALUES (:item_name, :per_unit_price, :quantity, :unit)";
        $stmt = $pdo->prepare($sql);
        
        $execution = $stmt->execute([
            'item_name'      => $item_name,
            'per_unit_price' => $per_unit_price,
            'quantity'       => $quantity,
            'unit'           => $unit
        ]);

        if ($execution) {
            $message = "<p style='color: green;'>Store item added successfully!</p>";
        } else {
            $message = "<p style='color: red;'>Failed to save item to database.</p>";
        }
    } else {
        $message = "<p style='color: red;'>Please fill out all fields correctly.</p>";
    }
}

// 2. HANDLE DELETE ACTION
if (isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    $delete_stmt = $pdo->prepare("DELETE FROM store WHERE id = :id");
    if ($delete_stmt->execute(['id' => $id_to_delete])) {
        header("Location: manage-store.php");
        exit;
    }
}

// 3. FETCH ALL STORE ITEMS
$store_items = $pdo->query("SELECT * FROM store ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Store - Spice Hut Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div class="admin-layout">
    <?php 
        $current_page = 'manage-store';
        include 'includes/sidebar.php'; 
    ?>

    <main class="main-content">
        <h1>Manage Store Inventory</h1>
        <?php echo $message; ?>

        <div class="form-card">
            <h3>Add New Raw Material / Stock Item</h3>
            <form action="manage-store.php" method="POST">
                <div class="form-group">
                    <label>Item Name *</label>
                    <input type="text" name="item_name" placeholder="e.g., Basmati Rice, Chicken Breast, Cheese" required>
                </div>
                
                <div class= "price">
                    <div class="form-group">
                        <label>Per Unit Price (₹) *</label>
                        <input type="number" step="0.01" name="per_unit_price" placeholder="0.00" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Quantity *</label>
                        <input type="number" name="quantity" placeholder="0" required>
                    </div>

                    <div class="form-group">
                        <label>Unit Measure *</label>
                        <select name="unit" required>
                            <option value="">-- Unit --</option>
                            <option value="Kg">Kg</option>
                            <option value="Litre">Litre</option>
                            <option value="Piece">Piece (Pcs)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" name="add_store_item" class="btn-submit">Add Item</button>
            </form>
        </div>

        <h3 class="table-title">Current Store Stock</h3>
        <table class="dish-table">
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Per Unit Price</th>
                    <th>Stock Available</th>
                    <th>Total Valuation</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($store_items) > 0): ?>
                    <?php foreach ($store_items as $item): ?>
                        <?php 
                            // Calculate dynamic metrics on runtime
                            $total_price = $item['quantity'] * $item['per_unit_price']; 
                            $is_low = ($item['quantity'] < 10);
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($item['item_name']); ?></strong></td>
                            <td>₹<?php echo number_format($item['per_unit_price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($item['quantity'] . ' ' . $item['unit']); ?></td>
                            
                            <td><strong>₹<?php echo number_format($total_price, 2); ?></strong></td>
                            
                            <td>
                                <?php if ($is_low): ?>
                                    <span style =" color: #a10512; font-weight: bold; ">⚠️ Low Stock</span>
                                <?php else: ?>
                                    <span style=" color: #079228; font-weight: bold; ">Healthy</span>
                                <?php endif; ?>
                            </td>
                            
                            <td>
                                <a href="manage-store.php?delete=<?php echo $item['id']; ?>" class="btn-delete" onclick="return confirm('Delete this item from store inventory?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #888;">Store inventory is empty. Add item records above!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>

</body>
</html>