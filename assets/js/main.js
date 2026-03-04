document.addEventListener('DOMContentLoaded', function() {
    setupQuantityControls();
    
    setupCartQuantityForms();
    
    const addToCartForms = document.querySelectorAll('form[action="add_to_cart.php"]');
    
    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitButton = this.querySelector('button[type="submit"], input[type="submit"], .add-to-cart-btn');
            
            if (submitButton && submitButton.disabled) {
                return;
            }
            
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.style.opacity = '0.7';
                submitButton.style.cursor = 'not-allowed';
            }
            
            const productId = this.querySelector('input[name="id"]').value;
            
            const quantityInput = this.querySelector('input[name="quantity"]');
            let quantity = 1;
            
            if (quantityInput) {
                quantity = parseInt(quantityInput.value);
                
                if (quantity < 1) {
                    quantity = 1;
                    quantityInput.value = 1;
                }
            }
            
            fetch(`add_to_cart.php?id=${productId}&quantity=${quantity}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                } else {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        showNotification(data.message || 'An error occurred.', 'error');
                    }
                }
                
                setTimeout(() => {
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.style.opacity = '';
                        submitButton.style.cursor = '';
                    }
                }, 3000);
            })
            .catch(error => {
                console.error('Error:', error);
                
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.style.opacity = '';
                    submitButton.style.cursor = '';
                }
            });
        });
    });
});

function setupQuantityControls() {
    document.querySelectorAll('.quantity-input-group').forEach(group => {
        const input = group.querySelector('input[type="number"]');
        const minusBtn = group.querySelector('.minus-btn');
        const plusBtn = group.querySelector('.plus-btn');
        
        if (input && minusBtn && plusBtn) {
            minusBtn.addEventListener('click', () => {
                let value = parseInt(input.value);
                if (value > 1) {
                    input.value = value - 1;
                    
                    const event = new Event('change', { bubbles: true });
                    input.dispatchEvent(event);
                }
            });
            
            plusBtn.addEventListener('click', () => {
                let value = parseInt(input.value);
                input.value = value + 1;
                
                const event = new Event('change', { bubbles: true });
                input.dispatchEvent(event);
            });
            
            input.addEventListener('change', () => {
                let value = parseInt(input.value);
                
                if (isNaN(value) || value < 1) {
                    input.value = 1;
                }
            });
        }
    });
}

function setupCartQuantityForms() {
    document.querySelectorAll('.cart-quantity-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const productId = this.querySelector('input[name="product_id"]').value;
            const quantityInput = this.querySelector('input[name="quantity"]');
            const updateBtn = this.querySelector('.update-cart-btn');
            
            if (updateBtn) {
                updateBtn.disabled = true;
                updateBtn.textContent = 'Updating...';
            }
            
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', quantityInput.value);
            
            fetch('update_cart.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    showNotification(data.message || 'An error occurred.', 'error');
                    if (updateBtn) {
                        updateBtn.disabled = false;
                        updateBtn.textContent = 'Update';
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred while updating the cart.', 'error');
                if (updateBtn) {
                    updateBtn.disabled = false;
                    updateBtn.textContent = 'Update';
                }
            });
        });
    });
}

function showNotification(message, type = 'info') {
    let notification = document.querySelector('.notification');
    
    if (!notification) {
        notification = document.createElement('div');
        notification.className = 'notification';
        document.body.appendChild(notification);
    }
    
    notification.textContent = message;
    notification.className = 'notification show';
    if (type === 'success') {
        notification.classList.add('success');
    } else if (type === 'error') {
        notification.classList.add('error');
    } else if (type === 'info') {
        notification.classList.add('info');
    }
    
    setTimeout(() => {
        notification.classList.remove('show');
        notification.classList.remove('success');
        notification.classList.remove('error');
        notification.classList.remove('info');
        notification.classList.remove('warning');
    }, 3000);
}