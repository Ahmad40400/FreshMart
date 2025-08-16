<?php
require 'config.php';

session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['product_id'])) {
    header('Location: dashboard.php');
    exit;
}

$product_id = (int)$_GET['product_id'];

// Check if product exists
$stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['error'] = 'Product not found!';
    header('Location: dashboard.php');
    exit;
}

// Check if product is already in cart
$stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
$stmt->execute([$_SESSION['user_id'], $product_id]);
$existing_item = $stmt->fetch();

if ($existing_item) {
    // Update quantity if already in cart
    $new_quantity = $existing_item['quantity'] + 1;
    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->execute([$new_quantity, $existing_item['id']]);
} else {
    // Add new item to cart
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
    $stmt->execute([$_SESSION['user_id'], $product_id]);
}

$_SESSION['success'] = 'Product added to cart!';

// Redirect back to previous page
$referer = $_SERVER['HTTP_REFERER'] ?? 'dashboard.php';
header("Location: $referer");
exit;
?>