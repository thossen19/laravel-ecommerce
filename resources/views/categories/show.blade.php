@extends('layouts.app')

@push('styles')
<style>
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
    pointer-events: auto !important;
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
    margin-bottom: 15px;
    color: #2c3e50;
    font-size: 16px;
    font-weight: 600;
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
    display: block;
    padding: 12px 15px;
    color: #2c3e50;
    text-decoration: none;
    border-radius: 6px;
    transition: all 0.3s ease;
    font-size: 15px;
    pointer-events: auto !important;
}

.mobile-nav-links a:hover {
    background: rgba(52, 152, 219, 0.1);
    color: #3498db;
    transform: translateX(5px);
}

.mobile-nav-actions {
    padding: 20px;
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
    padding: 12px 15px;
    border: none;
    border-radius: 6px;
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
    background: #e74c3c;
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

/* Ensure all interactive elements are clickable */
button, a, input, select, .product-card, .category-page-header, .category-products-section {
    pointer-events: auto !important;
}

/* Product cards enhanced for mobile */
.product-card {
    pointer-events: auto !important;
    cursor: pointer !important;
    -webkit-tap-highlight-color: transparent;
}

.product-card:hover,
.product-card:focus,
.product-card:active {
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

/* Main content area */
.container {
    pointer-events: auto !important;
}

.category-page-header,
.category-products-section {
    pointer-events: auto !important;
}

/* Responsive Design */
@media (max-width: 1024px) {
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
    
    .main-nav {
        display: none !important;
    }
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
    
    .products-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)) !important;
        gap: 20px !important;
    }
    
    .category-page-header {
        padding: 60px 0 !important;
    }
    
    .category-title {
        font-size: 2rem !important;
    }
}

@media (max-width: 480px) {
    .mobile-nav-toggle {
        display: block !important;
    }
    
    .mobile-nav-menu {
        display: none !important;
        width: 85%;
        max-width: 280px;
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
        padding: 10px 0;
    }
    
    .cart-button, .wishlist-button {
        padding: 6px 10px;
        font-size: 13px;
    }
    
    .category-page-header {
        padding: 40px 0 !important;
    }
    
    .category-title {
        font-size: 1.8rem !important;
    }
    
    .category-subtitle {
        font-size: 1rem !important;
    }
    
    .products-grid {
        grid-template-columns: 1fr !important;
        gap: 15px !important;
    }
}

/* Existing styles */
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.product-link:hover {
    background: #5a67d8 !important;
}
</style>
@endpush

@section('title', $category->name . ' - LaraCMS')

@section('content')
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
                <input type="text" placeholder="Search products...">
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

<!-- Category Page Header -->
<section class="category-page-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 80px 0; text-align: center;">
    <div class="container">
        <div class="category-icon-header" style="font-size: 64px; margin-bottom: 20px;">
            @if($category->icon)
                <i class="{{ $category->icon }}" style="color: {{ $category->icon_color ?? '#ffffff' }};"></i>
            @else
                <i class="fas fa-{{['tshirt', 'laptop', 'home', 'book', 'gamepad', 'dumbbell', 'car', 'music', 'heart', 'star', 'camera', 'phone', 'tablet', 'watch', 'shoe', 'pizza'][rand(0,14)]}}"></i>
            @endif
        </div>
        <h1 class="category-title" style="font-size: 2.5rem; margin-bottom: 10px; font-weight: 700;">{{ $category->name }}</h1>
        <p class="category-subtitle" style="font-size: 1.2rem; opacity: 0.9;">{{ $category->products_count ?? 0 }} Products Available</p>
    </div>
</section>

<!-- Category Products -->
<section class="category-products-section" style="padding: 80px 0; background: #f8f9fa;">
    <div class="container">
        <div class="section-header" style="text-align: center; margin-bottom: 50px;">
            <h2 class="section-title" style="font-size: 2rem; color: #2c3e50; margin-bottom: 10px;">Products in {{ $category->name }}</h2>
            <p class="section-subtitle" style="color: #6c757d; font-size: 1.1rem;">Browse our selection of {{ $category->name }} products</p>
        </div>
        
        @if($products->count() > 0)
            <div class="products-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
                @foreach($products as $product)
                    <a href="{{ route('products.show', $product) }}" class="product-card" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s ease; text-decoration: none; color: inherit; display: block;">
                        <div class="product-image" style="height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="font-size: 48px; color: #6c757d;">
                                    <i class="fas fa-box"></i>
                                </div>
                            @endif
                        </div>
                        <div class="product-details" style="padding: 20px;">
                            <h3 class="product-name" style="font-size: 1.2rem; margin-bottom: 8px; color: #2c3e50; font-weight: 600;">{{ $product->name }}</h3>
                            <p class="product-price" style="font-size: 1.4rem; color: #667eea; font-weight: 700; margin-bottom: 10px;">${{ number_format($product->price, 2) }}</p>
                            <p class="product-shop" style="color: #6c757d; font-size: 0.9rem; margin-bottom: 15px;">{{ $product->shop->name ?? 'Unknown Shop' }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="pagination-container" style="text-align: center; margin-top: 50px;">
                {{ $products->links() }}
            </div>
        @else
            <div class="no-products" style="text-align: center; padding: 60px 0;">
                <div class="no-products-icon" style="font-size: 80px; color: #6c757d; margin-bottom: 20px;">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3 style="font-size: 1.8rem; color: #2c3e50; margin-bottom: 10px;">No Products Available</h3>
                <p style="color: #6c757d; font-size: 1.1rem;">Check back later for new products in this category!</p>
            </div>
        @endif
    </div>
</section>

<style>
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.product-link:hover {
    background: #5a67d8 !important;
}

@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)) !important;
        gap: 20px !important;
    }
    
    .category-page-header {
        padding: 60px 0 !important;
    }
    
    .category-title {
        font-size: 2rem !important;
    }
}
</style>

