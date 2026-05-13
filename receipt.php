<?php
session_start();
require 'includes/auth.php';

if (!isset($_GET['order_id'])) {
    header("Location: home.php");
    exit();
}

$order_id = intval($_GET['order_id']);

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    header("Location: home.php");
    exit();
}

$items_stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items = $items_stmt->get_result();

// Get random recommended items for "You May Also Like"
$recommended_stmt = $conn->query("SELECT * FROM menu ORDER BY RAND() LIMIT 4");
$recommended_items = [];
while ($row = $recommended_stmt->fetch_assoc()) {
    $recommended_items[] = $row;
}

// Create text receipt file for download
$receipt_dir = "receipts/";
if (!is_dir($receipt_dir)) {
    mkdir($receipt_dir, 0777, true);
}

$filename = $receipt_dir . "receipt_" . $order['order_number'] . ".txt";
$file = fopen($filename, "w");

if ($file) {
    fwrite($file, "========================================\n");
    fwrite($file, "    AUTHENTIC FILIPINO CUISINE\n");
    fwrite($file, "========================================\n\n");
    fwrite($file, "ORDER RECEIPT\n\n");
    fwrite($file, "Order Number: " . $order['order_number'] . "\n");
    fwrite($file, "Date: " . date('F d, Y h:i A', strtotime($order['created_at'])) . "\n");
    fwrite($file, "Order Type: " . ucfirst($order['order_type']) . "\n");
    fwrite($file, "Payment Method: Cash on Pickup\n\n");
    fwrite($file, "----------------------------------------\n");
    fwrite($file, "ITEMS:\n");
    fwrite($file, "----------------------------------------\n");
    
    $items_stmt->execute();
    $items = $items_stmt->get_result();
    
    while ($item = $items->fetch_assoc()) {
        $subtotal = $item['price'] * $item['quantity'];
        fwrite($file, $item['item_name'] . "\n");
        fwrite($file, "  Qty: " . $item['quantity'] . " x ₱" . number_format($item['price'], 2) . " = ₱" . number_format($subtotal, 2) . "\n\n");
    }
    
    fwrite($file, "----------------------------------------\n");
    fwrite($file, "Subtotal: ₱" . number_format($order['subtotal'], 2) . "\n");
    fwrite($file, "Tax (12%): ₱" . number_format($order['tax'], 2) . "\n");
    fwrite($file, "TOTAL AMOUNT: ₱" . number_format($order['total_amount'], 2) . "\n\n");
    fwrite($file, "========================================\n");
    fwrite($file, "Thank you for ordering with us!\n");
    fwrite($file, "For inquiries: afc@gmail.com | +63 XXX XXX XXXX\n");
    fwrite($file, "========================================\n");
    fclose($file);
}

include 'includes/header.php';
?>

<!-- Success Modal - Shows automatically when page loads -->
<div id="successModal" class="modal-overlay success-modal show">
    <div class="modal-container">
        <div class="modal-icon">
            <i class='bx bx-check-circle'></i>
        </div>
        <h3>Order Placed Successfully!</h3>
        <p>Thank you for your order.</p>
        <p><strong>Order Number:</strong> <?php echo $order['order_number']; ?></p>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-confirm" onclick="closeSuccessModal()">Continue</button>
        </div>
    </div>
</div>

