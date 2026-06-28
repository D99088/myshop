<?php
ob_start();
require_once 'includes/config.php';
require_once 'includes/database.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if (!userLoggedIn()) {
    $response['redirect'] = 'login.php';
    $response['message'] = 'Please login to submit review';
    echo json_encode($response);
    exit;
}

$product_id = (int)$_POST['product_id'];
$rating = (int)$_POST['rating'];
$review_text = escape(sanitize($_POST['review_text'] ?? ''));

if ($rating < 1 || $rating > 5) {
    $response['message'] = 'Invalid rating';
    echo json_encode($response);
    exit;
}

$existing = getSingle("SELECT id FROM reviews WHERE user_id = " . getUserId() . " AND product_id = $product_id");

if ($existing) {
    runQuery("UPDATE reviews SET rating = $rating, review_text = '$review_text' WHERE id = " . $existing['id']);
    $response['message'] = 'Review updated successfully';
} else {
    runQuery("INSERT INTO reviews (user_id, product_id, rating, review_text) VALUES (" . getUserId() . ", $product_id, $rating, '$review_text')");
    $response['message'] = 'Review submitted successfully';
}

$product = getSingle("SELECT AVG(rating) as avg_rating, COUNT(*) as review_count FROM reviews WHERE product_id = $product_id");
runQuery("UPDATE products SET rating = " . ($product['avg_rating'] ?? 0) . ", review_count = " . ($product['review_count'] ?? 0) . " WHERE id = $product_id");

$response['success'] = true;

echo json_encode($response);
exit;
