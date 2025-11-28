/**
 * Freelancer Availability CMS - Main JavaScript
 */

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize tooltips and other UI elements
    initializeUI();
    
    // Handle form validations
    setupFormValidations();
    
    // Handle mobile navigation
    setupMobileNavigation();
    
    // Handle availability time validation
    setupTimeValidation();
});

/**
 * Initialize UI components
 */
function initializeUI() {
    // Add loading states to buttons
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Processing...';
            }
        });
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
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
 * Setup form validations
 */
function setupFormValidations() {
    // Password confirmation validation
    const passwordFields = document.querySelectorAll('input[type="password"]');
    passwordFields.forEach(field => {
        if (field.name === 'confirm_password') {
            const passwordField = field.form.querySelector('input[name="password"]');
            if (passwordField) {
                field.addEventListener('input', function() {
                    if (this.value !== passwordField.value) {
                        this.setCustomValidity('Passwords do not match');
                    } else {
                        this.setCustomValidity('');
                    }
                });
            }
        }
    });
    
    // Email validation
    const emailFields = document.querySelectorAll('input[type="email"]');
    emailFields.forEach(field => {
        field.addEventListener('blur', function() {
            const email = this.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email && !emailRegex.test(email)) {
                this.setCustomValidity('Please enter a valid email address');
            } else {
                this.setCustomValidity('');
            }
        });
    });
}

/**
 * Setup mobile navigation
 */
function setupMobileNavigation() {
    // Add mobile menu toggle if needed
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
}

/**
 * Setup time validation for availability slots
 */
function setupTimeValidation() {
    const startTimeFields = document.querySelectorAll('input[name="start_time"]');
    const endTimeFields = document.querySelectorAll('input[name="end_time"]');
    
    startTimeFields.forEach((startField, index) => {
        const endField = endTimeFields[index];
        if (endField) {
            startField.addEventListener('change', function() {
                validateTimeRange(startField, endField);
            });
            
            endField.addEventListener('change', function() {
                validateTimeRange(startField, endField);
            });
        }
    });
}

/**
 * Validate time range
 */
function validateTimeRange(startField, endField) {
    const startTime = startField.value;
    const endTime = endField.value;
    
    if (startTime && endTime) {
        if (startTime >= endTime) {
            endField.setCustomValidity('End time must be after start time');
        } else {
            endField.setCustomValidity('');
        }
    }
}

/**
 * Format date for display
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

/**
 * Format time for display
 */
function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    const date = new Date();
    date.setHours(hours, minutes);
    return date.toLocaleTimeString('en-US', {
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    });
}

/**
 * Show notification message
 */
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Position it
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '10000';
    notification.style.maxWidth = '300px';
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

/**
 * Confirm action
 */
function confirmAction(message) {
    return confirm(message);
}

/**
 * Toggle element visibility
 */
function toggleElement(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.style.display = element.style.display === 'none' ? 'block' : 'none';
    }
}

/**
 * Smooth scroll to element
 */
function scrollToElement(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

/**
 * Debounce function for performance
 */
function debounce(func, wait) {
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
 * Handle AJAX form submissions
 */
function submitFormAjax(form, successCallback, errorCallback) {
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: form.method,
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (successCallback) successCallback(data);
    })
    .catch(error => {
        if (errorCallback) errorCallback(error);
        console.error('Error:', error);
    });
}

/**
 * Update availability status
 */
function updateAvailabilityStatus(slotId, status) {
    if (confirmAction('Are you sure you want to update this availability slot?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="update_slot">
            <input type="hidden" name="slot_id" value="${slotId}">
            <input type="hidden" name="status" value="${status}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

/**
 * Delete availability slot
 */
function deleteAvailabilitySlot(slotId) {
    if (confirmAction('Are you sure you want to delete this availability slot? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete_slot">
            <input type="hidden" name="slot_id" value="${slotId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

// Export functions for global use
window.FreelancerCMS = {
    showNotification,
    confirmAction,
    toggleElement,
    scrollToElement,
    formatDate,
    formatTime,
    updateAvailabilityStatus,
    deleteAvailabilitySlot
};

