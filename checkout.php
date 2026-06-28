<?php
ob_start();
$page_title = 'Checkout';
require_once 'includes/header.php';

if (!userLoggedIn()) {
    redirect('login.php?redirect=checkout.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $state = sanitize($_POST['state']);
    $pincode = sanitize($_POST['pincode']);
    $payment_method = sanitize($_POST['payment_method']);
    
    $cart_items = get("SELECT c.*, p.name, p.selling_price FROM cart c 
        LEFT JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = " . getUserId());
    
    if (count($cart_items) == 0) {
        redirect('cart.php');
    }
    
    $subtotal = 0;
    foreach ($cart_items as $item) {
        $subtotal += $item['selling_price'] * $item['quantity'];
    }
    $shipping = $subtotal > 500 ? 0 : SHIPPING_CHARGE;
    $total = $subtotal + $shipping;
    
    $order_number = generateOrderNumber();
    
    $query = "INSERT INTO orders (user_id, order_number, first_name, last_name, email, phone, address, city, state, pincode, payment_method, subtotal, shipping_charge, total, status) 
        VALUES (" . getUserId() . ", '$order_number', '$first_name', '$last_name', '$email', '$phone', '$address', '$city', '$state', '$pincode', '$payment_method', $subtotal, $shipping, $total, 'pending')";
    
    runQuery($query);
    $order_id = getLastId();
    
    foreach ($cart_items as $item) {
        $item_total = $item['selling_price'] * $item['quantity'];
        runQuery("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, total) 
            VALUES ($order_id, " . $item['product_id'] . ", '" . escape($item['name']) . "', " . $item['selling_price'] . ", " . $item['quantity'] . ", $item_total)");
        
        runQuery("UPDATE products SET stock = stock - " . $item['quantity'] . " WHERE id = " . $item['product_id']);
    }
    
    runQuery("DELETE FROM cart WHERE user_id = " . getUserId());
    
    redirect('order-success.php?order=' . $order_number);
}

if (userLoggedIn()) {
    $cart_items = get("SELECT c.*, p.name, p.image, p.selling_price, p.original_price, p.stock FROM cart c 
        LEFT JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = " . getUserId());
    
    $user = getSingle("SELECT * FROM users WHERE id = " . getUserId());
    
    $subtotal = 0;
    foreach ($cart_items as $item) {
        $subtotal += $item['selling_price'] * $item['quantity'];
    }
    $shipping = $subtotal > 500 ? 0 : SHIPPING_CHARGE;
    $total = $subtotal + $shipping;
}
?>

<div class="container py-4">
    <h2 class="mb-4">Checkout</h2>
    
    <?php if (count($cart_items) > 0): ?>
    <form method="POST" action="">
    <div class="row">
        <div class="col-lg-8">
            <!-- Shipping Details -->
            <div class="checkout-form mb-4">
                <h4>Shipping Address</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">First Name *</label>
                        <input type="text" name="first_name" class="form-control" value="<?php echo $user['name'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Last Name *</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $user['email'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone *</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo $user['phone'] ?? ''; ?>" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Address *</label>
                        <textarea name="address" class="form-control" rows="2" required><?php echo $user['address'] ?? ''; ?></textarea>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">City *</label>
                        <input type="text" name="city" class="form-control" value="<?php echo $user['city'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">State *</label>
                        <input type="text" name="state" class="form-control" value="<?php echo $user['state'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pincode *</label>
                        <input type="text" name="pincode" class="form-control" value="<?php echo $user['pincode'] ?? ''; ?>" required>
                    </div>
                </div>
            </div>
            
            <!-- Payment Method -->
            <div class="checkout-form">
                <h4>Payment Method</h4>
                <div class="payment-methods">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                        <label class="form-check-label" for="cod">
                            <i class="fas fa-money-bill-wave"></i> Cash on Delivery
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="card" value="card" disabled>
                        <label class="form-check-label text-muted" for="card">
                            <i class="fas fa-credit-card"></i> Credit/Debit Card (Coming Soon)
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="upi" value="upi" disabled>
                        <label class="form-check-label text-muted" for="upi">
                            <i class="fas fa-mobile-alt"></i> UPI (Coming Soon)
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="order-summary">
                <h4>Order Summary</h4>
                <?php foreach ($cart_items as $item): ?>
                <div class="order-item">
                    <img src="uploads/<?php echo $item['image'] ?: 'no-image.jpg'; ?>" alt="<?php echo $item['name']; ?>">
                    <div class="item-info">
                        <h6><?php echo substr($item['name'], 0, 40); ?>...</h6>
                        <p>Qty: <?php echo $item['quantity']; ?></p>
                    </div>
                    <div class="item-price"><?php echo CURRENCY . number_format($item['selling_price'] * $item['quantity']); ?></div>
                </div>
                <?php endforeach; ?>
                
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?php echo CURRENCY . number_format($subtotal); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span><?php echo $shipping == 0 ? 'Free' : CURRENCY . $shipping; ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?php echo CURRENCY . number_format($total); ?></span>
                </div>
                
                <button type="submit" class="btn btn-warning w-100">PLACE ORDER</button>
            </div>
        </div>
    </div>
    </form>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted"></i>
        <h3 class="mt-3">Your cart is empty</h3>
        <a href="products.php" class="btn btn-primary">Start Shopping</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
