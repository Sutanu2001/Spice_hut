<?php
require_once __DIR__ . '/config/db.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$dishId = (int) $_GET['id'];
$dish = null;

try {
    $stmt = $pdo->prepare('SELECT id, category, name, description, price, image, link FROM dishes WHERE id = :id');
    $stmt->execute([':id' => $dishId]);
    $dish = $stmt->fetch();
} catch (PDOException $e) {
    $dish = null;
}

if (!$dish) {
    header('Location: index.php');
    exit;
}

function getDishImage($dish)
{
    $imagePath = $dish['image'] ?? '';
    if ($imagePath === '') {
        return ['src' => '', 'alt' => 'Dish image'];
    }

    if (strpos($imagePath, 'assets/') === 0 || strpos($imagePath, 'images/') === 0) {
        return ['src' => $imagePath, 'alt' => 'Dish image'];
    }

    return ['src' => 'assets/images/' . $imagePath, 'alt' => 'Dish image'];
}

$image = getDishImage($dish);
?>

<?php include 'includes/header.php'; ?>

<main class="dish-detail-page">
    <section class="dish-hero" style="background-image: url('<?php echo htmlspecialchars($image['src']); ?>');">
        <div class="dish-hero__overlay"></div>
        <div class="dish-hero__content">
            <span class="dish-hero__label">Featured Dish</span>
            <h1><?php echo htmlspecialchars($dish['name']); ?></h1>
            <?php if (!empty($dish['price'])): ?>
                <p class="dish-hero__price"><?php echo htmlspecialchars($dish['price']); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="dish-detail-content">
        <div class="dish-detail-card">
            <h2>About this dish</h2>
            <p><?php echo nl2br(htmlspecialchars($dish['description'] ?? 'Delicious menu item.')); ?></p>
            <a href="index.php" class="btn-primary">Back to Menu</a>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
