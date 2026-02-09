<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>All Categories - LaraCom</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            pointer-events: auto;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            pointer-events: auto;
        }
        
        /* Ensure all interactive elements are clickable */
        button, a, input, select, .category-card, .filter-group, form {
            pointer-events: auto !important;
        }
        
        /* Category cards enhanced for mobile */
        .category-card {
            pointer-events: auto !important;
            cursor: pointer !important;
            -webkit-tap-highlight-color: transparent;
        }
        
        .category-card:hover,
        .category-card:focus,
        .category-card:active {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            outline: none;
        }
        
        /* Enhanced button styles for mobile */
        button {
            pointer-events: auto !important;
            cursor: pointer !important;
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
        }
        
        button:hover,
        button:focus,
        button:active {
            outline: none;
            transform: scale(1.02);
        }
        
        /* Filter groups and inputs */
        .filter-group, input, select {
            pointer-events: auto !important;
            -webkit-tap-highlight-color: transparent;
        }
        
        /* Main content area */
        main, aside, .categories-grid {
            pointer-events: auto !important;
        }
        
        .main-header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        /* Mobile Navigation Toggle */
        .mobile-nav-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.3s ease;
            z-index: 1003;
            position: relative;
        }
        
        .mobile-nav-toggle:hover {
            background: rgba(52, 152, 219, 0.1);
        }
        
        .mobile-nav-toggle span {
            display: block;
            width: 25px;
            height: 3px;
            background: #2c3e50;
            margin: 5px 0;
            transition: all 0.3s ease;
            border-radius: 2px;
        }
        
        .mobile-nav-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }
        
        .mobile-nav-toggle.active span:nth-child(2) {
            opacity: 0;
        }
        
        .mobile-nav-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }
        
        /* Mobile Navigation Menu */
        .mobile-nav-menu {
            display: none;
            position: fixed;
            top: 0;
            left: -100%;
            width: 80%;
            max-width: 300px;
            height: 100vh;
            background: white;
            box-shadow: 2px 0 20px rgba(0,0,0,0.1);
            z-index: 1002;
            transition: left 0.3s ease;
            overflow-y: auto;
            pointer-events: none;
        }
        
        .mobile-nav-menu.active {
            left: 0;
            display: block !important;
            pointer-events: auto;
        }
        
        /* Ensure all mobile navigation interactive elements are clickable */
        .mobile-nav-menu *,
        .mobile-nav-menu button,
        .mobile-nav-menu a,
        .mobile-nav-menu input {
            pointer-events: auto !important;
        }
        
        .mobile-nav-header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .mobile-nav-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }
        
        .mobile-nav-close {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 5px;
            border-radius: 4px;
            transition: background 0.3s ease;
            pointer-events: auto !important;
        }
        
        .mobile-nav-close:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .mobile-nav-content {
            padding: 20px;
        }
        
        .mobile-nav-section {
            margin-bottom: 30px;
        }
        
        .mobile-nav-section h4 {
            color: #2c3e50;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .mobile-nav-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .mobile-nav-links li {
            margin-bottom: 10px;
        }
        
        .mobile-nav-links a {
            color: #2c3e50;
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            padding: 10px 15px;
            display: block;
            border-radius: 6px;
            transition: all 0.3s ease;
            pointer-events: auto !important;
        }
        
        .mobile-nav-links a:hover {
            background: rgba(52, 152, 219, 0.1);
            color: #3498db;
            transform: translateX(5px);
        }
        
        .mobile-nav-actions {
            padding: 20px;
            border-top: 1px solid #e9ecef;
        }
        
        .mobile-search-bar {
            margin-bottom: 15px;
        }
        
        .mobile-search-bar input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            background: #f8f9fa;
            pointer-events: auto !important;
        }
        
        .mobile-action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .mobile-action-buttons button,
        .mobile-action-buttons a {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            pointer-events: auto !important;
        }
        
        .mobile-cart-btn {
            background: #3498db;
            color: white;
        }
        
        .mobile-cart-btn:hover {
            background: #2980b9;
        }
        
        .mobile-wishlist-btn {
            background: #27ae60;
            color: white;
        }
        
        .mobile-wishlist-btn:hover {
            background: #229954;
        }
        
        /* Mobile Overlay */
        .mobile-nav-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(0,0,0,0.5);
            z-index: 1001;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }
        
        .mobile-nav-overlay.active {
            display: block;
            opacity: 1;
            pointer-events: auto;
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
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 200px;
        }
        
        .search-bar button {
            background: none;
            border: none;
            color: #7f8c8d;
            cursor: pointer;
            padding: 8px;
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
        
        .category-card-large:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        
        .category-icon-large {
            transition: transform 0.3s ease;
        }
        
        .category-card-large:hover .category-icon-large {
            transform: scale(1.1);
        }
        
        @media (max-width: 768px) {
            .main-nav {
                display: none !important;
            }
            
            .mobile-nav-toggle {
                display: block !important;
            }
            
            .mobile-nav-menu {
                display: none !important;
            }
            
            .mobile-nav-menu.active {
                display: block !important;
            }
            
            .mobile-nav-overlay {
                display: none !important;
            }
            
            .mobile-nav-overlay.active {
                display: block !important;
            }
            
            .header-content {
                flex-wrap: wrap;
                gap: 15px;
                justify-content: space-between;
                padding: 15px 0;
            }
            
            .header-actions {
                order: 3;
                width: 100%;
                justify-content: center;
                gap: 15px;
            }
            
            .search-bar {
                display: none;
            }
            
            .cart-button, .wishlist-button {
                padding: 8px 12px;
                font-size: 13px;
            }
            
            .categories-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)) !important;
                gap: 20px !important;
            }
            
            .category-card-large {
                padding: 30px 20px !important;
            }
            
            .category-icon-large {
                font-size: 48px !important;
            }
            
            .page-header {
                padding: 60px 0 !important;
            }
            
            .page-title {
                font-size: 2rem !important;
            }
        }
    </style>
