// E-Commerce Store JavaScript

document.addEventListener('DOMContentLoaded', function() {

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            if (alert.classList.contains('alert-success') || alert.classList.contains('alert-info')) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        });
    }, 5000);

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add to cart with loading state
    const addToCartForms = document.querySelectorAll('form[action*="cart/add"]');
    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.innerHTML = '<span class="loading"></span> Adding...';
            submitBtn.disabled = true;

            // Re-enable button after 3 seconds (in case of redirect delay)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
    });

    // Quantity input validation
    const quantityInputs = document.querySelectorAll('input[name="quantity"]');
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            const min = parseInt(this.getAttribute('min')) || 1;
            const max = parseInt(this.getAttribute('max')) || 999;
            let value = parseInt(this.value);

            if (value < min) {
                this.value = min;
                showAlert('Minimum quantity is ' + min, 'warning');
            } else if (value > max) {
                this.value = max;
                showAlert('Maximum available quantity is ' + max, 'warning');
            }
        });
    });

    // Search functionality enhancement
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (this.value.length >= 3 || this.value.length === 0) {
                    // Auto-submit search after 1 second of no typing
                    this.form.submit();
                }
            }, 1000);
        });
    }

    // Price range validation
    const minPriceInput = document.querySelector('input[name="min_price"]');
    const maxPriceInput = document.querySelector('input[name="max_price"]');

    if (minPriceInput && maxPriceInput) {
        function validatePriceRange() {
            const minPrice = parseFloat(minPriceInput.value) || 0;
            const maxPrice = parseFloat(maxPriceInput.value) || Infinity;

            if (minPrice > maxPrice && maxPrice > 0) {
                showAlert('Minimum price cannot be greater than maximum price', 'warning');
                minPriceInput.value = '';
            }
        }

        minPriceInput.addEventListener('change', validatePriceRange);
        maxPriceInput.addEventListener('change', validatePriceRange);
    }

    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('button[onclick*="confirm"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const message = this.getAttribute('onclick').match(/'([^']+)'/)[1];

            if (confirm(message)) {
                this.closest('form').submit();
            }
        });

        // Remove inline onclick
        button.removeAttribute('onclick');
    });

    // Image lazy loading
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));

    // Cart update functionality
    const cartUpdateForms = document.querySelectorAll('form[action*="cart/update"]');
    cartUpdateForms.forEach(form => {
        const quantityInput = form.querySelector('input[name="quantity"]');
        let updateTimeout;

        quantityInput.addEventListener('change', function() {
            clearTimeout(updateTimeout);
            updateTimeout = setTimeout(() => {
                form.submit();
            }, 500);
        });
    });

    // Product image zoom (for product detail page)
    const productImages = document.querySelectorAll('.product-image');
    productImages.forEach(img => {
        img.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
            this.style.transition = 'transform 0.3s ease';
        });

        img.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });

    // Back to top button
    const backToTopBtn = document.createElement('button');
    backToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTopBtn.className = 'btn btn-primary position-fixed';
    backToTopBtn.style.cssText = 'bottom: 20px; right: 20px; z-index: 1000; border-radius: 50%; width: 50px; height: 50px; display: none;';
    document.body.appendChild(backToTopBtn);

    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopBtn.style.display = 'block';
        } else {
            backToTopBtn.style.display = 'none';
        }
    });

    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});

// Utility function to show alerts
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    document.body.appendChild(alertDiv);

    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Shopping cart counter update
function updateCartCounter() {
    // This would typically be called after AJAX cart updates
    const cartBadge = document.querySelector('.navbar .badge');
    if (cartBadge) {
        // Update cart count via AJAX call
        fetch('/cart/count')
            .then(response => response.json())
            .then(data => {
                cartBadge.textContent = data.count;
                if (data.count === 0) {
                    cartBadge.style.display = 'none';
                } else {
                    cartBadge.style.display = 'inline';
                }
            })
            .catch(error => console.log('Cart update error:', error));
    }
}
// Dark Mode Functionality
class ThemeManager {
    constructor() {
        this.theme = localStorage.getItem('theme') || 'light';
        this.init();
    }

    init() {
        this.applyTheme();
        this.createToggleButton();
        this.bindEvents();
    }

    applyTheme() {
        document.documentElement.setAttribute('data-theme', this.theme);

        // Update Bootstrap classes for dark mode
        if (this.theme === 'dark') {
            document.body.classList.add('bg-dark', 'text-light');

            // Update navbar
            const navbar = document.querySelector('.navbar');
            if (navbar) {
                navbar.classList.remove('navbar-light', 'bg-primary');
                navbar.classList.add('navbar-dark', 'bg-dark');
            }
        } else {
            document.body.classList.remove('bg-dark', 'text-light');

            // Update navbar
            const navbar = document.querySelector('.navbar');
            if (navbar) {
                navbar.classList.remove('navbar-dark', 'bg-dark');
                navbar.classList.add('navbar-dark', 'bg-primary');
            }
        }
    }

    createToggleButton() {
        const toggleButton = document.createElement('button');
        toggleButton.className = 'theme-toggle';
        toggleButton.innerHTML = this.theme === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        toggleButton.title = this.theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode';

        document.body.appendChild(toggleButton);

        this.toggleButton = toggleButton;
    }

    bindEvents() {
        this.toggleButton.addEventListener('click', () => {
            this.toggleTheme();
        });

        // Keyboard shortcut: Ctrl + Shift + D
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.shiftKey && e.key === 'D') {
                e.preventDefault();
                this.toggleTheme();
            }
        });
    }

    toggleTheme() {
        this.theme = this.theme === 'light' ? 'dark' : 'light';
        localStorage.setItem('theme', this.theme);

        this.applyTheme();
        this.updateToggleButton();

        // Show notification
        this.showThemeNotification();
    }

    updateToggleButton() {
        this.toggleButton.innerHTML = this.theme === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        this.toggleButton.title = this.theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode';
    }

    showThemeNotification() {
        const notification = document.createElement('div');
        notification.className = `alert alert-info position-fixed`;
        notification.style.cssText = 'top: 20px; left: 50%; transform: translateX(-50%); z-index: 1050; min-width: 200px; text-align: center;';
        notification.innerHTML = `
            <i class="fas fa-${this.theme === 'dark' ? 'moon' : 'sun'}"></i>
            ${this.theme === 'dark' ? 'Dark' : 'Light'} mode activated
        `;

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.style.opacity = '1';
        }, 100);

        // Remove after 2 seconds
        setTimeout(() => {
            notification.style.opacity = '0';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }, 2000);
    }
}

// Initialize theme manager when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // ... existing code ...

    // Initialize Dark Mode
    new ThemeManager();

    // Add theme preference to user settings (optional)
    const themeSelect = document.querySelector('#theme-select');
    if (themeSelect) {
        themeSelect.value = localStorage.getItem('theme') || 'light';
        themeSelect.addEventListener('change', function() {
            localStorage.setItem('theme', this.value);
            document.documentElement.setAttribute('data-theme', this.value);
            location.reload(); // Reload to apply all changes
        });
    }
});

