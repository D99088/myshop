<?php
$page_title = 'Home';
require_once 'includes/header.php';

$slides = get("SELECT * FROM slides WHERE status = 'active' ORDER BY sort_order, id LIMIT 5");
$featured_products = get("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.status = 'active' AND p.featured = '1' 
    ORDER BY p.created_at DESC LIMIT 12");

$new_products = get("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.status = 'active' 
    ORDER BY p.created_at DESC LIMIT 8");

$news = get("SELECT * FROM news WHERE status = 'active' ORDER BY created_at DESC");
?>
<!-- Scrolling News Bar -->
<section class="scrolling-bar py-2 mt-1">
    <div class="scrolling-items-container">
        <div class="scrolling-items">
            <?php if (count($news) > 0): ?>
                <?php for ($i = 0; $i < 3; $i++): ?>
                    <?php foreach ($news as $item): ?> 
                        <?php 
                        $icon = '';
                        if ($item['type'] == 'new') $icon = '🆕 ';
                        elseif ($item['type'] == 'offer') $icon = '🔥 ';
                        else $icon = '📢 ';
                        ?>
                        <?php if ($item['link']): ?>
                            <a href="<?php echo $item['link']; ?>" class="scroll-chip">
                                <?php echo $icon . htmlspecialchars($item['title']); ?>
                            </a>
                        <?php else: ?>
                            <span class="scroll-chip">
                                <?php echo $icon . htmlspecialchars($item['title']); ?>
                            </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endfor; ?>
            <?php else: ?>
                <span class="scroll-chip">🆕 New Arrivals Available Now! | 🔥 Special Offers Just for You!</span>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- Banner Slider -->
<section class="banner-slider">
    <div id="mainBanner" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php if (count($slides) > 0): ?>
                <?php foreach ($slides as $index => $slide): 
                    $bg_style = '';
                    if (!empty($slide['image']) && file_exists($slide['image'])) {
                        $bg_style = 'background-image: url(' . $slide['image'] . '); background-size: cover; background-position: center;';
                    } elseif (!empty($slide['background_color'])) {
                        $bg = trim($slide['background_color']);
                        if (strpos($bg, 'linear-gradient') !== false) {
                            $bg_style = 'background: ' . $bg;
                        } else {
                            $bg_style = 'background-color: ' . $bg;
                        }
                    } else {
                        $bg_style = 'background: linear-gradient(135deg, #2874f0, #1a5cd4)';
                    }
                ?>
                <div class="carousel-item <?php echo $index == 0 ? 'active' : ''; ?>">
                    <div class="banner-slide" style="<?= $bg_style ?>; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
                        <div class="banner-content" style="text-align: center; color: white;">
                            <h2 style="text-align: center; color: white;"><?= htmlspecialchars($slide['title']) ?></h2>
                            <?php if ($slide['subtitle']): ?>
                            <p style="text-align: center; color: white;"><?= htmlspecialchars($slide['subtitle']) ?></p>
                            <?php endif; ?>
                            <?php if ($slide['link']): ?>
                            <a href="<?= htmlspecialchars($slide['link']) ?>" class="btn btn-warning">Shop Now</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="carousel-item active">
                    <div class="banner-slide" style="background: linear-gradient(135deg, #2874f0, #1a5cd4);">
                        <div class="banner-content">
                            <h2>Welcome to ShopFlipkart</h2>
                            <p>Your One Stop Shop for Everything</p>
                            <a href="products.php" class="btn btn-warning">Shop Now</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php if (count($slides) > 1): ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainBanner" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainBanner" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
        <?php endif; ?>
    </div>
</section>

<!-- Featured Products -->
<section class="products-section py-3 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="section-title mb-0">Featured Products</h3>
            <a href="products.php" class="btn btn-outline-primary btn-sm">View All</a>
        </div>
        <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-4">
            <?php foreach ($featured_products as $product): ?>
            <div class="col">
                <div class="product-card h-100">
                    <a href="product.php?slug=<?php echo $product['slug']; ?>">
                        <div class="product-image">
                            <img src="uploads/<?php echo $product['image'] ?: 'no-image.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                            <?php if ($product['featured'] == '1'): ?>
                            <span class="badge bg-success">Featured</span>
                            <?php endif; ?>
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
                                <span class="discount"><?php echo $product['original_price'] > 0 ? round(($product['original_price'] - $product['selling_price']) / $product['original_price'] * 100) . '% off' : ''; ?></span>
                            </div>
                        </div>
                    </a>
                    <div class="product-actions">
                        <button class="btn btn-sm btn-outline-primary add-to-cart" data-id="<?php echo $product['id']; ?>" onclick="addToCart(<?php echo $product['id']; ?>)">
                            <i class="fas fa-shopping-cart"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger add-wishlist" data-id="<?php echo $product['id']; ?>" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- New Arrivals -->
<section class="products-section py-3">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="section-title mb-0">New Arrivals</h3>
            <a href="products.php?sort=newest" class="btn btn-outline-primary btn-sm">View All</a>
        </div>
        <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-4">
            <?php foreach ($new_products as $product): ?>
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
                            </div>
                        </div>
                    </a>
                    <div class="product-actions">
                        <button class="btn btn-sm btn-outline-primary add-to-cart" data-id="<?php echo $product['id']; ?>" onclick="addToCart(<?php echo $product['id']; ?>)">
                            <i class="fas fa-shopping-cart"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger add-wishlist" data-id="<?php echo $product['id']; ?>" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
