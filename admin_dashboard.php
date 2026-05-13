<?php
session_start();

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin_dashboard.php");
    exit;
}

// Admin Authentication
$admin_password = "admin123";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['password_check'])) {
    if ($_POST['password'] == $admin_password) {
        $_SESSION['simple_admin'] = true;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $login_error = "Wrong password!";
    }
}

// If not authenticated, show login form
if (!isset($_SESSION['simple_admin'])) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login - Authentic Filipino Cuisine</title>
        <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Inter', sans-serif;
                min-height: 100vh;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
            }
            .admin-login-container {
                max-width: 450px;
                width: 100%;
                background: white;
                border-radius: 32px;
                padding: 2.5rem;
                box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            }
            .logo-area {
                text-align: center;
                margin-bottom: 2rem;
            }
            .logo-area img {
                height: 60px;
                margin-bottom: 1rem;
            }
            .logo-area h1 {
                font-size: 1.5rem;
                color: #1a1a2e;
                margin-bottom: 0.3rem;
            }
            .logo-area p {
                color: #6c757d;
                font-size: 0.85rem;
            }
            .form-group {
                margin-bottom: 1.2rem;
            }
            .form-group label {
                display: block;
                font-weight: 500;
                margin-bottom: 0.5rem;
                color: #1a1a2e;
            }
            .input-wrapper {
                position: relative;
            }
            .input-wrapper i {
                position: absolute;
                left: 1rem;
                top: 50%;
                transform: translateY(-50%);
                color: #adb5bd;
                font-size: 1.2rem;
            }
            .form-group input {
                width: 100%;
                padding: 0.9rem 1rem 0.9rem 2.8rem;
                border: 1px solid #e9ecef;
                border-radius: 12px;
                font-size: 1rem;
                font-family: inherit;
                background: #f8f9fa;
                transition: all 0.3s;
            }
            .form-group input:focus {
                outline: none;
                border-color: #667eea;
                background: white;
                box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
            }
            .login-btn {
                width: 100%;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 1rem;
                border: none;
                border-radius: 12px;
                font-size: 1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s;
            }
            .login-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(102,126,234,0.3);
            }
            .error {
                background: #fee;
                color: #dc3545;
                padding: 0.8rem;
                border-radius: 10px;
                margin-bottom: 1rem;
                border-left: 3px solid #dc3545;
                font-size: 0.85rem;
            }
        </style>
    </head>
    <body>
        <div class="admin-login-container">
            <div class="logo-area">
                <img src="assets/logo.png" alt="Logo">
                <h1>Admin Panel</h1>
                <p>Authentic Filipino Cuisine</p>
            </div>
            <?php if (!empty($login_error)): ?>
                <div class="error"><?php echo htmlspecialchars($login_error); ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="form-group">
                    <label>Admin Password</label>
                    <div class="input-wrapper">
                        <i class='bx bx-lock'></i>
                        <input type="password" name="password" placeholder="Enter password" required autofocus>
                    </div>
                </div>
                <button type="submit" name="password_check" class="login-btn">Sign In</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Connect to database
include("db.php");

// Island-Region mapping
$islandRegions = [
    'Luzon' => ['Ilocos Region', 'Cagayan Valley', 'Central Luzon', 'CALABARZON', 'MIMAROPA', 'Bicol Region', 'Cordillera', 'Metro Manila'],
    'Visayas' => ['Western Visayas', 'Central Visayas', 'Eastern Visayas'],
    'Mindanao' => ['Zamboanga Peninsula', 'Northern Mindanao', 'Davao Region', 'SOCCSKSARGEN', 'Caraga Region', 'Bangsamoro']
];

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';

// Add dish
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_food'])) {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $island = trim($_POST['island']);
    $region_code = trim($_POST['region_code']);
    $region = $island . " – " . $region_code;
    $image_path = "";

    if ($_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = time() . "_" . preg_replace('/[^a-z0-9]/i', '_', $name) . "." . $ext;
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    }

    if ($name && $island && $region_code) {
        $stmt = $conn->prepare("INSERT INTO menu (name, island, description, price, region, image_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdss", $name, $island, $desc, $price, $region, $image_path);
        if ($stmt->execute()) {
            header("Location: admin_dashboard.php?tab=menu&saved=1");
            exit;
        }
        $stmt->close();
    }
}

