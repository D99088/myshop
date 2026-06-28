<?php
$page_title = 'Shopping Cart';
require_once 'includes/header.php';

if (userLoggedIn()) {
    $cart_items = get("SELECT c.*, p.name, p.image, p.selling_price, p.original_price, p.stock, p.brand 
        FROM cart c 
        LEFT JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = " . getUserId());
} else {
    $session_id = session_id();
    $cart_items = get("SELECT c.*, p.name, p.image, p.selling_price, p.original_price, p.stock, p.brand 
        FROM cart c 
        LEFT JOIN products p ON c.product_id = p.id 
        WHERE c.session_id = '$session_id'");
}

$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['selling_price'] * $item['quantity'];
}
$shipping = $subtotal > 500 ? 0 : SHIPPING_CHARGE;
$total = $subtotal + $shipping;
?>

<div class="container py-4">
    <h2 class="mb-4">Shopping Cart (<span id="cart-count"><?php echo count($cart_items); ?></span> items)</h2>
    
    <?php if (count($cart_items) > 0): ?>
    <div class="row">
        <div class="col-lg-8" id="cart-items-container">
            <?php foreach ($cart_items as $item): ?>
            <div class="cart-item">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <img src="uploads/<?php echo $item['image'] ?: 'no-image.jpg'; ?>" alt="<?php echo $item['name']; ?>" class="cart-product-image">
                    </div>
                    <div class="col-md-4">
                        <h5 class="product-name"><a href="product.php?id=<?php echo $item['product_id']; ?>"><?php echo $item['name']; ?></a></h5>
                        <p class="text-muted mb-0"><?php echo $item['brand']; ?></p>
                        <div class="price-info">
                            <span class="current-price"><?php echo CURRENCY . number_format($item['selling_price']); ?></span>
                            <span class="original-price"><?php echo CURRENCY . number_format($item['original_price']); ?></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="quantity-control">
                            <button class="btn btn-sm btn-outline-secondary" onclick="updateCartQuantity(<?php echo $item['product_id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                            <input type="text" class="form-control text-center" value="<?php echo $item['quantity']; ?>" readonly>
                            <button class="btn btn-sm btn-outline-secondary" onclick="updateCartQuantity(<?php echo $item['product_id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                        </div>
                        <p class="stock-status mt-2">
                            <?php if ($item['stock'] > 0): ?>
                            <span class="text-success">In Stock</span>
                            <?php else: ?>
                            <span class="text-danger">Out of Stock</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-2 text-end">
                        <p class="item-total"><?php echo CURRENCY . number_format($item['selling_price'] * $item['quantity']); ?></p>
                        <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(<?php echo $item['product_id']; ?>)">
                            <i class="fas fa-trash"></i> Remove
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="col-lg-4">
            <div class="cart-summary" id="cart-summary">
                <h5>Price Details</h5>
                <div class="summary-row">
                    <span>Price (<?php echo count($cart_items); ?> items)</span>
                    <span><?php echo CURRENCY . number_format($subtotal); ?></span>
                </div>
                <div class="summary-row">
                    <span>Delivery Charges</span>
                    <span><?php echo $shipping == 0 ? 'Free' : CURRENCY . $shipping; ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total Payable</span>
                    <span><?php echo CURRENCY . number_format($total); ?></span>
                </div>
                <p class="text-success"><i class="fas fa-tag"></i> You save <?php echo CURRENCY . number_format($subtotal - $total + $shipping); ?> on this order</p>
                
                <?php if (userLoggedIn()): ?>
                <a href="checkout.php" class="btn btn-warning w-100">PLACE ORDER</a>
                <?php else: ?>
                <a href="login.php?redirect=checkout.php" class="btn btn-warning w-100">LOGIN TO CHECKOUT</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="empty-cart text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted"></i>
        <h3 class="mt-3">Your cart is empty</h3>
        <p>Looks like you haven't added anything to your cart yet</p>
        <a href="products.php" class="btn btn-primary">Start Shopping</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
