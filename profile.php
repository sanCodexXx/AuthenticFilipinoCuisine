<?php
session_start();
require 'includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success_message = "";
$error_message = "";

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $username = trim($_POST['username']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $birth_date = trim($_POST['birth_date']);
    $gender = trim($_POST['gender']);
    
    $updateStmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, username = ?, phone = ?, address = ?, birth_date = ?, gender = ? WHERE id = ?");
    $updateStmt->bind_param("sssssssi", $first_name, $last_name, $username, $phone, $address, $birth_date, $gender, $_SESSION['user_id']);
    
    if ($updateStmt->execute()) {
        $_SESSION['username'] = $username;
        $success_message = "Profile updated successfully!";
        // Refresh user data
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    } else {
        $error_message = "Failed to update profile.";
    }
    $updateStmt->close();
}

// Handle image upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
    $target_dir = "uploads/profiles/";
    
    // Create directory if not exists
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $file_extension = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
    $file_size = $_FILES['profile_image']['size'];
    $file_tmp = $_FILES['profile_image']['tmp_name'];
    
    // Validate file
    if (!in_array($file_extension, $allowed)) {
        $error_message = "Only JPG, JPEG, PNG, GIF, and WEBP files are allowed.";
    } elseif ($file_size > 2 * 1024 * 1024) {
        $error_message = "File size must be less than 2MB.";
    } else {
        // Generate unique filename
        $new_filename = "profile_" . $_SESSION['user_id'] . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        // Delete old image if not default
        if (!empty($user['profile_image']) && $user['profile_image'] != 'assets/default-avatar.png' && file_exists($user['profile_image'])) {
            unlink($user['profile_image']);
        }
        
        // Upload new image
        if (move_uploaded_file($file_tmp, $target_file)) {
            $updateStmt = $conn->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
            $updateStmt->bind_param("si", $target_file, $_SESSION['user_id']);
            
            if ($updateStmt->execute()) {
                $_SESSION['profile_image'] = $target_file;
                $success_message = "Profile photo updated successfully!";
                // Refresh user data
                $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->bind_param("i", $_SESSION['user_id']);
                $stmt->execute();
                $user = $stmt->get_result()->fetch_assoc();
            } else {
                $error_message = "Failed to update profile photo in database.";
            }
            $updateStmt->close();
        } else {
            $error_message = "Failed to upload image. Please check folder permissions.";
        }
    }
}

// Get random recommended items for "You May Also Like"
$recommended_stmt = $conn->query("SELECT * FROM menu ORDER BY RAND() LIMIT 4");
$recommended_items = [];
while ($row = $recommended_stmt->fetch_assoc()) {
    $recommended_items[] = $row;
}

include 'includes/header.php';
?>

