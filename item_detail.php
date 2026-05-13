<?php
session_start();
require 'includes/auth.php';

if (!isset($_GET['id'])) {
    header("Location: adventure.php");
    exit();
}

$item_id = intval($_GET['id']);

// Get item details
$stmt = $conn->prepare("SELECT * FROM menu WHERE id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if (!$item) {
    header("Location: adventure.php");
    exit();
}
$stmt->close();

// Get approved reviews
$reviews = [];
$review_stmt = $conn->prepare("
    SELECT r.*, u.username, u.profile_image 
    FROM food_reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.menu_item_id = ? AND r.status = 'approved'
    ORDER BY r.created_at DESC
");
$review_stmt->bind_param("i", $item_id);
$review_stmt->execute();
$reviews_result = $review_stmt->get_result();
while ($row = $reviews_result->fetch_assoc()) {
    $reviews[] = $row;
}
$review_stmt->close();

// Get pending review from current user
$user_review = null;
if (isset($_SESSION['user_id'])) {
    $pending_stmt = $conn->prepare("SELECT * FROM food_reviews WHERE menu_item_id = ? AND user_id = ?");
    $pending_stmt->bind_param("ii", $item_id, $_SESSION['user_id']);
    $pending_stmt->execute();
    $user_review = $pending_stmt->get_result()->fetch_assoc();
    $pending_stmt->close();
}

// Get average rating
$avg_stmt = $conn->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM food_reviews WHERE menu_item_id = ? AND status = 'approved'");
$avg_stmt->bind_param("i", $item_id);
$avg_stmt->execute();
$rating_data = $avg_stmt->get_result()->fetch_assoc();
$avg_rating = round($rating_data['avg_rating'] ?? 0, 1);
$total_reviews = $rating_data['total'] ?? 0;
$avg_stmt->close();

// Handle review submission
$review_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) {
        echo "<script>showErrorModal('Please login to submit a review.');</script>";
    } else {
        $rating = intval($_POST['rating']);
        $review_text = trim($_POST['review_text']);
        
        if ($rating < 1 || $rating > 5) {
            echo "<script>showErrorModal('Please select a rating.');</script>";
        } elseif (empty($review_text)) {
            echo "<script>showErrorModal('Please enter your review.');</script>";
        } else {
            $insert_stmt = $conn->prepare("INSERT INTO food_reviews (menu_item_id, user_id, rating, review_text, status) VALUES (?, ?, ?, ?, 'pending')");
            $insert_stmt->bind_param("iiis", $item_id, $_SESSION['user_id'], $rating, $review_text);
            if ($insert_stmt->execute()) {
                echo "<script>showSuccessModal('Thank you for your review! It will be visible after approval.'); setTimeout(function() { location.reload(); }, 2000);</script>";
            } else {
                echo "<script>showErrorModal('Failed to submit review. Please try again.');</script>";
            }
            $insert_stmt->close();
        }
    }
}

// Handle add to cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $quantity = intval($_POST['quantity']);
    if ($quantity < 1) $quantity = 1;
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    $found = false;
    foreach ($_SESSION['cart'] as $index => $cart_item) {
        if ($cart_item['id'] == $item_id) {
            $_SESSION['cart'][$index]['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $_SESSION['cart'][] = array(
            'id' => $item_id,
            'name' => $item['name'],
            'price' => $item['price'],
            'quantity' => $quantity
        );
    }
    
    echo "<script>showSuccessModal('Added to cart!'); updateCartCount();</script>";
}

// Get similar items (from same island)
$similar_stmt = $conn->prepare("SELECT * FROM menu WHERE island = ? AND id != ? LIMIT 4");
$similar_stmt->bind_param("si", $item['island'], $item_id);
$similar_stmt->execute();
$similar_items = $similar_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$similar_stmt->close();

include 'includes/header.php';
?>

