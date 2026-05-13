<?php
session_start();
require 'includes/auth.php';

$featured_items = array();
$featured_query = "SELECT * FROM menu LIMIT 6";
$featured_result = $conn->query($featured_query);
while ($row = $featured_result->fetch_assoc()) {
    $featured_items[] = $row;
}

include 'includes/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">Discover <span>Authentic</span><br>Filipino Cuisine</h1>
                <p class="hero-subtitle">Experience the rich flavors and diverse culinary heritage of the Philippines, from the mountains of Luzon to the shores of Mindanao.</p>
                <div class="hero-buttons">
                    <a href="adventure.php" class="btn-primary">
                        <i class='bx bx-compass'></i> Start Adventure
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <img src="assets/old_mapa.png" alt="Philippine Map">
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="section-subtitle">Why Choose Us</div>
        <h2 class="section-title">What We Offer</h2>
        <div class="features-grid scroll-animate">
            <div class="feature-card">
                <i class='bx bx-restaurant feature-icon'></i>
                <h3>Authentic Recipes</h3>
                <p>Traditional family recipes passed down through generations, prepared with love and care.</p>
            </div>
            <div class="feature-card">
                <i class='bx bx-map-alt feature-icon'></i>
                <h3>Regional Specialties</h3>
                <p>Explore dishes from Luzon, Visayas, and Mindanao - each with unique flavors.</p>
            </div>
            <div class="feature-card">
                <i class='bx bx-car feature-icon'></i>
                <h3>Fast Delivery</h3>
                <p>Hot, fresh, and fast delivery right to your doorstep anywhere in the Philippines.</p>
            </div>
            <div class="feature-card">
                <i class='bx bx-shield-quarter feature-icon'></i>
                <h3>Quality Guaranteed</h3>
                <p>Fresh ingredients, strict hygiene standards, and authentic cooking methods.</p>
            </div>
        </div>
    </section>

    <!-- Featured Menu Section -->
    <section class="featured-menu">
        <div class="section-subtitle">Popular Dishes</div>
        <h2 class="section-title">Featured Menu</h2>
        <div class="menu-grid scroll-animate">
            <?php if(count($featured_items) > 0): ?>
                <?php foreach($featured_items as $item): ?>
                    <div class="menu-card">
                        <a href="item_detail.php?id=<?php echo $item['id']; ?>" class="menu-card-link">
                            <?php 
                            $image_path = !empty($item['image_path']) && file_exists($item['image_path']) 
                                ? htmlspecialchars($item['image_path']) 
                                : 'assets/plate-placeholder.png';
                            ?>
                            <img src="<?php echo $image_path; ?>" class="menu-image" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <div class="menu-info">
                                <h3 class="menu-name"><?php echo htmlspecialchars($item['name']); ?></h3>
                                <span class="menu-region">
                                    <i class='bx bx-map-pin'></i> 
                                    <?php echo htmlspecialchars(str_replace($item['island'] . ' – ', '', $item['region'])); ?>
                                </span>
                                <div class="menu-footer">
                                    <span class="menu-price">₱<?php echo number_format($item['price'], 2); ?></span>
                                </div>
                            </div>
                        </a>
                        <button class="add-to-cart-quick" data-id="<?php echo $item['id']; ?>" data-name="<?php echo htmlspecialchars($item['name']); ?>" data-price="<?php echo $item['price']; ?>">
                            <i class='bx bx-plus'></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-items">
                    <p>Menu items coming soon!</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="view-all-container">
            <a href="adventure.php" class="btn-primary">View Full Menu <i class='bx bx-right-arrow-alt'></i></a>
        </div>
    </section>
</main>

<style>
/* Hero Section */
.hero {
    position: relative;
    min-height: 85vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: url('assets/restaurant.jpg') no-repeat center center fixed;
    background-size: cover;
    margin-top: 0;
    padding: 4rem 5%;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(8px);
}

.hero-container {
    position: relative;
    z-index: 2;
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 4rem;
    flex-wrap: wrap;
}

