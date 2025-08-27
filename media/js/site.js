/**
 * =============================================================================
 * ROOMSHARE FRONTEND JAVASCRIPT - INTERACTIVE FEATURES
 * =============================================================================
 */

// FILE: media/com_roomshare/js/site.js
// =============================================================================

/**
 * RoomShare Frontend Application
 */
class RoomShareApp {
    constructor() {
        this.init();
    }

    /**
     * Initialize the application
     */
    init() {
        this.setupViewToggle();
        this.setupSearchFilters();
        this.setupImageLazyLoading();
        this.setupSmoothScrolling();
        this.setupContactForm();
        this.setupShareButtons();
        this.setupPriceSlider();
        this.setupDatePickers();
        this.setupAnimations();
    }

    /**
     * Setup view toggle functionality (grid/list view)
     */
    setupViewToggle() {
        const gridView = document.getElementById('grid-view');
        const listView = document.getElementById('list-view');
        const container = document.getElementById('listings-container');

        if (!gridView || !listView || !container) return;

        gridView.addEventListener('click', () => {
            this.switchToGridView(container);
            this.setActiveViewButton(gridView, listView);
            this.saveViewPreference('grid');
        });

        listView.addEventListener('click', () => {
            this.switchToListView(container);
            this.setActiveViewButton(listView, gridView);
            this.saveViewPreference('list');
        });

        // Load saved preference
        this.loadViewPreference(gridView, listView, container);
    }

    /**
     * Switch to grid view
     */
    switchToGridView(container) {
        container.className = 'row';
        document.querySelectorAll('.listing-card').forEach(card => {
            card.className = 'col-lg-4 col-md-6 mb-4 listing-card';
            card.style.animationDelay = '0s';
        });
        this.staggerAnimations();
    }

    /**
     * Switch to list view
     */
    switchToListView(container) {
        container.className = 'row';
        document.querySelectorAll('.listing-card').forEach(card => {
            card.className = 'col-12 mb-3 listing-card';
            // Modify card layout for list view
            const cardElement = card.querySelector('.card');
            if (cardElement) {
                cardElement.classList.add('flex-md-row');
                const img = cardElement.querySelector('.card-img-top');
                const body = cardElement.querySelector('.card-body');
                if (img && body) {
                    img.style.maxWidth = '300px';
                    img.style.flex = '0 0 300px';
                }
            }
        });
    }

    /**
     * Set active view button
     */
    setActiveViewButton(activeBtn, inactiveBtn) {
        activeBtn.classList.add('active');
        inactiveBtn.classList.remove('active');
    }

    /**
     * Save view preference to localStorage
     */
    saveViewPreference(view) {
        if (typeof Storage !== "undefined") {
            localStorage.setItem('roomshare_view_preference', view);
        }
    }

    /**
     * Load view preference from localStorage
     */
    loadViewPreference(gridView, listView, container) {
        if (typeof Storage !== "undefined") {
            const preference = localStorage.getItem('roomshare_view_preference');
            if (preference === 'list') {
                listView.click();
            }
        }
    }

