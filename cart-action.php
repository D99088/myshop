<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';
require_once 'includes/database.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$product_id = (int)($_POST['product_id'] ?? $_GET['product_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);

$response = ['success' => false, 'message' => '', 'cart_count' => 0];

if (!$product_id) {
    $response['message'] = 'Invalid product ID';
    echo json_encode($response);
    exit;
}

$user_id = userLoggedIn() ? getUserId() : 0;
$session_id = session_id();

if (empty($session_id)) {
    $response['message'] = 'Session not initialized';
    echo json_encode($response);
    exit;
}

switch ($action) {
    case 'add':
        $user_id = userLoggedIn() ? getUserId() : 0;
        $session_id = session_id();
        
        if ($user_id > 0) {
            $existing = getSingle("SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id");
            if ($existing) {
                runQuery("UPDATE cart SET quantity = quantity + $quantity WHERE id = " . $existing['id']);
            } else {
                runQuery("INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)");
            }
            $cart = getSingle("SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id");
            $cart_count = $cart['total'] ?? 0;
        } else {
            $existing = getSingle("SELECT * FROM cart WHERE session_id = '$session_id' AND product_id = $product_id");
            if ($existing) {
                runQuery("UPDATE cart SET quantity = quantity + $quantity WHERE id = " . $existing['id']);
            } else {
                runQuery("INSERT INTO cart (session_id, user_id, product_id, quantity) VALUES ('$session_id', 0, $product_id, $quantity)");
            }
            $cart = getSingle("SELECT SUM(quantity) as total FROM cart WHERE session_id = '$session_id'");
            $cart_count = $cart['total'] ?? 0;
        }
        
        $response['success'] = true;
        $response['message'] = 'Product added to cart';
        $response['cart_count'] = $cart_count;
        break;
        
    case 'update':
        $user_id = userLoggedIn() ? getUserId() : 0;
        $session_id = session_id();
        
        if ($quantity > 0) {
            if ($user_id > 0) {
                runQuery("UPDATE cart SET quantity = $quantity WHERE user_id = $user_id AND product_id = $product_id");
            } else {
                runQuery("UPDATE cart SET quantity = $quantity WHERE session_id = '$session_id' AND product_id = $product_id");
            }
            $response['success'] = true;
            $response['message'] = 'Cart updated';
        } else {
            if ($user_id > 0) {
                runQuery("DELETE FROM cart WHERE user_id = $user_id AND product_id = $product_id");
            } else {
                runQuery("DELETE FROM cart WHERE session_id = '$session_id' AND product_id = $product_id");
            }
            $response['success'] = true;
            $response['message'] = 'Item removed from cart';
        }
        
        if ($user_id > 0) {
            $cart = getSingle("SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id");
        } else {
            $cart = getSingle("SELECT SUM(quantity) as total FROM cart WHERE session_id = '$session_id'");
        }
        $response['cart_count'] = $cart['total'] ?? 0;
        break;
        
    case 'remove':
        $user_id = userLoggedIn() ? getUserId() : 0;
        $session_id = session_id();
        
        if ($user_id > 0) {
            runQuery("DELETE FROM cart WHERE user_id = $user_id AND product_id = $product_id");
        } else {
            runQuery("DELETE FROM cart WHERE session_id = '$session_id' AND product_id = $product_id");
        }
        $response['success'] = true;
        $response['message'] = 'Item removed from cart';
        
        if ($user_id > 0) {
            $cart = getSingle("SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id");
        } else {
            $cart = getSingle("SELECT SUM(quantity) as total FROM cart WHERE session_id = '$session_id'");
        }
        $response['cart_count'] = $cart['total'] ?? 0;
        break;
        
    case 'get_count':
        $user_id = userLoggedIn() ? getUserId() : 0;
        $session_id = session_id();
        
        if ($user_id > 0) {
            $cart = getSingle("SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id");
        } else {
            $cart = getSingle("SELECT SUM(quantity) as total FROM cart WHERE session_id = '$session_id'");
        }
        $response['success'] = true;
        $response['cart_count'] = $cart['total'] ?? 0;
        break;
        
    default:
        $response['message'] = 'Invalid action';
}

echo json_encode($response);
ob_end_flush();
exit;
