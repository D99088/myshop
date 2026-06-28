<?php
$page_title = 'Deposit';
require_once 'includes/header.php';

if (!userLoggedIn()) {
    redirect('login.php?redirect=deposit.php');
}

$user_id = getUserId();
$user = getSingle("SELECT * FROM users WHERE id = $user_id");

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = (float)$_POST['amount'];
    $payment_method = sanitize($_POST['payment_method']);
    $transaction_id = sanitize($_POST['transaction_id'] ?? '');
    
    if ($amount < 100) {
        $error = 'Minimum deposit amount is Rs. 100';
    } else {
        $query = "INSERT INTO deposits (user_id, amount, payment_method, transaction_id, status) 
                  VALUES ($user_id, $amount, '$payment_method', '$transaction_id', 'pending')";
        if (mysqli_query($conn, $query)) {
            $success = 'Deposit request submitted successfully! It will be processed within 24 hours.';
        } else {
            $error = 'Error submitting deposit. Please try again.';
        }
    }
}

$deposits = get("SELECT * FROM deposits WHERE user_id = $user_id ORDER BY created_at DESC");
$wallet_balance = getSingle("SELECT SUM(CASE WHEN status = 'approved' THEN amount ELSE 0 END) as balance FROM deposits WHERE user_id = $user_id");
$balance = $wallet_balance['balance'] ?? 0;
?>

<div class="container py-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-wallet"></i> Add Money to Wallet</h5>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <div class="text-center mb-4">
                        <h6 class="text-muted">Current Wallet Balance</h6>
                        <h2 class="text-success">Rs. <?php echo number_format($balance, 2); ?></h2>
                    </div>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Amount (Rs.)</label>
                            <input type="number" name="amount" class="form-control" min="100" step="1" placeholder="Enter amount (min Rs. 100)" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="upi">UPI</option>
                                <option value="card">Credit/Debit Card</option>
                                <option value="cash">Cash Deposit</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Transaction ID / Reference</label>
                            <input type="text" name="transaction_id" class="form-control" placeholder="Enter transaction ID" required>
                        </div>
                        
                        <div class="alert alert-info">
                            <small>
                                <strong>Bank Details for Deposit:</strong><br>
                                Account Name: ShopFlipkart<br>
                                Account Number: 1234567890<br>
                                IFSC Code: ABCD0001234<br>
                                Bank: Sample Bank
                            </small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Submit Deposit Request</button>
                    </form>
                </div>
            </div>
            
            <?php if (count($deposits) > 0): ?>
            <div class="card mt-4 shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Deposit History</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($deposits as $d): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($d['created_at'])); ?></td>
                                    <td>Rs. <?php echo number_format($d['amount'], 2); ?></td>
                                    <td><?php echo ucfirst(str_replace('_', ' ', $d['payment_method'])); ?></td>
                                    <td>
                                        <?php 
                                        $status_class = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'];
                                        ?>
                                        <span class="badge bg-<?php echo $status_class[$d['status']]; ?>">
                                            <?php echo ucfirst($d['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
