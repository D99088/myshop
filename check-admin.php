<?php
require_once 'includes/database.php';

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$result = mysqli_query($conn, "SELECT * FROM admins");
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: " . $row['id'] . "<br>";
    echo "Username: " . $row['username'] . "<br>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Password hash: " . $row['password'] . "<br><br>";
}

$hash = password_verify('admin123', $row['password']) ? 'VALID' : 'INVALID';
echo "Password 'admin123' verification: " . $hash;
