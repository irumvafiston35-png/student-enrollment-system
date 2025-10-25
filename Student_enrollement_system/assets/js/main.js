// Custom JavaScript for Student Enrollment System
document.addEventListener('DOMContentLoaded', function() {
    
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Confirm before delete
    const deleteButtons = document.querySelectorAll('a[href*="action=delete"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Enhanced delete confirmation for edit page
            if (window.location.href.includes('action=edit')) {
                if (!confirm('⚠️ WARNING: This will permanently delete this student record.\n\nThis action cannot be undone.\n\nAre you absolutely sure?')) {
                    e.preventDefault();
                }
            } else {
                if (!confirm('Are you sure you want to delete this student? This action cannot be undone.')) {
                    e.preventDefault();
                }
            }
        });
    });

    // ----------------------------------------------------------------------
    // ENHANCED STUDENT FORM VALIDATION (Definitive Fix)
    // ----------------------------------------------------------------------
    
    const studentForms = document.querySelectorAll('#addStudentForm, #editStudentForm');
    
    studentForms.forEach(form => {
        
        // Form submission validation
        form.addEventListener('submit', function(e) {
            if (!validateForm(form)) {
                e.preventDefault();
                showValidationToast();
                // Find first invalid field and focus it
                form.querySelector('.is-invalid')?.focus();
            }
        });

        // Real-time validation on input/blur
        const inputs = form.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                validateField(this);
            });
            
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });

        // Initialize validation for pre-filled fields (for edit form)
        if (form.id === 'editStudentForm') {
            inputs.forEach(input => {
                // Delay validation slightly to ensure classes are available
                setTimeout(() => validateField(input), 50);
            });
        }
    });

    function validateEmail(emailField) {
        const email = emailField.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        return emailRegex.test(email);
    }
    
    function validatePhone(phoneField) {
        let value = phoneField.value.replace(/\D/g, ''); // Pure digits
        
        // Valid if left empty (optional field)
        if (value.length === 0) return true; 

        // Invalid if partially filled but too short (minlength=10)
        return value.length >= 10;
    }
    
    function validateField(field) {
        // Reset classes
        field.classList.remove('is-invalid', 'is-valid');
        let isValid = true;
        
        // 1. Check required fields for emptiness
        if (field.hasAttribute('required') && field.value.trim() === '') {
            field.classList.add('is-invalid');
            isValid = false;
        } 
        
        // 2. Validate email (if field is not empty)
        if (isValid && field.type === 'email' && field.value.trim() !== '') {
            if (!validateEmail(field)) {
                field.classList.add('is-invalid');
                isValid = false;
            }
        }
        
        // 3. Validate phone number (if field is not already invalid)
        if (isValid && field.id === 'phone') {
            if (!validatePhone(field)) {
                field.classList.add('is-invalid');
                isValid = false;
            }
        }
        
        // 4. Mark as valid if it passed all checks and is not empty
        if (isValid && field.value.trim() !== '') {
             field.classList.add('is-valid');
        } 
        // Also mark valid if it's an optional field and empty
        if (isValid && !field.hasAttribute('required') && field.value.trim() === '') {
             field.classList.remove('is-valid', 'is-invalid');
        }

        return isValid;
    }

    function validateForm(form) {
        let isValid = true;
        const fields = form.querySelectorAll('input, select');
        
        fields.forEach(field => {
            if (!validateField(field)) {
                isValid = false;
            }
        });
        
        return isValid;
    }
    
    function showValidationToast() {
        const toast = document.createElement('div');
        toast.className = 'position-fixed top-0 end-0 p-3';
        toast.style.zIndex = '9999';
        toast.innerHTML = `
            <div class="toast show" role="alert">
                <div class="toast-header bg-danger text-white">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong class="me-auto">Validation Error</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    Please fix the errors in the form before submitting.
                </div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 5000);
    }
    
    // Auto-format phone number
    const phoneInputs = document.querySelectorAll('input[name="phone"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 6) {
                value = value.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');
            } else if (value.length >= 3) {
                value = value.replace(/(\d{3})(\d{0,3})/, '$1-$2');
            }
            e.target.value = value;
            validateField(e.target); // Re-validate the field
        });
    });

    // ... (rest of the main.js file, including login form, analytics, keyboard shortcuts, etc.)
    // (Omitted here for brevity, but should be kept in your file)
});

// Global utility functions
window.studentSystem = {
    // Show notification
    showNotification: function(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 5000);
    },
    
    // Format date
    formatDate: function(dateString) {
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return new Date(dateString).toLocaleDateString('en-US', options);
    },
    
    // Debounce function for search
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