<main class="main-content">
    <div class="item-detail-section">
        <div class="item-detail-container">
            <div class="item-detail-grid">
                <div class="item-image">
                    <?php 
                    $image_path = !empty($item['image_path']) && file_exists($item['image_path']) 
                        ? htmlspecialchars($item['image_path']) 
                        : 'assets/plate-placeholder.png';
                    ?>
                    <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                </div>
                
                <div class="item-info">
                    <div class="item-category">
                        <span class="badge"><?php echo htmlspecialchars($item['island']); ?></span>
                        <span class="badge region"><?php echo htmlspecialchars(str_replace($item['island'] . ' – ', '', $item['region'])); ?></span>
                    </div>
                    
                    <h1><?php echo htmlspecialchars($item['name']); ?></h1>
                    
                    <div class="item-rating">
                        <div class="stars">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class='bx <?php echo $i <= $avg_rating ? 'bxs-star' : 'bx-star'; ?>' style="color: #ffc107;"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="rating-value"><?php echo $avg_rating; ?> out of 5</span>
                        <span class="review-count">(<?php echo $total_reviews; ?> reviews)</span>
                    </div>
                    
                    <div class="item-price">
                        ₱<?php echo number_format($item['price'], 2); ?>
                    </div>
                    
                    <p class="item-description">
                        <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                    </p>
                    
                    <form method="post" class="add-to-cart-form">
                        <div class="qty-selector">
                            <label>Quantity:</label>
                            <div class="qty-controls">
                                <button type="button" class="qty-decr">-</button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1">
                                <button type="button" class="qty-incr">+</button>
                            </div>
                        </div>
                        
                        <div class="item-actions">
                            <button type="submit" name="add_to_cart" class="btn-primary btn-large">
                                <i class='bx bx-cart-add'></i> Add to Cart
                            </button>
                            <a href="adventure.php" class="btn-outline">Back to Menu</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- You May Also Like Section -->
            <?php if(count($similar_items) > 0): ?>
                <div class="similar-items">
                    <h3>You May Also Like</h3>
                    <div class="similar-grid">
                        <?php foreach($similar_items as $similar): ?>
                            <div class="similar-card">
                                <a href="item_detail.php?id=<?php echo $similar['id']; ?>">
                                    <img src="<?php echo !empty($similar['image_path']) && file_exists($similar['image_path']) ? htmlspecialchars($similar['image_path']) : 'assets/plate-placeholder.png'; ?>" alt="<?php echo htmlspecialchars($similar['name']); ?>">
                                    <div class="similar-info">
                                        <h4><?php echo htmlspecialchars($similar['name']); ?></h4>
                                        <p class="similar-price">₱<?php echo number_format($similar['price'], 2); ?></p>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Reviews Section -->
            <div class="reviews-section">
                <h3>Customer Reviews</h3>
                
                <?php if($user_review && $user_review['status'] == 'pending'): ?>
                    <div class="alert alert-info">
                        <i class='bx bx-time'></i> Your review is pending approval. Thank you for your feedback!
                    </div>
                <?php elseif($user_review && $user_review['status'] == 'rejected'): ?>
                    <div class="alert alert-warning">
                        <i class='bx bx-error'></i> Your review was not approved. Please submit a new review.
                    </div>
                <?php endif; ?>
                
                <?php if(!$user_review || ($user_review['status'] != 'pending' && $user_review['status'] != 'approved')): ?>
                    <div class="write-review">
                        <h4>Write a Review</h4>
                        <form method="post" id="reviewForm">
                            <div class="rating-input">
                                <label>Your Rating:</label>
                                <div class="rating-stars">
                                    <i class='bx bx-star' data-rating="1"></i>
                                    <i class='bx bx-star' data-rating="2"></i>
                                    <i class='bx bx-star' data-rating="3"></i>
                                    <i class='bx bx-star' data-rating="4"></i>
                                    <i class='bx bx-star' data-rating="5"></i>
                                </div>
                                <input type="hidden" name="rating" id="rating-value" required>
                            </div>
                            
                            <div class="form-group">
                                <textarea name="review_text" rows="4" placeholder="Share your experience with this dish..." required></textarea>
                            </div>
                            
                            <button type="submit" name="submit_review" class="btn-primary">Submit Review</button>
                        </form>
                    </div>
                <?php endif; ?>
                
                <div class="reviews-list">
                    <?php if(count($reviews) > 0): ?>
                        <?php foreach($reviews as $review): ?>
                            <div class="review-card">
                                <div class="review-header">
                                    <div class="reviewer-info">
                                        <img src="<?php echo !empty($review['profile_image']) ? htmlspecialchars($review['profile_image']) : 'assets/default-avatar.png'; ?>" class="reviewer-avatar">
                                        <strong><?php echo htmlspecialchars($review['username']); ?></strong>
                                    </div>
                                    <div class="review-rating">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class='bx <?php echo $i <= $review['rating'] ? 'bxs-star' : 'bx-star'; ?>' style="color: #ffc107;"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p class="review-text"><?php echo htmlspecialchars($review['review_text']); ?></p>
                                <p class="review-date"><?php echo date('F d, Y', strtotime($review['created_at'])); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-reviews">No reviews yet. Be the first to review this dish!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.item-detail-section {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.item-detail-container {
    background: white;
    border-radius: 24px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.item-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
}

.item-image img {
    width: 100%;
    border-radius: 20px;
    object-fit: cover;
}

.item-category {
    margin-bottom: 1rem;
}

.badge {
    display: inline-block;
    padding: 0.3rem 0.8rem;
    background: #f8f9fa;
    border-radius: 20px;
    font-size: 0.75rem;
    color: #667eea;
    margin-right: 0.5rem;
}

.badge.region {
    background: #fff8f0;
}

.item-info h1 {
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
    color: #1a1a2e;
}

