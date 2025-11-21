// Simple JavaScript for interactive elements
document.addEventListener('DOMContentLoaded', function() {
    // Update booking summary when duration changes
    const durationSelect = document.getElementById('duration');
    const hourlyRate = document.querySelector('.pricing-breakdown span:nth-child(2)').textContent.replace('$', '');
    
    if (durationSelect) {
        durationSelect.addEventListener('change', function() {
            const duration = this.value;
            const total = (hourlyRate * duration).toFixed(2);
            
            // Update estimated total
            document.querySelector('.pricing-breakdown div:nth-child(2) span:last-child').textContent = '$' + total;
            // Update final total
            document.querySelector('.pricing-breakdown div:last-child span:last-child').textContent = '$' + total;
        });
    }
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let valid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.style.borderColor = 'red';
                } else {
                    field.style.borderColor = '';
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    
    // Service card hover effects
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});

// Form validation for auth pages
function validateAuthForm(form) {
    const email = form.querySelector('input[type="email"]');
    const password = form.querySelector('input[type="password"]');
    let isValid = true;

    // Email validation
    if (email && !isValidEmail(email.value)) {
        showFieldError(email, 'Please enter a valid email address');
        isValid = false;
    }

    // Password validation
    if (password && password.value.length < 6) {
        showFieldError(password, 'Password must be at least 6 characters long');
        isValid = false;
    }

    return isValid;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function showFieldError(field, message) {
    // Remove existing error
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }

    // Add error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.style.color = '#dc3545';
    errorDiv.style.fontSize = '0.875rem';
    errorDiv.style.marginTop = '0.25rem';
    errorDiv.textContent = message;
    
    field.parentNode.appendChild(errorDiv);
    field.style.borderColor = '#dc3545';
}

// Add to existing DOMContentLoaded event listener
document.addEventListener('DOMContentLoaded', function() {
    // Auth form validation
    const authForms = document.querySelectorAll('.auth-form form');
    authForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateAuthForm(this)) {
                e.preventDefault();
            }
        });
    });

    // Real-time validation
    const authInputs = document.querySelectorAll('.auth-form input');
    authInputs.forEach(input => {
        input.addEventListener('input', function() {
            // Clear error when user starts typing
            this.style.borderColor = '#ddd';
            const error = this.parentNode.querySelector('.field-error');
            if (error) {
                error.remove();
            }
        });
    });
});