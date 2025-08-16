<?php
require 'config.php';

session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['cart_id']) || !isset($_POST['action'])) {
    $_SESSION['error'] = 'Invalid request!';
    header('Location: view_cart.php');
    exit;
}

$cart_id = (int)$_POST['cart_id'];
$action = $_POST['action'];

// Verify the cart item belongs to the user
$stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE id = ? AND user_id = ?");
$stmt->execute([$cart_id, $_SESSION['user_id']]);
$cart_item = $stmt->fetch();

if (!$cart_item) {
    $_SESSION['error'] = 'Cart item not found!';
    header('Location: view_cart.php');
    exit;
}

if ($action === 'increase') {
    $new_quantity = $cart_item['quantity'] + 1;
    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->execute([$new_quantity, $cart_id]);
} elseif ($action === 'decrease') {
    $new_quantity = $cart_item['quantity'] - 1;
    if ($new_quantity < 1) {
        $new_quantity = 1;
    }
    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->execute([$new_quantity, $cart_id]);
}

header('Location: view_cart.php');
exit;
?>