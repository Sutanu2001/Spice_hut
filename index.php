<?php 
// 1. Link our database setup
require_once 'config/db.php'; 

// 2. Load our top header menu component
include 'includes/header.php'; 

// 3. Query our menu items from MySQL

?>

<?php include 'includes/hero-carousel.php'; ?>

<?php include 'includes/menu.php'; ?>
<?php include 'includes/categories.php'; ?>

<?php 
include 'includes/footer.php'; 
?>