</head>
<body>
    <!-- Main Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- Mobile Navigation Toggle -->
                <button class="mobile-nav-toggle" id="mobileNavToggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                
                <a href="{{ route('home') }}" class="logo"><img src="{{ asset('storage/' . $headerLogo) }}" alt="Logo" style="height: 40px; width: auto;"></a>
                
                <nav>
                    <ul class="main-nav">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('flash-sale.index') }}">Flash Sale</a></li>
                        <li><a href="{{ route('products.index') }}">Products</a></li>
                        <li><a href="{{ route('categories.index') }}" style="color: #3498db;">Categories</a></li>
                      	 <li><a href="{{ route('sellers.index') }}">Sellers</a></li>
                        
                    </ul>
                </nav>
                
                <div class="header-actions">
                    <div class="search-bar">
                        <input type="text" placeholder="Search categories...">
                        <button type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    
                    <a href="{{ route('wishlist.index') }}" class="wishlist-button">
                        <i class="fas fa-heart"></i>
                        Wishlist
                        @if(auth()->check())
                        <span class="cart-count" id="header-wishlist-count">0</span>
                        @endif
                    </a>
                    
                    <a href="{{ route('cart.show') }}" class="cart-button">
                        <i class="fas fa-shopping-cart"></i>
                        Cart
                        <span class="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Menu -->
    <div class="mobile-nav-menu" id="mobileNavMenu">
        <div class="mobile-nav-header">
            <h3>Menu</h3>
            <button class="mobile-nav-close" id="mobileNavClose" aria-label="Close navigation">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="mobile-nav-content">
            <div class="mobile-nav-section">
                <h4>Main Navigation</h4>
                <ul class="mobile-nav-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('flash-sale.index') }}">Flash Sale</a></li>
                    <li><a href="{{ route('products.index') }}">Products</a></li>
                    <li><a href="{{ route('categories.index') }}">Categories</a></li>
                    <li><a href="{{ route('sellers.index') }}">Sellers</a></li>
                </ul>
            </div>
            
            <div class="mobile-nav-actions">
                <div class="mobile-search-bar">
                    <input type="text" placeholder="Search categories...">
                </div>
                <div class="mobile-action-buttons">
                    <a href="{{ route('cart.show') }}" class="mobile-cart-btn">
                        <i class="fas fa-shopping-cart"></i> Cart
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="mobile-wishlist-btn">
                        <i class="fas fa-heart"></i> Wishlist
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mobile Navigation Overlay -->
    <div class="mobile-nav-overlay" id="mobileNavOverlay"></div>

    <!-- Categories Page Header -->
    <div class="container" style="padding: 40px 0;">
        <div class="page-header" style="margin-bottom: 40px;">
            <h1 style="font-size: 2.5rem; color: #2c3e50; margin-bottom: 10px;">All Categories</h1>
            <p style="color: #7f8c8d; font-size: 1.1rem;">Browse our wide range of product categories</p>
        </div>

        <!-- Filters Section -->
        <div style="background: white; border-radius: 12px; padding: 24px; margin-bottom: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
            <form method="GET" action="{{ route('categories.index') }}" style="display: flex; gap: 20px; flex-wrap: wrap; align-items: flex-end;">
                
                <!-- Sort Filter -->
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">Sort By</label>
                    <select name="sort" onchange="this.form.submit()" style="width: 100%; padding: 10px 12px; border: 2px solid #e9ecef; border-radius: 8px; font-size: 14px; background: white; color: #2c3e50; cursor: pointer; transition: border-color 0.3s ease;">
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name (Z-A)</option>
                        <option value="products_desc" {{ request('sort') == 'products_desc' ? 'selected' : '' }}>Most Products</option>
                        <option value="products_asc" {{ request('sort') == 'products_asc' ? 'selected' : '' }}>Least Products</option>
                        <option value="created_desc" {{ request('sort') == 'created_desc' ? 'selected' : '' }}>Newest First</option>
                        <option value="created_asc" {{ request('sort') == 'created_asc' ? 'selected' : '' }}>Oldest First</option>
                    </select>
                </div>

                <!-- Product Filter -->
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">Product Filter</label>
                    <select name="product_filter" onchange="this.form.submit()" style="width: 100%; padding: 10px 12px; border: 2px solid #e9ecef; border-radius: 8px; font-size: 14px; background: white; color: #2c3e50; cursor: pointer; transition: border-color 0.3s ease;">
                        <option value="" {{ request('product_filter') == '' ? 'selected' : '' }}>All Categories</option>
                        <option value="has_products" {{ request('product_filter') == 'has_products' ? 'selected' : '' }}>With Products</option>
                        <option value="no_products" {{ request('product_filter') == 'no_products' ? 'selected' : '' }}>Without Products</option>
                    </select>
                </div>

                <!-- Search -->
                <div style="flex: 2; min-width: 250px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">Search Categories</label>
                    <div style="display: flex; position: relative;">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search category names..." style="flex: 1; padding: 10px 12px 10px 40px; border: 2px solid #e9ecef; border-radius: 8px; font-size: 14px; background: white; color: #2c3e50; transition: border-color 0.3s ease;">
                        <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #7f8c8d;"></i>
                    </div>
                </div>

                <!-- Clear Filters Button -->
                @if(request()->hasAny(['sort', 'product_filter', 'search']))
                    <div>
                        <a href="{{ route('categories.index') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #e74c3c; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 14px; transition: all 0.3s ease; white-space: nowrap;">
                            <i class="fas fa-times"></i>
                            Clear Filters
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <!-- Results Summary -->
        <div style="margin-bottom: 30px; padding: 16px 20px; background: white; border-radius: 8px; border-left: 4px solid #3498db;">
            <p style="margin: 0; color: #2c3e50; font-weight: 500;">
                Showing <strong>{{ $categories->count() }}</strong> 
                @if(request()->hasAny(['sort', 'product_filter', 'search']))
                    filtered 
                @endif
                categor{{ $categories->count() == 1 ? 'y' : 'ies' }}
                @if(request('search'))
                    for "<strong>{{ request('search') }}</strong>"
                @endif
            </p>
        </div>

        <!-- Categories Grid -->
        <div class="categories-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
            @if($categories->count() > 0)
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category) }}" class="category-card-large" style="background: white; border-radius: 16px; padding: 40px 30px; text-align: center; text-decoration: none; color: #2c3e50; box-shadow: 0 8px 30px rgba(0,0,0,0.1); transition: all 0.3s ease; display: block;">
                        <div class="category-icon-large" style="font-size: 64px; margin-bottom: 20px; color: {{ $category->icon_color ?? '#667eea' }};">
                            @if($category->icon)
                                <i class="{{ $category->icon }}"></i>
                            @else
                                <i class="fas fa-{{['tshirt', 'laptop', 'home', 'book', 'gamepad', 'dumbbell', 'car', 'music', 'heart', 'star', 'camera', 'phone', 'tablet', 'watch', 'shoe', 'pizza'][array_sum(unpack('C*', $category->name)) % 15]}}"></i>
                            @endif
                        </div>
                        <h3 class="category-name-large" style="font-size: 1.5rem; margin-bottom: 10px; font-weight: 600;">{{ $category->name }}</h3>
                        <p class="category-count-large" style="color: #6c757d; font-size: 1rem;">{{ $category->products_count ?? 0 }} Products</p>
                        @if($category->description)
                            <p class="category-description" style="color: #7f8c8d; font-size: 0.9rem; margin-top: 10px; line-height: 1.4;">{{ Str::limit($category->description, 80) }}</p>
                        @endif
                        <div class="category-arrow" style="margin-top: 20px; color: #667eea; font-size: 1.2rem;">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                @endforeach
            @else
                <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: white; border-radius: 8px;">
                    <i class="fas fa-folder-open" style="font-size: 4rem; color: #bdc3c7; margin-bottom: 20px;"></i>
                    <h3 style="color: #7f8c8d; margin-bottom: 10px;">No Categories Found</h3>
                    <p style="color: #95a5a6;">
                        @if(request()->hasAny(['sort', 'product_filter', 'search']))
                            Try adjusting your filters or search terms.
                        @else
                            Check back later for new categories!
                        @endif
                    </p>
                    @if(request()->hasAny(['sort', 'product_filter', 'search']))
                        <div style="margin-top: 20px;">
                            <a href="{{ route('categories.index') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: #3498db; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s ease;">
                                <i class="fas fa-redo"></i>
                                View All Categories
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</body>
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
                showNotification('Product added to cart successfully!', 'success');
                // Update cart count if function exists
                if (window.updateCartCount) {
                    window.updateCartCount();
                }
            } else {
                showNotification(data.message || 'Error adding product to cart', 'error');
            }
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            showNotification('Error adding product to cart', 'error');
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
            showNotification('Please login to add items to wishlist', 'error');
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
                showNotification(data.message, 'success');
                updateWishlistCount();
                updateWishlistButton(productId, data.in_wishlist);
            } else {
                showNotification(data.message || 'Error updating wishlist', 'error');
            }
        })
        .catch(error => {
            console.error('Error toggling wishlist:', error);
            showNotification('Error updating wishlist. Please try again.', 'error');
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

    function showNotification(message, type) {
        // Create notification element
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            animation: slideIn 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        `;
        
        if (type === 'success') {
            notification.style.background = '#27ae60';
            notification.innerHTML = `<i class="fas fa-check-circle" style="margin-right: 8px;"></i>${message}`;
        } else {
            notification.style.background = '#e74c3c';
            notification.innerHTML = `<i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>${message}`;
        }
        
        // Add animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
        
        document.body.appendChild(notification);
        
        // Remove notification after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideIn 0.3s ease reverse';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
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
    
    <!-- Mobile Navigation JavaScript -->
    <script>
        // Mobile Navigation functionality - Ensure DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Wait a bit to ensure all elements are loaded
            setTimeout(function() {
                const mobileNavToggle = document.getElementById('mobileNavToggle');
                const mobileNavMenu = document.getElementById('mobileNavMenu');
                const mobileNavClose = document.getElementById('mobileNavClose');
                const mobileNavOverlay = document.getElementById('mobileNavOverlay');
                
                console.log('Categories page - Mobile nav elements found:', {
                    toggle: !!mobileNavToggle,
                    menu: !!mobileNavMenu,
                    close: !!mobileNavClose,
                    overlay: !!mobileNavOverlay
                });
                
                if (!mobileNavToggle || !mobileNavMenu || !mobileNavClose || !mobileNavOverlay) {
                    console.error('Categories page - Mobile navigation elements not found!');
                    return;
                }
                
                function openMobileNav() {
                    console.log('Categories page - Opening mobile nav');
                    // Force remove any existing active classes first and set display to block
                    mobileNavMenu.className = mobileNavMenu.className.replace(/\bactive\b/g, '').trim() + ' active';
                    mobileNavMenu.style.display = 'block';
                    mobileNavOverlay.className = mobileNavOverlay.className.replace(/\bactive\b/g, '').trim() + ' active';
                    mobileNavToggle.className = mobileNavToggle.className.replace(/\bactive\b/g, '').trim() + ' active';
                    document.body.style.overflow = 'hidden';
                    console.log('Categories page - Classes after open:', {
                        menu: mobileNavMenu.className,
                        overlay: mobileNavOverlay.className,
                        toggle: mobileNavToggle.className
                    });
                }
                
                function closeMobileNav() {
                    console.log('Categories page - Closing mobile nav');
                    // Force remove active classes using regex and set display to none
                    mobileNavMenu.className = mobileNavMenu.className.replace(/\bactive\b/g, '').trim();
                    mobileNavMenu.style.display = 'none';
                    mobileNavOverlay.className = mobileNavOverlay.className.replace(/\bactive\b/g, '').trim();
                    mobileNavToggle.className = mobileNavToggle.className.replace(/\bactive\b/g, '').trim();
                    document.body.style.overflow = '';
                    console.log('Categories page - Classes after close:', {
                        menu: mobileNavMenu.className,
                        overlay: mobileNavOverlay.className,
                        toggle: mobileNavToggle.className
                    });
                }
                
                // Remove existing listeners to prevent duplicates
                mobileNavToggle.replaceWith(mobileNavToggle.cloneNode(true));
                const newToggle = document.getElementById('mobileNavToggle');
                
                // Add multiple event listeners to ensure click works
                newToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Categories page - Hamburger clicked - event fired');
                    openMobileNav();
                });
                
                newToggle.addEventListener('touchstart', function(e) {
                    e.preventDefault();
                    console.log('Categories page - Hamburger touched');
                    openMobileNav();
                });
                
                mobileNavClose.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeMobileNav();
                });
                
                mobileNavClose.addEventListener('touchstart', function(e) {
                    e.preventDefault();
                    closeMobileNav();
                });
                
                mobileNavOverlay.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeMobileNav();
                });
                
                mobileNavOverlay.addEventListener('touchstart', function(e) {
                    e.preventDefault();
                    closeMobileNav();
                });
                
                // Close mobile navigation when clicking on links
                const mobileNavLinks = document.querySelectorAll('.mobile-nav-links a');
                mobileNavLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        setTimeout(closeMobileNav, 100);
                    });
                    link.addEventListener('touchstart', function(e) {
                        setTimeout(closeMobileNav, 100);
                    });
                });
                
                // Handle ESC key to close mobile navigation
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && mobileNavMenu.classList.contains('active')) {
                        closeMobileNav();
                    }
                });
                
                console.log('Categories page - Mobile navigation event listeners attached successfully');
            }, 100);
            
            // Additional backup initialization
            setTimeout(function() {
                const backupToggle = document.getElementById('mobileNavToggle');
                if (backupToggle && !backupToggle.hasAttribute('data-initialized')) {
                    backupToggle.setAttribute('data-initialized', 'true');
                    backupToggle.addEventListener('click', function(e) {
                        e.preventDefault();
                        console.log('Categories page - Backup hamburger click handler fired');
                        const menu = document.getElementById('mobileNavMenu');
                        const overlay = document.getElementById('mobileNavOverlay');
                        if (menu && overlay) {
                            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
                            menu.style.left = menu.style.left === '0px' ? '-100%' : '0px';
                            overlay.style.opacity = overlay.style.opacity === '1' ? '0' : '1';
                        }
                    });
                }
                
                // Add touch event support for category cards
                const categoryCards = document.querySelectorAll('.category-card, a[href*="categories"]');
                categoryCards.forEach(card => {
                    card.addEventListener('touchstart', function(e) {
                        this.style.transform = 'translateY(-5px)';
                        this.style.boxShadow = '0 8px 30px rgba(0,0,0,0.12)';
                    });
                    
                    card.addEventListener('touchend', function(e) {
                        setTimeout(() => {
                            this.style.transform = '';
                            this.style.boxShadow = '';
                        }, 200);
                    });
                });
                
                // Add touch event support for buttons
                const buttons = document.querySelectorAll('button');
                buttons.forEach(button => {
                    button.addEventListener('touchstart', function(e) {
                        this.style.transform = 'scale(1.02)';
                    });
                    
                    button.addEventListener('touchend', function(e) {
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 200);
                    });
                });
                
                // Enhanced touch support for filter inputs
                const filterInputs = document.querySelectorAll('input, select');
                filterInputs.forEach(input => {
                    input.addEventListener('touchstart', function(e) {
                        this.style.transform = 'scale(1.01)';
                    });
                    
                    input.addEventListener('touchend', function(e) {
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 200);
                    });
                });
                
                console.log('Categories page - Touch event handlers attached successfully');
            }, 500);
        });
    </script>
</html>
