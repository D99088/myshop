<?php
ob_start();
require_once 'includes/config.php';
require_once 'includes/database.php';

header('Content-Type: application/json');

$user_id = userLoggedIn() ? getUserId() : 0;
$session_id = session_id();

if ($user_id > 0) {
    $cart_items = get("SELECT c.*, p.name, p.image, p.selling_price, p.original_price, p.stock, p.brand 
        FROM cart c 
        LEFT JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = $user_id");
} else {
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

$html = '';
if (count($cart_items) > 0) {
    foreach ($cart_items as $item) {
        $html .= '<div class="cart-item" id="cart-item-' . $item['product_id'] . '">';
        $html .= '<div class="row align-items-center">';
        $html .= '<div class="col-md-2">';
        $html .= '<img src="uploads/' . ($item['image'] ?: 'no-image.jpg') . '" alt="' . htmlspecialchars($item['name']) . '" class="cart-product-image">';
        $html .= '</div>';
        $html .= '<div class="col-md-4">';
        $html .= '<h5 class="product-name"><a href="product.php?id=' . $item['product_id'] . '">' . htmlspecialchars($item['name']) . '</a></h5>';
        $html .= '<p class="text-muted mb-0">' . htmlspecialchars($item['brand']) . '</p>';
        $html .= '<div class="price-info">';
        $html .= '<span class="current-price">' . CURRENCY . number_format($item['selling_price']) . '</span>';
        $html .= '<span class="original-price">' . CURRENCY . number_format($item['original_price']) . '</span>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '<div class="col-md-3">';
        $html .= '<div class="quantity-control">';
        $html .= '<button class="btn btn-sm btn-outline-secondary" onclick="updateCartQuantity(' . $item['product_id'] . ', ' . ($item['quantity'] - 1) . ')">-</button>';
        $html .= '<input type="text" class="form-control text-center" value="' . $item['quantity'] . '" readonly>';
        $html .= '<button class="btn btn-sm btn-outline-secondary" onclick="updateCartQuantity(' . $item['product_id'] . ', ' . ($item['quantity'] + 1) . ')">+</button>';
        $html .= '</div>';
        $html .= '<p class="stock-status mt-2">';
        if ($item['stock'] > 0) {
            $html .= '<span class="text-success">In Stock</span>';
        } else {
            $html .= '<span class="text-danger">Out of Stock</span>';
        }
        $html .= '</p>';
        $html .= '</div>';
        $html .= '<div class="col-md-2 text-end">';
        $html .= '<p class="item-total">' . CURRENCY . number_format($item['selling_price'] * $item['quantity']) . '</p>';
        $html .= '<button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(' . $item['product_id'] . ')">';
        $html .= '<i class="fas fa-trash"></i> Remove';
        $html .= '</button>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
    }
} else {
    $html .= '<div class="text-center py-5">';
    $html .= '<i class="fas fa-shopping-cart fa-4x text-muted"></i>';
    $html .= '<h3 class="mt-3">Your cart is empty</h3>';
    $html .= '<a href="products.php" class="btn btn-primary">Start Shopping</a>';
    $html .= '</div>';
}

echo json_encode([
    'success' => true,
    'items' => count($cart_items),
    'html' => $html,
    'subtotal' => CURRENCY . number_format($subtotal),
    'shipping' => $shipping == 0 ? 'Free' : CURRENCY . $shipping,
    'total' => CURRENCY . number_format($total),
    'cart_count' => array_sum(array_column($cart_items, 'quantity'))
]);
exit;
