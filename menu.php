<?php
session_start();
require 'includes/auth.php';

$selected_island = isset($_GET['island']) ? $_GET['island'] : '';
$selected_region = isset($_GET['region']) ? $_GET['region'] : '';
$show_all = isset($_GET['all']) ? true : false;

$islandRegions = array(
    'Luzon' => array('Ilocos Region', 'Cagayan Valley', 'Central Luzon', 'CALABARZON', 'MIMAROPA', 'Bicol Region', 'Cordillera', 'Metro Manila'),
    'Visayas' => array('Western Visayas', 'Central Visayas', 'Eastern Visayas'),
    'Mindanao' => array('Zamboanga Peninsula', 'Northern Mindanao', 'Davao Region', 'SOCCSKSARGEN', 'Caraga Region', 'Bangsamoro')
);

$query = "SELECT * FROM menu WHERE 1=1";
$params = array();
$types = "";

if (!$show_all) {
    if ($selected_region != '') {
        $query .= " AND region = ?";
        $params[] = $selected_region;
        $types .= "s";
    } elseif ($selected_island != '') {
        $query .= " AND island = ?";
        $params[] = $selected_island;
        $types .= "s";
    }
}

$query .= " ORDER BY name";

$stmt = $conn->prepare($query);
if (count($params) > 0) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$menuResult = $stmt->get_result();

$menuItems = array();
while ($row = $menuResult->fetch_assoc()) {
    $menuItems[] = $row;
}
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $item_id = $_POST['item_id'];
    $item_name = $_POST['item_name'];
    $item_price = $_POST['item_price'];
    $quantity = intval($_POST['quantity']);
    $special_notes = isset($_POST['special_notes']) ? $_POST['special_notes'] : '';
    
    if ($quantity < 1) $quantity = 1;
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    $found = false;
    foreach ($_SESSION['cart'] as $index => $item) {
        if ($item['id'] == $item_id) {
            $_SESSION['cart'][$index]['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $_SESSION['cart'][] = array(
            'id' => $item_id,
            'name' => $item_name,
            'price' => $item_price,
            'quantity' => $quantity,
            'notes' => $special_notes
        );
    }
    
    $success_message = "Added to cart!";
}
?>

<?php include 'includes/header.php'; ?>

<main class="l-main">
    <section class="adventure-page section bd-container">
        <span class="section-subtitle">Explore & Taste</span>
        <h2 class="section-title">Regional Cuisine Adventure</h2>

        <?php if(isset($success_message)): ?>
        <div style="background: #28a745; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; text-align: center;">
            <?php echo $success_message; ?>
        </div>
        <?php endif; ?>

        <div class="filter-section">
            <h3 class="filter-title">Explore by Region</h3>
            
            <div class="filter-buttons">
                <a href="?all=1" class="filter-btn <?php echo $show_all ? 'active' : ''; ?>">All Regions</a>
                
                <?php foreach(array_keys($islandRegions) as $island): ?>
                <a href="?island=<?php echo urlencode($island); ?>" class="filter-btn <?php echo ($selected_island == $island && !$selected_region) ? 'active' : ''; ?>">
                    <?php echo $island; ?>
                </a>
                <?php endforeach; ?>
            </div>

            <?php if($selected_island != '' && isset($islandRegions[$selected_island])): ?>
            <div class="region-subfilter">
                <span class="region-label">Regions:</span>
                <?php foreach($islandRegions[$selected_island] as $region): ?>
                <a href="?region=<?php echo urlencode($region); ?>" class="region-btn <?php echo ($selected_region == $region) ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($region); ?>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="current-filter">
                <strong>Showing:</strong> 
                <?php if($show_all): ?>
                    All Regions
                <?php elseif($selected_region != ''): ?>
                    <?php echo htmlspecialchars($selected_region); ?>
                <?php elseif($selected_island != ''): ?>
                    <?php echo htmlspecialchars($selected_island); ?> (All Regions)
                <?php else: ?>
                    All Regions
                <?php endif; ?>
                <span class="result-count">- <?php echo count($menuItems); ?> dishes found</span>
            </div>
        </div>

        <div class="menu__container bd-grid">
            <?php if(count($menuItems) > 0): ?>
                <?php foreach($menuItems as $item): ?>
                <div class="menu__content">
                    <?php 
                    $image_path = !empty($item['image_path']) && file_exists($item['image_path']) 
                        ? htmlspecialchars($item['image_path']) 
                        : 'assets/plate-placeholder.png';
                    ?>
                    <img src="<?php echo $image_path; ?>" class="menu__img" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <div class="menu__info">
                        <h3 class="menu__name"><?php echo htmlspecialchars($item['name']); ?></h3>
                        <span class="menu__region"><?php echo htmlspecialchars(str_replace($item['island'] . ' – ', '', $item['region'])); ?></span>
                        <span class="menu__detail"><?php echo htmlspecialchars(substr($item['description'], 0, 80)); ?>...</span>
                        <div class="menu__footer">
                            <span class="menu__price">₱<?php echo number_format($item['price'], 2); ?></span>
                            <button class="button menu__button order-btn" data-id="<?php echo $item['id']; ?>" data-name="<?php echo htmlspecialchars($item['name']); ?>" data-price="<?php echo $item['price']; ?>" data-desc="<?php echo htmlspecialchars($item['description']); ?>" data-island="<?php echo htmlspecialchars($item['island']); ?>" data-region="<?php echo htmlspecialchars($item['region']); ?>" data-img="<?php echo $image_path; ?>">Order Now</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-items">
                    <p>No dishes found for this selection.</p>
                    <a href="adventure.php" class="button">View All Dishes</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<div class="modal" id="order-modal">
    <div class="modal-content order-detail">
        <span class="close-modal">&times;</span>
        <form method="post" action="">
            <input type="hidden" name="item_id" id="form-item-id">
            <input type="hidden" name="item_name" id="form-item-name">
            <input type="hidden" name="item_price" id="form-item-price">
            
            <img id="modal-img" src="" alt="" style="width: 100%; height: 200px; object-fit: cover; border-radius: 0.5rem;">
            <h3 id="modal-name"></h3>
            <p id="modal-desc"></p>
            <p><strong>Island:</strong> <span id="modal-island"></span></p>
            <p><strong>Region:</strong> <span id="modal-region"></span></p>
            <p class="price-display"><strong>Price:</strong> <span id="modal-price"></span></p>
            
            <div class="order-controls">
                <div class="qty-selector">
                    <button type="button" class="qty-btn" id="qty-minus">-</button>
                    <input type="number" name="quantity" id="qty-input" value="1" min="1" max="99">
                    <button type="button" class="qty-btn" id="qty-plus">+</button>
                </div>
                
                <div class="special-instructions">
                    <label for="special-notes">Special Instructions (optional):</label>
                    <textarea name="special_notes" id="special-notes" rows="3" placeholder="Any special requests?"></textarea>
                </div>
                
                <button type="submit" name="add_to_cart" class="button add-to-cart-btn">Add to Cart</button>
            </div>
        </form>
    </div>
