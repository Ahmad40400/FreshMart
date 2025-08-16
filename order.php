<?php
session_start();
require 'db_connect.php';

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['product_id'])) {
    die("Product not specified.");
}

$product_id = $_GET['product_id'];

// Fetch product info
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Product - MuseMist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f2f5;
        }
        .order-container {
            max-width: 650px;
            margin: 3rem auto;
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .quantity-input {
            display: flex;
            align-items: center;
        }
        .quantity-input button {
            width: 40px;
            height: 40px;
        }
        .quantity-input input {
            width: 60px;
            text-align: center;
            margin: 0 10px;
        }
    </style>
</head>
<body>

<div class="container order-container">
    <h2 class="text-center mb-4 text-primary">Order Product</h2>

    <h4 class="text-center"><?php echo htmlspecialchars($product['name']); ?></h4>
    <p class="text-center"><?php echo htmlspecialchars($product['description']); ?></p>
    
    <p class="text-center">
        <strong>Unit Price:</strong> Rs. <?php echo $product['price']; ?><br>
        <strong>Total Price:</strong> Rs. <span id="total-price"><?php echo $product['price']; ?></span>
    </p>

    <form method="POST" action="place_order.php" onsubmit="event.preventDefault(); showSuccessModal();">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <input type="hidden" id="unit_price" value="<?php echo $product['price']; ?>">

        <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <div class="quantity-input">
                <button type="button" class="btn btn-outline-secondary" onclick="changeQuantity(-1)">-</button>
                <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="1" required onchange="updatePrice()">
                <button type="button" class="btn btn-outline-secondary" onclick="changeQuantity(1)">+</button>
            </div>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Shipping Address</label>
            <textarea name="address" id="address" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="tel" name="phone" id="phone" class="form-control" required placeholder="e.g. 0301XXXXXXX">
        </div>

        <div class="mb-3">
            <label for="city" class="form-label">City</label>
            <input type="text" name="city" id="city" class="form-control" required placeholder="Enter your city">
        </div>

        <div class="mb-4">
            <label for="payment" class="form-label">Payment Method</label>
            <select name="payment" id="payment" class="form-select" required>
                <option value="">-- Select Payment Method --</option>
                <option value="COD">Cash on Delivery</option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Easypaisa">Easypaisa</option>
                <option value="JazzCash">JazzCash</option>
            </select>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-success">Confirm Order</button>
        </div>
        <a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2">Go to Main Page</a>
    </form>
</div>

<!-- ✅ Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="successModalLabel">🎉 Order Placed!</h5>
      </div>
      <div class="modal-body text-center">
        <p>Your order has been placed successfully.</p>
        <p>We will contact you shortly for confirmation.</p>
      </div>
      <div class="modal-footer">
        <a href="dashboard.php" class="btn btn-success w-100">Back to Home</a>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function changeQuantity(amount) {
        const input = document.getElementById("quantity");
        let value = parseInt(input.value);
        value += amount;
        if (value < 1) value = 1;
        input.value = value;
        updatePrice();
    }

    function updatePrice() {
        const quantity = parseInt(document.getElementById("quantity").value);
        const unitPrice = parseInt(document.getElementById("unit_price").value);
        const total = quantity * unitPrice;
        document.getElementById("total-price").textContent = total;
    }

    function showSuccessModal() {
        const modal = new bootstrap.Modal(document.getElementById('successModal'));
        modal.show();
    }
</script>

</body>
</html>