.hero-content {
    flex: 1;
    color: white;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1rem;
    color: white;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.hero-title span {
    color: #D4A04A;
}

.hero-subtitle {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    color: rgba(255,255,255,0.9);
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
    line-height: 1.6;
}

.hero-image {
    flex: 1;
    text-align: center;
}

.hero-image img {
    max-width: 100%;
    width: 80%;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    transition: transform 0.3s;
}

.hero-image img:hover {
    transform: scale(1.02);
}

.hero-buttons {
    display: flex;
    gap: 1rem;
}

.btn-primary {
    background: #D4A04A;
    color: #1a1a2e;
    padding: 0.9rem 2rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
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
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

/* Features Section */
.features {
    padding: 5rem 5%;
    background: #f8f9fa;
}

.section-subtitle {
    text-align: center;
    color: #D4A04A;
    text-transform: uppercase;
    letter-spacing: 3px;
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
}

.section-title {
    text-align: center;
    font-size: 2.2rem;
    margin-bottom: 3rem;
    color: #1a1a2e;
    position: relative;
}

.section-title::after {
    content: '';
    display: block;
    width: 60px;
    height: 3px;
    background: #D4A04A;
    margin: 0.8rem auto 0;
    border-radius: 2px;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    max-width: 1200px;
    margin: 0 auto;
}

.feature-card {
    text-align: center;
    padding: 2rem;
    background: white;
    border-radius: 20px;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

.feature-icon {
    font-size: 2.8rem;
    color: #D4A04A;
    margin-bottom: 1rem;
}

.feature-card h3 {
    margin-bottom: 0.5rem;
    color: #1a1a2e;
}

.feature-card p {
    color: #6c757d;
    font-size: 0.9rem;
    line-height: 1.6;
}

/* Featured Menu */
.featured-menu {
    padding: 5rem 5%;
    max-width: 1400px;
    margin: 0 auto;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.menu-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: all 0.3s;
    position: relative;
}

.menu-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

.menu-card-link {
    text-decoration: none;
    display: block;
}

.menu-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.menu-info {
    padding: 1.2rem;
}

.menu-name {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 0.3rem;
    color: #1a1a2e;
}

.menu-region {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.75rem;
    color: #D4A04A;
}

.menu-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 0.8rem;
}

.menu-price {
    font-size: 1.2rem;
    font-weight: 700;
    color: #D4A04A;
}

.add-to-cart-quick {
    position: absolute;
    bottom: 1rem;
    right: 1rem;
    background: #D4A04A;
    color: white;
    border: none;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 1.2rem;
}

.add-to-cart-quick:hover {
    background: #B8860B;
    transform: scale(1.1);
}

.view-all-container {
    text-align: center;
    margin-top: 3rem;
}

.scroll-animate {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease;
}

.scroll-animate.animated {
    opacity: 1;
    transform: translateY(0);
}

.no-items {
    grid-column: 1 / -1;
    text-align: center;
    padding: 3rem;
    background: #f8f9fa;
    border-radius: 20px;
    color: #6c757d;
}

@media (max-width: 900px) {
    .hero-container {
        flex-direction: column;
        text-align: center;
    }
    
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-buttons {
        justify-content: center;
    }
    
    .hero-image img {
        width: 60%;
    }
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .menu-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Scroll animation
const animateElements = document.querySelectorAll('.scroll-animate');

function checkScroll() {
    animateElements.forEach(el => {
        const rect = el.getBoundingClientRect();
        const windowHeight = window.innerHeight;
        if (rect.top < windowHeight - 100) {
            el.classList.add('animated');
        }
    });
}

window.addEventListener('scroll', checkScroll);
window.addEventListener('load', checkScroll);

// Quick add to cart
document.querySelectorAll('.add-to-cart-quick').forEach(btn => {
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
                btn.innerHTML = '<i class="bx bx-check"></i>';
                setTimeout(() => {
                    btn.innerHTML = '<i class="bx bx-plus"></i>';
                }, 1000);
            }
        } catch (error) {
            showErrorModal('Failed to add item to cart');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>