<script>
// Add mobile navigation functionality
document.addEventListener('DOMContentLoaded', function() {
    // Add hamburger menu to header
    addMobileNavigationToggle();
    
    // Initialize mobile navigation
    initializeMobileNavigation();
    
    // Add touch event support for product cards
    addTouchEventSupport();
});

function addMobileNavigationToggle() {
    const headerContent = document.querySelector('.header-content');
    if (headerContent) {
        const logo = headerContent.querySelector('.logo');
        if (logo && !document.getElementById('mobileNavToggle')) {
            const mobileNavToggle = document.createElement('button');
            mobileNavToggle.className = 'mobile-nav-toggle';
            mobileNavToggle.id = 'mobileNavToggle';
            mobileNavToggle.setAttribute('aria-label', 'Toggle navigation');
            mobileNavToggle.innerHTML = '<span></span><span></span><span></span>';
            headerContent.insertBefore(mobileNavToggle, logo);
        }
    }
}

function initializeMobileNavigation() {
    const mobileNavToggle = document.getElementById('mobileNavToggle');
    const mobileNavMenu = document.getElementById('mobileNavMenu');
    const mobileNavClose = document.getElementById('mobileNavClose');
    const mobileNavOverlay = document.getElementById('mobileNavOverlay');
    
    console.log('Category details page - Mobile nav elements found:', {
        toggle: !!mobileNavToggle,
        menu: !!mobileNavMenu,
        close: !!mobileNavClose,
        overlay: !!mobileNavOverlay
    });
    
    if (!mobileNavToggle || !mobileNavMenu || !mobileNavClose || !mobileNavOverlay) {
        console.error('Category details page - Mobile navigation elements not found!');
        return;
    }
    
    function openMobileNav() {
        console.log('Category details page - Opening mobile nav');
        mobileNavMenu.className = mobileNavMenu.className.replace(/\bactive\b/g, '').trim() + ' active';
        mobileNavMenu.style.display = 'block';
        mobileNavOverlay.className = mobileNavOverlay.className.replace(/\bactive\b/g, '').trim() + ' active';
        mobileNavToggle.className = mobileNavToggle.className.replace(/\bactive\b/g, '').trim() + ' active';
        document.body.style.overflow = 'hidden';
    }
    
    function closeMobileNav() {
        console.log('Category details page - Closing mobile nav');
        mobileNavMenu.className = mobileNavMenu.className.replace(/\bactive\b/g, '').trim();
        mobileNavMenu.style.display = 'none';
        mobileNavOverlay.className = mobileNavOverlay.className.replace(/\bactive\b/g, '').trim();
        mobileNavToggle.className = mobileNavToggle.className.replace(/\bactive\b/g, '').trim();
        document.body.style.overflow = '';
    }
    
    // Remove existing listeners to prevent duplicates
    if (mobileNavToggle) {
        mobileNavToggle.replaceWith(mobileNavToggle.cloneNode(true));
        const newToggle = document.getElementById('mobileNavToggle');
        
        newToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Category details page - Hamburger clicked - event fired');
            openMobileNav();
        });
        
        newToggle.addEventListener('touchstart', function(e) {
            e.preventDefault();
            console.log('Category details page - Hamburger touched');
            openMobileNav();
        });
    }
    
    if (mobileNavClose) {
        mobileNavClose.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeMobileNav();
        });
        
        mobileNavClose.addEventListener('touchstart', function(e) {
            e.preventDefault();
            closeMobileNav();
        });
    }
    
    if (mobileNavOverlay) {
        mobileNavOverlay.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeMobileNav();
        });
        
        mobileNavOverlay.addEventListener('touchstart', function(e) {
            e.preventDefault();
            closeMobileNav();
        });
    }
    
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
    
    console.log('Category details page - Mobile navigation event listeners attached successfully');
}

function addTouchEventSupport() {
    // Add touch event support for product cards
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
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
    
    // Add touch event support for pagination links
    const paginationLinks = document.querySelectorAll('.pagination a');
    paginationLinks.forEach(link => {
        link.addEventListener('touchstart', function(e) {
            this.style.transform = 'scale(1.02)';
        });
        
        link.addEventListener('touchend', function(e) {
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    });
    
    console.log('Category details page - Touch event handlers attached successfully');
}
</script>
@endsection
