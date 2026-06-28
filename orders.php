<?php
$page_title = 'My Orders';
require_once 'includes/header.php';

if (!userLoggedIn()) {
    redirect('login.php');
}

$orders = get("SELECT * FROM orders WHERE user_id = " . getUserId() . " ORDER BY created_at DESC");
?>

<div class="profile-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="profile-sidebar">
                    <div class="user-info">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <h5 class="user-name"><?php echo $_SESSION['user_name']; ?></h5>
                        <p class="user-email"><?php echo $_SESSION['user_email']; ?></p>
                    </div>
                    <ul class="profile-menu">
                        <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                        <li><a href="orders.php" class="active"><i class="fas fa-box"></i> My Orders</a></li>
                        <li><a href="wishlist.php"><i class="fas fa-heart"></i> Wishlist</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="profile-content">
                    <h4>My Orders</h4>
                    
                    <?php if (count($orders) > 0): ?>
                    <?php foreach ($orders as $order): 
                        $order_items = get("SELECT * FROM order_items WHERE order_id = " . $order['id']);
                    ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <span class="order-id">Order #<?php echo $order['order_number']; ?></span>
                                <span class="order-date text-muted ms-2"><?php echo date('d M Y', strtotime($order['created_at'])); ?></span>
                            </div>
                            <span class="order-status <?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                        
                        <div class="order-products">
                            <?php foreach ($order_items as $item): ?>
                            <div class="order-product-item">
                                <img src="uploads/<?php echo $item['product_id']; ?>.jpg" alt="<?php echo $item['product_name']; ?>" 
                                     onerror="this.src='https://via.placeholder.com/60x60?text=Product'">
                                <div class="product-name"><?php echo $item['product_name']; ?></div>
                                <div class="product-qty">Qty: <?php echo $item['quantity']; ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="order-footer">
                            <div class="order-total">
                                <span class="text-muted">Total:</span>
                                <span class="total-amount"><?php echo CURRENCY . number_format($order['total']); ?></span>
                            </div>
                            <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">View Details</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-4x text-muted"></i>
                        <h4 class="mt-3">No Orders Yet</h4>
                        <p>You haven't placed any orders yet</p>
                        <a href="products.php" class="btn btn-primary">Start Shopping</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
