<?php
require_once __DIR__ . '/config/db.php';
include __DIR__ . '/includes/header.php';

$selectedCategory = isset($_GET['category']) ? trim($_GET['category']) : '';
$menu = [];

try {
    if ($selectedCategory !== '') {
        $stmt = $pdo->prepare('SELECT id, category, name, description, price, image, link FROM dishes WHERE category = :category ORDER BY id');
        $stmt->execute([':category' => $selectedCategory]);
        $menu = $stmt->fetchAll();
    } else {
        $stmt = $pdo->query('SELECT id, category, name, description, price, image, link FROM dishes ORDER BY category, id');
        $menu = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $menu = [];
}
?>

<section class="menu-banner" style="background-image: url('assets/images/banner.png');">
    <div class="container text-center banner-content">
        <h1>Our Menu</h1>
        <p>A perfect blend of authentic spices and unforgettable flavors.</p>
    </div>
</section>

<div class="menu-page-section">
<?php if (!empty($menu)) : ?>
    <?php $groupedMenu = []; foreach ($menu as $item) { $groupedMenu[$item['category']][] = $item; } ?>
    <?php foreach ($groupedMenu as $category => $items) : ?>
        <h2 class="section-title mb-4"><?php echo htmlspecialchars($category); ?></h2>
        <div class="menu-items-row">
            <?php foreach ($items as $item) : ?>
                <div class="menu-item-col">
                    <a href="dish.php?id=<?= (int) ($item['id'] ?? 0) ?>" class="menu-card-link">
                        <div class="card menu-card h-100">
                            <img src="<?= htmlspecialchars($item['image'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="card-img-top">
                            <div class="card-body">
                                <h5><?= htmlspecialchars($item['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></h5>
                                <p><?= htmlspecialchars($item['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
<?php else : ?>
    <p>No menu items found.</p>
<?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>