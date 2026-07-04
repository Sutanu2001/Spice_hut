<aside class="sidebar">
        <h2>Spice Hut Admin</h2>
        <hr>
        <a href="dashboard.php"class="<?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">Dashboard</a>
        <a href="manage-dishes.php" class="<?php echo ($current_page == 'manage-dishes') ? 'active' : ''; ?>">Manage Dishes</a>
        <a href="manage-categories.php" class="<?php echo ($current_page == 'manage-categories') ? 'active' : ''; ?>">Manage Categories</a>
        <a href="manage-store.php" class="<?php echo ($current_page == 'manage-store') ? 'active' : ''; ?>">Manage Store</a>
        <a href="logout.php">Logout</a>
    </aside>