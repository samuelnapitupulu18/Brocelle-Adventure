// Main JavaScript file

// Update date input min value when pickup date changes
document.addEventListener('DOMContentLoaded', function() {
    const pickupDateInput = document.querySelector('input[name="pickup_date"]');
    const returnDateInput = document.querySelector('input[name="return_date"]');
    
    if (pickupDateInput && returnDateInput) {
        // Set min date for pickup to tomorrow
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        pickupDateInput.min = tomorrow.toISOString().split('T')[0];
        
        // Set min date for return date
        if (pickupDateInput.value) {
            const pickupDate = new Date(pickupDateInput.value);
            pickupDate.setDate(pickupDate.getDate() + 1);
            returnDateInput.min = pickupDate.toISOString().split('T')[0];
        }
        
        pickupDateInput.addEventListener('change', function() {
            const pickupDate = new Date(this.value);
            pickupDate.setDate(pickupDate.getDate() + 1);
            returnDateInput.min = pickupDate.toISOString().split('T')[0];
            
            if (returnDateInput.value && returnDateInput.value < this.value) {
                returnDateInput.value = '';
            }
        });
    }
    
    // Auto-hide success messages
    const messages = document.querySelectorAll('[style*="background-color: rgba(16, 185, 129"]');
    messages.forEach(function(msg) {
        setTimeout(function() {
            msg.style.transition = 'opacity 0.5s';
            msg.style.opacity = '0';
            setTimeout(function() {
                msg.remove();
            }, 500);
        }, 5000);
    });
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query) {
                    window.location.href = '/Brocelle/php-version/index.php?search=' + encodeURIComponent(query);
                }
            }
        });
    }
    
    // Prevent form submission on product card click
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(function(card) {
        const forms = card.querySelectorAll('form');
        forms.forEach(function(form) {
            form.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    });
});

// Add to cart notification
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : '#ef4444'};
        color: white;
        padding: 16px 24px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        z-index: 1000;
        animation: slideIn 0.3s ease;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(function() {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(function() {
            notification.remove();
        }, 300);
    }, 3000);
}

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