    /**
     * Setup search filters with AJAX
     */
    setupSearchFilters() {
        const searchForm = document.getElementById('adminForm');
        if (!searchForm) return;

        // Auto-submit on filter change
        const filterElements = searchForm.querySelectorAll('select, input[type="date"], input[type="number"]');
        
        filterElements.forEach(element => {
            element.addEventListener('change', () => {
                this.debounce(() => {
                    this.submitSearchForm(searchForm);
                }, 300)();
            });
        });

        // Search input with debounce
        const searchInput = document.getElementById('filter_search');
        if (searchInput) {
            searchInput.addEventListener('input', this.debounce(() => {
                this.submitSearchForm(searchForm);
            }, 500));
        }

        // Clear filters button
        const clearButton = searchForm.querySelector('.btn-outline-secondary');
        if (clearButton) {
            clearButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.clearAllFilters(searchForm);
            });
        }
    }

    /**
     * Submit search form via AJAX
     */
    submitSearchForm(form) {
        // Show loading state
        this.showLoadingState();

        // Get form data
        const formData = new FormData(form);
        
        // Convert to URL parameters
        const params = new URLSearchParams();
        for (const [key, value] of formData.entries()) {
            if (value.trim() !== '') {
                params.append(key, value);
            }
        }

        // Add component and view
        params.append('option', 'com_roomshare');
        params.append('view', 'listings');
        params.append('format', 'json');

        // Make AJAX request
        fetch(window.location.pathname + '?' + params.toString(), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            this.updateListingsContainer(data);
            this.hideLoadingState();
        })
        .catch(error => {
            console.error('Search error:', error);
            this.hideLoadingState();
        });
    }

    /**
     * Update listings container with new data
     */
    updateListingsContainer(data) {
        const container = document.getElementById('listings-container');
        if (container && data.html) {
            container.innerHTML = data.html;
            this.staggerAnimations();
            this.updateResultsCount(data.count);
            this.setupImageLazyLoading(); // Re-setup lazy loading for new images
        }
    }

    /**
     * Clear all filters
     */
    clearAllFilters(form) {
        form.querySelectorAll('input[type="text"], input[type="number"], input[type="date"], select').forEach(element => {
            if (element.type === 'select-one') {
                element.selectedIndex = 0;
            } else {
                element.value = '';
            }
        });
        this.submitSearchForm(form);
    }

    /**
     * Show loading state
     */
    showLoadingState() {
        const container = document.getElementById('listings-container');
        if (container) {
            container.style.opacity = '0.5';
            container.style.pointerEvents = 'none';
        }

        // Add loading spinner
        this.showLoadingSpinner();
    }

    /**
     * Hide loading state
     */
    hideLoadingState() {
        const container = document.getElementById('listings-container');
        if (container) {
            container.style.opacity = '1';
            container.style.pointerEvents = 'auto';
        }

        this.hideLoadingSpinner();
    }

    /**
     * Show loading spinner
     */
    showLoadingSpinner() {
        if (document.querySelector('.loading-spinner')) return;

        const spinner = document.createElement('div');
        spinner.className = 'loading-spinner position-fixed top-50 start-50 translate-middle';
        spinner.innerHTML = `
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        `;
        spinner.style.zIndex = '9999';
        document.body.appendChild(spinner);
    }

    /**
     * Hide loading spinner
     */
    hideLoadingSpinner() {
        const spinner = document.querySelector('.loading-spinner');
        if (spinner) {
            spinner.remove();
        }
    }

    /**
     * Setup image lazy loading
     */
    setupImageLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        } else {
            // Fallback for older browsers
            document.querySelectorAll('img[data-src]').forEach(img => {
                img.src = img.dataset.src;
            });
        }
    }

    /**
     * Setup smooth scrolling for anchor links
     */
    setupSmoothScrolling() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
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
    }

    /**
     * Setup contact form functionality
     */
    setupContactForm() {
        const contactForm = document.getElementById('contactForm');
        if (!contactForm) return;

        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleContactSubmission(contactForm);
        });

        // Auto-resize textarea
        const messageTextarea = contactForm.querySelector('#contact_message');
        if (messageTextarea) {
            this.setupAutoResize(messageTextarea);
        }
    }

    /**
     * Handle contact form submission
     */
    handleContactSubmission(form) {
        const formData = new FormData(form);
        
        // Basic validation
        if (!this.validateContactForm(formData)) {
            return;
        }

        // Show loading state
        const submitButton = form.closest('.modal').querySelector('.btn-primary');
        const originalText = submitButton.innerHTML;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
        submitButton.disabled = true;

        // Simulate API call (replace with actual endpoint)
        setTimeout(() => {
            this.showSuccessMessage('Message sent successfully!');
            form.reset();
            
            // Reset button
            submitButton.innerHTML = originalText;
            submitButton.disabled = false;
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(form.closest('.modal'));
            if (modal) modal.hide();
        }, 1500);
    }

    /**
     * Validate contact form
     */
    validateContactForm(formData) {
        const name = formData.get('contact_name');
        const email = formData.get('contact_email');
        const message = formData.get('contact_message');

        if (!name || !email || !message) {
            this.showErrorMessage('Please fill in all required fields.');
            return false;
        }

        if (!this.isValidEmail(email)) {
            this.showErrorMessage('Please enter a valid email address.');
            return false;
        }

        return true;
    }

    /**
     * Setup share buttons functionality
     */
    setupShareButtons() {
        // Facebook share
        window.shareOnFacebook = () => {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
        };

        // Twitter share
        window.shareOnTwitter = () => {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent(document.title);
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
        };

        // WhatsApp share
        window.shareOnWhatsApp = () => {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent(document.title + ' - ' + url);
            window.open(`https://wa.me/?text=${text}`, '_blank');
        };

        // Copy link
        window.copyLink = () => {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(window.location.href).then(() => {
                    this.showSuccessMessage('Link copied to clipboard!');
                });
            } else {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = window.location.href;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                this.showSuccessMessage('Link copied to clipboard!');
            }
        };
    }

    /**
     * Setup price range slider
     */
    setupPriceSlider() {
        const priceMin = document.querySelector('input[name="filter_price_min"]');
        const priceMax = document.querySelector('input[name="filter_price_max"]');

        if (priceMin && priceMax) {
            [priceMin, priceMax].forEach(input => {
                input.addEventListener('input', () => {
                    this.validatePriceRange(priceMin, priceMax);
                });
            });
        }
    }

    /**
     * Validate price range
     */
    validatePriceRange(minInput, maxInput) {
        const min = parseInt(minInput.value) || 0;
        const max = parseInt(maxInput.value) || 0;

        if (min > 0 && max > 0 && min > max) {
            maxInput.setCustomValidity('Maximum price must be greater than minimum price');
        } else {
            maxInput.setCustomValidity('');
        }
    }

    /**
     * Setup date pickers with validation
     */
    setupDatePickers() {
        const dateFrom = document.querySelector('input[name="filter_date_from"]');
        const dateTo = document.querySelector('input[name="filter_date_to"]');

        if (dateFrom && dateTo) {
            dateFrom.addEventListener('change', () => {
                dateTo.min = dateFrom.value;
                this.validateDateRange(dateFrom, dateTo);
            });

            dateTo.addEventListener('change', () => {
                this.validateDateRange(dateFrom, dateTo);
            });

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            dateFrom.min = today;
            dateTo.min = today;
        }
    }

    /**
     * Validate date range
     */
    validateDateRange(fromInput, toInput) {
        if (fromInput.value && toInput.value) {
            const fromDate = new Date(fromInput.value);
            const toDate = new Date(toInput.value);

            if (fromDate > toDate) {
                toInput.setCustomValidity('End date must be after start date');
            } else {
                toInput.setCustomValidity('');
            }
        }
    }

    /**
     * Setup animations
     */
    setupAnimations() {
        this.staggerAnimations();
        this.setupScrollAnimations();
    }

    /**
     * Stagger card animations
     */
    staggerAnimations() {
        document.querySelectorAll('.listing-card').forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
    }

    /**
     * Setup scroll-triggered animations
     */
    setupScrollAnimations() {
        if ('IntersectionObserver' in window) {
            const animationObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                animationObserver.observe(el);
            });
        }
    }

    /**
     * Setup auto-resize for textareas
     */
    setupAutoResize(textarea) {
        textarea.addEventListener('input', () => {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        });
    }

    /**
     * Update results count
     */
    updateResultsCount(count) {
        const countElement = document.querySelector('.listings-count');
        if (countElement) {
            countElement.textContent = `${count} listings found`;
        }
    }

    /**
     * Show success message
     */
    showSuccessMessage(message) {
        this.showToast(message, 'success');
    }

    /**
     * Show error message
     */
    showErrorMessage(message) {
        this.showToast(message, 'error');
    }

    /**
     * Show toast notification
     */
    showToast(message, type = 'info') {
        // Remove existing toasts
        document.querySelectorAll('.toast-notification').forEach(toast => {
            toast.remove();
        });

        const toast = document.createElement('div');
        toast.className = `toast-notification alert alert-${type === 'error' ? 'danger' : type} alert-dismissible position-fixed`;
        toast.style.cssText = `
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            max-width: 400px;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease-in-out;
        `;

        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(toast);

        // Animate in
        setTimeout(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(0)';
        }, 100);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                setTimeout(() => toast.remove(), 300);
            }
        }, 5000);
    }

    /**
     * Debounce function
     */
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    /**
     * Email validation
     */
    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
}

