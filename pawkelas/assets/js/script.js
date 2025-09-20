// script.js - JavaScript untuk Agenda Digital Mahasiswa

document.addEventListener('DOMContentLoaded', function() {
    
    // Auto-hide alert messages
    autoHideAlerts();
    
    // Form validation
    setupFormValidation();
    
    // Confirm delete actions
    setupDeleteConfirmation();
    
    // Set minimum date for deadline input
    setMinimumDate();
    
    // Setup search functionality
    setupSearch();
    
    // Setup sorting functionality
    setupSorting();
    
    // Setup notifications
    setupNotifications();
});

// Function to auto-hide alert messages
function autoHideAlerts() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(function(alert) {
        // Add close button to alerts
        const closeBtn = document.createElement('button');
        closeBtn.innerHTML = '&times;';
        closeBtn.className = 'alert-close';
        closeBtn.style.cssText = `
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: inherit;
            opacity: 0.7;
        `;
        
        alert.style.position = 'relative';
        alert.appendChild(closeBtn);
        
        // Close alert when button clicked
        closeBtn.addEventListener('click', function() {
            hideAlert(alert);
        });
        
        // Auto hide after 5 seconds
        setTimeout(function() {
            hideAlert(alert);
        }, 5000);
    });
}

function hideAlert(alert) {
    alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    alert.style.opacity = '0';
    alert.style.transform = 'translateY(-20px)';
    
    setTimeout(function() {
        if (alert.parentNode) {
            alert.parentNode.removeChild(alert);
        }
    }, 500);
}

// Form validation
function setupFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
        
        // Real-time validation
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(function(input) {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearFieldError(this);
            });
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    
    inputs.forEach(function(input) {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    // Special validation for deadline
    const deadlineInput = form.querySelector('input[name="deadline"]');
    if (deadlineInput && deadlineInput.value) {
        const selectedDate = new Date(deadlineInput.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            showFieldError(deadlineInput, 'Deadline tidak boleh di masa lalu');
            isValid = false;
        }
    }
    
    // SKS validation
    const sksInput = form.querySelector('input[name="sks"]');
    if (sksInput && sksInput.value) {
        const sks = parseInt(sksInput.value);
        if (sks < 1 || sks > 6) {
            showFieldError(sksInput, 'SKS harus antara 1-6');
            isValid = false;
        }
    }
    
    return isValid;
}

function validateField(field) {
    clearFieldError(field);
    
    if (field.hasAttribute('required') && !field.value.trim()) {
        showFieldError(field, 'Field ini harus diisi');
        return false;
    }
    
    // Email validation
    if (field.type === 'email' && field.value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(field.value)) {
            showFieldError(field, 'Format email tidak valid');
            return false;
        }
    }
    
    return true;
}

function showFieldError(field, message) {
    field.style.borderColor = '#dc3545';
    
    let errorElement = field.parentNode.querySelector('.field-error');
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'field-error';
        errorElement.style.cssText = `
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        `;
        field.parentNode.appendChild(errorElement);
    }
    
    errorElement.textContent = message;
}

function clearFieldError(field) {
    field.style.borderColor = '#e1e5e9';
    
    const errorElement = field.parentNode.querySelector('.field-error');
}