<?php
require_once dirname(__DIR__) . '/config/db.php';

$menu_categories = [];

try {
    $stmt = $pdo->query('SELECT id, icon, title, description FROM categories ORDER BY id');
    $menu_categories = $stmt->fetchAll();
} catch (PDOException $e) {
    $menu_categories = [];
}
?>

<section class="categories-section" id="categories">
    <h2>Menu Categories</h2>
    <p class="categories-intro">Choose from our signature starters, comforting mains, sweet desserts and more.</p>
    <div class="categories-grid">
        <?php foreach ($menu_categories as $category): ?>
            <a href="menu-catagories.php?category=<?php echo urlencode($category['title']); ?>" class="category-card">
                <div class="category-card__icon"><?php echo htmlspecialchars($category['icon']); ?></div>
                <h3><?php echo htmlspecialchars($category['title']); ?></h3>
                <p><?php echo htmlspecialchars($category['description']); ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>
