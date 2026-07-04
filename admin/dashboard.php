<?php 
// include 'includes/auth.php'; 
require_once '../config/db.php'; 

// Get dashboard statistics
$total_dishes = 0;
$total_sales = 0;
$current_orders = 0;

try {
    // Get total dishes count
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM dishes');
    $result = $stmt->fetch();
    $total_dishes = $result['count'] ?? 0;
    
    // Get total sales (sum of all completed order amounts)
    $stmt = $pdo->query('SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE status = "completed"');
    $result = $stmt->fetch();
    $total_sales = $result['total'] ?? 0;
    
    // Get current/pending orders count
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM orders WHERE status IN ("pending", "processing")');
    $result = $stmt->fetch();
    $current_orders = $result['count'] ?? 0;
} catch (PDOException $e) {
    // If tables don't exist yet, set defaults
    $total_dishes = 0;
    $total_sales = 0;
    $current_orders = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Spice Hut</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

    <div class="admin-container">
        <?php 
        $current_page = 'dashboard';
        include 'includes/sidebar.php'; 
        ?>

        <main class="main-content">
            <h1>Welcome to the Dashboard</h1>
            <p style="color: #7f8c8d; margin-top: 5px;">Here's your business overview</p>
            <hr style="border: none; border-top: 1px solid #bdc3c7; margin: 20px 0;">
            
            <div class="cards-container">
                <!-- Sales Card -->
                <div class="card card-sales">
                    <div class="card-icon">💰</div>
                    <h3>Total Sales</h3>
                    <p class="card-value">$<?php echo number_format($total_sales, 2); ?></p>
                    <p style="color: #95a5a6; margin: 10px 0 0 0; font-size: 13px;">From completed orders</p>
                </div>
                
                <!-- Total Dishes Card -->
                <div class="card card-dishes">
                    <div class="card-icon">🍽️</div>
                    <h3>Total Dishes</h3>
                    <p class="card-value"><?php echo $total_dishes; ?></p>
                    <p style="color: #95a5a6; margin: 10px 0 0 0; font-size: 13px;">Available on menu</p>
                </div>
                
                <!-- Current Orders Card -->
                <div class="card card-orders">
                    <div class="card-icon">📋</div>
                    <h3>Current Orders</h3>
                    <p class="card-value"><?php echo $current_orders; ?></p>
                    <p style="color: #95a5a6; margin: 10px 0 0 0; font-size: 13px;">Pending & processing</p>
                </div>
            </div>
        </main>
    </div>

</body>
</html>