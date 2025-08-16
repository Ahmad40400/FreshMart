<?php
require 'config.php';

session_start();

if (!isset($_GET['order_id']) || !isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$order_id = (int)$_GET['order_id'];

// Get order details
$stmt = $pdo->prepare("
    SELECT o.id, o.created_at, o.total_price, o.address, 
           COUNT(oi.id) as item_count, 
           GROUP_CONCAT(p.name SEPARATOR ', ') as products
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    WHERE o.id = ? AND o.user_id = ?
    GROUP BY o.id
");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation - FreshMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .confirmation-card {
            max-width: 600px;
            margin: 3rem auto;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .success-icon {
            color: #2c8a4a;
            font-size: 5rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <!-- Navbar (same as other pages) -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-shopping-basket me-2"></i>FreshMart
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="soaps_and_shampoo.php">Soaps & Shampoos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="bevarges.php">Beverages</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pantry_staples.php">Pantry Staples</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="bakery_items.php">Bakery Items</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <a href="view_cart.php" class="btn btn-outline-success position-relative me-3">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php 
                                $stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
                                $stmt->execute([$_SESSION['user_id']]);
                                echo $stmt->fetchColumn();
                            ?>
                        </span>
                    </a>
                    <span class="user-avatar" style="width: 32px; height: 32px; font-size: 1rem;">
                        <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                    </span>
                    <span class="me-3"><?php echo htmlspecialchars($user['full_name']); ?></span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="confirmation-card text-center">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 class="mb-3">Order Confirmed!</h2>
            <p class="lead mb-4">Thank you for your order #<?= $order_id ?></p>
            
            <div class="text-start mb-4">
                <div class="row mb-2">
                    <div class="col-6"><strong>Order Date:</strong></div>
                    <div class="col-6"><?= date('F j, Y, g:i a', strtotime($order['created_at'])) ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-6"><strong>Total Items:</strong></div>
                    <div class="col-6"><?= $order['item_count'] ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-6"><strong>Total Amount:</strong></div>
                    <div class="col-6">₹<?= number_format($order['total_price'], 2) ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-6"><strong>Delivery Address:</strong></div>
                    <div class="col-6"><?= htmlspecialchars($order['address']) ?></div>
                </div>
            </div>
            
            <p>We've received your order and will process it shortly.</p>
            <div class="mt-4">
                <a href="dashboard.php" class="btn btn-success">Continue Shopping</a>
                <a href="order_history.php" class="btn btn-outline-secondary">View Order History</a>
            </div>
        </div>
    </div>

    <!-- Footer (same as other pages) -->
    <footer class="mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-shopping-basket me-2"></i>FreshMart</h5>
                    <p>Your neighborhood grocery store offering the freshest products at competitive prices.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="dashboard.php" class="text-white">Home</a></li>
                        <li><a href="about.php" class="text-white">About</a></li>
                        <li><a href="contact_us.php" class="text-white">Contact</a></li>
                        <li><a href="#" class="text-white">My Account</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <address>
                        <i class="fas fa-map-marker-alt me-2"></i> 123 Grocery St, Lahore<br>
                        <i class="fas fa-phone me-2"></i> (123) 456-7890<br>
                        <i class="fas fa-envelope me-2"></i> info@freshmart.com
                    </address>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> FreshMart Grocery. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>