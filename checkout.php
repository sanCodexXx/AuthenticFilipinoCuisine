<?php
session_start();
require 'includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$cart_total = 0;

foreach ($cart_items as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}

if (empty($cart_items)) {
    header("Location: cart.php");
    exit();
}

$tax = $cart_total * 0.12;
$grand_total = $cart_total + $tax;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_type = $_POST['order_type'];
    $payment_method = 'cash';
    
    $order_number = 'ORD-' . strtoupper(uniqid());
    
    $stmt = $conn->prepare("
        INSERT INTO orders 
        (user_id, order_number, order_type, payment_method, payment_status, subtotal, tax, total_amount, status) 
        VALUES (?, ?, ?, ?, 'paid', ?, ?, ?, 'pending')
    ");
    
    $stmt->bind_param(
        "isssddd",
        $_SESSION['user_id'],
        $order_number,
        $order_type,
        $payment_method,
        $cart_total,
        $tax,
        $grand_total
    );
    
    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;
        
        $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, item_name, quantity, price) VALUES (?, ?, ?, ?)");
        
        foreach ($cart_items as $item) {
            $item_stmt->bind_param("isid", $order_id, $item['name'], $item['quantity'], $item['price']);
            $item_stmt->execute();
        }
        $item_stmt->close();
        
        // Clear the cart
        unset($_SESSION['cart']);
        
        // Redirect to receipt page
        header("Location: receipt.php?order_id=" . $order_id);
        exit();
    } else {
        $error_message = "Failed to place order. Please try again.";
    }
    $stmt->close();
}

include 'includes/header.php';
?>

<div class="checkout-section">
    <h1 class="section-title">Checkout</h1>
    
    <?php if(isset($error_message)): ?>
        <div class="error-message"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <div class="checkout-grid">
        <!-- ORDER SUMMARY -->
        <div class="order-summary">
            <h3>Order Summary</h3>
            
            <?php foreach ($cart_items as $item): ?>
                <div class="summary-item">
                    <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                    <span>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                </div>
            <?php endforeach; ?>
            
            <div class="summary-totals">
                <div class="summary-line">
                    <span>Subtotal:</span>
                    <span>₱<?php echo number_format($cart_total, 2); ?></span>
                </div>
                <div class="summary-line">
                    <span>Tax (12%):</span>
                    <span>₱<?php echo number_format($tax, 2); ?></span>
                </div>
                <div class="summary-line total">
                    <span>Total:</span>
                    <span>₱<?php echo number_format($grand_total, 2); ?></span>
                </div>
            </div>
        </div>
        
        <!-- CHECKOUT FORM -->
        <form method="post" class="checkout-form" id="checkoutForm">
            <div class="form-card">
                <h3>Order Type</h3>
                <div class="order-type" id="orderType">
                    <div class="type-option selected" data-type="dine_in">
                        <i class='bx bx-store'></i>
                        <span>Dine In</span>
                    </div>
                    <div class="type-option" data-type="takeout">
                        <i class='bx bx-package'></i>
                        <span>Takeout</span>
                    </div>
                </div>
                <input type="hidden" name="order_type" id="order_type" value="dine_in">
            </div>
            
            <div class="form-card">
                <h3>Payment Method</h3>
                <div class="payment-methods">
                    <div class="payment-option selected">
                        <i class='bx bx-money'></i>
                        <span>Pay at the Counter</span>
                    </div>
                </div>
                <input type="hidden" name="payment_method" value="cash">
            </div>
            
            <div class="form-actions">
                <a href="cart.php" class="btn-outline">Back to Cart</a>
                <button type="button" class="btn-primary" id="showConfirmBtn">Place Order</button>
            </div>
        </form>
    </div>
</div>

<!-- Order Confirmation Modal -->
<div id="confirmModal" class="modal-overlay">
    <div class="modal-container confirm-order-modal">
        <div class="modal-icon">
            <i class='bx bx-question-mark'></i>
        </div>
        <h3>Confirm Your Order</h3>
        <div class="order-details-preview">
            <div class="preview-row">
                <span>Order Type:</span>
                <strong id="previewOrderType">Dine In</strong>
            </div>
            <div class="preview-row">
                <span>Payment Method:</span>
                <strong>Cash on Pickup</strong>
            </div>
            <div class="preview-row total-row">
                <span>Total Amount:</span>
                <strong class="total-amount">₱<?php echo number_format($grand_total, 2); ?></strong>
            </div>
        </div>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-cancel" onclick="closeConfirmModal()">Cancel</button>
            <button class="modal-btn modal-btn-confirm" id="confirmOrderBtn">Confirm Order</button>
        </div>
    </div>
</div>

<style>
.checkout-section {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.section-title {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 2rem;
    color: #1a1a2e;
}

.checkout-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 2rem;
}

.order-summary {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 20px;
    height: fit-content;
}

