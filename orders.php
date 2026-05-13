<?php
session_start();
require 'includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Pagination settings
$limit = 5; // Orders per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Get total orders count for pagination
$count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = ?");
$count_stmt->bind_param("i", $_SESSION['user_id']);
$count_stmt->execute();
$total_orders = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_orders / $limit);

// Get orders with pagination
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bind_param("iii", $_SESSION['user_id'], $limit, $offset);
$stmt->execute();
$orders = $stmt->get_result();

// Handle delete order
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // First delete order items
    $delete_items = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
    $delete_items->bind_param("i", $delete_id);
    $delete_items->execute();
    
    // Then delete order
    $delete_order = $conn->prepare("DELETE FROM orders WHERE id = ? AND user_id = ?");
    $delete_order->bind_param("ii", $delete_id, $_SESSION['user_id']);
    
    if ($delete_order->execute()) {
        echo "<script>showSuccessModal('Order deleted successfully!'); setTimeout(function() { window.location.href = 'orders.php'; }, 1500);</script>";
    } else {
        echo "<script>showErrorModal('Failed to delete order.');</script>";
    }
    $delete_order->close();
}

// Get random recommended items for "You May Also Like"
$recommended_stmt = $conn->query("SELECT * FROM menu ORDER BY RAND() LIMIT 4");
$recommended_items = [];
while ($row = $recommended_stmt->fetch_assoc()) {
    $recommended_items[] = $row;
}

include 'includes/header.php';
?>

<div class="orders-section">
    <h1 class="section-title">My Orders</h1>
    
    <?php if($orders->num_rows > 0): ?>
        <div class="orders-grid">
            <?php while($order = $orders->fetch_assoc()): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <strong>Order #<?php echo $order['order_number']; ?></strong>
                            <span class="order-date"><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></span>
                        </div>
                        <div class="order-header-actions">
                            <span class="order-status status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                            <button class="delete-order-btn" onclick="showDeleteModal('Delete this order? This action cannot be undone.', function() { window.location.href = '?delete_id=<?php echo $order['id']; ?>'; })">
                                <i class='bx bx-trash'></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="order-body">
                        <div class="order-detail">
                            <span>Total:</span>
                            <strong>₱<?php echo number_format($order['total_amount'], 2); ?></strong>
                        </div>
                        <div class="order-detail">
                            <span>Type:</span>
                            <span><?php echo ucfirst(str_replace('_', ' ', $order['order_type'])); ?></span>
                        </div>
                        <div class="order-detail">
                            <span>Payment:</span>
                            <span>Cash on Pickup</span>
                        </div>
                    </div>
                    
                    <div class="order-footer">
                        <a href="receipt.php?order_id=<?php echo $order['id']; ?>" class="btn-outline btn-sm">
                            <i class='bx bx-receipt'></i> View Receipt
                        </a>
                        <?php if($order['status'] == 'completed'): ?>
                            <a href="download_receipt.php?order_id=<?php echo $order['id']; ?>" class="btn-outline btn-sm">
                                <i class='bx bx-download'></i> Download
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        
        <!-- Pagination -->
        <?php if($total_pages > 1): ?>
            <div class="pagination">
                <?php if($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>" class="page-btn"><i class='bx bx-chevron-left'></i> Prev</a>
                <?php endif; ?>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="page-btn <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
                
                <?php if($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?>" class="page-btn">Next <i class='bx bx-chevron-right'></i></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
    <?php else: ?>
        <div class="empty-orders">
            <i class='bx bx-receipt'></i>
            <p>You haven't placed any orders yet.</p>
            <a href="adventure.php" class="btn-primary">Start Ordering</a>
        </div>
    <?php endif; ?>
    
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
.orders-section {
    max-width: 900px;
    margin: 0 auto;
    padding: 2rem;
}

.section-title {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 2rem;
    color: #1a1a2e;
}

.orders-grid {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.order-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s;
}

.order-card:hover {
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    background: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
}

.order-header-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.order-date {
    display: block;
    font-size: 0.75rem;
    color: #6c757d;
}

.order-status {
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-pending { background: #fff3cd; color: #856404; }
.status-confirmed { background: #d1ecf1; color: #0c5460; }
.status-preparing { background: #cfe2ff; color: #084298; }
.status-ready { background: #d4edda; color: #155724; }
.status-completed { background: #28a745; color: white; }
.status-cancelled { background: #dc3545; color: white; }

.delete-order-btn {
    background: none;
    border: none;
    color: #dc3545;
    cursor: pointer;
    font-size: 1.2rem;
    transition: all 0.3s;
    padding: 0.2rem;
}

.delete-order-btn:hover {
    color: #c82333;
    transform: scale(1.1);
}

.order-body {
    padding: 1rem 1.5rem;
    display: flex;
    gap: 2rem;
}

.order-detail {
    display: flex;
    gap: 0.5rem;
    font-size: 0.9rem;
}

.order-detail span:first-child {
    color: #6c757d;
}

.order-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid #e9ecef;
    display: flex;
    gap: 0.8rem;
}

.btn-sm {
    padding: 0.4rem 1rem;
    font-size: 0.8rem;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin-top: 2rem;
}

.page-btn {
    padding: 0.5rem 1rem;
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    text-decoration: none;
    color: #1a1a2e;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
}

.page-btn:hover,
.page-btn.active {
    background: #D4A04A;
    color: white;
    border-color: #D4A04A;
}

/* Empty Orders */
.empty-orders {
    text-align: center;
    padding: 4rem;
    background: white;
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.empty-orders i {
    font-size: 4rem;
    color: #e9ecef;
    margin-bottom: 1rem;
}

.empty-orders p {
    margin-bottom: 1.5rem;
    color: #6c757d;
}

/* You May Also Like Section */
.recommended-section {
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 1px solid #e9ecef;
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
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 12px;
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
}

.btn-primary {
    background: #D4A04A;
    color: #1a1a2e;
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: #B8860B;
    color: white;
    transform: translateY(-2px);
}

.btn-outline {
    background: transparent;
    border: 1px solid #D4A04A;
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
}

@media (max-width: 600px) {
    .orders-section {
        padding: 1rem;
    }
    
    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .order-body {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .order-footer {
        flex-direction: column;
    }
    
    .recommended-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .pagination {
        flex-wrap: wrap;
    }
}
</style>

<?php include 'includes/footer.php'; ?>