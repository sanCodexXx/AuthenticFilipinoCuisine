<?php
session_start();
require 'includes/auth.php';
include 'includes/header.php';
?>

<main class="main-content">
    <div class="policy-section">
        <div class="section-subtitle">Our Policy</div>
        <h1 class="section-title">Returns & Refund Policy</h1>
        
        <div class="policy-container">
            <div class="policy-card">
                <div class="policy-icon">
                    <i class='bx bx-time'></i>
                </div>
                <h2>1. Order Cancellation</h2>
                <p>You may cancel your order within 30 minutes of placing it. To cancel, please contact our customer support immediately. Orders that have already been prepared cannot be cancelled.</p>
            </div>
            
            <div class="policy-card">
                <div class="policy-icon">
                    <i class='bx bx-food'></i>
                </div>
                <h2>2. Food Quality Issues</h2>
                <p>If you receive food that is incorrect, spoiled, or has quality issues, please contact us within 30 minutes of receiving your order. We will arrange for a replacement or full refund.</p>
            </div>
            
            <div class="policy-card">
                <div class="policy-icon">
                    <i class='bx bx-refresh'></i>
                </div>
                <h2>3. Refund Process</h2>
                <p>Refunds will be processed within 3-5 business days to your original payment method. Cash refunds are available at our store location with valid receipt.</p>
            </div>
            
            <div class="policy-card">
                <div class="policy-icon">
                    <i class='bx bx-receipt'></i>
                </div>
                <h2>4. Requirements for Returns</h2>
                <ul>
                    <li>Original receipt or order number</li>
                    <li>Photo of the issue (for quality complaints)</li>
                    <li>Contact within 30 minutes of pickup/delivery</li>
                </ul>
            </div>
            
            <div class="policy-card">
                <div class="policy-icon">
                    <i class='bx bx-hourglass'></i>
                </div>
                <h2>5. Time Limits</h2>
                <p>All refund requests must be made within 30 minutes of order pickup/delivery. Requests made after this period will not be honored.</p>
            </div>
            
            <div class="policy-card">
                <div class="policy-icon">
                    <i class='bx bx-envelope'></i>
                </div>
                <h2>6. How to Request a Refund</h2>
                <p>Contact our support team through:</p>
                <ul>
                    <li>Email: support@filipinocuisine.com</li>
                    <li>Phone: +63 (2) 1234 5678</li>
                    <li>Visit our store location</li>
                </ul>
            </div>
        </div>
        
        <div class="policy-footer">
            <p>Last Updated: January 1, 2026</p>
            <p>For any questions about our returns policy, please contact our customer service team.</p>
        </div>
    </div>
</main>

<style>
.policy-section {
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
    font-size: 2.2rem;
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

.policy-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.policy-card {
    background: white;
    border-radius: 20px;
    padding: 1.8rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: all 0.3s;
    border: 1px solid #e9ecef;
}

.policy-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.policy-icon {
    width: 60px;
    height: 60px;
    background: #fff8f0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.2rem;
}

.policy-icon i {
    font-size: 2rem;
    color: #D4A04A;
}

.policy-card h2 {
    font-size: 1.2rem;
    margin-bottom: 1rem;
    color: #1a1a2e;
}

.policy-card p {
    color: #6c757d;
    line-height: 1.6;
    font-size: 0.9rem;
}

.policy-card ul {
    margin-left: 1.2rem;
    color: #6c757d;
    line-height: 1.8;
    font-size: 0.9rem;
}

.policy-footer {
    text-align: center;
    padding: 2rem;
    background: #f8f9fa;
    border-radius: 16px;
    margin-top: 1rem;
}

.policy-footer p {
    color: #6c757d;
    margin-bottom: 0.5rem;
}

@media (max-width: 768px) {
    .policy-container {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .policy-section {
        padding: 1.5rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>