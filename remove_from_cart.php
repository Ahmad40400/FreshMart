<?php
require 'config.php';

session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['cart_id'])) {
    $_SESSION['error'] = 'Invalid request!';
    header('Location: view_cart.php');
    exit;
}

$cart_id = (int)$_POST['cart_id'];

// Verify the cart item belongs to the user before deleting
$stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
$stmt->execute([$cart_id, $_SESSION['user_id']]);

if ($stmt->rowCount() > 0) {
    $_SESSION['success'] = 'Item removed from cart!';
} else {
    $_SESSION['error'] = 'Failed to remove item from cart!';
}

header('Location: view_cart.php');
exit;
?>