<?php
session_start();
require 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    $required_fields = ['product_id', 'quantity', 'full_name', 'phone', 'email', 'address'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "Please fill in all required fields!";
            header("Location: order.php?product_id=" . $_POST['product_id']);
            exit();
        }
    }

    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    // Validate quantity
    if ($quantity < 1) {
        $_SESSION['error'] = "Quantity must be at least 1!";
        header("Location: order.php?product_id=" . $product_id);
        exit();
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Please enter a valid email address!";
        header("Location: order.php?product_id=" . $product_id);
        exit();
    }

    try {
        $pdo->beginTransaction();

        // 1. Get product details and check stock
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? FOR UPDATE");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if (!$product) {
            throw new Exception("Product not found!");
        }

        if ($product['stock_quantity'] < $quantity) {
            throw new Exception("Insufficient stock! Only " . $product['stock_quantity'] . " items available.");
        }

        // 2. Calculate total price
        $total_price = $product['price'] * $quantity;

        // 3. Create order record
        $stmt = $pdo->prepare("
            INSERT INTO orders (user_id, product_id, quantity, unit_price, total_price, 
                              customer_name, customer_phone, customer_email, address, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->execute([
            $_SESSION['user_id'],
            $product_id,
            $quantity,
            $product['price'],
            $total_price,
            $full_name,
            $phone,
            $email,
            $address
        ]);
        $order_id = $pdo->lastInsertId();

        // 4. Update product stock
        $stmt = $pdo->prepare("
            UPDATE products 
            SET stock_quantity = stock_quantity - ? 
            WHERE id = ?
        ");
        $stmt->execute([$quantity, $product_id]);

        // 5. Commit transaction
        $pdo->commit();

        // Redirect to success page
        header("Location: order.php?product_id=" . $product_id . "&order=success");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Order failed: " . $e->getMessage();
        header("Location: order.php?product_id=" . $product_id);
        exit();
    }
} else {
    // If not POST request, redirect back
    header("Location: dashboard.php");
    exit();
}