<div class="receipt-section">
    <div class="receipt-card" id="receipt-content">
        <div class="receipt-header">
            <img src="assets/logo.png" alt="Logo">
            <h2>Authentic Filipino Cuisine</h2>
            <p>Order Receipt</p>
        </div>
        
        <div class="receipt-info">
            <div class="info-row">
                <strong>Order Number:</strong>
                <span><?php echo $order['order_number']; ?></span>
            </div>
            <div class="info-row">
                <strong>Date:</strong>
                <span><?php echo date('F d, Y h:i A', strtotime($order['created_at'])); ?></span>
            </div>
            <div class="info-row">
                <strong>Order Type:</strong>
                <span><?php echo ucfirst($order['order_type']); ?></span>
            </div>
            <div class="info-row">
                <strong>Payment Method:</strong>
                <span>Cash on Pickup</span>
            </div>
            <div class="info-row">
                <strong>Payment Status:</strong>
                <span class="status-paid">Paid</span>
            </div>
            <div class="info-row">
                <strong>Order Status:</strong>
                <span class="status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
            </div>
        </div>
        
        <table class="receipt-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $items_stmt->execute();
                $items = $items_stmt->get_result();
                while($item = $items->fetch_assoc()): 
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                    <td>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right"><strong>Subtotal:</strong></td>
                    <td>₱<?php echo number_format($order['subtotal'], 2); ?></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right"><strong>Tax (12%):</strong></td>
                    <td>₱<?php echo number_format($order['tax'], 2); ?></td>
                </tr>
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>Total Amount:</strong></td>
                    <td><strong>₱<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                </tr>
            </tfoot>
        </table>
        
        
        <div class="receipt-footer">
            <p>Thank you for ordering with us!</p>
            <p>For inquiries, contact us at: afc@gmail.com | +63 XXX XXX XXXX</p>
        </div>
          <div class="receipt-actions">
        <button onclick="window.print()" class="btn-primary">
            <i class='bx bx-printer'></i> Print Receipt
        </button>
        <a href="<?php echo $filename; ?>" download class="btn-outline">
            <i class='bx bx-download'></i> Download TXT
        </a>
        <a href="adventure.php" class="btn-outline">
            <i class='bx bx-food-menu'></i> Continue Shopping
        </a>
    </div>
    </div>
    
    <!-- You May Also Like Section -->
    <?php if(count($recommended_items) > 0): ?>
        <div class="recommended-section">
            <h3>You May Also Like</h3>
            <div class="recommended-grid">
                <?php foreach($recommended_items as $item): ?>
                    <div class="recommended-card">
                        <a href="item_detail.php?id=<?php echo $item['id']; ?>">
                            <img src="<?php echo !empty($item['image_path']) && file_exists($item['image_path']) ? htmlspecialchars($item['image_path']) : 'assets/plate-placeholder.png'; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <div class="recommended-info">
                                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                <p class="recommended-price">₱<?php echo number_format($item['price'], 2); ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    
  
</div>

<style>
.receipt-section {
    max-width: 900px;
    margin: 0 auto;
    padding: 2rem;
}

.receipt-card {
    background: white;
    border-radius: 24px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.receipt-header {
    text-align: center;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid #e9ecef;
    margin-bottom: 1.5rem;
}

.receipt-header img {
    height: 60px;
    margin-bottom: 0.5rem;
}

.receipt-header h2 {
    color: #D4A04A;
    margin: 0.5rem 0;
}

.receipt-header p {
    color: #6c757d;
    font-size: 0.9rem;
}

.receipt-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 16px;
    margin-bottom: 1.5rem;
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid #e9ecef;
}

.info-row:last-child {
    border-bottom: none;
}

.receipt-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1.5rem;
}

.receipt-table th,
.receipt-table td {
    padding: 0.8rem;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.receipt-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #1a1a2e;
}

.text-right {
    text-align: right;
}

.total-row {
    font-size: 1.1rem;
}

.total-row td {
    border-top: 2px solid #e9ecef;
    padding-top: 1rem;
}

.special-instructions {
    background: #fff8f0;
    padding: 1rem;
    border-radius: 16px;
    margin: 1rem 0;
}

.receipt-footer {
    text-align: center;
    padding-top: 1.5rem;
    border-top: 1px solid #e9ecef;
    color: #6c757d;
    font-size: 0.85rem;
}

/* Recommended Section */
.recommended-section {
    background: white;
    border-radius: 24px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.recommended-section h3 {
    margin-bottom: 1rem;
    color: #1a1a2e;
}

.recommended-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 1rem;
}

.recommended-card {
    background: #f8f9fa;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s;
}

.recommended-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.recommended-card a {
    text-decoration: none;
    color: inherit;
}

