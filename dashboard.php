<?php
require 'config.php';

session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshMart Grocery - Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2c8a4a;
            --primary-dark: #247a3a;
            --light-color: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }
        
        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem;
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
            font-weight: bold;
        }
        
        .banner {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('https://images.unsplash.com/photo-1550583724-b2692b85b150?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 5rem 0;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .banner h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .banner p {
            font-size: 1.25rem;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            margin-bottom: 20px;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .welcome-card {
            background-color: white;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background-color: rgba(44, 138, 74, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: var(--primary-color);
            font-size: 1.5rem;
        }
        
        footer {
            background-color: #343a40;
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
  <!-- Navbar -->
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
                    <a class="nav-link active" href="dashboard.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact_us.php">Contact</a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <!-- Cart Icon with Badge -->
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
                
                <span class="user-avatar"><?php echo strtoupper(substr($user['full_name'], 0, 1)); ?></span>
                <span class="me-3"><?php echo htmlspecialchars($user['full_name']); ?></span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>

    <!-- Banner -->
    <div class="banner">
        <div class="container">
            <h1>Welcome to FreshMart Grocery</h1>
            <p>Your one-stop shop for all grocery needs - from fresh produce to household essentials</p>
            <a href="soaps_and_shampoo.php" class="btn btn-success btn-lg mt-3">Shop Now</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <div class="row">
                <div class="col-md-8">
                    <h2>Hello, <?php echo htmlspecialchars($user['full_name']); ?>!</h2>
                    <p class="text-muted">Welcome back to your FreshMart dashboard. We've got new products and special offers just for you!</p>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="feature-icon">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="ms-3">
                                    <h5 class="mb-0">Fast Delivery</h5>
                                    <small class="text-muted">Within 2 hours</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="feature-icon">
                                    <i class="fas fa-percentage"></i>
                                </div>
                                <div class="ms-3">
                                    <h5 class="mb-0">Daily Deals</h5>
                                    <small class="text-muted">Up to 50% off</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="feature-icon">
                                    <i class="fas fa-leaf"></i>
                                </div>
                                <div class="ms-3">
                                    <h5 class="mb-0">Fresh Products</h5>
                                    <small class="text-muted">Farm to table</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body text-center">
                            <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                            </div>
                            <h5><?php echo htmlspecialchars($user['full_name']); ?></h5>
                            <p class="text-muted mb-2">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                            <a href="edit_profile.php" class="btn btn-outline-primary btn-sm">Edit Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Section -->
        <h3 class="mb-4">Shop by Category</h3>
        <div class="row">
            <div class="col-md-3">
                <div class="card text-center">
                 <div class="card-body">
    <div class="card-icon">
        <i class="fas fa-soap"></i>
    </div>
    <h5 class="card-title">Soaps & Shampoos</h5>
    <p class="card-text text-muted">Body Wash & Shampoo</p>
    <a href="soaps_and_shampoo.php" class="btn btn-outline-success">Browse</a>
</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fas fa-wine-bottle"></i>
                        </div>
                        <h5 class="card-title">Beverages</h5>
                        <p class="card-text text-muted">Juices & Soft Drinks</p>
                        <a href="bevarges.php" class="btn btn-outline-success">Browse</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <h5 class="card-title">Pantry Staples</h5>
                        <p class="card-text text-muted">Rice, Beans & Grains</p>
                        <a href="pantry_staples.php" class="btn btn-outline-success">Browse</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fas fa-soap"></i>
                        </div>
                        <h5 class="card-title">Bekery Items</h5>
                        <p class="card-text text-muted">Biscuits, Sweets Etc</p>
                        <a href="bakery_items.php" class="btn btn-outline-success">Browse</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Special Offers -->
        <!-- <h3 class="mt-5 mb-4">Special Offers</h3>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80" class="card-img-top" alt="Grocery Items">
                    <div class="card-body">
                        <span class="badge bg-danger mb-2">20% OFF</span>
                        <h5 class="card-title">Organic Vegetables</h5>
                        <p class="card-text">Farm fresh organic vegetables at discounted prices this week.</p>
                        <a href="#" class="btn btn-success">Shop Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1615486515464-5d15db3e6113?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" class="card-img-top" alt="Laundry Detergent">
                    <div class="card-body">
                        <span class="badge bg-danger mb-2">BUY 1 GET 1</span>
                        <h5 class="card-title">Laundry Essentials</h5>
                        <p class="card-text">Premium detergents and fabric softeners on special offer.</p>
                        <a href="#" class="btn btn-success">Shop Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1603569283847-aa295f0d016a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1169&q=80" class="card-img-top" alt="Beverages">
                    <div class="card-body">
                        <span class="badge bg-danger mb-2">LIMITED TIME</span>
                        <h5 class="card-title">Summer Drinks</h5>
                        <p class="card-text">Cool off with our selection of refreshing beverages.</p>
                        <a href="#" class="btn btn-success">Shop Now</a>
                    </div>
                </div>
            </div>
        </div> -->
    </div>

    <!-- Footer -->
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
                        <li><a href="about.php" class="text-white">About Us</a></li>
                        <li><a href="contact_us.php" class="text-white">Contact</a></li>
                        <li><a href="#" class="text-white">My Account</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <address>
                        <i class="fas fa-map-marker-alt me-2"></i> 123 Grocery St, City<br>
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