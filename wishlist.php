<?php
$page_title = 'My Wishlist';
require_once 'includes/header.php';

if (!userLoggedIn()) {
    redirect('login.php');
}

$wishlist_items = get("SELECT w.*, p.name, p.image, p.selling_price, p.original_price, p.stock, p.slug 
    FROM wishlist w 
    LEFT JOIN products p ON w.product_id = p.id 
    WHERE w.user_id = " . getUserId() . " 
    ORDER BY w.created_at DESC");
?>

<div class="wishlist-section">
    <div class="container">
        <h2 class="mb-4">My Wishlist (<?php echo count($wishlist_items); ?> items)</h2>
        
        <?php if (count($wishlist_items) > 0): ?>
        <?php foreach ($wishlist_items as $item): ?>
        <div class="wishlist-item">
            <a href="product.php?slug=<?php echo $item['slug']; ?>">
                <img src="uploads/<?php echo $item['image'] ?: 'no-image.jpg'; ?>" alt="<?php echo $item['name']; ?>"
                     onerror="this.src='https://via.placeholder.com/100x100?text=Product'">
            </a>
            <div class="item-info">
                <a href="product.php?slug=<?php echo $item['slug']; ?>" class="item-title">
                    <?php echo $item['name']; ?>
                </a>
                <div class="item-price">
                    <?php echo CURRENCY . number_format($item['selling_price']); ?>
                    <?php if ($item['original_price'] > $item['selling_price']): ?>
                    <span class="original-price"><?php echo CURRENCY . number_format($item['original_price']); ?></span>
                    <?php endif; ?>
                </div>
                <?php if ($item['stock'] > 0): ?>
                <span class="text-success">In Stock</span>
                <?php else: ?>
                <span class="text-danger">Out of Stock</span>
                <?php endif; ?>
            </div>
            <div class="item-actions">
                <?php if ($item['stock'] > 0): ?>
                <button class="btn-add-cart" onclick="addToCart(<?php echo $item['product_id']; ?>); removeFromWishlist(<?php echo $item['product_id']; ?>);">
                    <i class="fas fa-shopping-cart"></i> Move to Cart
                </button>
                <?php endif; ?>
                <button class="btn-remove" onclick="removeFromWishlist(<?php echo $item['product_id']; ?>)">
                    <i class="fas fa-trash"></i> Remove
                </button>
            </div>
        </div>
        <?php endforeach; ?>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-heart fa-4x text-muted"></i>
            <h4 class="mt-3">Your Wishlist is Empty</h4>
            <p>Save items you like to your wishlist</p>
            <a href="products.php" class="btn btn-primary">Start Shopping</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
