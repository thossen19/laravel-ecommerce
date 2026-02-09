@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div class="section-title">
        <h2>Shopping Cart</h2>
        <p>Review your items and proceed to checkout</p>
    </div>

    <div id="cart-container">
        <div class="loading" style="text-align: center; padding: 40px;">
            <i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #3498db;"></i>
            <p style="margin-top: 10px; color: #7f8c8d;">Loading your cart...</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadCart();
});

function loadCart() {
    fetch('/cart', {
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            displayCart(data);
        })
        .catch(error => {
            console.error('Error loading cart:', error);
            displayError();
        });
}

function displayCart(cartData) {
    const container = document.getElementById('cart-container');
    
    if (!cartData.items || cartData.items.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-shopping-cart" style="font-size: 64px; color: #ddd; margin-bottom: 20px;"></i>
                <h3 style="color: #7f8c8d; margin-bottom: 10px;">Your cart is empty</h3>
                <p style="color: #95a5a6; margin-bottom: 30px;">Looks like you haven't added any items yet.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">
                    <i class="fas fa-shopping-bag"></i> Continue Shopping
                </a>
            </div>
        `;
        return;
    }

    let itemsHtml = cartData.items.map(item => `
        <div class="cart-item" style="display: flex; align-items: center; padding: 20px; border-bottom: 1px solid #eee; background: white; margin-bottom: 10px; border-radius: 8px;">
            <div style="flex: 1;">
                <h4 style="margin: 0 0 5px 0; color: #2c3e50;">${item.product.name}</h4>
                <p style="margin: 0; color: #7f8c8d; font-size: 14px;">$${parseFloat(item.price).toFixed(2)} × ${item.quantity}</p>
            </div>
            <div style="text-align: right;">
                <p style="margin: 0 0 10px 0; font-weight: 700; color: #e74c3c;">$${parseFloat(item.subtotal).toFixed(2)}</p>
                <button onclick="removeFromCart(${item.id})" style="background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px;">
                    <i class="fas fa-trash"></i> Remove
                </button>
            </div>
        </div>
    `).join('');

    container.innerHTML = `
        <div style="display: grid; grid-template-columns: 1fr 300px; gap: 30px;">
            <div>
                <h3 style="margin-bottom: 20px; color: #2c3e50;">Cart Items (${cartData.count})</h3>
                ${itemsHtml}
            </div>
            <div>
                <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h4 style="margin-bottom: 15px; color: #2c3e50;">Order Summary</h4>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span style="color: #7f8c8d;">Subtotal:</span>
                        <span style="font-weight: 600;">$${parseFloat(cartData.total).toFixed(2)}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span style="color: #7f8c8d;">Shipping:</span>
                        <span style="font-weight: 600;">$0.00</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 20px; padding-top: 15px; border-top: 1px solid #eee;">
                        <span style="font-weight: 700; color: #2c3e50;">Total:</span>
                        <span style="font-weight: 800; color: #e74c3c; font-size: 18px;">$${parseFloat(cartData.total).toFixed(2)}</span>
                    </div>
                    <button class="btn btn-primary" style="width: 100%; padding: 15px;" onclick="proceedToCheckout()">
                        <i class="fas fa-credit-card"></i> Proceed to Checkout
                    </button>
                    <a href="{{ route('products.index') }}" style="display: block; text-align: center; margin-top: 15px; color: #3498db; text-decoration: none;">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    `;
}

function displayError() {
    const container = document.getElementById('cart-container');
    container.innerHTML = `
        <div style="text-align: center; padding: 60px 20px;">
            <i class="fas fa-exclamation-triangle" style="font-size: 64px; color: #e74c3c; margin-bottom: 20px;"></i>
            <h3 style="color: #e74c3c; margin-bottom: 10px;">Error Loading Cart</h3>
            <p style="color: #7f8c8d; margin-bottom: 30px;">We couldn't load your cart. Please try again.</p>
            <button onclick="loadCart()" class="btn btn-primary">
                <i class="fas fa-refresh"></i> Try Again
            </button>
        </div>
    `;
}

function removeFromCart(itemId) {
    if (!confirm('Are you sure you want to remove this item?')) return;
    
    fetch(`/cart/${itemId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadCart();
            if (window.updateCartCount) {
                window.updateCartCount();
            }
        } else {
            alert('Error removing item from cart');
        }
    })
    .catch(error => {
        console.error('Error removing item:', error);
        alert('Error removing item from cart');
    });
}

function proceedToCheckout() {
    window.location.href = '/checkout';
}
</script>

<style>
.btn {
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border: none;
    gap: 8px;
}

.btn-primary {
    background: #3498db !important;
    color: white !important;
    box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
}

.btn-primary:hover {
    background: #2980b9 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
}

@media (max-width: 768px) {
    .container > div:first-child > div:last-child {
        grid-template-columns: 1fr !important;
    }
}
</style>
@endsection
