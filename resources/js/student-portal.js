// Student Portal JavaScript Functions

/**
 * Sidebar toggle functionality
 */
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    if (sidebar && overlay) {
        if (sidebar.classList.contains('-translate-x-full')) {
            // Show sidebar
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('opacity-0', 'pointer-events-none');
            overlay.classList.add('opacity-100');
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        } else {
            // Hide sidebar
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('opacity-0', 'pointer-events-none');
            overlay.classList.remove('opacity-100');
            document.body.style.overflow = ''; // Restore scrolling
        }
    }
}

/**
 * Print functionality with preparation
 */
function printPage() {
    // Add print-specific classes
    document.body.classList.add('printing');
    
    // Hide any modals or overlays
    const modals = document.querySelectorAll('.modal, .dropdown-menu');
    modals.forEach(modal => modal.style.display = 'none');
    
    // Trigger print
    window.print();
    
    // Clean up after printing
    setTimeout(() => {
        document.body.classList.remove('printing');
        modals.forEach(modal => modal.style.display = '');
    }, 100);
}

/**
 * Export to PDF (placeholder function)
 */
function exportToPDF() {
    // Show loading state
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="bi bi-arrow-clockwise animate-spin mr-2"></i>Generating...';
    button.disabled = true;
    
    // Simulate PDF generation delay
    setTimeout(() => {
        alert('PDF export functionality would be implemented here. This would typically involve server-side PDF generation or a client-side library like jsPDF.');
        
        // Restore button
        button.innerHTML = originalText;
        button.disabled = false;
    }, 2000);
}

/**
 * Auto-hide alerts after a delay
 */
function autoHideAlerts() {
    const alerts = document.querySelectorAll('.alert-auto-hide');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
}

/**
 * Search functionality for tables
 */
function initTableSearch() {
    const searchInput = document.querySelector('[data-table-search]');
    const table = document.querySelector('[data-searchable-table]');
    
    if (searchInput && table) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
            
            // Update results count
            const visibleRows = table.querySelectorAll('tbody tr[style=""]').length;
            const totalRows = rows.length;
            
            const counter = document.querySelector('[data-search-counter]');
            if (counter) {
                counter.textContent = `Showing ${visibleRows} of ${totalRows} results`;
            }
        });
    }
}

/**
 * Grade calculation helpers
 */
const GradeCalculator = {
    calculateGPA: function(grades) {
        if (!grades || grades.length === 0) return 0;
        
        const total = grades.reduce((sum, grade) => sum + parseFloat(grade), 0);
        return (total / grades.length).toFixed(2);
    },
    
    getGradeStatus: function(grade) {
        const numGrade = parseFloat(grade);
        if (numGrade >= 90) return { status: 'excellent', label: 'Excellent', class: 'bg-green-500' };
        if (numGrade >= 80) return { status: 'good', label: 'Good', class: 'bg-blue-500' };
        if (numGrade >= 75) return { status: 'passing', label: 'Passing', class: 'bg-yellow-500' };
        return { status: 'failing', label: 'Failing', class: 'bg-red-500' };
    },
    
    updateGradeDisplay: function(elementId, grade) {
        const element = document.getElementById(elementId);
        if (element) {
            const gradeInfo = this.getGradeStatus(grade);
            element.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium text-white ${gradeInfo.class}`;
            element.textContent = `${grade} - ${gradeInfo.label}`;
        }
    }
};

/**
 * Form validation helpers
 */
function validateForm(formSelector) {
    const form = document.querySelector(formSelector);
    if (!form) return false;
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        const value = field.value.trim();
        const errorElement = field.nextElementSibling;
        
        if (!value) {
            isValid = false;
            field.classList.add('border-red-500');
            if (errorElement && errorElement.classList.contains('error-message')) {
                errorElement.textContent = 'This field is required';
                errorElement.classList.remove('hidden');
            }
        } else {
            field.classList.remove('border-red-500');
            if (errorElement && errorElement.classList.contains('error-message')) {
                errorElement.classList.add('hidden');
            }
        }
    });
    
    return isValid;
}

/**
 * Local storage helpers for user preferences
 */
const UserPreferences = {
    save: function(key, value) {
        try {
            localStorage.setItem(`student_portal_${key}`, JSON.stringify(value));
        } catch (e) {
            console.warn('Could not save preference:', e);
        }
    },
    
    load: function(key, defaultValue = null) {
        try {
            const stored = localStorage.getItem(`student_portal_${key}`);
            return stored ? JSON.parse(stored) : defaultValue;
        } catch (e) {
            console.warn('Could not load preference:', e);
            return defaultValue;
        }
    },
    
    applyTheme: function() {
        const theme = this.load('theme', 'light');
        document.documentElement.setAttribute('data-theme', theme);
    }
};

/**
 * Initialize everything when DOM is loaded
 */
document.addEventListener('DOMContentLoaded', function() {
    // Initialize auto-hide alerts
    autoHideAlerts();
    
    // Initialize table search
    initTableSearch();
    
    // Apply user preferences
    UserPreferences.applyTheme();
    
    // Setup sidebar overlay click handler
    const overlay = document.querySelector('.sidebar-overlay');
    if (overlay) {
        overlay.addEventListener('click', toggleSidebar);
    }
    
    // Setup print keyboard shortcut
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
            e.preventDefault();
            printPage();
        }
    });
    
    // Setup form validation on submit
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(`#${this.id}`)) {
                e.preventDefault();
            }
        });
    });
    
    // Add smooth scrolling to anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
    
    // Initialize tooltips (if you're using a tooltip library)
    initTooltips();
});

/**
 * Initialize tooltips (placeholder)
 */
function initTooltips() {
    const tooltipTriggers = document.querySelectorAll('[data-tooltip]');
    tooltipTriggers.forEach(trigger => {
        trigger.addEventListener('mouseenter', function() {
            // Tooltip implementation would go here
        });
    });
}

/**
 * Utility functions
 */
const Utils = {
    formatDate: function(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    },
    
    formatNumber: function(number, decimals = 2) {
        return parseFloat(number).toFixed(decimals);
    },
    
    debounce: function(func, wait) {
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
};

// Make functions globally available
window.toggleSidebar = toggleSidebar;
window.printPage = printPage;
window.exportToPDF = exportToPDF;
window.GradeCalculator = GradeCalculator;
window.UserPreferences = UserPreferences;
window.Utils = Utils;