<div class="profile-section">
    <div class="profile-card">
        <div class="profile-header">
            <h1>My Profile</h1>
            <p>Manage your account information</p>
        </div>
        
        <?php if($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <div class="profile-content">
            <!-- Profile Image Section -->
            <div class="profile-image-section">
                <div class="profile-image-container">
                    <?php 
                    $profile_image = !empty($user['profile_image']) && file_exists($user['profile_image']) 
                        ? htmlspecialchars($user['profile_image']) 
                        : 'assets/default-avatar.png';
                    ?>
                    <img src="<?php echo $profile_image; ?>" alt="Profile Photo" id="profilePreview">
                    <label for="profileImageInput" class="image-upload-label">
                        <i class='bx bx-camera'></i>
                    </label>
                </div>
                <form method="post" enctype="multipart/form-data" id="imageUploadForm" style="display: inline;">
                    <input type="file" name="profile_image" id="profileImageInput" accept="image/jpeg,image/png,image/gif,image/webp" style="display: none;">
                    
                </form>
                <p class="upload-hint">Click the camera icon or button to change your photo</p>
            </div>
            
            <!-- Profile Information Form -->
            <form method="post" class="profile-form" id="profileForm">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class='bx bx-user'></i> First Name</label>
                        <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label><i class='bx bx-user'></i> Last Name</label>
                        <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class='bx bx-user-circle'></i> Username</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label><i class='bx bx-envelope'></i> Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                        <small>Email cannot be changed</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class='bx bx-calendar'></i> Birth Date</label>
                        <input type="date" name="birth_date" value="<?php echo htmlspecialchars($user['birth_date'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label><i class='bx bx-venus-mars'></i> Gender</label>
                        <select name="gender">
                            <option value="">Select Gender</option>
                            <option value="male" <?php echo ($user['gender'] ?? '') == 'male' ? 'selected' : ''; ?>>Male</option>
                            <option value="female" <?php echo ($user['gender'] ?? '') == 'female' ? 'selected' : ''; ?>>Female</option>
                            <option value="other" <?php echo ($user['gender'] ?? '') == 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class='bx bx-phone'></i> Phone Number</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label><i class='bx bx-map'></i> Address</label>
                        <input type="text" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="update_profile" class="btn-primary">Save Changes</button>
                </div>
            </form>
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
.profile-section {
    max-width: 900px;
    margin: 0 auto;
    padding: 2rem;
}

.profile-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.profile-header {
    background: linear-gradient(135deg, #D4A04A 0%, #B8860B 100%);
    color: white;
    padding: 2rem;
    text-align: center;
}

.profile-header h1 {
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
}

.profile-content {
    padding: 2rem;
}

/* Profile Image Section */
.profile-image-section {
    text-align: center;
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid #e9ecef;
}

.profile-image-container {
    position: relative;
    display: inline-block;
    margin-bottom: 1rem;
}

.profile-image-container img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #D4A04A;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.image-upload-label {
    position: absolute;
    bottom: 5px;
    right: 5px;
    background: #D4A04A;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
    border: 2px solid white;
}

.image-upload-label:hover {
    background: #B8860B;
    transform: scale(1.1);
}

.upload-btn {
    margin-top: 0.5rem;
}

.upload-hint {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 0.5rem;
}

.btn-outline {
    background: transparent;
    border: 1px solid #D4A04A;
    color: #D4A04A;
    padding: 0.5rem 1rem;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-outline:hover {
    background: #D4A04A;
    color: white;
    transform: translateY(-2px);
}

.btn-sm {
    font-size: 0.8rem;
}

/* Form Styles */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.form-group label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #1a1a2e;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 0.8rem;
    border: 1.5px solid #E8DCC8;
    border-radius: 14px;
    font-family: inherit;
    transition: all 0.3s;
    background: #FDFBF7;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #D4A04A;
    box-shadow: 0 0 0 3px rgba(212, 160, 74, 0.1);
}

.form-group input:disabled {
    background: #f8f9fa;
    cursor: not-allowed;
}

.form-group small {
    display: block;
    margin-top: 0.3rem;
    font-size: 0.7rem;
    color: #6c757d;
}

.form-actions {
    text-align: right;
    margin-top: 1rem;
}

.btn-primary {
    background: #D4A04A;
    color: white;
    padding: 0.8rem 1.5rem;
    border-radius: 14px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: #B8860B;
    transform: translateY(-2px);
}

/* Alerts */
.alert {
    margin: 1rem 2rem;
    padding: 1rem;
    border-radius: 12px;
    font-size: 0.85rem;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border-left: 3px solid #28a745;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border-left: 3px solid #dc3545;
}

/* You May Also Like Section */
.recommended-section {
    margin-top: 2rem;
    padding: 1.5rem;
    background: white;
    border-radius: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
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
}

/* Responsive */
@media (max-width: 600px) {
    .profile-section {
        padding: 1rem;
    }
    
    .profile-content {
        padding: 1rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .recommended-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .alert {
        margin: 1rem;
    }
}
</style>

<script>
// Image upload preview
const profileImageInput = document.getElementById('profileImageInput');
const profilePreview = document.getElementById('profilePreview');
const imageUploadForm = document.getElementById('imageUploadForm');

if (profileImageInput) {
    profileImageInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const file = e.target.files[0];
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            
            if (!allowedTypes.includes(file.type)) {
                alert('Only JPG, PNG, GIF, and WEBP files are allowed.');
                this.value = '';
                return;
            }
            
            if (file.size > 2 * 1024 * 1024) {
                alert('File size must be less than 2MB.');
                this.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                profilePreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
            
            // Auto-submit the form
            imageUploadForm.submit();
        }
    });
}

// Profile form submission loading
const profileForm = document.getElementById('profileForm');
if (profileForm) {
    profileForm.addEventListener('submit', function() {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Saving...';
        submitBtn.disabled = true;
    });
}
</script>

<?php include 'includes/footer.php'; ?>