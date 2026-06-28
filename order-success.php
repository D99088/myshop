<?php
$page_title = 'Order Success';
require_once 'includes/header.php';

$order_number = $_GET['order'] ?? '';
$order = getSingle("SELECT * FROM orders WHERE order_number = '$order_number' AND user_id = " . (getUserId() ?: 0));

if (!$order) {
    redirect('index.php');
}
?>

<div class="success-section">
    <div class="container">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        <h2>Order Placed Successfully!</h2>
        <p>Thank you for your order. We've received your order and will process it soon.</p>
        
        <div class="order-number">
            Order Number: <strong><?php echo $order['order_number']; ?></strong>
        </div>
        
        <div class="order-details-card">
            <div class="row">
                <div class="col-md-6">
                    <h5>Shipping Address</h5>
                    <p>
                        <?php echo $order['first_name'] . ' ' . $order['last_name']; ?><br>
                        <?php echo $order['address']; ?><br>
                        <?php echo $order['city']; ?>, <?php echo $order['state']; ?> - <?php echo $order['pincode']; ?><br>
                        Phone: <?php echo $order['phone']; ?>
                    </p>
                </div>
                <div class="col-md-6">
                    <h5>Order Summary</h5>
                    <p>
                        Items: <?php echo CURRENCY . number_format($order['subtotal']); ?><br>
                        Shipping: <?php echo $order['shipping_charge'] == 0 ? 'Free' : CURRENCY . number_format($order['shipping_charge']); ?><br>
                        <strong>Total: <?php echo CURRENCY . number_format($order['total']); ?></strong>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="success-actions mt-4">
            <a href="orders.php" class="btn btn-primary">View Orders</a>
            <a href="products.php" class="btn btn-outline-primary">Continue Shopping</a>
        </div>
    </div>
</div>

<style>
.order-details-card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    margin: 30px auto;
    max-width: 600px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.order-details-card h5 {
    font-weight: 600;
    margin-bottom: 15px;
    color: #2874f0;
}

.success-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
}
</style>

<?php require_once 'includes/footer.php'; ?>
