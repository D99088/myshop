<?php
ob_start();
require_once 'includes/config.php';
require_once 'includes/database.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$product_id = (int)($_POST['product_id'] ?? $_GET['product_id'] ?? 0);

$response = ['success' => false, 'message' => '', 'wishlist_count' => 0];

switch ($action) {
    case 'add':
        if (!userLoggedIn()) {
            $response['redirect'] = 'login.php';
            $response['message'] = 'Please login to add to wishlist';
            echo json_encode($response);
            exit;
        }
        
        $existing = getSingle("SELECT id FROM wishlist WHERE user_id = " . getUserId() . " AND product_id = $product_id");
        
        if ($existing) {
            runQuery("DELETE FROM wishlist WHERE id = " . $existing['id']);
            $response['success'] = true;
            $response['message'] = 'Removed from wishlist';
        } else {
            runQuery("INSERT INTO wishlist (user_id, product_id) VALUES (" . getUserId() . ", $product_id)");
            $response['success'] = true;
            $response['message'] = 'Added to wishlist';
        }
        
        $wishlist = getSingle("SELECT COUNT(*) as total FROM wishlist WHERE user_id = " . getUserId());
        $response['wishlist_count'] = $wishlist['total'] ?? 0;
        break;
        
    case 'remove':
        if (!userLoggedIn()) {
            echo json_encode($response);
            exit;
        }
        
        runQuery("DELETE FROM wishlist WHERE user_id = " . getUserId() . " AND product_id = $product_id");
        $response['success'] = true;
        $response['message'] = 'Removed from wishlist';
        
        $wishlist = getSingle("SELECT COUNT(*) as total FROM wishlist WHERE user_id = " . getUserId());
        $response['wishlist_count'] = $wishlist['total'] ?? 0;
        break;
        
    case 'check':
        if (!userLoggedIn()) {
            $response['success'] = true;
            $response['in_wishlist'] = false;
        } else {
            $existing = getSingle("SELECT id FROM wishlist WHERE user_id = " . getUserId() . " AND product_id = $product_id");
            $response['success'] = true;
            $response['in_wishlist'] = $existing ? true : false;
        }
        break;
        
    case 'check_multiple':
        if (!userLoggedIn()) {
            $response['success'] = true;
            $response['items'] = [];
        } else {
            $product_ids = explode(',', $_GET['product_ids'] ?? '');
            $items = [];
            foreach ($product_ids as $pid) {
                $pid = (int)$pid;
                if ($pid > 0) {
                    $existing = getSingle("SELECT id FROM wishlist WHERE user_id = " . getUserId() . " AND product_id = $pid");
                    $items[] = ['product_id' => $pid, 'in_wishlist' => $existing ? true : false];
                }
            }
            $response['success'] = true;
            $response['items'] = $items;
        }
        break;
        
    default:
        $response['message'] = 'Invalid action';
}

echo json_encode($response);
ob_end_flush();
exit;
