</main>

<footer class="footer">
    <div class="footer-grid">
        <div class="footer-column">
            <div class="footer-logo">
                <img src="<?php echo $base_path; ?>/assets/logo.png" alt="Logo">
                <p>Authentic Filipino Cuisine</p>
            </div>
            <p>Preserving tradition, one dish at a time.</p>
            <div class="footer-social">
                <a href="#"><i class='bx bxl-facebook'></i></a>
                <a href="#"><i class='bx bxl-instagram'></i></a>
                <a href="#"><i class='bx bxl-twitter'></i></a>
                <a href="#"><i class='bx bxl-youtube'></i></a>
            </div>
        </div>
        
        <div class="footer-column">
            <h4>Quick Links</h4>
            <a href="<?php echo $base_path; ?>/home.php">Home</a>
            <a href="<?php echo $base_path; ?>/adventure.php">Adventure</a>
            <a href="<?php echo $base_path; ?>/about.php">About</a>
            <a href="<?php echo $base_path; ?>/contact.php">Contact</a>
        </div>
        
        <div class="footer-column">
            <h4>Customer Service</h4>
            <a href="<?php echo $base_path; ?>/returnsPolicy.php">Returns Policy</a>
             <a href="<?php echo $base_path; ?>/termsCon.php">Terms & Condition</a>
        </div>
        
        <div class="footer-column">
            <h4>Contact Info</h4>
            <p><i class='bx bx-map'></i> City of Batac</p>
            <p><i class='bx bx-phone'></i> +639 123 456 789</p>
            <p><i class='bx bx-envelope'></i> authenticFilipinoCuisine@gmail.com</p>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; 2026 Authentic Filipino Cuisine. All rights reserved.</p>
        <p>Proudly Filipino <img src="<?php echo $base_path; ?>/assets/philippines-flag.png" alt="Philippine Flag" class="flag-icon" style="width: 20px; height: 13px; vertical-align: middle;"></p>
    </div>
</footer>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop">
    <i class='bx bx-chevron-up'></i>
</div>

<!-- ============================================ -->
<!-- MODALS SECTION - Applied to entire website -->
<!-- ============================================ -->

<!-- Success Modal -->
<div id="successModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-icon">
            <i class='bx bx-check-circle'></i>
        </div>
        <h3>Success!</h3>
        <p id="successMessage">Operation completed successfully.</p>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-confirm" onclick="closeSuccessModal()">OK</button>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div id="errorModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-icon">
            <i class='bx bx-error-circle'></i>
        </div>
        <h3>Error!</h3>
        <p id="errorMessage">Something went wrong. Please try again.</p>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-confirm" onclick="closeErrorModal()">OK</button>
        </div>
    </div>
</div>

<!-- Warning Modal -->
<div id="warningModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-icon">
            <i class='bx bx-error'></i>
        </div>
        <h3>Warning!</h3>
        <p id="warningMessage">Please check your input and try again.</p>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-confirm" onclick="closeWarningModal()">OK</button>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-icon">
            <i class='bx bx-trash'></i>
        </div>
        <h3>Confirm Delete</h3>
        <p id="deleteMessage">Are you sure you want to delete this item? This action cannot be undone.</p>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-cancel" onclick="closeDeleteModal()">Cancel</button>
            <button class="modal-btn modal-btn-danger" id="confirmDeleteBtn">Delete</button>
        </div>
    </div>
</div>

<!-- Confirm Modal (for general confirmations) -->
<div id="confirmModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-icon">
            <i class='bx bx-question-mark'></i>
        </div>
        <h3>Confirm Action</h3>
        <p id="confirmMessage">Are you sure you want to proceed?</p>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-cancel" onclick="closeConfirmModal()">Cancel</button>
            <button class="modal-btn modal-btn-confirm" id="confirmActionBtn">Confirm</button>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div id="loadingModal" class="modal-overlay">
    <div class="modal-container" style="max-width: 300px;">
        <div class="modal-icon">
            <i class='bx bx-loader-alt bx-spin'></i>
        </div>
        <h3>Processing...</h3>
        <p>Please wait while we process your request.</p>
    </div>
</div>

<style>
/* Modal Styles */
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    justify-content: center;
    align-items: center;
    z-index: 10000;
}