.recommended-card img {
    width: 100%;
    height: 120px;
    object-fit: cover;
}

.recommended-info {
    padding: 0.8rem;
    text-align: center;
}

.recommended-info h4 {
    font-size: 0.85rem;
    margin-bottom: 0.3rem;
    color: #1a1a2e;
}

.recommended-price {
    color: #D4A04A;
    font-weight: 700;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.add-to-cart-recommended {
    background: #D4A04A;
    color: white;
    border: none;
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    cursor: pointer;
    font-size: 0.7rem;
    display: inline-flex;
    align-items: center;
    gap: 0.2rem;
    transition: all 0.3s;
}

.add-to-cart-recommended:hover {
    background: #B8860B;
    transform: scale(1.02);
}

.receipt-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary {
    background: #D4A04A;
    color: #1a1a2e;
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border: none;
    cursor: pointer;
}

.btn-primary:hover {
    background: #B8860B;
    color: white;
    transform: translateY(-2px);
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
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-outline:hover {
    background: #D4A04A;
    color: white;
    transform: translateY(-2px);
}

.status-paid {
    color: #28a745;
    font-weight: 600;
}

.status-pending {
    color: #ffc107;
    font-weight: 600;
}

.status-completed {
    color: #28a745;
    font-weight: 600;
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

.success-modal .modal-container {
    background: white;
    border-radius: 24px;
    width: 90%;
    max-width: 450px;
    padding: 2rem;
    text-align: center;
    animation: modalPop 0.3s ease;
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
    background: #d4edda;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
}

.modal-icon i {
    font-size: 3rem;
    color: #28a745;
}

.modal-container h3 {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
    color: #1a1a2e;
}

.modal-container p {
    color: #6c757d;
    margin-bottom: 0.5rem;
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
}

.modal-btn-confirm {
    background: #D4A04A;
    color: white;
}

.modal-btn-confirm:hover {
    background: #B8860B;
    transform: translateY(-2px);
}

@media print {
    .receipt-actions,
    .recommended-section,
    .modal-overlay,
    .header,
    .footer {
        display: none;
    }
    
    .receipt-section {
        padding: 0;
    }
    
    .receipt-card {
        box-shadow: none;
        padding: 0;
    }
}

@media (max-width: 600px) {
    .receipt-section {
        padding: 1rem;
    }
    
    .receipt-card {
        padding: 1rem;
    }
    
    .recommended-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .receipt-actions {
        flex-direction: column;
    }
    
    .receipt-actions .btn-primary,
    .receipt-actions .btn-outline {
        text-align: center;
        justify-content: center;
    }
}
</style>

<script>
// Close success modal
function closeSuccessModal() {
    document.getElementById('successModal').classList.remove('show');
}

// Add to cart for recommended items
document.querySelectorAll('.add-to-cart-recommended').forEach(btn => {
    btn.addEventListener('click', async function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const itemId = this.dataset.id;
        const itemName = this.dataset.name;
        const itemPrice = this.dataset.price;
        
        const formData = new FormData();
        formData.append('item_id', itemId);
        formData.append('item_name', itemName);
        formData.append('item_price', itemPrice);
        formData.append('quantity', 1);
        formData.append('add_to_cart', 1);
        
        try {
            const response = await fetch('quick_add_cart.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            if (data.success) {
                showSuccessModal('Item added to cart!');
                updateCartCount();
                btn.innerHTML = '<i class="bx bx-check"></i> Added';
                setTimeout(() => {
                    btn.innerHTML = '<i class="bx bx-plus"></i> Add';
                }, 2000);
            }
        } catch (error) {
            showErrorModal('Failed to add item to cart');
        }
    });
});

// Auto close modal after 3 seconds (optional)
setTimeout(function() {
    const modal = document.getElementById('successModal');
    if (modal && modal.classList.contains('show')) {
        setTimeout(function() {
            closeSuccessModal();
        }, 3000);
    }
}, 100);
</script>

<?php include 'includes/footer.php'; ?>