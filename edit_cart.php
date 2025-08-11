<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function sanitize_price($price) {
    return (float) str_replace(',', '', $price);
}

// product identifier is product_name passed as id
if (!isset($_GET['id'])) {
    header("Location: cart.php");
    exit();
}

$product_key = (string) $_GET['id'];
$itemIndex = null;
$item = null;

foreach ($_SESSION['cart'] as $idx => $cartItem) {
    if (isset($cartItem['product_name']) && $cartItem['product_name'] === $product_key) {
        $itemIndex = $idx;
        $item = $cartItem;
        break;
    }
}

if ($itemIndex === null) {
    header("Location: cart.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_quantity = max(1, (int) ($_POST['quantity'] ?? 1));
    $_SESSION['cart'][$itemIndex]['qty'] = $new_quantity;
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Cart Item</title>
    <link href="css/bootstrap.min.css" rel="stylesheet"> <!-- Offline Bootstrap -->
   
    <style>
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #0d6efd;
            padding: 15px 20px;
            border-radius: 8px;
            font-size: 1rem;
        }
        .form-control:focus {
            box-shadow: 0 0 5px rgba(13, 110, 253, 0.5);
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg p-4 border-0 rounded-4">
        <h3 class="mb-4 text-primary">
         <p>✏️ Change Item Quantities</p>

        </h3>
        <form method="POST">
            <div class="info-box mb-4">
                <div class="mb-2">
                    <strong>Product:</strong>
                    <span class="text-dark"><?php echo htmlspecialchars($item['product_name']); ?></span>
                </div>
                <?php if (!empty($item['gb'])): ?>
                <div class="mb-2">
                    <strong>GB:</strong>
                    <span class="text-dark"><?php echo htmlspecialchars($item['gb']); ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($item['color'])): ?>
                <div class="mb-2">
                    <strong>Color:</strong>
                    <span class="text-dark"><?php echo htmlspecialchars($item['color']); ?></span>
                </div>
                <?php endif; ?>
                <div class="mb-2">
                    <strong>Price:</strong>
                    <span class="text-success">₱<?php echo number_format(sanitize_price($item['price']), 2); ?></span>
                </div>
                <div class="mb-2">
                    <strong>Quantity:</strong>
                    <input type="number" id="quantity" name="quantity" class="form-control d-inline-block w-auto border-primary text-primary ms-2" value="<?php echo (int)($item['qty'] ?? 1); ?>" min="1">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary shadow-sm me-2">
                    <i class="bi bi-check-circle"></i> Save Changes
                </button>
                <a href="cart.php" class="btn btn-outline-secondary shadow-sm">
                    <i class="bi bi-arrow-left"></i> Back to Cart
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Local Bootstrap JS -->
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
