@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div class="section-title">
        <h2>My Wishlist</h2>
        <p>Your saved items for later</p>
    </div>

    <div id="wishlist-container">
        @if($wishlistItems->count() > 0)
            <div class="wishlist-header">
                <div class="wishlist-count">
                    <i class="fas fa-heart"></i> {{ $wishlistItems->count() }} items in your wishlist
                </div>
                <button class="btn-clear-wishlist" onclick="clearWishlist()">
                    <i class="fas fa-trash"></i> Clear Wishlist
                </button>
            </div>
            <div class="wishlist-grid">
                @foreach($wishlistItems as $item)
                    <div class="wishlist-item">
                        <div class="wishlist-item-image">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                            @else
                                <img src="https://via.placeholder.com/280x200/f8f9fa/7f8c8d?text=No+Image" alt="{{ $item->product->name }}">
                            @endif
                        </div>
                        <div class="wishlist-item-info">
                            <div class="wishlist-item-name">{{ $item->product->name }}</div>
                            <div class="wishlist-item-price">${{ number_format($item->product->price, 2) }}</div>
                            <div class="wishlist-item-actions">
                                <button class="btn-add-to-cart" onclick="addToCart({{ $item->product->id }})">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                                <button class="btn-remove" onclick="removeFromWishlist({{ $item->product->id }})">
                                    <i class="fas fa-times"></i> Remove
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-wishlist">
                <i class="fas fa-heart"></i>
                <h3>Your wishlist is empty</h3>
                <p>Start adding items you love to your wishlist!</p>
                <a href="{{ route('products.index') }}" class="btn-shop-now">
                    <i class="fas fa-shopping-bag"></i> Shop Now
                </a>
            </div>
        @endif
    </div>
</div>

<style>
.wishlist-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 30px;
}

.wishlist-item {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.wishlist-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.wishlist-item-image {
    position: relative;
    height: 200px;
    overflow: hidden;
    background: #f8f9fa;
}

.wishlist-item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.wishlist-item:hover .wishlist-item-image img {
    transform: scale(1.05);
}

.wishlist-item-info {
    padding: 20px;
}

.wishlist-item-name {
    font-weight: 700;
    margin-bottom: 8px;
    color: #2c3e50;
    font-size: 16px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.wishlist-item-price {
    font-size: 20px;
    font-weight: 800;
    color: #e74c3c;
    margin-bottom: 15px;
}

.wishlist-item-actions {
    display: flex;
    gap: 10px;
}

.btn-remove {
    background: #e74c3c;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    flex: 1;
}

.btn-remove:hover {
    background: #c0392b;
}

.btn-add-to-cart {
    background: #3498db;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    flex: 1;
}

.btn-add-to-cart:hover {
    background: #2980b9;
}

.empty-wishlist {
    text-align: center;
    padding: 60px 20px;
    color: #7f8c8d;
}

.empty-wishlist i {
    font-size: 64px;
    margin-bottom: 20px;
    color: #bdc3c7;
}

.empty-wishlist h3 {
    font-size: 24px;
    margin-bottom: 10px;
    color: #2c3e50;
}

.empty-wishlist p {
    margin-bottom: 30px;
    font-size: 16px;
}

.btn-shop-now {
    background: #3498db;
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.btn-shop-now:hover {
    background: #2980b9;
    transform: translateY(-2px);
}

.wishlist-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.wishlist-count {
    background: #27ae60;
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
}

.btn-clear-wishlist {
    background: #95a5a6;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
}

.btn-clear-wishlist:hover {
    background: #7f8c8d;
}

.alert {
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
</style>



function displayError() {
    const container = document.getElementById('wishlist-container');
    container.innerHTML = `
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i>
            Error loading wishlist. Please try again.
        </div>
    `;
}

function removeFromWishlist(productId) {
    if (!confirm('Are you sure you want to remove this item from your wishlist?')) {
        return;
    }

    fetch(`/wishlist/remove/${productId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        // Check if the response is a redirect (like to login page)
        if (response.redirected || response.url.includes('/login')) {
            // Redirect the user to the login page
            window.location.href = response.url;
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            loadWishlist(); // Reload the wishlist
            updateWishlistCount(data.wishlist_count);
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error removing from wishlist:', error);
        showAlert('Error removing item from wishlist', 'error');
    });
}

function addToCart(productId) {
    fetch(`/cart/add/${productId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        // Check if the response is a redirect (like to login page)
        if (response.redirected || response.url.includes('/login')) {
            // Redirect the user to the login page
            window.location.href = response.url;
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            updateCartCount(data.cart_count);
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error adding to cart:', error);
        showAlert('Error adding item to cart', 'error');
    });
}

function clearWishlist() {
    if (!confirm('Are you sure you want to clear your entire wishlist?')) {
        return;
    }

    fetch('/wishlist/clear', {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        // Check if the response is a redirect (like to login page)
        if (response.redirected || response.url.includes('/login')) {
            // Redirect the user to the login page
            window.location.href = response.url;
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            loadWishlist(); // Reload the wishlist
            updateWishlistCount(0);
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error clearing wishlist:', error);
        showAlert('Error clearing wishlist', 'error');
    });
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i> ${message}`;
    
    const container = document.getElementById('wishlist-container');
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

function updateWishlistCount(count) {
    // Update wishlist count in the header if it exists
    const wishlistCountElements = document.querySelectorAll('.wishlist-count');
    wishlistCountElements.forEach(element => {
        element.textContent = count;
    });
}

function updateCartCount(count) {
    // Update cart count in header if it exists
    const cartCountElements = document.querySelectorAll('.cart-count');
    cartCountElements.forEach(element => {
        element.textContent = count;
    });
}
</script>
@endsection