.modal-overlay.show {
    display: flex;
    animation: fadeIn 0.3s ease;
}

.modal-container {
    background: white;
    border-radius: 24px;
    width: 90%;
    max-width: 420px;
    padding: 2rem;
    text-align: center;
    animation: modalPop 0.3s ease;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes modalPop {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.modal-icon {
    width: 80px;
    height: 80px;
    background: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
}

.modal-icon i {
    font-size: 3rem;
}

.success-modal .modal-icon {
    background: #d4edda;
}
.success-modal .modal-icon i {
    color: #28a745;
}

.error-modal .modal-icon {
    background: #f8d7da;
}
.error-modal .modal-icon i {
    color: #dc3545;
}

.warning-modal .modal-icon {
    background: #fff3cd;
}
.warning-modal .modal-icon i {
    color: #ffc107;
}

.delete-modal .modal-icon {
    background: #f8d7da;
}
.delete-modal .modal-icon i {
    color: #dc3545;
}

.modal-container h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #1a1a2e;
}

.modal-container p {
    color: #6c757d;
    margin-bottom: 0;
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
    font-size: 0.9rem;
}

.modal-btn-cancel {
    background: #e9ecef;
    color: #4a5568;
}

.modal-btn-cancel:hover {
    background: #dee2e6;
    transform: translateY(-2px);
}

.modal-btn-confirm {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.modal-btn-confirm:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102,126,234,0.3);
}

.modal-btn-danger {
    background: #dc3545;
    color: white;
}

.modal-btn-danger:hover {
    background: #c82333;
    transform: translateY(-2px);
}

.loading-modal .modal-icon i {
    font-size: 2.5rem;
    color: #667eea;
}

/* Back to Top Button */
.back-to-top {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
    z-index: 999;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.back-to-top.show {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(102,126,234,0.3);
}

/* Footer Styles */
.footer {
    background: #1a1a2e;
    color: white;
    padding: 3rem 5%;
    margin-top: 4rem;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
    max-width: 1400px;
    margin: 0 auto;
}

.footer-column h4 {
    color: white;
    font-size: 1.1rem;
    margin-bottom: 1rem;
    position: relative;
    display: inline-block;
}

.footer-column h4::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 40px;
    height: 2px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.footer-column p, .footer-column a {
    color: #a0aec0;
    font-size: 0.85rem;
    line-height: 1.8;
}

.footer-column a {
    display: block;
    margin-bottom: 0.5rem;
    text-decoration: none;
    transition: all 0.3s;
}

.footer-column a:hover {
    color: #667eea;
    padding-left: 5px;
}

.footer-social {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.footer-social a {
    width: 36px;
    height: 36px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    padding: 0;
}

.footer-social a:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    transform: translateY(-3px);
    padding: 0;
}

.footer-bottom {
    text-align: center;
    padding-top: 2rem;
    margin-top: 2rem;
    border-top: 1px solid rgba(255,255,255,0.1);
    color: #a0aec0;
    font-size: 0.8rem;
}

@media (max-width: 900px) {
    .footer-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
    }
}

