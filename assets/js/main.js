'use strict';

/**
 * Bloom & Grace - Main Javascript logic
 */

document.addEventListener('DOMContentLoaded', () => {

    /* =========================================================================
       1. TOAST SYSTEM
       ========================================================================= */
    window.showToast = function(message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        const bgColor = type === 'success' ? 'bg-green-600' : 'bg-red-600';
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

        toast.className = `toast ${bgColor} text-white px-6 py-3 rounded shadow-lg flex items-center gap-3`;
        toast.innerHTML = `<i class="fas ${icon}"></i> <span>${message}</span>`;
        
        container.appendChild(toast);

        // Remove after 3s
        setTimeout(() => {
            toast.classList.add('fade-out');
            setTimeout(() => {
                if(container.contains(toast)) {
                    container.removeChild(toast);
                }
            }, 500); // Wait for fadeOut animation
        }, 3000);
    };

    /* =========================================================================
       2. CART BADGE
       ========================================================================= */
    window.updateCartBadge = function(count) {
        const desktopBadge = document.getElementById('cart-badge');
        const mobileBadge = document.getElementById('cart-badge-mobile');
        
        const countInt = parseInt(count, 10);
        
        if (desktopBadge) {
            desktopBadge.textContent = countInt;
            if (countInt > 0) {
                desktopBadge.classList.remove('hidden');
            } else {
                desktopBadge.classList.add('hidden');
            }
        }
        
        if (mobileBadge) {
            mobileBadge.textContent = countInt;
            if (countInt > 0) {
                mobileBadge.classList.remove('hidden');
            } else {
                mobileBadge.classList.add('hidden');
            }
        }
    };

    /* =========================================================================
       3. NAVBAR SCROLL & MOBILE MENU
       ========================================================================= */
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Trigger once on load
        if (window.scrollY > 50) navbar.classList.add('scrolled');
    }

    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    /* =========================================================================
       4. ADD TO CART
       ========================================================================= */
    document.body.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-add-cart]');
        if (btn) {
            e.preventDefault();
            const productId = btn.getAttribute('data-product-id');
            // If there's a quantity input nearby, grab it, else default 1
            const qtyInput = document.getElementById('product-quantity');
            const quantity = qtyInput ? parseInt(qtyInput.value) : 1;

            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', quantity);

            fetch('ajax/add_to_cart.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    if(data.cart_count !== undefined) {
                        updateCartBadge(data.cart_count);
                    }
                } else {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        showToast(data.message || 'Error adding to cart', 'error');
                    }
                }
            })
            .catch(err => {
                console.error(err);
                showToast('Network error occurred.', 'error');
            });
        }
    });

    /* =========================================================================
       5. CART PAGE HANDLERS
       ========================================================================= */
    const cartTable = document.getElementById('cart-table');
    if (cartTable) {
        // Quantity change
        cartTable.addEventListener('change', (e) => {
            if (e.target.classList.contains('cart-qty-input')) {
                const input = e.target;
                const cartId = input.getAttribute('data-cart-id');
                let newQty = parseInt(input.value);
                
                if (newQty < 1) {
                    newQty = 1;
                    input.value = 1;
                }

                const formData = new FormData();
                formData.append('cart_id', cartId);
                formData.append('quantity', newQty);

                fetch('ajax/update_cart.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Update subtotal cell for this row
                        const tr = input.closest('tr');
                        const subtotalCell = tr.querySelector('.row-subtotal');
                        if (subtotalCell && data.item_subtotal) {
                            subtotalCell.textContent = '₹' + data.item_subtotal.toFixed(2);
                        }
                        
                        // Update totals
                        updateCartTotals(data.cart_subtotal, data.delivery_fee, data.cart_total);
                        showToast('Cart updated', 'success');
                        
                        if(data.cart_count !== undefined) {
                            updateCartBadge(data.cart_count);
                        }
                    } else {
                        showToast(data.message || 'Error updating cart', 'error');
                    }
                })
                .catch(err => console.error(err));
            }
        });

        // Remove item
        cartTable.addEventListener('click', (e) => {
            const btn = e.target.closest('.remove-cart-item');
            if (btn) {
                e.preventDefault();
                const cartId = btn.getAttribute('data-cart-id');
                
                const formData = new FormData();
                formData.append('cart_id', cartId);

                fetch('ajax/remove_cart.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const tr = btn.closest('tr');
                        tr.remove();
                        
                        if (data.cart_count === 0) {
                            // Reload page to show empty cart message
                            window.location.reload();
                        } else {
                            updateCartTotals(data.cart_subtotal, data.delivery_fee, data.cart_total);
                            updateCartBadge(data.cart_count);
                            showToast('Item removed', 'success');
                        }
                    } else {
                        showToast(data.message || 'Error removing item', 'error');
                    }
                })
                .catch(err => console.error(err));
            }
        });
    }

    function updateCartTotals(subtotal, delivery, total) {
        const elSubtotal = document.getElementById('summary-subtotal');
        const elDelivery = document.getElementById('summary-delivery');
        const elTotal = document.getElementById('summary-total');

        if (elSubtotal) elSubtotal.textContent = '₹' + parseFloat(subtotal).toFixed(2);
        if (elDelivery) elDelivery.textContent = parseFloat(delivery) === 0 ? 'Free' : '₹' + parseFloat(delivery).toFixed(2);
        if (elTotal) elTotal.textContent = '₹' + parseFloat(total).toFixed(2);
    }

    /* =========================================================================
       6. SHOP FILTERS
       ========================================================================= */
    const shopForm = document.getElementById('shop-filters-form');
    let debounceTimer;

    if (shopForm) {
        const inputs = shopForm.querySelectorAll('input');
        
        inputs.forEach(input => {
            input.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    fetchProducts();
                }, 400); // 400ms debounce
            });
        });
        
        // Also fire on load to support URL params if any
        // setTimeout(fetchProducts, 100); // Usually done via PHP initial load, but can be done here.
    }

    function fetchProducts() {
        const formData = new FormData(shopForm);
        const grid = document.getElementById('product-grid');
        const pagination = document.getElementById('pagination-container');
        
        if (!grid) return;
        
        // Show loading state implicitly if desired
        grid.style.opacity = '0.5';

        fetch('ajax/get_products.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            grid.style.opacity = '1';
            if (data.success) {
                grid.innerHTML = data.html;
                if(pagination) {
                    // Update pagination if the endpoint returns it (optional)
                    // pagination.innerHTML = data.pagination_html || '';
                }
            } else {
                showToast(data.message || 'Error loading products', 'error');
            }
        })
        .catch(err => {
            grid.style.opacity = '1';
            console.error(err);
        });
    }

    /* =========================================================================
       7. CHECKOUT SUBMIT
       ========================================================================= */
    const checkoutForm = document.getElementById('checkout-form-inner');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const btn = document.getElementById('place-order-btn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
            
            const formData = new FormData(checkoutForm);
            
            fetch('ajax/place_order.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message || 'Order placed successfully!', 'success');
                    updateCartBadge(0);
                    
                    // Show success block, hide form
                    const successDiv = document.getElementById('order-success');
                    const formDiv = document.getElementById('checkout-form');
                    const orderIdSpan = document.getElementById('success-order-id');
                    
                    if(successDiv && formDiv && orderIdSpan) {
                        orderIdSpan.textContent = data.order_id;
                        formDiv.classList.add('hidden');
                        successDiv.classList.remove('hidden');
                    } else {
                        window.location.href = 'orders.php';
                    }
                } else {
                    btn.disabled = false;
                    btn.textContent = 'Place Order';
                    showToast(data.message || 'Failed to place order', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                btn.disabled = false;
                btn.textContent = 'Place Order';
                showToast('Network error occurred.', 'error');
            });
        });
    }

    /* =========================================================================
       8. PRODUCT QUANTITY SELECTOR
       ========================================================================= */
    const qtyMinus = document.getElementById('qty-minus');
    const qtyPlus = document.getElementById('qty-plus');
    const qtyInput = document.getElementById('product-quantity');

    if (qtyMinus && qtyPlus && qtyInput) {
        qtyMinus.addEventListener('click', () => {
            let current = parseInt(qtyInput.value);
            if (current > 1) {
                qtyInput.value = current - 1;
            }
        });

        qtyPlus.addEventListener('click', () => {
            let current = parseInt(qtyInput.value);
            let max = parseInt(qtyInput.getAttribute('max')) || 99;
            if (current < max) {
                qtyInput.value = current + 1;
            }
        });
        
        // Manual validation on input change
        qtyInput.addEventListener('change', () => {
            let val = parseInt(qtyInput.value);
            let max = parseInt(qtyInput.getAttribute('max')) || 99;
            if(isNaN(val) || val < 1) qtyInput.value = 1;
            if(val > max) qtyInput.value = max;
        });
    }
});
