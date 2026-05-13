<?php
session_start();
require 'includes/auth.php';
include 'includes/header.php';
?>

<main class="main-content">
    <section class="about-section">
        <div class="about-container">
            <div class="about-image">
                <img src="assets/restaurant.jpg" alt="Our Restaurant">
            </div>
            <div class="about-content">
                <div class="section-subtitle">Our Story</div>
                <h2>Where every dish tells a story</h2>
                <p>In 2026, a group of passionate food lovers came together with a vision to preserve and promote authentic Filipino cuisine. What started as handwritten recipes on paper became the foundation of Authentic Filipino Cuisine.</p>
                <p>Our journey began with a simple idea: to restore the pride of the Filipino people by sharing our rich culinary heritage with the world. We believe that food is more than just sustenance—it's a bridge that connects generations, cultures, and hearts.</p>
                <p>Today, we continue to campaign for Filipino nationalism through food, inviting everyone to experience the diverse flavors of our 7,641 islands. From the savory adobo of Luzon to the spicy dishes of Mindanao, every recipe tells a story of our history, resilience, and love for bringing people together at the table.</p>
                <p><strong>Authentic Filipino Cuisine</strong> — preserving tradition, one dish at a time.</p>
            </div>
        </div>
    </section>
</main>

<style>
.about-section {
    padding: 4rem 5%;
    max-width: 1200px;
    margin: 0 auto;
}

.about-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

.about-image {
    position: relative;
}

.about-image img {
    width: 100%;
    border-radius: var(--border-radius-lg);
    box-shadow: var(--shadow-md);
}

.flag-badge {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: var(--white);
    padding: 0.5rem 1rem;
    border-radius: 30px;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: var(--shadow);
}

.flag-icon {
    width: 24px;
    height: 16px;
}

.about-content h2 {
    font-size: 2rem;
    margin: 1rem 0;
    color: var(--primary);
}

.about-content p {
    margin-bottom: 1.2rem;
    line-height: 1.8;
    color: var(--gray);
}

@media (max-width: 768px) {
    .about-container {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>