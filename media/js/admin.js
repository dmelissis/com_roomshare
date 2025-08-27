/**
 * RoomShare Admin JavaScript
 * Professional Interactive Features
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all RoomShare features
    RoomShare.init();
    
});

// Main RoomShare namespace
window.RoomShare = {
    
    /**
     * Initialize all features
     */
    init: function() {
        this.initDashboard();
        this.initTooltips();
        this.initAnimations();
        this.initTableEnhancements();
        this.initQuickActions();
        this.initCharts();
    },
    
    /**
     * Dashboard specific functionality
     */
    initDashboard: function() {
        // Animate statistics cards on load
        const statCards = document.querySelectorAll('.roomshare-dashboard .card');
        statCards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.5s ease';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100);
            }, index * 100);
        });
        
        // Refresh dashboard data periodically
        this.setupAutoRefresh();
    },
    
    /**
     * Initialize Bootstrap tooltips
     */
    initTooltips: function() {
        // Initialize tooltips if Bootstrap is available
        if (typeof bootstrap !== 'undefined') {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    },
    
    /**
     * Add smooth animations
     */
    initAnimations: function() {
        // Smooth hover effects for cards
        const cards = document.querySelectorAll('.roomshare-dashboard .card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transition = 'transform 0.3s ease, box-shadow 0.3s ease';
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 4px 20px rgba(0,0,0,0.12)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 2px 10px rgba(0,0,0,0.08)';
            });
        });
    },
    
    /**
     * Enhance tables with interactive features
     */
    initTableEnhancements: function() {
        const tables = document.querySelectorAll('.roomshare-dashboard .table');
        tables.forEach(table => {
            // Add row click functionality
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.cursor = 'pointer';
                row.addEventListener('click', function() {
                    // Add selection highlight
                    rows.forEach(r => r.classList.remove('table-active'));
                    this.classList.add('table-active');
                });
            });
        });
    },
    
    /**
     * Quick actions functionality
     */
    initQuickActions: function() {
        const quickActionBtns = document.querySelectorAll('.roomshare-dashboard .btn-outline-primary, .roomshare-dashboard .btn-outline-success, .roomshare-dashboard .btn-outline-info, .roomshare-dashboard .btn-outline-warning');
        
        quickActionBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                // Add click animation
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
                
                // Show coming soon message for now
                if (this.getAttribute('href') === '#') {
                    e.preventDefault();
                    RoomShare.showNotification('Η λειτουργία θα είναι διαθέσιμη σύντομα!', 'info');
                }
            });
        });
    },
    
    /**
     * Initialize charts (placeholder for future Chart.js integration)
     */
    initCharts: function() {
        // Placeholder for future chart implementation
        const chartContainers = document.querySelectorAll('[data-chart]');
        chartContainers.forEach(container => {
            // Future chart initialization will go here
            console.log('Chart container found:', container);
        });
    },
    
    /**
     * Setup auto-refresh for dashboard data
     */
    setupAutoRefresh: function() {
        // Refresh every 5 minutes
        setInterval(() => {
            this.refreshDashboardStats();
        }, 300000);
    },
    
    /**
     * Refresh dashboard statistics
     */
    refreshDashboardStats: function() {
        // Add loading indicators
        const statCards = document.querySelectorAll('.roomshare-dashboard .card-title');
        statCards.forEach(stat => {
            const originalText = stat.textContent;
            stat.innerHTML = '<span class="roomshare-loading"></span>';
            
            // Simulate API call delay
            setTimeout(() => {
                stat.textContent = originalText;
                this.showNotification('Τα στατιστικά ενημερώθηκαν!', 'success');
            }, 2000);
        });
    },
    
    /**
     * Show notification message
     */
    showNotification: function(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    },
    
    /**
     * Filter table data
     */
    filterTable: function(input, tableId) {
        const filter = input.value.toLowerCase();
        const table = document.getElementById(tableId);
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    },
    
    /**
     * Sort table by column
     */
    sortTable: function(tableId, columnIndex, direction = 'asc') {
        const table = document.getElementById(tableId);
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        rows.sort((a, b) => {
            const aVal = a.cells[columnIndex].textContent.trim();
            const bVal = b.cells[columnIndex].textContent.trim();
            
            if (direction === 'asc') {
                return aVal.localeCompare(bVal, 'el', { numeric: true });
            } else {
                return bVal.localeCompare(aVal, 'el', { numeric: true });
            }
        });
        
        // Re-append sorted rows
        rows.forEach(row => tbody.appendChild(row));
    },
    
    /**
     * Export table data to CSV
     */
    exportToCsv: function(tableId, filename = 'roomshare_data.csv') {
        const table = document.getElementById(tableId);
        const rows = table.querySelectorAll('tr');
        const csvContent = [];
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('th, td');
            const rowData = Array.from(cells).map(cell => `"${cell.textContent.trim()}"`);
            csvContent.push(rowData.join(','));
        });
        
        const blob = new Blob([csvContent.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        
        link.setAttribute('href', url);
        link.setAttribute('download', filename);
        link.style.visibility = 'hidden';
        
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        this.showNotification('Η εξαγωγή ολοκληρώθηκε!', 'success');
    },
    
    /**
     * Utility function to format numbers
     */
    formatNumber: function(num) {
        return new Intl.NumberFormat('el-GR').format(num);
    },
    
    /**
     * Utility function to format currency
     */
    formatCurrency: function(amount, currency = 'EUR') {
        return new Intl.NumberFormat('el-GR', {
            style: 'currency',
            currency: currency
        }).format(amount);
    }
};

// Global helper functions for template use
window.RoomShareHelpers = {
    
    /**
     * Toggle element visibility
     */
    toggle: function(elementId) {
        const element = document.getElementById(elementId);
        if (element) {
            element.style.display = element.style.display === 'none' ? 'block' : 'none';
        }
    },
    
    /**
     * Confirm action with user
     */
    confirm: function(message, callback) {
        if (confirm(message)) {
            callback();
        }
    },
    
    /**
     * Show loading state
     */
    showLoading: function(elementId) {
        const element = document.getElementById(elementId);
        if (element) {
            element.innerHTML = '<span class="roomshare-loading"></span> Φόρτωση...';
        }
    }
};