.order-summary h3 {
    margin-bottom: 1rem;
    color: #1a1a2e;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 0.8rem 0;
    border-bottom: 1px solid #e9ecef;
}

.summary-totals {
    margin-top: 1rem;
    padding-top: 1rem;
}

.summary-line {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
}

.summary-line.total {
    font-size: 1.2rem;
    font-weight: 700;
    color: #D4A04A;
    border-top: 2px solid #e9ecef;
    margin-top: 0.5rem;
    padding-top: 1rem;
}

.form-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 20px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.form-card h3 {
    margin-bottom: 1rem;
    color: #1a1a2e;
}

.order-type {
    display: flex;
    gap: 1rem;
}

.type-option {
    flex: 1;
    text-align: center;
    padding: 1rem;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s;
}

.type-option.selected {
    border-color: #D4A04A;
    background: rgba(212, 160, 74, 0.1);
}

.type-option i {
    font-size: 1.5rem;
    display: block;
    margin-bottom: 0.5rem;
}

.payment-methods {
    display: flex;
    gap: 1rem;
}

.payment-option {
    flex: 1;
    text-align: center;
    padding: 1rem;
    border: 2px solid #28a745;
    border-radius: 12px;
    background: rgba(40, 167, 69, 0.1);
}

.payment-option i {
    font-size: 1.5rem;
    display: block;
    margin-bottom: 0.5rem;
    color: #28a745;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
}

.btn-outline {
    background: transparent;
    border: 2px solid #D4A04A;
    color: #D4A04A;
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-outline:hover {
    background: #D4A04A;
    color: white;
    transform: translateY(-2px);
}

.btn-primary {
    background: #D4A04A;
    color: white;
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: #B8860B;
    transform: translateY(-2px);
}

.error-message {
    background: #FDF0EF;
    color: #C7253E;
    padding: 1rem;
    border-radius: 12px;
    margin-bottom: 1rem;
    border-left: 3px solid #C7253E;
}

/* Modal Styles */
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    justify-content: center;
    align-items: center;
    z-index: 10000;
}

.modal-overlay.show {
    display: flex;
    animation: fadeIn 0.3s ease;
}

.modal-container {
    background: white;
    border-radius: 24px;
    width: 90%;
    max-width: 450px;
    padding: 2rem;
    text-align: center;
    animation: modalPop 0.3s ease;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes modalPop {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.modal-icon {
    width: 80px;
    height: 80px;
    background: #fff8f0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
}

.modal-icon i {
    font-size: 3rem;
    color: #D4A04A;
}

.modal-container h3 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    color: #1a1a2e;
}

.order-details-preview {
    background: #f8f9fa;
    border-radius: 16px;
    padding: 1rem;
    margin: 1rem 0;
    text-align: left;
}

.preview-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid #e9ecef;
}

.preview-row:last-child {
    border-bottom: none;
}

.preview-row.total-row {
    margin-top: 0.5rem;
    padding-top: 0.8rem;
    border-top: 2px solid #e9ecef;
    font-size: 1.1rem;
}

.total-amount {
    color: #D4A04A;
    font-size: 1.2rem;
}

.modal-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 1.5rem;
}

.modal-btn {
    padding: 0.7rem 1.5rem;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.9rem;
}

.modal-btn-cancel {
    background: #e9ecef;
    color: #4a5568;
}

.modal-btn-cancel:hover {
    background: #dee2e6;
    transform: translateY(-2px);
}

.modal-btn-confirm {
    background: #D4A04A;
    color: white;
}

.modal-btn-confirm:hover {
    background: #B8860B;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .checkout-section {
        padding: 1rem;
    }
    
    .checkout-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .order-type {
        flex-direction: column;
    }
    
    .form-actions {
        flex-direction: column;
    }
}
</style>

<script>
// Update order type preview
document.querySelectorAll('.type-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.type-option').forEach(opt => opt.classList.remove('selected'));
        this.classList.add('selected');
        const orderType = this.dataset.type;
        document.getElementById('order_type').value = orderType;
        document.getElementById('previewOrderType').textContent = orderType === 'dine_in' ? 'Dine In' : 'Takeout';
    });
});

// Show confirmation modal
document.getElementById('showConfirmBtn').addEventListener('click', function() {
    document.getElementById('confirmModal').classList.add('show');
});

// Close modal
function closeConfirmModal() {
    document.getElementById('confirmModal').classList.remove('show');
}

// Confirm order and submit form
document.getElementById('confirmOrderBtn').addEventListener('click', function() {
    closeConfirmModal();
    document.getElementById('checkoutForm').submit();
});

// Close modal when clicking outside
window.addEventListener('click', function(e) {
    const modal = document.getElementById('confirmModal');
    if (e.target === modal) {
        closeConfirmModal();
    }
});
</script>

<?php include 'includes/footer.php'; ?>