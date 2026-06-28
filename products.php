<?php
$page_title = 'Products';
require_once 'includes/header.php';

$category_slug = $_GET['category'] ?? '';
$search = $_GET['q'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$min_price = $_GET['min_price'] ?? 0;
$max_price = $_GET['max_price'] ?? 100000;
$page = $_GET['page'] ?? 1;
$limit = 12;
$offset = ($page - 1) * $limit;

$where = " WHERE p.status = 'active'";
$params = [];

if ($category_slug) {
    $cat = getSingle("SELECT id FROM categories WHERE slug = '$category_slug'");
    if ($cat) {
        $where .= " AND p.category_id = " . $cat['id'];
    }
}

if ($search) {
    $where .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%' OR p.brand LIKE '%$search%')";
}

$where .= " AND p.selling_price BETWEEN $min_price AND $max_price";

$order_by = "ORDER BY p.created_at DESC";
switch ($sort) {
    case 'price-low':
        $order_by = "ORDER BY p.selling_price ASC";
        break;
    case 'price-high':
        $order_by = "ORDER BY p.selling_price DESC";
        break;
    case 'rating':
        $order_by = "ORDER BY p.rating DESC";
        break;
    default:
        $order_by = "ORDER BY p.created_at DESC";
}

$products = get("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    $where $order_by LIMIT $limit OFFSET $offset");

$total_products = getSingle("SELECT COUNT(*) as total FROM products p $where");
$total_pages = ceil($total_products['total'] / $limit);

$categories = get("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
?>

<div class="container py-4">
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3">
            <div class="filter-section">
                <div class="filter-header">
                    <h5><i class="fas fa-filter"></i> Filters</h5>
                    <?php if ($category_slug || $search || $min_price > 0 || $max_price < 100000): ?>
                    <a href="products.php" class="clear-all">Clear All</a>
                    <?php endif; ?>
                </div>
                
                <div class="filter-group">
                    <a href="#categoryCollapse" data-bs-toggle="collapse" class="filter-group-header">
                        <span>Category</span>
                        <?php if ($category_slug): ?>
                        <span class="filter-badge"><?php echo count(array_filter([$category_slug])); ?></span>
                        <?php endif; ?>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="filter-group-content collapse" id="categoryCollapse">
                        <ul class="filter-list">
                            <li>
                                <a href="products.php" class="<?php echo !$category_slug ? 'active' : ''; ?>">
                                    <span>All Categories</span>
                                </a>
                            </li>
                            <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="?category=<?php echo $cat['slug']; ?>" class="<?php echo $category_slug == $cat['slug'] ? 'active' : ''; ?>">
                                    <span><?php echo $cat['name']; ?></span>
                                    <?php if ($category_slug == $cat['slug']): ?>
                                    <i class="fas fa-check"></i>
                                    <?php endif; ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="filter-group">
                    <a href="#priceCollapse" data-bs-toggle="collapse" class="filter-group-header">
                        <span>Price Range</span>
                        <?php if ($min_price > 0 || $max_price < 100000): ?>
                        <span class="filter-badge">1</span>
                        <?php endif; ?>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="filter-group-content collapse" id="priceCollapse">
                        <form method="GET" action="">
                            <?php if ($category_slug): ?>
                            <input type="hidden" name="category" value="<?php echo $category_slug; ?>">
                            <?php endif; ?>
                            <?php if ($search): ?>
                            <input type="hidden" name="q" value="<?php echo $search; ?>">
                            <?php endif; ?>
                            <div class="price-inputs">
                                <div class="price-field">
                                    <label>Min</label>
                                    <input type="number" name="min_price" class="form-control" placeholder="0" value="<?php echo $min_price; ?>">
                                </div>
                                <span class="price-separator">-</span>
                                <div class="price-field">
                                    <label>Max</label>
                                    <input type="number" name="max_price" class="form-control" placeholder="100000" value="<?php echo $max_price; ?>">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm w-100 mt-2">Apply Price</button>
                        </form>
                    </div>
                </div>

                <div class="filter-group">
                    <a href="#brandCollapse" data-bs-toggle="collapse" class="filter-group-header">
                        <span>Brand</span>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="filter-group-content collapse" id="brandCollapse">
                        <?php 
                        $brands = get("SELECT DISTINCT brand FROM products WHERE status = 'active' ORDER BY brand");
                        foreach ($brands as $brand): 
                        ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="brand<?php echo md5($brand['brand']); ?>">
                            <label class="form-check-label" for="brand<?php echo md5($brand['brand']); ?>">
                                <?php echo $brand['brand']; ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <div class="products-header">
                <div class="results-info">
                    <h4><?php echo $total_products['total']; ?> Products Found</h4>
                    <?php if ($category_slug || $search): ?>
                    <a href="products.php" class="clear-filters">Clear All</a>
                    <?php endif; ?>
                </div>
                <div class="sort-options">
                    <label>Sort by:</label>
                    <select class="form-select form-select-sm" onchange="window.location.href='?<?php echo http_build_query(array_merge($_GET, ['sort' => ''])); ?>&sort='+this.value">
                        <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                        <option value="price-low" <?php echo $sort == 'price-low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price-high" <?php echo $sort == 'price-high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="rating" <?php echo $sort == 'rating' ? 'selected' : ''; ?>>Customer Rating</option>
                    </select>
                </div>
            </div>

            <?php if ($search): ?>
            <div class="search-info mb-3">
                <p>Showing results for "<strong><?php echo $search; ?></strong>"</p>
            </div>
            <?php endif; ?>

            <?php if (count($products) > 0): ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <a href="product.php?slug=<?php echo $product['slug']; ?>" class="product-link">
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
                                <span class="discount"><?php echo $product['original_price'] > 0 ? round(($product['original_price'] - $product['selling_price']) / $product['original_price'] * 100) . '% off' : ''; ?></span>
                            </div>
                        </div>
                    </a>
                    <div class="product-actions">
                        <button class="btn btn-sm btn-outline-primary add-to-cart" data-id="<?php echo $product['id']; ?>" onclick="addToCart(<?php echo $product['id']; ?>)">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                        <button class="btn btn-sm btn-outline-danger add-wishlist" data-id="<?php echo $product['id']; ?>" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">Previous</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">Next</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>

            <?php else: ?>
            <div class="no-products text-center py-5">
                <i class="fas fa-search fa-3x text-muted"></i>
                <h4 class="mt-3">No Products Found</h4>
                <p>Try adjusting your search or filters</p>
                <a href="products.php" class="btn btn-primary">Browse All Products</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
