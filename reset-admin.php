<?php
require_once 'includes/config.php';
require_once 'includes/database.php';

$new_password = 'admin123';
$hash = password_hash($new_password, PASSWORD_DEFAULT);

$admin = getSingle("SELECT id FROM admins WHERE username = 'admin'");

if ($admin) {
    $query = "UPDATE admins SET password = '$hash' WHERE username = 'admin'";
    mysqli_query($conn, $query);
    echo "Admin password updated successfully!<br>";
} else {
    $query = "INSERT INTO admins (username, email, password, name) VALUES ('admin', 'admin@shop.com', '$hash', 'Admin')";
    mysqli_query($conn, $query);
    echo "Admin created successfully!<br>";
}

echo "Username: admin<br>";
echo "Password: admin123";
