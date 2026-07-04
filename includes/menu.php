<?php
require_once dirname(__DIR__) . '/config/db.php';

$dishes = [];

try {
    $stmt = $pdo->query('SELECT id, name, description, price, image, link FROM dishes ORDER BY id LIMIT 6');
    $dishes = $stmt->fetchAll();
} catch (PDOException $e) {
    $dishes = [];
}
?>

<section class="signature-dishes" id="menu">
    <h2>Our Signature Dishes</h2>
    <div class="dishes-grid">
        <?php if (!empty($dishes)) : ?>
            <?php foreach ($dishes as $dish) : ?>
                <?php
                $dishId = (int) ($dish['id'] ?? 0);
                $dishName = htmlspecialchars($dish['name'] ?? '', ENT_QUOTES, 'UTF-8');
                $dishDescription = htmlspecialchars($dish['description'] ?? '', ENT_QUOTES, 'UTF-8');
                $dishPrice = htmlspecialchars($dish['price'] ?? '', ENT_QUOTES, 'UTF-8');
                $dishImage = htmlspecialchars($dish['image'] ?? '', ENT_QUOTES, 'UTF-8');
                $dishLink = $dish['link'] ?? 'dish.php?id=' . $dishId;
                ?>
                <a class="dish-card" href="<?= htmlspecialchars($dishLink, ENT_QUOTES, 'UTF-8') ?>">
                    <img src="<?= $dishImage ?>" class="dish-img" alt="<?= $dishName ?>">
                    <h3><?= $dishName ?></h3>
                    <p><?= $dishDescription ?></p>
                    <span class="price"><?= $dishPrice ?></span>
                </a>
            <?php endforeach; ?>
        <?php else : ?>
            <p>No dishes found on the menu.</p>
        <?php endif; ?>
    </div>
</section>