@media (max-width: 600px) {
    .footer-grid {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .footer-column h4::after {
        left: 50%;
        transform: translateX(-50%);
    }
    
    .footer-social {
        justify-content: center;
    }
}
</style>

<script>
// ============================================
// MODAL FUNCTIONS - Available on all pages
// ============================================

// Success Modal
function showSuccessModal(message) {
    const modal = document.getElementById('successModal');
    const msgEl = document.getElementById('successMessage');
    if (message) msgEl.textContent = message;
    modal.classList.add('show');
    
    // Auto hide after 3 seconds
    setTimeout(() => {
        closeSuccessModal();
    }, 3000);
}

function closeSuccessModal() {
    document.getElementById('successModal').classList.remove('show');
}

// Error Modal
function showErrorModal(message) {
    const modal = document.getElementById('errorModal');
    const msgEl = document.getElementById('errorMessage');
    if (message) msgEl.textContent = message;
    modal.classList.add('show');
    
    // Auto hide after 3 seconds
    setTimeout(() => {
        closeErrorModal();
    }, 3000);
}

function closeErrorModal() {
    document.getElementById('errorModal').classList.remove('show');
}

// Warning Modal
function showWarningModal(message) {
    const modal = document.getElementById('warningModal');
    const msgEl = document.getElementById('warningMessage');
    if (message) msgEl.textContent = message;
    modal.classList.add('show');
    
    setTimeout(() => {
        closeWarningModal();
    }, 3000);
}

function closeWarningModal() {
    document.getElementById('warningModal').classList.remove('show');
}

// Loading Modal
let loadingTimeout;

function showLoadingModal(message = 'Processing...') {
    const modal = document.getElementById('loadingModal');
    const msgEl = modal.querySelector('p');
    if (message) msgEl.textContent = message;
    modal.classList.add('show');
    
    // Safety timeout to hide loading modal after 30 seconds
    loadingTimeout = setTimeout(() => {
        closeLoadingModal();
        showErrorModal('Request timed out. Please try again.');
    }, 30000);
}

function closeLoadingModal() {
    if (loadingTimeout) clearTimeout(loadingTimeout);
    document.getElementById('loadingModal').classList.remove('show');
}

// Delete Confirmation Modal
let deleteCallback = null;

function showDeleteModal(message, callback) {
    const modal = document.getElementById('deleteModal');
    const msgEl = document.getElementById('deleteMessage');
    if (message) msgEl.textContent = message;
    deleteCallback = callback;
    modal.classList.add('show');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('show');
    deleteCallback = null;
}

// General Confirm Modal
let confirmCallback = null;

function showConfirmModal(message, callback) {
    const modal = document.getElementById('confirmModal');
    const msgEl = document.getElementById('confirmMessage');
    if (message) msgEl.textContent = message;
    confirmCallback = callback;
    modal.classList.add('show');
}

function closeConfirmModal() {
    document.getElementById('confirmModal').classList.remove('show');
    confirmCallback = null;
}

// Event listeners for modal buttons
document.getElementById('confirmDeleteBtn')?.addEventListener('click', function() {
    if (deleteCallback) {
        deleteCallback();
        closeDeleteModal();
    }
});

document.getElementById('confirmActionBtn')?.addEventListener('click', function() {
    if (confirmCallback) {
        confirmCallback();
        closeConfirmModal();
    }
});

// Back to top button
const backToTopBtn = document.getElementById('backToTop');
if (backToTopBtn) {
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTopBtn.classList.add('show');
        } else {
            backToTopBtn.classList.remove('show');
        }
    });
    
    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// Mobile menu toggle
const mobileToggle = document.getElementById('menu-toggle');
const navMenu = document.getElementById('nav-menu');
if (mobileToggle && navMenu) {
    mobileToggle.addEventListener('click', function() {
        navMenu.classList.toggle('active');
    });
}

// Update cart count in header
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

// Auto-hide any flash messages after page load
document.addEventListener('DOMContentLoaded', function() {
    // Check for URL parameters for messages
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success')) {
        showSuccessModal(urlParams.get('success'));
        // Remove the parameter from URL
        const newUrl = window.location.pathname;
        window.history.replaceState({}, document.title, newUrl);
    }
    if (urlParams.get('error')) {
        showErrorModal(urlParams.get('error'));
        const newUrl = window.location.pathname;
        window.history.replaceState({}, document.title, newUrl);
    }
    
    updateCartCount();
});

// Close modals when clicking outside
window.addEventListener('click', function(e) {
    const successModal = document.getElementById('successModal');
    const errorModal = document.getElementById('errorModal');
    const warningModal = document.getElementById('warningModal');
    const deleteModal = document.getElementById('deleteModal');
    const confirmModal = document.getElementById('confirmModal');
    const loadingModal = document.getElementById('loadingModal');
    
    if (e.target === successModal) closeSuccessModal();
    if (e.target === errorModal) closeErrorModal();
    if (e.target === warningModal) closeWarningModal();
    if (e.target === deleteModal) closeDeleteModal();
    if (e.target === confirmModal) closeConfirmModal();
    if (e.target === loadingModal) closeLoadingModal();
});

// Close modals with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeSuccessModal();
        closeErrorModal();
        closeWarningModal();
        closeDeleteModal();
        closeConfirmModal();
        closeLoadingModal();
    }
});
</script>

</body>
</html>