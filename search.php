<?php
$page_title = 'Search Results';
require_once 'includes/header.php';

$q = sanitize($_GET['q'] ?? '');

$products = get("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.status = 'active' AND (p.name LIKE '%$q%' OR p.description LIKE '%$q%' OR p.brand LIKE '%$q%')
    ORDER BY p.created_at DESC LIMIT 20");
?>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Search Results</li>
        </ol>
    </nav>
    
    <h2 class="mb-4">Search Results for "<?php echo htmlspecialchars($q); ?>"</h2>
    
    <?php if (count($products) > 0): ?>
    <p class="text-muted mb-4"><?php echo count($products); ?> products found</p>
    
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        <?php foreach ($products as $product): ?>
        <div class="col">
            <div class="product-card h-100">
                <a href="product.php?slug=<?php echo $product['slug']; ?>">
                    <div class="product-image">
                        <img src="uploads/<?php echo $product['image'] ?: 'no-image.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="product-info">
                        <h5 class="product-brand"><?php echo $product['brand']; ?></h5>
                        <h4 class="product-name"><?php echo $product['name']; ?></h4>
                        <div class="product-rating">
                            <span class="rating"><?php echo number_format($product['rating'], 1); ?></span>
                            <i class="fas fa-star"></i>
                            <span class="review-count">(<?php echo $product['review_count']; ?>)</span>
                        </div>
                        <div class="product-price">
                            <span class="current-price"><?php echo CURRENCY . number_format($product['selling_price']); ?></span>
                            <span class="original-price"><?php echo CURRENCY . number_format($product['original_price']); ?></span>
                            <span class="discount"><?php echo round(($product['original_price'] - $product['selling_price']) / $product['original_price'] * 100); ?>% off</span>
                        </div>
                    </div>
                </a>
                <div class="product-actions">
                    <button class="btn btn-sm btn-outline-primary add-to-cart" data-id="<?php echo $product['id']; ?>" onclick="addToCart(<?php echo $product['id']; ?>)">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="no-products text-center py-5">
        <i class="fas fa-search fa-3x text-muted"></i>
        <h4 class="mt-3">No Products Found</h4>
        <p>Try searching with different keywords</p>
        <a href="products.php" class="btn btn-primary">Browse All Products</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
