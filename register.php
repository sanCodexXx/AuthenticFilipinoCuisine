<?php
include("db.php");

$message = "";
$error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $birth_date = trim($_POST['birth_date']);
    $gender = trim($_POST['gender']);
    
    if ($password !== $confirm_password) {
        $message = "Passwords do not match!";
        $error = true;
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters!";
        $error = true;
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $checkStmt->bind_param("ss", $email, $username);
        $checkStmt->execute();
        $checkStmt->store_result();
        
        if ($checkStmt->num_rows > 0) {
            $message = "Email or username already exists!";
            $error = true;
        } else {
            $profile_image = 'assets/default-avatar.png';
            
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, username, email, password, phone, address, birth_date, gender, profile_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssss", $first_name, $last_name, $username, $email, $hashedPassword, $phone, $address, $birth_date, $gender, $profile_image);
            
            if ($stmt->execute()) {
                session_start();
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                $_SESSION['profile_image'] = $profile_image;
                
                header("Location: home.php");
                exit();
            } else {
                $message = "Registration failed. Please try again.";
                $error = true;
            }
            $stmt->close();
        }
        $checkStmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Authentic Filipino Cuisine</title>
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #f5efe7;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .auth-container {
            display: flex;
            max-width: 1300px;
            width: 100%;
            background: white;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }
        
        /* Left Side - Brown/Beige Theme */
        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, #8B6914 0%, #D4A04A 50%, #F5DEB3 100%);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .auth-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('assets/chef-cooking.png') center/cover no-repeat;
            opacity: 0.12;
            mix-blend-mode: overlay;
        }
        
        .auth-left::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(245, 222, 179, 0.2), transparent);
        }
        
        .auth-left-content {
            position: relative;
            z-index: 1;
            color: white;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            font-size: 0.9rem;
            margin-bottom: 3rem;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .back-link:hover {
            color: white;
            transform: translateX(-5px);
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .left-logo {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }
        
        .left-logo img {
            width: 40px;
            filter: brightness(0) invert(1);
        }
        
        .auth-left h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }
        
        .auth-left p {
            font-size: 1rem;
            line-height: 1.7;
            opacity: 0.9;
            max-width: 350px;
            font-weight: 400;
        }
        
        .feature-list {
            margin-top: 2rem;
            list-style: none;
        }
        
        .feature-list li {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .feature-list li i {
            font-size: 1.2rem;
            background: rgba(255,255,255,0.2);
            padding: 0.3rem;
            border-radius: 50%;
        }
        
        /* Right Side - Form */
        .auth-right {
            flex: 1;
            padding: 2.5rem;
            background: white;
            max-height: 95vh;
            overflow-y: auto;
        }
        
        .auth-right::-webkit-scrollbar {
            width: 5px;
        }
        
        .auth-right::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .auth-right::-webkit-scrollbar-thumb {
            background: #D4A04A;
            border-radius: 10px;
        }
        
        .auth-card {
            max-width: 500px;
            margin: 0 auto;
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo-container-small {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        
        .auth-logo {
            height: 45px;
        }
        
        .ph-flag {
            height: 30px;
            border-radius: 4px;
        }
        
        .auth-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #5C3A1E;
            margin-bottom: 0.3rem;
        }
        
        .auth-header p {
            color: #8B7355;
            font-size: 0.9rem;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #5C3A1E;
            font-size: 0.85rem;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #D4A04A;
            font-size: 1.1rem;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.6rem;
            border: 1.5px solid #E8DCC8;
            border-radius: 14px;
            font-size: 0.9rem;
            font-family: inherit;
            transition: all 0.3s;
            background: #FDFBF7;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #D4A04A;
            background: white;
            box-shadow: 0 0 0 3px rgba(212, 160, 74, 0.15);
        }
        
        .form-group input::placeholder {
            color: #C4B5A0;
        }
        
        .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, #D4A04A 0%, #B8860B 100%);
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 0.5rem;
            letter-spacing: 0.5px;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(184, 134, 11, 0.3);
            background: linear-gradient(135deg, #B8860B 0%, #8B6914 100%);
        }
        
        .divider {
            text-align: center;
            margin: 1.5rem 0;
            position: relative;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: calc(50% - 70px);
            height: 1px;
            background: #E8DCC8;
        }
        
        .divider::before {
            left: 0;
        }
        
        .divider::after {
            right: 0;
        }
        
        .divider span {
            background: white;
            padding: 0 1rem;
            color: #8B7355;
            font-size: 0.8rem;
        }
        
        .btn-google {
            width: 100%;
            background: white;
            border: 1.5px solid #E8DCC8;
            padding: 0.9rem;
            border-radius: 14px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            color: #5C3A1E;
        }
        
        .btn-google:hover {
            background: #FDFBF7;
            border-color: #D4A04A;
            transform: translateY(-2px);
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #8B7355;
            font-size: 0.85rem;
        }
        
        .auth-footer a {
            color: #D4A04A;
            text-decoration: none;
            font-weight: 600;
        }
        
        .auth-footer a:hover {
            color: #B8860B;
            text-decoration: underline;
        }
        
        .error-message, .success-message {
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            font-size: 0.85rem;
        }
        
        .error-message {
            background: #FDF0EF;
            color: #C7253E;
            border-left: 3px solid #C7253E;
        }
        
        .success-message {
            background: #E8F5E9;
            color: #2E7D32;
            border-left: 3px solid #2E7D32;
        }
        
        @media (max-width: 900px) {
            .auth-left {
                display: none;
            }
            
            .auth-container {
                max-width: 550px;
            }
            
            .auth-right {
                padding: 1.5rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-left">
            <div class="auth-left-content">
                <div class="logo-container">
                    <div class="left-logo">
                        <img src="assets/logo.png" alt="Logo">
                    </div>
                </div>
                <h1>Join Our<br>Culinary Family</h1>
                <p>Create an account to start your food adventure across the Philippines. Discover authentic dishes from Luzon, Visayas, and Mindanao.</p>
                <ul class="feature-list">
                    <li><i class='bx bx-check'></i> Save your favorite dishes</li>
                    <li><i class='bx bx-check'></i> Track your orders</li>
                    <li><i class='bx bx-check'></i> Leave reviews and ratings</li>
                    <li><i class='bx bx-check'></i> Get exclusive offers</li>
                </ul>
            </div>
        </div>
        
        <div class="auth-right">
            <div class="auth-card">
                <div class="auth-header">
                    <div class="logo-container-small">
                        <img src="assets/logo.png" alt="Logo" class="auth-logo">
                        <img src="assets/philippines-flag.png" alt="Philippines" class="ph-flag">
                    </div>
                    <h2>Create Account</h2>
                    <p>Join us and explore authentic Filipino cuisine</p>
                </div>
                
                <?php if($message): ?>
                    <div class="<?php echo $error ? 'error-message' : 'success-message'; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class='bx bx-user'></i> First Name</label>
                            <div class="input-wrapper">
                                <i class='bx bx-user'></i>
                                <input type="text" name="first_name" placeholder="Enter your first name">
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class='bx bx-user'></i> Last Name</label>
                            <div class="input-wrapper">
                                <i class='bx bx-user'></i>
                                <input type="text" name="last_name" placeholder="Enter your last name">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class='bx bx-user-circle'></i> Username</label>
                            <div class="input-wrapper">
                                <i class='bx bx-user-circle'></i>
                                <input type="text" name="username" placeholder="Choose a username" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class='bx bx-envelope'></i> Email Address</label>
                            <div class="input-wrapper">
                                <i class='bx bx-envelope'></i>
                                <input type="email" name="email" placeholder="Enter your email" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class='bx bx-phone'></i> Phone Number</label>
                            <div class="input-wrapper">
                                <i class='bx bx-phone'></i>
                                <input type="tel" name="phone" placeholder="+63 XXX XXX XXXX">
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class='bx bx-map'></i> Address</label>
                            <div class="input-wrapper">
                                <i class='bx bx-map'></i>
                                <input type="text" name="address" placeholder="Your address">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class='bx bx-calendar'></i> Birth Date</label>
                            <div class="input-wrapper">
                                <i class='bx bx-calendar'></i>
                                <input type="date" name="birth_date">
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class='bx bx-venus-mars'></i> Gender</label>
                            <div class="input-wrapper">
                                <i class='bx bx-user'></i>
                                <select name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class='bx bx-lock'></i> Password</label>
                            <div class="input-wrapper">
                                <i class='bx bx-lock'></i>
                                <input type="password" name="password" placeholder="Create a password" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class='bx bx-lock'></i> Confirm Password</label>
                            <div class="input-wrapper">
                                <i class='bx bx-lock'></i>
                                <input type="password" name="confirm_password" placeholder="Confirm your password" required>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-primary">Create Account</button>
                </form>
                
                
                
                <div class="auth-footer">
                    Already have an account? <a href="login.php">Sign In</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>