// Delete dish
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_dish_id'])) {
    $id = intval($_POST['delete_dish_id']);
    $conn->query("DELETE FROM menu WHERE id = $id");
    header("Location: admin_dashboard.php?tab=menu&deleted=1");
    exit;
}

// Delete user
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_user_id'])) {
    $user_id = intval($_POST['delete_user_id']);
    $conn->query("DELETE FROM users WHERE id = $user_id");
    header("Location: admin_dashboard.php?tab=users&deleted=1");
    exit;
}

// Update review status
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_review_status'])) {
    $review_id = intval($_POST['review_id']);
    $status = $_POST['status'];
    $conn->query("UPDATE food_reviews SET status = '$status' WHERE id = $review_id");
    header("Location: admin_dashboard.php?tab=reviews&updated=1");
    exit;
}

// Delete review
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_review_id'])) {
    $review_id = intval($_POST['delete_review_id']);
    $conn->query("DELETE FROM food_reviews WHERE id = $review_id");
    header("Location: admin_dashboard.php?tab=reviews&deleted=1");
    exit;
}

// Get edit dish
$edit_dish = null;
$edit_region_code = '';
if (isset($_GET['edit_dish'])) {
    $edit_id = intval($_GET['edit_dish']);
    $edit_result = $conn->query("SELECT * FROM menu WHERE id = $edit_id");
    if ($edit_result && $edit_result->num_rows == 1) {
        $edit_dish = $edit_result->fetch_assoc();
               $dashPos = strpos($edit_dish['region'], ' – ');
        if ($dashPos !== false) {
            $edit_region_code = substr($edit_dish['region'], $dashPos + 3);
        } else {
            $edit_region_code = $edit_dish['region'];
        }
    }
}

// Update dish
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_food'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $island = trim($_POST['island']);
    $region_code = trim($_POST['region_code']);
    $region = $island . " – " . $region_code;
    $existing_image = trim($_POST['existing_image']);
    $image_path = $existing_image;

    if ($_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = time() . "_" . preg_replace('/[^a-z0-9]/i', '_', $name) . "." . $ext;
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    }

    $stmt = $conn->prepare("UPDATE menu SET name=?, description=?, price=?, island=?, region=?, image_path=? WHERE id=?");
    $stmt->bind_param("ssdsssi", $name, $desc, $price, $island, $region, $image_path, $id);
    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?tab=menu&updated=1");
        exit;
    }
    $stmt->close();
}

// Get data
$dishes = [];
$dishes_result = $conn->query("SELECT * FROM menu ORDER BY name");
while ($row = $dishes_result->fetch_assoc()) {
    $dishes[] = $row;
}

$users = [];
$users_result = $conn->query("SELECT id, username, email FROM users ORDER BY id DESC");
while ($row = $users_result->fetch_assoc()) {
    $users[] = $row;
}

// Get reviews
$reviews = [];
$reviews_query = "
    SELECT r.*, u.username, m.name as dish_name 
    FROM food_reviews r 
    JOIN users u ON r.user_id = u.id 
    JOIN menu m ON r.menu_item_id = m.id 
    ORDER BY 
        CASE r.status 
            WHEN 'pending' THEN 1 
            WHEN 'approved' THEN 2 
            WHEN 'rejected' THEN 3 
        END, 
        r.created_at DESC
";
$reviews_result = $conn->query($reviews_query);
while ($row = $reviews_result->fetch_assoc()) {
    $reviews[] = $row;
}