.item-rating {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.stars {
    display: flex;
    gap: 0.2rem;
}

.rating-value, .review-count {
    font-size: 0.85rem;
    color: #6c757d;
}

.item-price {
    font-size: 2rem;
    font-weight: 700;
    color: #667eea;
    margin-bottom: 1rem;
}

.item-description {
    color: #6c757d;
    line-height: 1.8;
    margin-bottom: 1.5rem;
}

.qty-selector {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.qty-controls {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.qty-controls button {
    width: 32px;
    height: 32px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1.2rem;
    transition: all 0.3s;
}

.qty-controls button:hover {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

.qty-controls input {
    width: 60px;
    text-align: center;
    padding: 0.4rem;
    border: 1px solid #e9ecef;
    border-radius: 8px;
}

.item-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.btn-large {
    padding: 0.8rem 1.8rem;
}

/* Similar Items */
.similar-items {
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 1px solid #e9ecef;
}

.similar-items h3 {
    margin-bottom: 1.5rem;
    color: #1a1a2e;
}

.similar-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1.5rem;
}

.similar-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s;
}

.similar-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.similar-card a {
    text-decoration: none;
    color: inherit;
}

.similar-card img {
    width: 100%;
    height: 140px;
    object-fit: cover;
}

.similar-info {
    padding: 1rem;
    text-align: center;
}

.similar-info h4 {
    font-size: 0.9rem;
    margin-bottom: 0.3rem;
    color: #1a1a2e;
}

.similar-price {
    color: #667eea;
    font-weight: 700;
    margin-bottom: 0;
}

/* Reviews Section */
.reviews-section {
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 1px solid #e9ecef;
}

.reviews-section > h3 {
    margin-bottom: 1.5rem;
    color: #1a1a2e;
}

.write-review {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 20px;
    margin-bottom: 2rem;
}

.write-review h4 {
    margin-bottom: 1rem;
}

.rating-input {
    margin-bottom: 1rem;
}

.rating-input label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.rating-stars {
    display: flex;
    gap: 0.3rem;
}

.rating-stars i {
    font-size: 1.5rem;
    cursor: pointer;
    color: #e9ecef;
    transition: all 0.3s;
}

.rating-stars i:hover,
.rating-stars i.active {
    color: #ffc107;
}

.write-review textarea {
    width: 100%;
    padding: 0.8rem;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    font-family: inherit;
    resize: vertical;
}

.write-review textarea:focus {
    outline: none;
    border-color: #667eea;
}

.reviews-list {
    margin-top: 1.5rem;
}

.review-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 16px;
    padding: 1rem;
    margin-bottom: 1rem;
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.reviewer-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.reviewer-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
}

.review-text {
    color: #6c757d;
    margin-bottom: 0.5rem;
    line-height: 1.6;
}

.review-date {
    font-size: 0.7rem;
    color: #adb5bd;
}

.no-reviews {
    text-align: center;
    padding: 2rem;
    color: #6c757d;
}

.alert {
    padding: 1rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
}

.alert-info {
    background: #d1ecf1;
    color: #0c5460;
    border-left: 4px solid #17a2b8;
}

.alert-warning {
    background: #fff3cd;
    color: #856404;
    border-left: 4px solid #ffc107;
}

@media (max-width: 768px) {
    .item-detail-section {
        padding: 1rem;
    }
    
    .item-detail-container {
        padding: 1rem;
    }
    
    .item-detail-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .item-actions {
        flex-direction: column;
    }
    
    .similar-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Quantity controls
document.querySelector('.qty-decr')?.addEventListener('click', function() {
    let input = document.getElementById('quantity');
    let val = parseInt(input.value);
    if (val > 1) input.value = val - 1;
});

document.querySelector('.qty-incr')?.addEventListener('click', function() {
    let input = document.getElementById('quantity');
    let val = parseInt(input.value);
    if (val < 99) input.value = val + 1;
});

// Rating stars for review
document.querySelectorAll('.rating-stars i').forEach(star => {
    star.addEventListener('click', function() {
        let rating = parseInt(this.dataset.rating);
        document.getElementById('rating-value').value = rating;
        
        document.querySelectorAll('.rating-stars i').forEach(s => {
            let starRating = parseInt(s.dataset.rating);
            if (starRating <= rating) {
                s.classList.add('active');
                s.classList.remove('bx-star');
                s.classList.add('bxs-star');
            } else {
                s.classList.remove('active');
                s.classList.remove('bxs-star');
                s.classList.add('bx-star');
            }
        });
    });
});

// Review form submission
document.getElementById('reviewForm')?.addEventListener('submit', function(e) {
    const rating = document.getElementById('rating-value').value;
    const reviewText = document.querySelector('textarea[name="review_text"]').value;
    
    if (!rating || rating < 1) {
        e.preventDefault();
        showErrorModal('Please select a rating.');
        return false;
    }
    
    if (!reviewText.trim()) {
        e.preventDefault();
        showErrorModal('Please enter your review.');
        return false;
    }
    
    showLoadingModal('Submitting your review...');
});
</script>

<?php include 'includes/footer.php'; ?>