</div>

<style>
.adventure-page {
    padding-top: calc(var(--header-height) + 2rem);
}

.filter-section {
    background: rgba(51, 32, 22, 0.7);
    backdrop-filter: blur(10px);
    border-radius: 1rem;
    padding: 1.5rem;
    margin-bottom: 2rem;
    border: 1px solid rgba(166, 123, 91, 0.3);
}

.filter-title {
    color: var(--title-color);
    font-size: 1.2rem;
    margin-bottom: 1rem;
    font-weight: 600;
}

.filter-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-bottom: 1rem;
}

.filter-btn {
    background: rgba(80, 45, 25, 0.6);
    color: var(--text-color);
    padding: 0.6rem 1.2rem;
    border-radius: 2rem;
    text-decoration: none;
    font-size: 0.85rem;
    transition: all 0.3s;
    border: 1px solid rgba(166, 123, 91, 0.3);
}

.filter-btn:hover, .filter-btn.active {
    background: var(--first-color);
    color: white;
    transform: translateY(-2px);
}

.region-subfilter {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.75rem;
    margin: 1rem 0;
    padding-top: 1rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.region-label {
    color: var(--first-color);
    font-weight: 600;
    font-size: 0.85rem;
}

.region-btn {
    background: rgba(80, 45, 25, 0.4);
    color: var(--text-color);
    padding: 0.4rem 1rem;
    border-radius: 2rem;
    text-decoration: none;
    font-size: 0.8rem;
    transition: all 0.3s;
    border: 1px solid rgba(166, 123, 91, 0.3);
}

.region-btn:hover, .region-btn.active {
    background: var(--first-color);
    color: white;
}

.current-filter {
    margin-top: 1rem;
    padding: 0.75rem;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 0.5rem;
    font-size: 0.9rem;
    color: var(--text-color-light);
}

.current-filter strong {
    color: var(--first-color);
}

.result-count {
    color: var(--first-color);
    margin-left: 0.5rem;
}

.menu__container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.8rem;
}

