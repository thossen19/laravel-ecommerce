<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LaraCMS') - LaraCMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8f9fa;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .main-header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #3498db;
            text-decoration: none;
        }
        
        .main-nav {
            display: flex;
            list-style: none;
            gap: 30px;
        }
        
        .main-nav a {
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .main-nav a:hover {
            color: #3498db;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .search-bar {
            display: flex;
            align-items: center;
        }
        
        .search-bar input {
            padding: 10px 40px 10px 12px;
            border: 1px solid #ddd;
            border-radius: 25px;
            width: 250px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .search-bar input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .search-bar button {
            background: none;
            border: none;
            color: #7f8c8d;
            cursor: pointer;
            padding: 8px;
            margin-left: -30px;
        }
        
        .cart-button {
            background: #3498db !important;
            color: white !important;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
        }
        
        .cart-button:hover {
            background: #2980b9 !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
        }
        
        .wishlist-button {
            background: #27ae60 !important;
            color: white !important;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
        }
        
        .wishlist-button:hover {
            background: #229954 !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.4);
        }
        
        .main-footer {
            background: #2c3e50;
            color: white;
            padding: 60px 0 20px;
            margin-top: 80px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-section h3 {
            margin-bottom: 20px;
            color: #3498db;
        }
        
        .footer-section ul {
            list-style: none;
        }
        
        .footer-section ul li {
            margin-bottom: 10px;
        }
        
        .footer-section ul li a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-section ul li a:hover {
            color: #3498db;
        }
        
        .search-bar {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .search-bar input {
            padding: 12px 50px 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 50px;
            width: 300px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f8f9fa;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .search-bar input:focus {
            border-color: #3498db;
            background: white;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        
        .search-bar button {
            position: absolute;
            right: 8px;
            background: #3498db;
            border: none;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .search-bar button:hover {
            background: #2980b9;
            transform: scale(1.05);
        }
        
        .footer-bottom {
            text-align: center;
            padding: 20px 0;
            border-top: 1px solid #34495e;
            color: #bdc3c7;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .main-nav {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .search-bar input {
                width: 200px;
                padding: 10px 40px 10px 12px;
            }
            
            .cart-button {
                padding: 10px 16px;
                font-size: 13px;
            }
            
            .wishlist-button {
                padding: 8px 13px;
                font-size: 11px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Main Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <a href="{{ route('home') }}" class="logo">
                    @if($headerLogo)
                        <img src="{{ asset('storage/' . $headerLogo) }}" alt="Logo" style="height: 40px; width: auto;">
                    @else
                        LaraCMS
                    @endif
                </a>
                
                <nav>
                    <ul class="main-nav">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('flash-sale.index') }}">Flash Sale</a></li>
                        <li><a href="{{ route('products.index') }}">Products</a></li>
                        <li><a href="{{ route('categories.index') }}">Categories</a></li>
                        <li><a href="{{ route('sellers.index') }}">Sellers</a></li>
                        
                        
                    </ul>
                </nav>
                
                <div class="header-actions">
                    <div class="search-bar">
                        <input type="text" placeholder="Search products...">
                        <button type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    
                    @if(auth()->check())
                        <a href="{{ route('wishlist.index') }}" class="wishlist-button">
                            <i class="fas fa-heart"></i>
                            Wishlist
                            <span class="cart-count" id="header-wishlist-count">0</span>
                        </a>
                        
                        <a href="{{ route('cart.show') }}" class="cart-button">
                            <i class="fas fa-shopping-cart"></i>
                            Cart
                            <span class="cart-count">0</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="wishlist-button" style="background: #3498db !important;">
                            <i class="fas fa-sign-in-alt"></i>
                            Login
                        </a>
                        
                        <a href="{{ route('register') }}" class="cart-button">
                            <i class="fas fa-user-plus"></i>
                            Register
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Main Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    @if($footerLogo)
                        <img src="{{ asset('storage/' . $footerLogo) }}" alt="Footer Logo" style="height: 50px; margin-bottom: 15px;">
                    @endif
                    <h3>About LaraCMS</h3>
                    <p>Your trusted e-commerce platform for quality products and great shopping experience.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('products.index') }}">Products</a></li>
                        <li><a href="{{ route('categories.index') }}">Categories</a></li>
                        <li><a href="{{ route('flash-sale.index') }}">Flash Sale</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Customer Service</h3>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">Shipping Info</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Connect</h3>
                    <ul>
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">Twitter</a></li>
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">LinkedIn</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} LaraCMS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
    
    <script>
    // Load cart count on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateCartCount();
    });

    function updateCartCount() {
        fetch('/cart/count')
            .then(response => {
                // Check if the response is a redirect (like to login page)
                if (response.redirected || response.url.includes('/login')) {
                    // If redirected to login, just return without updating
                    return { count: 0 };
                }
                return response.json();
            })
            .then(data => {
                const cartCountElement = document.querySelector('.cart-button .cart-count');
                if (cartCountElement) {
                    cartCountElement.textContent = data.count;
                }
                
                // Update wishlist count as well
                updateWishlistCount();
            })
            .catch(error => {
                console.error('Error loading cart count:', error);
            });
    }

    // Add to Cart function
    function addToCart(productId) {
        fetch(`/cart/add/${productId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Product added to cart successfully!', 'success');
                // Update cart count if function exists
                if (window.updateCartCount) {
                    window.updateCartCount();
                }
            } else {
                showAlert(data.message || 'Error adding product to cart', 'error');
            }
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            showAlert('Error adding product to cart', 'error');
        });
    }

    // Global function for updating cart count after add to cart
    window.updateCartCount = updateCartCount;

    // Update wishlist count
    function updateWishlistCount() {
        fetch('/wishlist/count')
            .then(response => {
                // Check if the response is a redirect (like to login page)
                if (response.redirected || response.url.includes('/login')) {
                    // If redirected to login, just return without updating
                    return { count: 0 };
                }
                return response.json();
            })
            .then(data => {
                const wishlistCountElement = document.getElementById('header-wishlist-count');
                if (wishlistCountElement) {
                    wishlistCountElement.textContent = data.count;
                }
            })
            .catch(error => {
                console.error('Error loading wishlist count:', error);
            });
    }
    
    window.updateWishlistCount = updateWishlistCount;

    // Wishlist functionality
    function toggleWishlist(productId) {
        console.log('Toggling wishlist for product:', productId);
        
        if (!authCheck()) {
            showAlert('Please login to add items to wishlist', 'error');
            return;
        }

        fetch(`/wishlist/toggle/${productId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Wishlist response data:', data);
            if (data.success) {
                showAlert(data.message, 'success');
                updateWishlistCount();
                updateWishlistButton(productId, data.in_wishlist);
            } else {
                showAlert(data.message || 'Error updating wishlist', 'error');
            }
        })
        .catch(error => {
            console.error('Error toggling wishlist:', error);
            showAlert('Error updating wishlist. Please try again.', 'error');
        });
    }

    function updateWishlistButton(productId, inWishlist) {
        const button = document.querySelector(`[data-wishlist-product="${productId}"]`);
        if (button) {
            if (inWishlist) {
                button.classList.add('in-wishlist');
                button.innerHTML = '<i class="fas fa-heart"></i> In Wishlist';
                button.style.background = '#e74c3c';
            } else {
                button.classList.remove('in-wishlist');
                button.innerHTML = '<i class="far fa-heart"></i> Add to Wishlist';
                button.style.background = '#27ae60';
            }
        }
    }

    function authCheck() {
        return @json(auth()->check());
    }

    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            z-index: 9999;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
            ${type === 'success' ? 
                'background: #d4edda; color: #155724; border: 1px solid #c3e6cb;' : 
                'background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;'
            }
        `;
        alertDiv.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i> ${message}`;
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            alertDiv.style.opacity = '0';
            setTimeout(() => alertDiv.remove(), 300);
        }, 3000);
    }

    // Initialize wishlist functionality
    document.addEventListener('DOMContentLoaded', function() {
        updateWishlistCount();
        
        @if(auth()->check())
            // Get user's wishlist items and initialize button states
            fetch('/wishlist', {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                const wishlistItems = data.wishlistItems || [];
                const wishlistProductIds = wishlistItems.map(item => item.product_id);
                
                // Update wishlist buttons state
                document.querySelectorAll('.wishlist-toggle-btn').forEach(button => {
                    const productId = button.getAttribute('data-wishlist-product');
                    if (productId && wishlistProductIds.includes(parseInt(productId))) {
                        button.classList.add('in-wishlist');
                        button.innerHTML = '<i class="fas fa-heart"></i>';
                        button.style.background = '#e74c3c';
                    }
                });
            })
            .catch(error => {
                console.error('Error initializing wishlist buttons:', error);
            });
        @endif
    });
    </script>
</body>
</html>
