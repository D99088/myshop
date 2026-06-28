<?php
$page_title = 'Product Details';
require_once 'includes/header.php';

$slug = $_GET['slug'] ?? '';
$product = getSingle("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.slug = '$slug' AND p.status = 'active'");

if (!$product) {
    redirect('products.php');
}

$related_products = get("SELECT p.* FROM products p 
    WHERE p.category_id = " . $product['category_id'] . " AND p.id != " . $product['id'] . " AND p.status = 'active' 
    LIMIT 4");

$reviews = get("SELECT r.*, u.name as user_name FROM reviews r 
    LEFT JOIN users u ON r.user_id = u.id 
    WHERE r.product_id = " . $product['id'] . " 
    ORDER BY r.created_at DESC LIMIT 10");
?>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php">Products</a></li>
            <li class="breadcrumb-item"><a href="products.php?category=<?php echo $product['category_name']; ?>"><?php echo $product['category_name']; ?></a></li>
            <li class="breadcrumb-item active"><?php echo $product['name']; ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Images -->
        <div class="col-lg-5">
            <div class="product-main-image">
                <img src="uploads/<?php echo $product['image'] ?: 'no-image.jpg'; ?>" alt="<?php echo $product['name']; ?>" id="mainImage">
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-lg-7">
            <div class="product-details">
                <p class="product-category"><?php echo $product['category_name']; ?></p>
                <h1 class="product-title"><?php echo $product['name']; ?></h1>
                <p class="product-brand">Brand: <strong><?php echo $product['brand']; ?></strong></p>
                
                <div class="product-rating-details">
                    <span class="rating-badge"><?php echo number_format($product['rating'], 1); ?> <i class="fas fa-star"></i></span>
                    <span class="review-count"><?php echo $product['review_count']; ?> Ratings & <?php echo count($reviews); ?> Reviews</span>
                </div>

                <div class="product-price-details">
                    <span class="current-price"><?php echo CURRENCY . number_format($product['selling_price']); ?></span>
                    <span class="original-price"><?php echo CURRENCY . number_format($product['original_price']); ?></span>
                    <span class="discount"><?php echo $product['original_price'] > 0 ? round(($product['original_price'] - $product['selling_price']) / $product['original_price'] * 100) . '% off' : ''; ?></span>
                </div>

                <div class="stock-status">
                    <?php if ($product['stock'] > 0): ?>
                    <span class="text-success"><i class="fas fa-check-circle"></i> In Stock (<?php echo $product['stock']; ?> available)</span>
                    <?php else: ?>
                    <span class="text-danger"><i class="fas fa-times-circle"></i> Out of Stock</span>
                    <?php endif; ?>
                </div>

                <div class="product-actions py-3">
                    <?php if ($product['stock'] > 0): ?>
                    <button class="btn btn-warning btn-lg add-to-cart-btn" data-id="<?php echo $product['id']; ?>" onclick="addToCart(<?php echo $product['id']; ?>)">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                    <button class="btn btn-outline-danger btn-lg add-wishlist-btn" data-id="<?php echo $product['id']; ?>" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                        <i class="far fa-heart"></i> WISHLIST
                    </button>
                    <?php else: ?>
                    <button class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
                    <?php endif; ?>
                </div>

                <div class="product-delivery">
                    <h6>Delivery Options</h6>
                    <div class="delivery-form">
                        <input type="text" class="form-control" placeholder="Enter Pincode" maxlength="6">
                        <button class="btn btn-outline-primary btn-sm">Check</button>
                    </div>
                </div>

                <div class="product-description mt-4">
                    <h5>Product Description</h5>
                    <p><?php echo nl2br($product['description']); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h4 class="mb-3">Reviews & Ratings</h4>
            <?php if (count($reviews) > 0): ?>
            <div class="reviews-list">
                <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <div class="review-header">
                        <span class="reviewer-name"><?php echo $review['user_name']; ?></span>
                        <span class="review-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                            <?php endfor; ?>
                        </span>
                    </div>
                    <p class="review-text"><?php echo $review['review_text']; ?></p>
                    <span class="review-date"><?php echo timeAgo($review['created_at']); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="text-muted">No reviews yet. Be the first to review this product!</p>
            <?php endif; ?>

            <?php if (userLoggedIn()): ?>
            <div class="add-review-form mt-4">
                <h5>Write a Review</h5>
                <form action="submit-review.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div class="rating-input">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" name="rating" value="<?php echo $i; ?>" id="rating<?php echo $i; ?>" required>
                            <label for="rating<?php echo $i; ?>"><i class="fas fa-star"></i></label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Review</label>
                        <textarea name="review_text" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </form>
            </div>
            <?php else: ?>
            <p class="mt-3"><a href="login.php">Login</a> to write a review</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (count($related_products) > 0): ?>
    <div class="related-products mt-5">
        <h4 class="mb-3">Similar Products</h4>
        <div class="row row-cols-2 row-cols-md-4 g-3">
            <?php foreach ($related_products as $related): ?>
            <div class="col">
                <div class="product-card h-100">
                    <a href="product.php?slug=<?php echo $related['slug']; ?>">
                        <div class="product-image">
                            <img src="uploads/<?php echo $related['image'] ?: 'no-image.jpg'; ?>" alt="<?php echo $related['name']; ?>">
                        </div>
                        <div class="product-info">
                            <h5 class="product-brand"><?php echo $related['brand']; ?></h5>
                            <h4 class="product-name"><?php echo $related['name']; ?></h4>
                            <div class="product-price">
                                <span class="current-price"><?php echo CURRENCY . number_format($related['selling_price']); ?></span>
                                <span class="original-price"><?php echo CURRENCY . number_format($related['original_price']); ?></span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.rating-input {
    direction: rtl;
    display: inline-flex;
}
.rating-input input {
    display: none;
}
.rating-input label {
    cursor: pointer;
    color: #ddd;
    font-size: 24px;
    padding: 0 5px;
}
.rating-input input:checked ~ label,
.rating-input label:hover,
.rating-input label:hover ~ label {
    color: #ffc107;
}
</style>

<?php require_once 'includes/footer.php'; ?>