/**
 * Initialize the application when DOM is ready
 */
document.addEventListener('DOMContentLoaded', () => {
    new RoomShareApp();
});

/**
 * Additional utility functions
 */

// Format price for display
function formatPrice(price) {
    return new Intl.NumberFormat('el-GR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
}

// Format date for display
function formatDate(dateString) {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('el-GR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    }).format(date);
}

// Get relative time (e.g., "2 days ago")
function getRelativeTime(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diff = now - date;
    
    const seconds = Math.floor(diff / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);
    
    if (days > 0) {
        return `${days} day${days > 1 ? 's' : ''} ago`;
    } else if (hours > 0) {
        return `${hours} hour${hours > 1 ? 's' : ''} ago`;
    } else if (minutes > 0) {
        return `${minutes} minute${minutes > 1 ? 's' : ''} ago`;
    } else {
        return 'Just now';
    }
}

// Handle image loading errors
document.addEventListener('error', (e) => {
    if (e.target.tagName === 'IMG') {
        e.target.src = '/media/com_roomshare/images/room-placeholder.jpg';
        e.target.classList.add('image-error');
    }
}, true);

// Add keyboard navigation support
document.addEventListener('keydown', (e) => {
    // ESC key to close modals
    if (e.key === 'Escape') {
        const openModal = document.querySelector('.modal.show');
        if (openModal) {
            const modal = bootstrap.Modal.getInstance(openModal);
            if (modal) modal.hide();
        }
    }
    
    // Enter key to submit search
    if (e.key === 'Enter' && e.target.matches('#filter_search')) {
        e.preventDefault();
        const form = e.target.closest('form');
        if (form) {
            form.querySelector('.btn-primary').click();
        }
    }
});

// Handle offline/online states
window.addEventListener('online', () => {
    document.body.classList.remove('offline');
    console.log('Connection restored');
});

window.addEventListener('offline', () => {
    document.body.classList.add('offline');
    console.log('Connection lost');
});

// Performance monitoring
if ('performance' in window) {
    window.addEventListener('load', () => {
        setTimeout(() => {
            const perfData = performance.getEntriesByType('navigation')[0];
            if (perfData) {
                console.log(`Page loaded in ${Math.round(perfData.loadEventEnd - perfData.loadEventStart)}ms`);
            }
        }, 0);
    });
}