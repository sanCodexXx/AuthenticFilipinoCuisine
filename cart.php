<?php
session_start();
require 'includes/auth.php';

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$cart_total = 0;

foreach($cart_items as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}

if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}

if (isset($_GET['remove'])) {
    $index = intval($_GET['remove']);
    
    if (isset($_SESSION['cart'][$index])) {
        array_splice($_SESSION['cart'], $index, 1);
    }
    
    header("Location: cart.php");
    exit();
}

// Handle quantity increase/decrease
if (isset($_GET['increase'])) {
    $index = intval($_GET['increase']);
    if (isset($_SESSION['cart'][$index])) {
        $_SESSION['cart'][$index]['quantity']++;
    }
    header("Location: cart.php");
    exit();
}

if (isset($_GET['decrease'])) {
    $index = intval($_GET['decrease']);
    if (isset($_SESSION['cart'][$index])) {
        if ($_SESSION['cart'][$index]['quantity'] > 1) {
            $_SESSION['cart'][$index]['quantity']--;
        } else {
            array_splice($_SESSION['cart'], $index, 1);
        }
    }
    header("Location: cart.php");
    exit();
}

include 'includes/header.php';
?>

<main class="main-content">
    <div class="cart-section">
        <div class="cart-container">
            <div class="cart-header">
                <h2><i class='bx bx-shopping-bag'></i> Your Order</h2>
            </div>
            
            <?php if(count($cart_items) > 0): ?>
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($cart_items as $index => $item): ?>
                                <?php $subtotal = $item['price'] * $item['quantity']; ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                        <?php if(!empty($item['notes'])): ?>
                                            <br><small class="item-notes">Note: <?php echo htmlspecialchars(substr($item['notes'], 0, 50)); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <div class="qty-wrapper">
                                            <a href="?decrease=<?php echo $index; ?>" class="qty-btn">-</a>
                                            <span class="qty-value"><?php echo $item['quantity']; ?></span>
                                            <a href="?increase=<?php echo $index; ?>" class="qty-btn">+</a>
                                        </div>
                                    </td>
                                    <td class="subtotal">₱<?php echo number_format($subtotal, 2); ?></td>
                                    <td>
                                        <a href="#" onclick="showDeleteModal('Remove this item from your cart?', function() { window.location.href = '?remove=<?php echo $index; ?>'; }); return false;" class="remove-item-btn">
                                            <i class='bx bx-trash'></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <div class="cart-summary">
                        <div class="cart-total">
                            Total: <span>₱<?php echo number_format($cart_total, 2); ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="cart-actions">
                    <a href="adventure.php" class="btn-outline">Continue Shopping</a>
                    <a href="checkout.php" class="btn-primary">Proceed to Checkout</a>
                </div>
            <?php else: ?>
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <i class='bx bx-shopping-bag'></i>
                    </div>
                    <p>Your order is empty</p>
                    <a href="adventure.php" class="btn-primary">Browse Menu</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<style>
.cart-section {
    max-width: 1000px;
    margin: 0 auto;
    padding: 2rem;
}

.cart-container {
    background: white;
    border-radius: 24px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.cart-header {
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #e9ecef;
}

.cart-header h2 {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #B8860B;
    font-size: 1.3rem;
    margin: 0;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
}

.cart-table th {
    text-align: left;
    padding: 1rem 0.5rem;
    color: #6c757d;
    font-weight: 600;
    border-bottom: 1px solid #e9ecef;
}

.cart-table td {
    padding: 1rem 0.5rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.qty-wrapper {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.qty-btn {
    width: 28px;
    height: 28px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: #1a1a2e;
    font-weight: bold;
    transition: all 0.3s;
}

.qty-btn:hover {
    background: #B8860B;
    color: white;
    border-color: #B8860B;
}

.qty-value {
    min-width: 30px;
    text-align: center;
    font-weight: 500;
}

.subtotal {
    font-weight: 700;
    color: #B8860B;
}

.remove-item-btn {
    color: #dc3545;
    font-size: 1.2rem;
    text-decoration: none;
}

.remove-item-btn:hover {
    color: #c82333;
}

.item-notes {
    font-size: 0.7rem;
    color: #6c757d;
}

.cart-summary {
    display: flex;
    justify-content: flex-end;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid #e9ecef;
}

.cart-total {
    font-size: 1.2rem;
    font-weight: 600;
}

.cart-total span {
    font-size: 1.4rem;
    color: #B8860B;
}

.cart-actions {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    margin-top: 1.5rem;
}

.btn-outline {
    background: transparent;
    border: 2px solid #B8860B;
    color: #B8860B;
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-outline:hover {
    background: #B8860B;
    color: white;
    transform: translateY(-2px);
}

.btn-primary {
    background: #B8860B;
    color: white;
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.btn-primary:hover {
    background: #8B6508;
    transform: translateY(-2px);
}

.empty-cart {
    text-align: center;
    padding: 3rem;
}

.empty-cart-icon i {
    font-size: 4rem;
    color: #e9ecef;
    margin-bottom: 1rem;
}

.empty-cart p {
    margin-bottom: 1.5rem;
    color: #6c757d;
}

@media (max-width: 768px) {
    .cart-section {
        padding: 1rem;
    }
    
    .cart-container {
        padding: 1rem;
    }
    
    .cart-table th, .cart-table td {
        padding: 0.8rem 0.3rem;
        font-size: 0.85rem;
    }
    
    .cart-actions {
        flex-direction: column;
    }
}
</style>

<?php include 'includes/footer.php'; ?>