$total_dishes = count($dishes);
$total_users = count($users);
$total_orders_result = $conn->query("SELECT COUNT(*) as count FROM orders");
$total_orders = $total_orders_result ? $total_orders_result->fetch_assoc()['count'] : 0;
$pending_reviews = $conn->query("SELECT COUNT(*) as count FROM food_reviews WHERE status = 'pending'")->fetch_assoc()['count'];

$show_success_modal = false;
$success_message = '';
if (isset($_GET['saved'])) {
    $show_success_modal = true;
    $success_message = "Menu item saved successfully!";
} elseif (isset($_GET['updated'])) {
    $show_success_modal = true;
    $success_message = "Item updated successfully!";
} elseif (isset($_GET['deleted'])) {
    $show_success_modal = true;
    $success_message = "Item deleted successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Authentic Filipino Cuisine</title>
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
            color: #1a1a2e;
            min-height: 100vh;
        }

        /* Admin Container */
        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .sidebar-header img {
            width: 42px;
            height: auto;
        }

        .sidebar-header h2 {
            font-size: 1.2rem;
            color: #667eea;
            font-weight: 700;
        }

        .sidebar-nav {
            flex: 1;
            padding: 2rem 0;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.8rem 1.5rem;
            color: #4a5568;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .sidebar-nav a i {
            font-size: 1.3rem;
            width: 28px;
        }

        .sidebar-nav a:hover {
            background: #f7fafc;
            color: #667eea;
            border-left-color: #667eea;
        }

        .sidebar-nav a.active {
            background: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%);
            color: #667eea;
            border-left-color: #667eea;
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid #e9ecef;
        }

        .logout-sidebar {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            justify-content: center;
            transition: all 0.3s;
        }

        .logout-sidebar:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102,126,234,0.3);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 2rem;
            width: calc(100% - 280px);
        }

        /* Header */
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .content-header h2 {
            font-size: 1.8rem;
            color: #1a1a2e;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.7rem 1.5rem;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102,126,234,0.3);
        }

        .btn-secondary {
            background: #e9ecef;
            color: #4a5568;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            text-decoration: none;
        }

        /* Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-left: 4px solid #667eea;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
        }

        /* Forms */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 0.6rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            font-family: inherit;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #1a1a2e;
        }

        .thumbnail {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 10px;
        }

        .badge {
            display: inline-block;
            padding: 0.3rem 0.7rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-approved { background: #d4edda; color: #155724; }
        .badge-rejected { background: #f8d7da; color: #721c24; }

        /* Buttons inside table */
        .btn-edit {
            background: #667eea;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 0.75rem;
            margin-right: 0.5rem;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 0.75rem;
        }

        .btn-approve {
            background: #28a745;
            color: white;
            padding: 0.3rem 0.6rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 0.7rem;
        }

        .btn-reject {
            background: #ffc107;
            color: #333;
            padding: 0.3rem 0.6rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 0.7rem;
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-container {
            background: white;
            border-radius: 24px;
            width: 90%;
            max-width: 420px;
            padding: 2rem;
            text-align: center;
            animation: modalFadeIn 0.3s ease;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-container i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .modal-container h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #1a1a2e;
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

        .modal-btn-cancel {
            background: #e9ecef;
            color: #4a5568;
        }

        .modal-btn-confirm {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        /* Mobile Toggle */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            background: #667eea;
            color: white;
            border: none;
            padding: 0.6rem;
            border-radius: 10px;
            z-index: 101;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 1rem;
                margin-top: 3rem;
            }
        }
    </style>
</head>
<body>

<button class="menu-toggle" id="menuToggle"><i class='bx bx-menu'></i></button>

<div class="admin-container">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="assets/logo.png" alt="Logo">
            <h2>Admin Panel</h2>
        </div>
        <div class="sidebar-nav">
            <a href="?tab=dashboard" class="<?php if ($tab === 'dashboard') echo 'active'; ?>">
                <i class='bx bx-home'></i> Dashboard
            </a>
            <a href="?tab=menu" class="<?php if ($tab === 'menu') echo 'active'; ?>">
                <i class='bx bx-food-menu'></i> Menu
            </a>
            <a href="?tab=add_dish" class="<?php if ($tab === 'add_dish') echo 'active'; ?>">
                <i class='bx bx-plus-circle'></i> Add Dish
            </a>
            <a href="?tab=reviews" class="<?php if ($tab === 'reviews') echo 'active'; ?>">
                <i class='bx bx-star'></i> Reviews 
                <?php if($pending_reviews > 0): ?>
                    <span style="background:#dc3545; color:white; padding:2px 8px; border-radius:20px; margin-left:5px; font-size:0.7rem;"><?php echo $pending_reviews; ?></span>
                <?php endif; ?>
            </a>
            <a href="?tab=users" class="<?php if ($tab === 'users') echo 'active'; ?>">
                <i class='bx bx-user'></i> Users
            </a>
        </div>
        <div class="sidebar-footer">
            <a href="?logout=1" class="logout-sidebar">
                <i class='bx bx-log-out'></i> Logout
            </a>
        </div>
    </aside>

    <main class="main-content">
        <?php if ($tab === 'dashboard'): ?>
            <div class="content-header">
                <h2><i class='bx bx-home'></i> Dashboard</h2>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Dishes</div>
                    <div class="stat-value"><?php echo $total_dishes; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Registered Users</div>
                    <div class="stat-value"><?php echo $total_users; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-value"><?php echo $total_orders; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Pending Reviews</div>
                    <div class="stat-value"><?php echo $pending_reviews; ?></div>
                </div>
            </div>
            <div class="card">
                <h3 style="margin-bottom:1rem;">Quick Actions</h3>
                <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                    <a href="?tab=add_dish" class="btn-primary"><i class='bx bx-plus'></i> Add New Dish</a>
                    <a href="?tab=reviews" class="btn-primary" style="background: #28a745;">Manage Reviews</a>
                    <a href="?tab=users" class="btn-primary" style="background: #6c757d;">View Users</a>
                </div>
            </div>

        <?php elseif ($tab === 'menu'): ?>
            <div class="content-header">
                <h2><i class='bx bx-food-menu'></i> Menu Inventory</h2>
                <a href="?tab=add_dish" class="btn-primary"><i class='bx bx-plus'></i> Add New Item</a>
            </div>
            <div class="card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr><th>Image</th><th>Name</th><th>Island</th><th>Region</th><th>Price</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dishes as $d): ?>
                            <tr>
                                <td>
                                    <?php if ($d['image_path'] && file_exists($d['image_path'])): ?>
                                        <img src="<?php echo htmlspecialchars($d['image_path']); ?>" class="thumbnail">
                                    <?php else: ?>
                                        <div class="thumbnail" style="background:#e9ecef; display:flex; align-items:center; justify-content:center;"><i class='bx bx-image'></i></div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($d['name']); ?></strong><br><span style="font-size:0.75rem; color:#6c757d;"><?php echo htmlspecialchars(substr($d['description'], 0, 40)); ?>...</span></td>
                                <td><span class="badge" style="background:#e9ecef;"><?php echo htmlspecialchars($d['island']); ?></span></td>
                                <td><?php echo htmlspecialchars(str_replace($d['island'] . ' – ', '', $d['region'])); ?></td>
                                <td class="price">₱<?php echo number_format($d['price'], 2); ?></td>
                                <td>
                                    <a href="?tab=edit_dish&edit_dish=<?php echo $d['id']; ?>" class="btn-edit">Edit</a>
                                    <button class="btn-delete" onclick="showDeleteModal('dish', <?php echo $d['id']; ?>)">Delete</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($tab === 'add_dish'): ?>
            <div class="content-header">
                <h2><i class='bx bx-plus-circle'></i> Add New Menu Item</h2>
            </div>
            <div class="card">
                <form method="post" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Island *</label>
                            <select id="island" name="island" required onchange="updateRegionDropdown('island', 'region_code')">
                                <option value="">-- Select Island --</option>
                                <?php foreach (array_keys($islandRegions) as $isl): ?>
                                    <option value="<?php echo $isl; ?>"><?php echo $isl; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Region *</label>
                            <select id="region_code" name="region_code" required disabled>
                                <option value="">-- Select Island First --</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Food Name *</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Price (₱) *</label>
                            <input type="number" name="price" step="0.01" value="0" required>
                        </div>
                        <div class="form-group">
                            <label>Image (JPG, PNG)</label>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3"></textarea>
                    </div>
                    <div style="display:flex; gap:1rem;">
                        <button type="submit" name="add_food" class="btn-primary">Add Menu Item</button>
                        <a href="?tab=menu" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>

        <?php elseif ($tab === 'edit_dish' && $edit_dish): ?>
            <div class="content-header">
                <h2><i class='bx bx-pencil'></i> Edit: <?php echo htmlspecialchars($edit_dish['name']); ?></h2>
            </div>
            <div class="card">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $edit_dish['id']; ?>">
                    <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_dish['image_path']); ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Island *</label>
                            <select id="edit-island" name="island" onchange="updateRegionDropdown('edit-island', 'edit-region_code')">
                                <?php foreach (array_keys($islandRegions) as $isl): ?>
                                    <option value="<?php echo $isl; ?>" <?php if ($edit_dish['island'] === $isl) echo 'selected'; ?>><?php echo $isl; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Region *</label>
                            <select id="edit-region_code" name="region_code" required></select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Food Name *</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($edit_dish['name']); ?>" required>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Price (₱) *</label>
                            <input type="number" name="price" step="0.01" value="<?php echo $edit_dish['price']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" rows="3"><?php echo htmlspecialchars($edit_dish['description']); ?></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Current Image</label>
                        <?php if ($edit_dish['image_path'] && file_exists($edit_dish['image_path'])): ?>
                            <img src="<?php echo htmlspecialchars($edit_dish['image_path']); ?>" style="max-width:150px; border-radius:10px; display:block; margin-bottom:1rem;">
                        <?php else: ?>
                            <p>No image</p>
                        <?php endif; ?>
                        <label>Replace Image</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div style="display:flex; gap:1rem;">
                        <button type="submit" name="update_food" class="btn-primary">Update</button>
                        <a href="?tab=menu" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>

        <?php elseif ($tab === 'reviews'): ?>
            <div class="content-header">
                <h2><i class='bx bx-star'></i> Food Reviews</h2>
            </div>
            <div class="card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr><th>Dish</th><th>User</th><th>Rating</th><th>Review</th><th>Date</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $review): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($review['dish_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($review['username']); ?></td>
                                <td>
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class='bx <?php echo $i <= $review['rating'] ? 'bxs-star' : 'bx-star'; ?>' style="color: #ffc107;"></i>
                                    <?php endfor; ?>
                                </td>
                                <td style="max-width:300px;"><?php echo htmlspecialchars(substr($review['review_text'], 0, 80)); ?>...</td>
                                <td><?php echo date('M d, Y', strtotime($review['created_at'])); ?></td>
                                <td><span class="badge badge-<?php echo $review['status']; ?>"><?php echo ucfirst($review['status']); ?></span></td>
                                <td>
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" style="padding:0.3rem; border-radius:6px;">
                                            <option value="pending" <?php echo $review['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="approved" <?php echo $review['status'] == 'approved' ? 'selected' : ''; ?>>Approve</option>
                                            <option value="rejected" <?php echo $review['status'] == 'rejected' ? 'selected' : ''; ?>>Reject</option>
                                        </select>
                                        <input type="hidden" name="update_review_status" value="1">
                                    </form>
                                    <button class="btn-delete" style="margin-top:5px;" onclick="showDeleteModal('review', <?php echo $review['id']; ?>)">Delete</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($reviews)): ?>
                            <tr><td colspan="7" style="text-align:center;">No reviews found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($tab === 'users'): ?>
            <div class="content-header">
                <h2><i class='bx bx-user'></i> Registered Users</h2>
            </div>
            <div class="card">
                <div class="table-container">
                    <table>
                        <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td>#<?php echo $u['id']; ?></td>
                                <td><?php echo htmlspecialchars($u['username']); ?></td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <td><button class="btn-delete" onclick="showDeleteModal('user', <?php echo $u['id']; ?>)">Delete</button></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </main>
</div>

<!-- Success Modal -->
<div id="successModal" class="modal-overlay">
    <div class="modal-container">
        <i class='bx bx-check-circle' style="color:#28a745;"></i>
        <h3>Success!</h3>
        <p><?php echo htmlspecialchars($success_message); ?></p>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-confirm" onclick="closeSuccessModal()">OK</button>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="modal-overlay">
    <div class="modal-container">
        <i class='bx bx-trash' style="color:#dc3545;"></i>
        <h3>Confirm Delete</h3>
        <p>Are you sure you want to delete this item? This action cannot be undone.</p>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-cancel" onclick="closeDeleteModal()">Cancel</button>
            <button class="modal-btn modal-btn-confirm" id="confirmDeleteBtn">Delete</button>
        </div>
    </div>
</div>

<script>
const islandRegions = <?php echo json_encode($islandRegions); ?>;

function updateRegionDropdown(islandSelectId, regionSelectId) {
    const islandSelect = document.getElementById(islandSelectId);
    const regionSelect = document.getElementById(regionSelectId);
    const island = islandSelect.value;
    regionSelect.innerHTML = '<option value="">-- Choose region --</option>';
    if (island && islandRegions[island]) {
        islandRegions[island].forEach(function(reg) {
            let opt = document.createElement('option');
            opt.value = reg;
            opt.textContent = reg;
            regionSelect.appendChild(opt);
        });
        regionSelect.disabled = false;
    } else {
        regionSelect.disabled = true;
    }
}

let deleteType = '', deleteId = null;

function showDeleteModal(type, id) {
    deleteType = type;
    deleteId = id;
    document.getElementById('deleteModal').classList.add('show');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('show');
    deleteType = '';
    deleteId = null;
}

function closeSuccessModal() {
    document.getElementById('successModal').classList.remove('show');
    if (window.history.replaceState) {
        let url = new URL(window.location.href);
        url.searchParams.delete('saved');
        url.searchParams.delete('updated');
        url.searchParams.delete('deleted');
        window.history.replaceState({}, document.title, url.toString());
    }
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (deleteType === 'dish') {
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = '';
        let input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'delete_dish_id';
        input.value = deleteId;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    } else if (deleteType === 'user') {
        let form = document.createElement('form');
        form.method = 'POST';
        let input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'delete_user_id';
        input.value = deleteId;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    } else if (deleteType === 'review') {
        let form = document.createElement('form');
        form.method = 'POST';
        let input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'delete_review_id';
        input.value = deleteId;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
    closeDeleteModal();
});

const toggleBtn = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');
if (toggleBtn) {
    toggleBtn.addEventListener('click', function() {
        sidebar.classList.toggle('open');
    });
}

// Initialize region dropdowns on page load
window.addEventListener('DOMContentLoaded', function() {
    const editIsland = document.getElementById('edit-island');
    const editRegion = document.getElementById('edit-region_code');
    if (editIsland && editRegion) {
        updateRegionDropdown('edit-island', 'edit-region_code');
                let existingCode = "<?php echo htmlspecialchars($edit_region_code ?? ''); ?>";
        if (existingCode) {
            for (let opt of editRegion.options) {
                if (opt.value === existingCode) {
                    opt.selected = true;
                    break;
                }
            }
        }
    }
    
    const addIsland = document.getElementById('island');
    if (addIsland && addIsland.value) {
        updateRegionDropdown('island', 'region_code');
    }
});

<?php if ($show_success_modal): ?>
    const successModal = document.getElementById('successModal');
    successModal.classList.add('show');
    setTimeout(function() {
        closeSuccessModal();
    }, 2000);
<?php endif; ?>
</script>

<?php $conn->close(); ?>
</body>
</html>