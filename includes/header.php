<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentic Filipino Cuisine</title>
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $base_path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    if ($base_path == '\\' || $base_path == '/') $base_path = '';
    
    // Get current page for active link
    $current_page = basename($_SERVER['PHP_SELF']);
    ?>
    
    <link rel="stylesheet" href="<?php echo $base_path; ?>/style.css">
    <link rel="shortcut icon" href="<?php echo $base_path; ?>/assets/logo.png">
    <style>
        /* Glass Morphism Header */
        .header {
            background: rgba(216, 185, 106, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 70px;
        }
        
        .nav-list a {
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s;
        }
        
        .nav-list a:hover {
            color: #D4A04A;
        }
        
        .nav-list a.active {
            color: #D4A04A;
            font-weight: 600;
        }
        
        .nav-list a.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #D4A04A;
        }
        
        .logo span {
            color: #5d4b2e;
        }
        
        .btn-login {
            color: #D4A04A;
            border-color: #D4A04A;
        }
        
        .btn-login:hover {
            background: #D4A04A;
            color: #1a1a2e;
        }
        
        .btn-register {
            background: #D4A04A;
            color: #1a1a2e;
        }
        
        .btn-register:hover {
            background: #B8860B;
            color: white;
        }
        
        .cart-link {
            color: #D4A04A !important;
        }
        
        .cart-count {
            background: #D4A04A;
            color: #1a1a2e;
        }
    </style>
</head>
<body>

<header class="header">
    <nav class="navbar">
        <div class="nav-container">
            <a href="<?php echo $base_path; ?>/home.php" class="logo">
                <img src="<?php echo $base_path; ?>/assets/logo.png" alt="Logo">
                <span>Authentic Filipino Cuisine</span>
            </a>
            
            <div class="nav-menu" id="nav-menu">
                <ul class="nav-list">
                    <li><a href="<?php echo $base_path; ?>/home.php" class="<?php echo $current_page == 'home.php' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="<?php echo $base_path; ?>/adventure.php" class="<?php echo $current_page == 'adventure.php' ? 'active' : ''; ?>">Adventure</a></li>
                    <li><a href="<?php echo $base_path; ?>/about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About</a></li>
                    <li><a href="<?php echo $base_path; ?>/contact.php" class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
                    <li class="cart-item">
                        <a href="<?php echo $base_path; ?>/cart.php" class="cart-link <?php echo $current_page == 'cart.php' ? 'active' : ''; ?>">
                            <i class='bx bx-shopping-bag'></i>
                            <span class="cart-count" id="cart-count">0</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="nav-auth">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="user-dropdown">
                        <img src="<?php echo !empty($_SESSION['profile_image']) ? htmlspecialchars($_SESSION['profile_image']) : 'assets/default-avatar.png'; ?>" class="user-avatar" alt="Profile">
                        <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <div class="dropdown-menu">
                            <a href="profile.php"><i class='bx bx-user'></i> My Profile</a>
                            <a href="orders.php"><i class='bx bx-receipt'></i> My Orders</a>
                            <a href="logout.php"><i class='bx bx-log-out'></i> Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn-login">Login</a>
                    <a href="register.php" class="btn-register">Sign Up</a>
                <?php endif; ?>
            </div>
            
            <div class="menu-toggle" id="menu-toggle">
                <i class='bx bx-menu'></i>
            </div>
        </div>
    </nav>
</header>

<script>
const menuToggle = document.getElementById('menu-toggle');
const navMenu = document.getElementById('nav-menu');

if (menuToggle) {
    menuToggle.addEventListener('click', function() {
        navMenu.classList.toggle('active');
    });
}

function updateCartCount() {
    fetch('get_cart_count.php')
        .then(response => response.json())
        .then(data => {
            const cartCountEl = document.getElementById('cart-count');
            if (cartCountEl) cartCountEl.textContent = data.count;
        })
        .catch(() => {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const total = cart.reduce((sum, item) => sum + (item.qty || 1), 0);
            const cartCountEl = document.getElementById('cart-count');
            if (cartCountEl) cartCountEl.textContent = total;
        });
}

updateCartCount();
</script>

<main class="main-content">