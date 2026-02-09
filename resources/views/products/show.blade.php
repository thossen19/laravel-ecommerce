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
button, a, input, select, .product-images, .product-info, .add-to-cart-btn, .wishlist-btn {
    pointer-events: auto !important;
}

/* Product elements enhanced for mobile */
.product-images, .product-info {
    pointer-events: auto !important;
}

.add-to-cart-btn, .wishlist-btn {
    pointer-events: auto !important;
    cursor: pointer !important;
    -webkit-tap-highlight-color: transparent;
}

.add-to-cart-btn:hover,
.add-to-cart-btn:focus,
.add-to-cart-btn:active {
    outline: none;
    transform: scale(1.02);
}

.wishlist-btn:hover,
.wishlist-btn:focus,
.wishlist-btn:active {
    outline: none;
    transform: scale(1.02);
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

.product-details-section {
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
    
    .product-details-section .container > div {
        grid-template-columns: 1fr !important;
        gap: 30px !important;
    }
    
    .main-image img {
        height: 300px !important;
    }
    
    h1 {
        font-size: 1.8rem !important;
    }
    
    .product-info {
        padding: 0 10px;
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
    
    .product-details-section {
        padding: 40px 0 !important;
    }
    
    .product-info {
        padding: 0 5px;
    }
    
    h1 {
        font-size: 1.5rem !important;
    }
}
</style>
@endpush

@section('title', $product->name . ' - LaraCMS')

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

<!-- Product Details Section -->
<section class="product-details-section" style="padding: 80px 0; background: #f8f9fa;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: start;">
            
            <!-- Product Images -->
            <div class="product-images">
                <div class="main-image" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 20px;">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                             style="width: 100%; height: 500px; object-fit: cover;"
                             onerror="this.onerror=null; this.src='https://via.placeholder.com/600x500/f8f9fa/7f8c8d?text=No+Image';">
                    @else
                        <div style="width: 100%; height: 500px; display: flex; align-items: center; justify-content: center; background: #f8f9fa;">
                            <i class="fas fa-box" style="font-size: 80px; color: #7f8c8d;"></i>
                        </div>
                    @endif
                </div>
                
                <!-- Thumbnail Images -->
                @if($product->images && count($product->images) > 1)
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;">
                        @foreach($product->images as $image)
                            <div style="background: white; border-radius: 8px; overflow: hidden; cursor: pointer; border: 2px solid transparent; transition: all 0.3s ease;"
                                 onmouseover="changeMainImage('{{ asset('storage/' . $image) }}')">
                                <img src="{{ asset('storage/' . $image) }}" alt="{{ $product->name }}" 
                                     style="width: 100%; height: 80px; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            
            <!-- Product Information -->
            <div class="product-info">
                <!-- Breadcrumb -->
                <nav style="margin-bottom: 20px;">
                    <ol style="display: flex; list-style: none; gap: 10px; font-size: 14px; color: #7f8c8d;">
                        <li><a href="{{ route('home') }}" style="color: #7f8c8d; text-decoration: none;">Home</a></li>
                        <li>/</li>
                        <li><a href="{{ route('products.index') }}" style="color: #7f8c8d; text-decoration: none;">Products</a></li>
                        <li>/</li>
                        <li style="color: #2c3e50; font-weight: 500;">{{ $product->name }}</li>
                    </ol>
                </nav>
                
                <!-- Product Title -->
                <h1 style="font-size: 2.5rem; color: #2c3e50; margin-bottom: 16px; font-weight: 700; line-height: 1.2;">
                    {{ $product->name }}
                </h1>
                
                <!-- Product Rating -->
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                    <div style="color: #f39c12;">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span style="color: #7f8c8d; font-size: 14px;">(4.5 out of 5)</span>
                    <span style="color: #7f8c8d; font-size: 14px;">|</span>
                    <span style="color: #7f8c8d; font-size: 14px;">{{ $product->reviews_count ?? 0 }} Reviews</span>
                </div>
                
                
                <!-- Price -->
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 30px;">
                    <span style="font-size: 2rem; color: #e74c3c; font-weight: 700;">
                        ${{ number_format($product->price, 2) }}
                    </span>
                    @if($product->compare_price && $product->compare_price > $product->price)
                        <span style="font-size: 1.2rem; color: #95a5a6; text-decoration: line-through;">
                            ${{ number_format($product->compare_price, 2) }}
                        </span>
                        <span style="background: #e74c3c; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                            Save {{ round((1 - $product->price / $product->compare_price) * 100) }}%
                        </span>
                    @endif
                </div>
                 <!-- Action Buttons -->
                <div style="display: flex; gap: 15px; margin-bottom: 30px; align-items: flex-end;">
                    <div style="flex: 1;">
                        <!-- Quantity Selector -->
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                            <label style="font-weight: 600; color: #2c3e50;">Quantity:</label>
                            <div style="display: flex; align-items: center; border: 1px solid #ddd; border-radius: 6px; overflow: hidden;">
                                <button type="button" onclick="decreaseQuantity()" 
                                        style="background: #f8f9fa; border: none; padding: 8px 12px; cursor: pointer; font-size: 16px; color: #2c3e50;">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" id="quantity" value="1" min="1" max="99" 
                                       style="border: none; width: 60px; text-align: center; padding: 8px; font-size: 16px;">
                                <button type="button" onclick="increaseQuantity()" 
                                        style="background: #f8f9fa; border: none; padding: 8px 12px; cursor: pointer; font-size: 16px; color: #2c3e50;">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Add to Cart Button -->
                        <button id="addToCartBtn" onclick="addToCart({{ $product->id }})" 
                                style="width: 100%; background: #3498db; color: white; padding: 15px 30px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fas fa-shopping-cart"></i>
                            <span id="addToCartBtnText">Add to Cart</span>
                        </button>
                    </div>
                    
                    <button onclick="addToWishlist({{ $product->id }})" 
                            style="background: white; color: #e74c3c; padding: 15px 20px; border: 2px solid #e74c3c; border-radius: 8px; font-size: 16px; cursor: pointer; transition: all 0.3s ease;">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>
                
                <!-- Share -->
                <div style="display: flex; align-items: center; gap: 15px;">
                    <span style="color: #7f8c8d; font-size: 14px;">Share:</span>
                    <div style="display: flex; gap: 10px;">
                        <a href="#" style="width: 36px; height: 36px; background: #1877f2; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; text-decoration: none;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" style="width: 36px; height: 36px; background: #1da1f2; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; text-decoration: none;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" style="width: 36px; height: 36px; background: #25d366; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; text-decoration: none;">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


                <!-- Product Description -->
                <div style="margin-bottom: 30px;">
                    <h3 style="font-size: 1.2rem; color: #2c3e50; margin-bottom: 12px; font-weight: 600;">Description</h3>
                    <p style="color: #6c757d; line-height: 1.6; font-size: 16px;">
                        {{ $product->description ?? 'No description available for this product.' }}
                    </p>
                </div>
                
                <!-- Product Categories -->
                @if($product->categories && $product->categories->count() > 0)
                    <div style="margin-bottom: 30px;">
                        <h3 style="font-size: 1.2rem; color: #2c3e50; margin-bottom: 12px; font-weight: 600;">Categories</h3>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            @foreach($product->categories as $category)
                                <a href="{{ route('categories.show', $category) }}" 
                                   style="background: #e9ecef; color: #2c3e50; padding: 6px 12px; border-radius: 20px; text-decoration: none; font-size: 14px; transition: all 0.3s ease;">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
                
                <!-- Product Variants -->
                @if($product->variants && $product->variants->count() > 0)
                    <div style="margin-bottom: 30px;">
                        <h3 style="font-size: 1.2rem; color: #2c3e50; margin-bottom: 12px; font-weight: 600;">Variants</h3>
                        <div style="display: grid; gap: 10px;">
                            @foreach($product->variants as $variant)
                                <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: white; border: 1px solid #e9ecef; border-radius: 8px;">
                                    <div>
                                        <div style="font-weight: 600; color: #2c3e50;">{{ $variant->name ?? 'Standard' }}</div>
                                        @if($variant->sku)
                                            <div style="font-size: 12px; color: #7f8c8d;">SKU: {{ $variant->sku }}</div>
                                        @endif
                                    </div>
                                    @if($variant->price)
                                        <div style="margin-left: auto; font-weight: 600; color: #2c3e50;">
                                            ${{ number_format($variant->price, 2) }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                
                <!-- Product Meta -->
                <div style="margin-bottom: 30px;">
                    <h3 style="font-size: 1.2rem; color: #2c3e50; margin-bottom: 12px; font-weight: 600;">Product Details</h3>
                    <div style="display: grid; gap: 10px;">
                        @if($product->sku)
                            <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e9ecef;">
                                <span style="color: #7f8c8d;">SKU:</span>
                                <span style="color: #2c3e50; font-weight: 500;">{{ $product->sku }}</span>
                            </div>
                        @endif
                        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e9ecef;">
                            <span style="color: #7f8c8d;">Availability:</span>
                            <span style="color: {{ $product->is_active ? '#27ae60' : '#e74c3c' }}; font-weight: 500;">
                                {{ $product->is_active ? 'In Stock' : 'Out of Stock' }}
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e9ecef;">
                            <span style="color: #7f8c8d;">Seller:</span>
                            <span style="color: #2c3e50; font-weight: 500;">
                                {{ $product->shop->name ?? 'Unknown Shop' }}
                            </span>
                        </div>
                    </div>
                </div>
                
               
<!-- Related Products Section -->
@if($relatedProducts && $relatedProducts->count() > 0)
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 50px;">
            <h2 style="font-size: 2rem; color: #2c3e50; margin-bottom: 10px; font-weight: 700;">Related Products</h2>
            <p style="color: #7f8c8d; font-size: 16px;">You might also like these products</p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
            @foreach($relatedProducts as $relatedProduct)
                <a href="{{ route('products.show', $relatedProduct) }}" 
                   style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); text-decoration: none; color: inherit; transition: all 0.3s ease; display: block;">
                    <div style="height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        @if($relatedProduct->image)
                            <img src="{{ asset('storage/' . $relatedProduct->image) }}" alt="{{ $relatedProduct->name }}" 
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fas fa-box" style="font-size: 48px; color: #7f8c8d;"></i>
                        @endif
                    </div>
                    <div style="padding: 20px;">
                        <h3 style="font-size: 1.1rem; color: #2c3e50; margin-bottom: 8px; font-weight: 600;">{{ $relatedProduct->name }}</h3>
                        <div style="font-size: 1.2rem; color: #e74c3c; font-weight: 700; margin-bottom: 10px;">
                            ${{ number_format($relatedProduct->price, 2) }}
                        </div>
                        <div style="font-size: 14px; color: #7f8c8d;">
                            {{ $relatedProduct->shop->name ?? 'Unknown Shop' }}
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<style>
.product-images img:hover {
    transform: scale(1.02);
    transition: transform 0.3s ease;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(52, 152, 219, 0.4);
}

a:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

@media (max-width: 768px) {
    .product-details-section .container > div {
        grid-template-columns: 1fr !important;
        gap: 30px !important;
    }
    
    .main-image img {
        height: 300px !important;
    }
    
    h1 {
        font-size: 1.8rem !important;
    }
    
    .product-info {
        text-align: center;
    }
    
    .product-info div[style*="display: flex"] {
        justify-content: center;
    }
}
</style>

<script>
function changeMainImage(imageSrc) {
    const mainImage = document.querySelector('.main-image img');
    if (mainImage) {
        mainImage.src = imageSrc;
    }
}

function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const currentValue = parseInt(quantityInput.value);
    if (currentValue < 99) {
        quantityInput.value = currentValue + 1;
    }
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const currentValue = parseInt(quantityInput.value);
    if (currentValue > 1) {
        quantityInput.value = currentValue - 1;
    }
}

function addToCart(productId) {
    const quantity = parseInt(document.getElementById('quantity').value);
    const button = document.getElementById('addToCartBtn');
    const buttonText = document.getElementById('addToCartBtnText');
    const originalContent = buttonText.innerHTML;
    
    // Show loading state
    button.disabled = true;
    button.style.background = '#95a5a6';
    buttonText.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
    
    fetch(`/cart/add/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success state
            button.style.background = '#27ae60';
            buttonText.innerHTML = '<i class="fas fa-check"></i> Added!';
            updateCartCount(data.cart_count);
            
            // Reset button after 2 seconds
            setTimeout(() => {
                button.disabled = false;
                button.style.background = '#3498db';
                buttonText.innerHTML = originalContent;
            }, 2000);
            
            // Show success notification
            showNotification(data.message, 'success');
        } else {
            // Show error state
            button.style.background = '#e74c3c';
            buttonText.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Error';
            
            // Reset button after 2 seconds
            setTimeout(() => {
                button.disabled = false;
                button.style.background = '#3498db';
                buttonText.innerHTML = originalContent;
            }, 2000);
            
            // Show error notification
            showNotification(data.error || 'Failed to add to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        
        // Show error state
        button.style.background = '#e74c3c';
        buttonText.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Error';
        
        // Reset button after 2 seconds
        setTimeout(() => {
            button.disabled = false;
            button.style.background = '#3498db';
            buttonText.innerHTML = originalContent;
        }, 2000);
        
        // Show error notification
        showNotification('Failed to add to cart', 'error');
    });
}

function addToWishlist(productId) {
    fetch(`/wishlist/toggle/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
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
            showNotification(data.message, 'success');
            updateWishlistCount(data.wishlist_count);
        } else {
            showNotification(data.message || 'Error adding to wishlist', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error adding to wishlist', 'error');
    });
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

function updateCartCount(count) {
    const cartButton = document.querySelector('.cart-button');
    if (cartButton) {
        if (count > 0) {
            cartButton.innerHTML = `<i class="fas fa-shopping-cart"></i> Cart (${count})`;
        } else {
            cartButton.innerHTML = `<i class="fas fa-shopping-cart"></i> Cart`;
        }
    }
}

function updateWishlistCount(count) {
    const wishlistButton = document.querySelector('.wishlist-button');
    if (wishlistButton) {
        if (count > 0) {
            wishlistButton.innerHTML = `<i class="fas fa-heart"></i> Wishlist (${count})`;
        } else {
            wishlistButton.innerHTML = `<i class="fas fa-heart"></i> Wishlist`;
        }
    }
}

// Load cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    fetch('/cart/count')
        .then(response => response.json())
        .then(data => {
            updateCartCount(data.count);
        })
        .catch(error => {
            console.error('Error loading cart count:', error);
        });
    
    // Add hamburger menu to header
    addMobileNavigationToggle();
    
    // Initialize mobile navigation
    initializeMobileNavigation();
    
    // Add touch event support for product elements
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
    
    console.log('Product details page - Mobile nav elements found:', {
        toggle: !!mobileNavToggle,
        menu: !!mobileNavMenu,
        close: !!mobileNavClose,
        overlay: !!mobileNavOverlay
    });
    
    if (!mobileNavToggle || !mobileNavMenu || !mobileNavClose || !mobileNavOverlay) {
        console.error('Product details page - Mobile navigation elements not found!');
        return;
    }
    
    function openMobileNav() {
        console.log('Product details page - Opening mobile nav');
        mobileNavMenu.className = mobileNavMenu.className.replace(/\bactive\b/g, '').trim() + ' active';
        mobileNavMenu.style.display = 'block';
        mobileNavOverlay.className = mobileNavOverlay.className.replace(/\bactive\b/g, '').trim() + ' active';
        mobileNavToggle.className = mobileNavToggle.className.replace(/\bactive\b/g, '').trim() + ' active';
        document.body.style.overflow = 'hidden';
    }
    
    function closeMobileNav() {
        console.log('Product details page - Closing mobile nav');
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
            console.log('Product details page - Hamburger clicked - event fired');
            openMobileNav();
        });
        
        newToggle.addEventListener('touchstart', function(e) {
            e.preventDefault();
            console.log('Product details page - Hamburger touched');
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
    
    console.log('Product details page - Mobile navigation event listeners attached successfully');
}

function addTouchEventSupport() {
    // Add touch event support for product images
    const productImages = document.querySelectorAll('.product-images img, .main-image');
    productImages.forEach(image => {
        image.addEventListener('touchstart', function(e) {
            this.style.transform = 'scale(1.02)';
        });
        
        image.addEventListener('touchend', function(e) {
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    });
    
    // Add touch event support for add to cart and wishlist buttons
    const addToCartBtn = document.getElementById('addToCartBtn');
    if (addToCartBtn) {
        addToCartBtn.addEventListener('touchstart', function(e) {
            this.style.transform = 'scale(1.02)';
        });
        
        addToCartBtn.addEventListener('touchend', function(e) {
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    }
    
    const wishlistBtn = document.querySelector('button[onclick*="addToWishlist"]');
    if (wishlistBtn) {
        wishlistBtn.addEventListener('touchstart', function(e) {
            this.style.transform = 'scale(1.02)';
        });
        
        wishlistBtn.addEventListener('touchend', function(e) {
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    }
    
    // Add touch event support for quantity buttons
    const quantityButtons = document.querySelectorAll('button[onclick*="increaseQuantity"], button[onclick*="decreaseQuantity"]');
    quantityButtons.forEach(button => {
        button.addEventListener('touchstart', function(e) {
            this.style.transform = 'scale(1.02)';
        });
        
        button.addEventListener('touchend', function(e) {
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    });
    
    console.log('Product details page - Touch event handlers attached successfully');
}
</script>
@endsection
