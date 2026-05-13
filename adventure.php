<?php
session_start();
require 'includes/auth.php';

$selected_island = isset($_GET['island']) ? $_GET['island'] : '';
$selected_region = isset($_GET['region']) ? $_GET['region'] : '';
$show_all = isset($_GET['all']) ? true : false;
$search = isset($_GET['search']) ? $_GET['search'] : '';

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

if ($search != '') {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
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

include 'includes/header.php';
?>

<main class="main-content">
    <div class="adventure-section">

        <div class="filter-container">
            <div class="search-bar">
                <form method="get" action="">
                    <input type="text" name="search" placeholder="Search for dishes..."
                        value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class='bx bx-search'></i></button>
                </form>
            </div>

            <button class="filter-toggle" onclick="toggleFilters()">
                <i class='bx bx-filter-alt'></i> Filters
            </button>

            <div class="filter-panel" id="filter-panel">
                <div class="filter-group">
                    <label><i class='bx bx-map'></i> Island</label>
                    <div class="filter-buttons">
                        <a href="?all=1" class="filter-btn <?php echo $show_all ? 'active' : ''; ?>">All Islands</a>
                        <?php foreach (array_keys($islandRegions) as $island): ?>
                            <a href="?island=<?php echo urlencode($island); ?>"
                                class="filter-btn <?php echo ($selected_island == $island && empty($selected_region) && !$show_all) ? 'active' : ''; ?>">
                                <?php echo $island; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if (!empty($selected_island) && !$show_all): ?>
                    <div class="filter-group">
                        <label><i class='bx bx-location-plus'></i> Region (<?php echo $selected_island; ?>)</label>
                        <div class="region-buttons">
                            <?php foreach ($islandRegions[$selected_island] as $region): ?>
                                <a href="?region=<?php echo urlencode($region); ?>&island=<?php echo urlencode($selected_island); ?>"
                                    class="region-btn <?php echo ($selected_region == $region) ? 'active' : ''; ?>">
                                    <?php echo htmlspecialchars($region); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($selected_region): ?>
                    <div class="current-filter-info">
                        <span><i class='bx bx-current-location'></i> Current:
                            <?php echo htmlspecialchars($selected_region); ?></span>
                        <a href="adventure.php?island=<?php echo urlencode($selected_island); ?>" class="clear-filter">
                            <i class='bx bx-x'></i> Clear
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="results-info">
            <span><i class='bx bx-dish'></i> <?php echo count($menuItems); ?> dishes found</span>
        </div>

        <div class="menu-grid">
            <?php if (count($menuItems) > 0): ?>
                <?php foreach ($menuItems as $item): ?>
                    <div class="menu-card">
                        <a href="item_detail.php?id=<?php echo $item['id']; ?>" class="menu-card-link">
                            <?php
                            $image_path = !empty($item['image_path']) && file_exists($item['image_path'])
                                ? htmlspecialchars($item['image_path'])
                                : 'assets/plate-placeholder.png';
                            ?>
                            <img src="<?php echo $image_path; ?>" class="menu-image"
                                alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <div class="menu-info">
                                <h3 class="menu-name"><?php echo htmlspecialchars($item['name']); ?></h3>
                                <div class="menu-meta">
                                    <span class="menu-region">
                                        <i class='bx bx-map-pin'></i>
                                        <?php echo htmlspecialchars(str_replace($item['island'] . ' – ', '', $item['region'])); ?>
                                    </span>
                                </div>
                                <p class="menu-desc"><?php echo htmlspecialchars(substr($item['description'], 0, 60)); ?>...</p>
                                <div class="menu-footer">
                                    <span class="menu-price">₱<?php echo number_format($item['price'], 2); ?></span>
                                </div>
                            </div>
                        </a>
                        <button class="add-cart-btn" data-id="<?php echo $item['id']; ?>"
                            data-name="<?php echo htmlspecialchars($item['name']); ?>"
                            data-price="<?php echo $item['price']; ?>">
                            <i class='bx bx-plus'></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <i class='bx bx-sad'></i>
                    <p>No dishes found matching your criteria.</p>
                    <a href="adventure.php" class="btn-outline">Clear Filters</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<style>
    .adventure-section {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem;
    }

    .filter-container {
        background: var(--white);
        border-radius: var(--border-radius);
        padding: 1.5rem;
        box-shadow: var(--shadow);
        margin-bottom: 2rem;
    }

    .search-bar {
        margin-bottom: 1rem;
    }

    .search-bar form {
        display: flex;
        gap: 0.5rem;
    }

    .search-bar input {
        flex: 1;
        padding: 0.8rem 1rem;
        border: 1px solid var(--light-gray);
        border-radius: var(--border-radius-sm);
        font-size: 1rem;
    }

    .search-bar input:focus {
        outline: none;
        border-color: var(--primary);
    }

    .search-bar button {
        padding: 0.8rem 1.5rem;
        background: var(--primary);
        color: var(--white);
        border: none;
        border-radius: var(--border-radius-sm);
        cursor: pointer;
    }

    .filter-toggle {
        display: none;
        width: 100%;
        padding: 0.8rem;
        background: var(--light);
        border: none;
        border-radius: var(--border-radius-sm);
        cursor: pointer;
        font-size: 1rem;
        font-weight: 500;
    }

    .filter-panel {
        display: block;
    }

    .filter-group {
        margin-bottom: 1.5rem;
    }

    .filter-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.8rem;
        color: var(--dark);
    }

    .filter-buttons,
    .region-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .filter-btn,
    .region-btn {
        padding: 0.5rem 1rem;
        background: var(--light);
        border: 1px solid var(--light-gray);
        border-radius: 30px;
        text-decoration: none;
        color: var(--dark);
        font-size: 0.85rem;
        transition: var(--transition);
    }

    .filter-btn.active,
    .region-btn.active,
    .filter-btn:hover,
    .region-btn:hover {
        background: var(--primary);
        color: var(--white);
        border-color: var(--primary);
    }

    .current-filter-info {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.8rem;
        background: #fff8f0;
        border-radius: var(--border-radius-sm);
        margin-top: 1rem;
    }

    .clear-filter {
        color: var(--danger);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .results-info {
        text-align: right;
        margin-bottom: 1.5rem;
        color: var(--gray);
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
    }

    .menu-card {
        background: var(--white);
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: var(--transition);
        position: relative;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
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
        padding: 1rem;
    }

    .menu-name {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0.3rem;
        color: var(--dark);
    }

    .menu-meta {
        margin-bottom: 0.5rem;
    }

    .menu-region {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.75rem;
        color: var(--primary);
    }

    .menu-desc {
        font-size: 0.8rem;
        color: var(--gray);
        line-height: 1.4;
        margin: 0.5rem 0;
    }

    .menu-footer {
        margin-top: 0.5rem;
    }

    .menu-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary);
    }

    .add-cart-btn {
        position: absolute;
        bottom: 1rem;
        right: 1rem;
        background: var(--primary);
        color: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
        font-size: 1.2rem;
    }

    .add-cart-btn:hover {
        background: var(--primary-dark);
        transform: scale(1.1);
    }

    .no-results {
        text-align: center;
        padding: 4rem;
        background: var(--light);
        border-radius: var(--border-radius);
        grid-column: 1 / -1;
    }

    .no-results i {
        font-size: 4rem;
        color: var(--light-gray);
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .adventure-section {
            padding: 1rem;
        }

        .filter-toggle {
            display: block;
        }

        .filter-panel {
            display: none;
            margin-top: 1rem;
        }

        .filter-panel.show {
            display: block;
        }

        .menu-grid {
            grid-template-columns: 1fr;
        }
    }

    function toggleFilters() {
        document.getElementById('filter-panel').classList.toggle('show');
    }
</style>

<script>
    function toggleFilters() {
        document.getElementById('filter-panel').classList.toggle('show');
    }


    document.querySelectorAll('.add-cart-btn').forEach(btn => {
        btn.addEventListener('click', async function (e) {
            e.preventDefault();
            e.stopPropagation();

            const itemId = this.dataset.id;
            const itemName = this.dataset.name;
            const itemPrice = this.dataset.price;

            showLoadingModal('Adding to cart...');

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
                closeLoadingModal();
                if (data.success) {
                    showSuccessModal('Item added to cart successfully!');
                    updateCartCount();
                    btn.innerHTML = '<i class="bx bx-check"></i>';
                    setTimeout(() => {
                        btn.innerHTML = '<i class="bx bx-plus"></i>';
                    }, 1000);
                } else {
                    showErrorModal('Failed to add item to cart');
                }
            } catch (error) {
                closeLoadingModal();
                showErrorModal('Network error. Please try again.');
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>