.menu__content {
    background: rgba(51, 32, 22, 0.75);
    border-radius: 1rem;
    overflow: hidden;
    transition: all 0.3s;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.menu__content:hover {
    transform: translateY(-5px);
    border-color: var(--first-color);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
}

.menu__img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.menu__info {
    padding: 1rem;
}

.menu__name {
    color: var(--title-color);
    font-size: 1.1rem;
    margin-bottom: 0.25rem;
    font-weight: 600;
}

.menu__region {
    display: inline-block;
    font-size: 0.7rem;
    color: var(--first-color);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 0.5rem;
}

.menu__detail {
    display: block;
    font-size: 0.8rem;
    color: var(--text-color-light);
    line-height: 1.4;
    margin-bottom: 1rem;
}

.menu__footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 0.5rem;
}

.menu__price {
    font-size: 1.2rem;
    color: var(--first-color);
    font-weight: 700;
}

.menu__button {
    padding: 0.5rem 1rem;
    font-size: 0.8rem;
    margin: 0;
    cursor: pointer;
}

.order-detail {
    max-width: 500px;
    width: 90%;
    max-height: 85vh;
    overflow-y: auto;
}

.price-display {
    font-size: 1.2rem;
}

.price-display span {
    color: var(--first-color);
    font-weight: 700;
}

.order-controls {
    margin-top: 1rem;
}

.qty-selector {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
}

.qty-btn {
    width: 2.2rem;
    height: 2.2rem;
    background: var(--first-color);
    border: none;
    color: white;
    font-size: 1.2rem;
    cursor: pointer;
    border-radius: 0.4rem;
}

.qty-btn:hover {
    background: var(--first-color-alt);
}

.qty-selector input {
    width: 3.5rem;
    text-align: center;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(166, 123, 91, 0.3);
    color: #3E2723;
    padding: 0.4rem;
    border-radius: 0.4rem;
    font-size: 1rem;
}

.special-instructions {
    margin-bottom: 1rem;
}

.special-instructions label {
    display: block;
    color: var(--title-color);
    margin-bottom: 0.5rem;
    font-size: 0.85rem;
}

.special-instructions textarea {
    width: 100%;
    padding: 0.6rem;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(166, 123, 91, 0.3);
    border-radius: 0.4rem;
    color: #3E2723;
    font-family: var(--body-font);
    resize: vertical;
}

.add-to-cart-btn {
    width: 100%;
    padding: 0.8rem;
    font-size: 1rem;
}

.no-items {
    text-align: center;
    padding: 3rem;
    background: rgba(51, 32, 22, 0.6);
    border-radius: 1rem;
    grid-column: 1 / -1;
}

.no-items p {
    margin: 1rem 0;
}

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    background: #2C1A14;
    border-radius: 1rem;
    position: relative;
}

.close-modal {
    position: absolute;
    top: 1rem;
    right: 1.5rem;
    font-size: 2rem;
    cursor: pointer;
    color: var(--first-color);
}

.close-modal:hover {
    color: var(--first-color-alt);
}

@media (max-width: 768px) {
    .filter-buttons {
        gap: 0.5rem;
    }
    
    .filter-btn {
        padding: 0.4rem 1rem;
        font-size: 0.75rem;
    }
    
    .menu__container {
        grid-template-columns: 1fr;
    }
    
    .menu__img {
        height: 180px;
    }
}
</style>

<script>
const modal = document.getElementById('order-modal');
const closeModal = document.querySelector('.close-modal');

document.querySelectorAll('.order-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('form-item-id').value = this.dataset.id;
        document.getElementById('form-item-name').value = this.dataset.name;
        document.getElementById('form-item-price').value = this.dataset.price;
        document.getElementById('modal-img').src = this.dataset.img;
        document.getElementById('modal-name').textContent = this.dataset.name;
        document.getElementById('modal-desc').textContent = this.dataset.desc;
        document.getElementById('modal-island').textContent = this.dataset.island;
        let regionDisplay = this.dataset.region.replace(this.dataset.island + ' – ', '');
        document.getElementById('modal-region').textContent = regionDisplay;
        document.getElementById('modal-price').innerHTML = '₱' + parseFloat(this.dataset.price).toFixed(2);
        document.getElementById('qty-input').value = 1;
        document.getElementById('special-notes').value = '';
        modal.style.display = 'flex';
    });
});

closeModal.addEventListener('click', function() {
    modal.style.display = 'none';
});

window.addEventListener('click', function(e) {
    if (e.target === modal) {
        modal.style.display = 'none';
    }
});

const qtyMinus = document.getElementById('qty-minus');
const qtyPlus = document.getElementById('qty-plus');
const qtyInput = document.getElementById('qty-input');

if (qtyMinus) {
    qtyMinus.addEventListener('click', function() {
        let val = parseInt(qtyInput.value);
        if (val > 1) {
            qtyInput.value = val - 1;
        }
    });
}

if (qtyPlus) {
    qtyPlus.addEventListener('click', function() {
        let val = parseInt(qtyInput.value);
        if (val < 99) {
            qtyInput.value = val + 1;
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>