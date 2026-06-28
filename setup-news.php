<?php
require_once 'includes/config.php';
require_once 'includes/database.php';

$sql = "CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    type ENUM('new', 'offer', 'announcement') DEFAULT 'announcement',
    link VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "Table 'news' created successfully!<br>";
} else {
    echo "Error: " . mysqli_error($conn) . "<br>";
}

$news = get("SELECT * FROM news");
if (count($news) == 0) {
    $sample_news = [
        ['title' => 'New Arrivals: Summer Collection 2026!', 'type' => 'new', 'link' => 'products.php?sort=newest'],
        ['title' => 'Flat 50% OFF on Electronics!', 'type' => 'offer', 'link' => 'products.php'],
        ['title' => 'Free Shipping on orders above Rs.499', 'type' => 'announcement', 'link' => ''],
        ['title' => 'MEGA SALE: Up to 70% OFF on Clothing', 'type' => 'offer', 'link' => 'products.php'],
        ['title' => 'Just In: Latest Smartphones Now Available!', 'type' => 'new', 'link' => 'products.php'],
    ];
    
    foreach ($sample_news as $item) {
        $title = escape($item['title']);
        $type = $item['type'];
        $link = escape($item['link']);
        mysqli_query($conn, "INSERT INTO news (title, type, link, status) VALUES ('$title', '$type', '$link', 'active')");
        echo "Added: " . $item['title'] . "<br>";
    }
} else {
    echo "News already exists: " . count($news) . " items<br>";
}

echo "<br><a href='index.php'>Go to Home</a>";
?>
