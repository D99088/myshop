<?php
$page_title = 'My Profile';
require_once 'includes/header.php';

if (!userLoggedIn()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $state = sanitize($_POST['state']);
    $pincode = sanitize($_POST['pincode']);
    
    runQuery("UPDATE users SET name = '$name', phone = '$phone', address = '$address', city = '$city', state = '$state', pincode = '$pincode' WHERE id = " . getUserId());
    
    $_SESSION['user_name'] = $name;
    $success = "Profile updated successfully";
}

$user = getSingle("SELECT * FROM users WHERE id = " . getUserId());
?>

<div class="profile-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="profile-sidebar">
                    <div class="user-info">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <h5 class="user-name"><?php echo $user['name']; ?></h5>
                        <p class="user-email"><?php echo $user['email']; ?></p>
                    </div>
                    <ul class="profile-menu">
                        <li><a href="profile.php" class="active"><i class="fas fa-user"></i> My Profile</a></li>
                        <li><a href="orders.php"><i class="fas fa-box"></i> My Orders</a></li>
                        <li><a href="wishlist.php"><i class="fas fa-heart"></i> Wishlist</a></li>
                        <li><a href="addresses.php"><i class="fas fa-map-marker-alt"></i> Addresses</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="profile-content">
                    <h4>Edit Profile</h4>
                    
                    <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?php echo $user['email']; ?>" disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo $user['phone']; ?>" maxlength="10">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2"><?php echo $user['address']; ?></textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" value="<?php echo $user['city']; ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control" value="<?php echo $user['state']; ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pincode</label>
                                <input type="text" name="pincode" class="form-control" value="<?php echo $user['pincode']; ?>" maxlength="6">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
