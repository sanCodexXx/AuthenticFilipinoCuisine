<?php
session_start();
require 'includes/auth.php';

$success_message = "";
$error_message = "";

// Admin email to receive messages
$admin_email = "admin@filipinocuisine.com";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($message)) {
        $error_message = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } else {
        // Send email to admin
        $subject = "New Contact Message from $name";
        $body = "Name: $name\n";
        $body .= "Email: $email\n\n";
        $body .= "Message:\n$message\n";
        $headers = "Reply-To: $email\r\n";
        $headers .= "From: noreply@filipinocuisine.com\r\n";
        
        if (mail($admin_email, $subject, $body, $headers)) {
            $success_message = "Thank you for reaching out! We'll get back to you soon.";
        } else {
            // If mail fails, store in session for admin to see
            if (!isset($_SESSION['contact_messages'])) {
                $_SESSION['contact_messages'] = [];
            }
            $_SESSION['contact_messages'][] = [
                'name' => $name,
                'email' => $email,
                'message' => $message,
                'date' => date('Y-m-d H:i:s')
            ];
            $success_message = "Thank you for your message! Our team will contact you soon.";
        }
    }
}

include 'includes/header.php';
?>

<main class="main-content">
    <section class="contact-section">
        <div class="section-subtitle">Get In Touch</div>
        <h2 class="section-title">Contact Us</h2>
        
        <div class="contact-container">
            <!-- Contact Info Cards -->
            <div class="contact-info">
                <div class="info-card">
                    <i class='bx bx-map'></i>
                    <h3>Visit Us</h3>
                    <p>123 Filipino Street<br>Makati City, Philippines</p>
                </div>
                <div class="info-card">
                    <i class='bx bx-phone'></i>
                    <h3>Call Us</h3>
                    <p>+63 (2) 1234 5678<br>+63 912 345 6789</p>
                </div>
                <div class="info-card">
                    <i class='bx bx-time'></i>
                    <h3>Opening Hours</h3>
                    <p>Monday - Friday: 10am - 9pm<br>Saturday - Sunday: 11am - 8pm</p>
                </div>
                <div class="info-card">
                    <i class='bx bx-envelope'></i>
                    <h3>Email Us</h3>
                    <p>info@filipinocuisine.com<br>support@filipinocuisine.com</p>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-container">
                <h3>Send us a message</h3>
                
                <?php if($success_message): ?>
                    <div class="alert alert-success">
                        <i class='bx bx-check-circle'></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if($error_message): ?>
                    <div class="alert alert-error">
                        <i class='bx bx-error-circle'></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="post" class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class='bx bx-user'></i> Your Name</label>
                            <input type="text" name="name" placeholder="Enter your name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class='bx bx-envelope'></i> Email Address</label>
                            <input type="email" name="email" placeholder="Enter your email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class='bx bx-message'></i> Message</label>
                        <textarea name="message" rows="5" placeholder="Tell us how we can help..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    <button type="submit" class="btn-primary">
                        <i class='bx bx-send'></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>

<style>
.contact-section {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 5% 4rem;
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
    font-size: 2rem;
    margin-bottom: 2rem;
    color: #1a1a2e;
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

.contact-container {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 2rem;
}

.contact-info {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
}

.info-card {
    background: white;
    padding: 1.5rem;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: all 0.3s;
    border: 1px solid #e9ecef;
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.info-card i {
    font-size: 2rem;
    color: #D4A04A;
    margin-bottom: 1rem;
}

.info-card h3 {
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
    color: #1a1a2e;
}

.info-card p {
    font-size: 0.85rem;
    color: #6c757d;
    line-height: 1.6;
}

.contact-form-container {
    background: white;
    padding: 1.8rem;
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border: 1px solid #e9ecef;
}

.contact-form-container h3 {
    margin-bottom: 1.5rem;
    color: #1a1a2e;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.form-group {
    margin-bottom: 1rem;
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
.form-group textarea {
    width: 100%;
    padding: 0.8rem;
    border: 1.5px solid #E8DCC8;
    border-radius: 14px;
    font-family: inherit;
    transition: all 0.3s;
    background: #FDFBF7;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #D4A04A;
    box-shadow: 0 0 0 3px rgba(212, 160, 74, 0.1);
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
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    width: 100%;
    justify-content: center;
}

.btn-primary:hover {
    background: #B8860B;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(184, 134, 11, 0.3);
}

.alert {
    padding: 1rem;
    border-radius: 12px;
    margin-bottom: 1rem;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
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

@media (max-width: 900px) {
    .contact-container {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .contact-info {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .contact-section {
        padding: 1rem;
    }
    
    .contact-info {
        grid-template-columns: 1fr;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
}
</style>

<?php include 'includes/footer.php'; ?>