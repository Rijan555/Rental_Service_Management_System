/**
 * Ajax Functionality for Rental Management System
 * Includes autocomplete search and live validation
 */

// ============================================
// AUTOCOMPLETE SEARCH FUNCTIONALITY
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-query');
    const autocompleteResults = document.getElementById('autocomplete-results');
    
    if (searchInput && autocompleteResults) {
        let debounceTimer;
        
        // Autocomplete on keyup
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.trim();
            
            // Clear previous timer
            clearTimeout(debounceTimer);
            
            // Hide results if search term is too short
            if (searchTerm.length < 2) {
                autocompleteResults.style.display = 'none';
                return;
            }
            
            // Debounce: wait 300ms after user stops typing
            debounceTimer = setTimeout(function() {
                fetchAutocomplete(searchTerm);
            }, 300);
        });
        
        // Fetch autocomplete suggestions
        function fetchAutocomplete(term) {
            fetch(`api/autocomplete.php?term=${encodeURIComponent(term)}`)
                .then(response => response.json())
                .then(data => {
                    displayAutocompleteResults(data);
                })
                .catch(error => {
                    console.error('Autocomplete error:', error);
                });
        }
        
        // Display autocomplete results
        function displayAutocompleteResults(results) {
            autocompleteResults.innerHTML = '';
            
            if (results.length === 0) {
                autocompleteResults.style.display = 'none';
                return;
            }
            
            results.forEach(function(item) {
                const div = document.createElement('div');
                div.className = 'autocomplete-item';
                div.innerHTML = `
                    <strong>${escapeHtml(item.label)}</strong>
                    <span class="autocomplete-price">$${item.price}/day</span>
                `;
                
                // Click handler
                div.addEventListener('click', function() {
                    // Redirect to vehicle details
                    window.location.href = `view-vehicle.php?id=${item.id}`;
                });
                
                autocompleteResults.appendChild(div);
            });
            
            autocompleteResults.style.display = 'block';
        }
        
        // Close autocomplete when clicking outside
        document.addEventListener('click', function(event) {
            if (!searchInput.contains(event.target) && !autocompleteResults.contains(event.target)) {
                autocompleteResults.style.display = 'none';
            }
        });
    }
});

// ============================================
// LIVE EMAIL VALIDATION
// ============================================
const emailInputs = document.querySelectorAll('input[type="email"][name="email"]');

emailInputs.forEach(function(emailInput) {
    let validationTimeout;
    let validationMessage = null;
    
    // Create validation message element
    const messageDiv = document.createElement('div');
    messageDiv.className = 'validation-message';
    emailInput.parentElement.appendChild(messageDiv);
    validationMessage = messageDiv;
    
    emailInput.addEventListener('blur', function() {
        const email = this.value.trim();
        
        if (email === '') {
            validationMessage.textContent = '';
            validationMessage.className = 'validation-message';
            return;
        }
        
        // Basic email format validation
        if (!isValidEmail(email)) {
            validationMessage.textContent = '❌ Invalid email format';
            validationMessage.className = 'validation-message error';
            return;
        }
        
        // Clear previous timeout
        clearTimeout(validationTimeout);
        
        // Show loading indicator
        validationMessage.textContent = '⏳ Checking...';
        validationMessage.className = 'validation-message loading';
        
        // Check email availability via Ajax
        validationTimeout = setTimeout(function() {
            const formData = new FormData();
            formData.append('email', email);
            
            // Get user ID if editing (for exclusion)
            const userIdInput = document.querySelector('input[name="user_id"]');
            if (userIdInput) {
                formData.append('user_id', userIdInput.value);
            }
            
            fetch('api/validate-email.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.available) {
                    validationMessage.textContent = '✅ Email is available';
                    validationMessage.className = 'validation-message success';
                } else {
                    validationMessage.textContent = '❌ ' + data.message;
                    validationMessage.className = 'validation-message error';
                }
            })
            .catch(error => {
                console.error('Email validation error:', error);
                validationMessage.textContent = '⚠️ Could not validate email';
                validationMessage.className = 'validation-message warning';
            });
        }, 500);
    });
});

// ============================================
// AJAX FORM SUBMISSION (Optional Enhancement)
// ============================================
const ajaxForms = document.querySelectorAll('.ajax-form');

ajaxForms.forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        const submitButton = form.querySelector('button[type="submit"]');
        const originalButtonText = submitButton.textContent;
        
        // Disable button and show loading
        submitButton.disabled = true;
        submitButton.textContent = 'Processing...';
        
        fetch(form.action, {
            method: form.method,
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                showNotification('success', data.message);
                
                // Redirect if provided
                if (data.redirect) {
                    setTimeout(function() {
                        window.location.href = data.redirect;
                    }, 1500);
                }
            } else {
                // Show error message
                showNotification('error', data.message);
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
        })
        .catch(error => {
            console.error('Form submission error:', error);
            showNotification('error', 'An error occurred. Please try again.');
            submitButton.disabled = false;
            submitButton.textContent = originalButtonText;
        });
    });
});

// ============================================
// DELETE CONFIRMATION WITH AJAX
// ============================================
function deleteVehicle(id) {
    if (!confirm('Are you sure you want to delete this vehicle? This action cannot be undone.')) {
        return;
    }
    
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    
    fetch(`api/delete-vehicle.php?id=${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', 'Vehicle deleted successfully');
            // Remove the row from table
            const row = document.querySelector(`tr[data-id="${id}"]`);
            if (row) {
                row.remove();
            }
            // Reload page after 1 second
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification('error', data.message || 'Error deleting vehicle');
        }
    })
    .catch(error => {
        console.error('Delete error:', error);
        showNotification('error', 'An error occurred while deleting');
    });
}

// ============================================
// UTILITY FUNCTIONS
// ============================================

// Email validation regex
function isValidEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

// Show notification (toast message)
function showNotification(type, message) {
    // Remove existing notifications
    const existing = document.querySelector('.notification');
    if (existing) {
        existing.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Add to document
    document.body.appendChild(notification);
    
    // Show with animation
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    // Auto-hide after 4 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

// ============================================
// LIVE SEARCH TABLE FILTER
// ============================================
const tableSearchInputs = document.querySelectorAll('.table-search');

tableSearchInputs.forEach(function(searchInput) {
    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const table = document.querySelector('table');
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(function(row) {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});

// ============================================
// PRICE RANGE SLIDER (Optional Enhancement)
// ============================================
const priceMin = document.getElementById('min_price');
const priceMax = document.getElementById('max_price');

if (priceMin && priceMax) {
    priceMin.addEventListener('change', function() {
        if (priceMax.value && parseFloat(this.value) > parseFloat(priceMax.value)) {
            this.value = priceMax.value;
        }
    });
    
    priceMax.addEventListener('change', function() {
        if (priceMin.value && parseFloat(this.value) < parseFloat(priceMin.value)) {
            this.value = priceMin.value;
        }
    });
}