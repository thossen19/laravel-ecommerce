@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div class="section-title">
        <h2>Checkout</h2>
        <p>Complete your order details</p>
    </div>

    <form method="POST" action="{{ route('checkout.process') }}" id="checkout-form">
        @csrf
        
        <div style="display: grid; grid-template-columns: 1fr 400px; gap: 40px;">
            <!-- Left Column - Forms -->
            <div>
                <!-- Billing Address -->
                <div class="content-card" style="margin-bottom: 30px;">
                    <h3 style="margin-bottom: 20px; color: #2c3e50;">
                        <i class="fas fa-credit-card"></i> Billing Address
                    </h3>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">First Name *</label>
                            <input type="text" name="billing_address[first_name]" required 
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                   value="{{ old('billing_address.first_name', $user ? explode(' ', $user->name)[0] : '') }}">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Last Name *</label>
                            <input type="text" name="billing_address[last_name]" required 
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                   value="{{ old('billing_address.last_name', $user ? implode(' ', array_slice(explode(' ', $user->name), 1)) : '') }}">
                        </div>
                    </div>
                    
                    <div style="margin-top: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Email *</label>
                        <input type="email" name="billing_address[email]" required 
                               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                               value="{{ old('billing_address.email', $user->email ?? '') }}">
                    </div>
                    
                    <div style="margin-top: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Phone *</label>
                        <input type="tel" name="billing_address[phone]" required 
                               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                               value="{{ old('billing_address.phone', $user->phone ?? '') }}">
                    </div>
                    
                    <div style="margin-top: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Address *</label>
                        <input type="text" name="billing_address[address]" required 
                               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                               value="{{ old('billing_address.address', '') }}">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">City *</label>
                            <input type="text" name="billing_address[city]" required 
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                   value="{{ old('billing_address.city', '') }}">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">State *</label>
                            <input type="text" name="billing_address[state]" required 
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                   value="{{ old('billing_address.state', '') }}">
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">ZIP Code *</label>
                            <input type="text" name="billing_address[zip_code]" required 
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                   value="{{ old('billing_address.zip_code', '') }}">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Country *</label>
                            <input type="text" name="billing_address[country]" required 
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                   value="{{ old('billing_address.country', 'USA') }}">
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="content-card" style="margin-bottom: 30px;">
                    <h3 style="margin-bottom: 20px; color: #2c3e50;">
                        <i class="fas fa-truck"></i> Shipping Address
                    </h3>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" id="same-as-billing" checked 
                                   style="margin-right: 8px;"
                                   onchange="toggleShippingAddress()">
                            <span style="color: #2c3e50;">Same as billing address</span>
                        </label>
                    </div>
                    
                    <div id="shipping-address-fields" style="display: none;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">First Name *</label>
                                <input type="text" name="shipping_address[first_name]" 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                       value="{{ old('shipping_address.first_name', $user ? explode(' ', $user->name)[0] : '') }}">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Last Name *</label>
                                <input type="text" name="shipping_address[last_name]" 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                       value="{{ old('shipping_address.last_name', $user ? implode(' ', array_slice(explode(' ', $user->name), 1)) : '') }}">
                            </div>
                        </div>
                        
                        <div style="margin-top: 15px;">
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Address *</label>
                            <input type="text" name="shipping_address[address]" 
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                   value="{{ old('shipping_address.address', '') }}">
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">City *</label>
                                <input type="text" name="shipping_address[city]" 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                       value="{{ old('shipping_address.city', '') }}">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">State *</label>
                                <input type="text" name="shipping_address[state]" 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                       value="{{ old('shipping_address.state', '') }}">
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">ZIP Code *</label>
                                <input type="text" name="shipping_address[zip_code]" 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                       value="{{ old('shipping_address.zip_code', '') }}">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Country *</label>
                                <input type="text" name="shipping_address[country]" 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"
                                       value="{{ old('shipping_address.country', 'USA') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="content-card" style="margin-bottom: 30px;">
                    <h3 style="margin-bottom: 20px; color: #2c3e50;">
                        <i class="fas fa-credit-card"></i> Payment Method
                    </h3>
                    
                    <div style="display: grid; gap: 10px;">
                        <label style="display: flex; align-items: center; padding: 15px; border: 1px solid #ddd; border-radius: 6px; cursor: pointer; background: white;">
                            <input type="radio" name="payment_method" value="cod" checked style="margin-right: 10px;">
                            <div>
                                <div style="font-weight: 600;">Cash on Delivery</div>
                                <div style="font-size: 14px; color: #7f8c8d;">Pay when you receive your order</div>
                            </div>
                        </label>
                        
                        <label style="display: flex; align-items: center; padding: 15px; border: 1px solid #ddd; border-radius: 6px; cursor: pointer; background: white;">
                            <input type="radio" name="payment_method" value="stripe" style="margin-right: 10px;">
                            <div>
                                <div style="font-weight: 600;">Credit Card (Stripe)</div>
                                <div style="font-size: 14px; color: #7f8c8d;">Pay securely with your credit card</div>
                            </div>
                        </label>
                        
                        <label style="display: flex; align-items: center; padding: 15px; border: 1px solid #ddd; border-radius: 6px; cursor: pointer; background: white;">
                            <input type="radio" name="payment_method" value="paypal" style="margin-right: 10px;">
                            <div>
                                <div style="font-weight: 600;">PayPal</div>
                                <div style="font-size: 14px; color: #7f8c8d;">Pay with your PayPal account</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="content-card">
                    <h3 style="margin-bottom: 20px; color: #2c3e50;">
                        <i class="fas fa-sticky-note"></i> Order Notes (Optional)
                    </h3>
                    <textarea name="notes" rows="4" 
                              style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; resize: vertical;"
                              placeholder="Any special instructions for your order...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div>
                <div class="content-card" style="position: sticky; top: 20px;">
                    <h3 style="margin-bottom: 20px; color: #2c3e50;">Order Summary</h3>
                    
                    <!-- Cart Items -->
                    <div style="margin-bottom: 20px;">
                        @foreach($cartItems as $item)
                            <div style="display: flex; align-items: center; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                                <div style="flex: 1;">
                                    <h4 style="margin: 0 0 5px 0; font-size: 14px; color: #2c3e50;">{{ $item->product->name }}</h4>
                                    <p style="margin: 0; font-size: 13px; color: #7f8c8d;">${{ number_format($item->price, 2) }} × {{ $item->quantity }}</p>
                                </div>
                                <div style="font-weight: 600; color: #2c3e50;">
                                    ${{ number_format($item->price * $item->quantity, 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Totals -->
                    <div style="border-top: 1px solid #eee; padding-top: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span style="color: #7f8c8d;">Subtotal:</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span style="color: #7f8c8d;">Shipping:</span>
                            <span>${{ number_format($shipping, 2) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span style="color: #7f8c8d;">Tax (8%):</span>
                            <span>${{ number_format($tax, 2) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; padding-top: 15px; border-top: 2px solid #3498db;">
                            <span style="font-weight: 700; color: #2c3e50; font-size: 18px;">Total:</span>
                            <span style="font-weight: 800; color: #e74c3c; font-size: 20px;">${{ number_format($total, 2) }}</span>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 16px;">
                            <i class="fas fa-lock"></i> Place Order
                        </button>
                        
                        <div style="margin-top: 15px; text-align: center;">
                            <a href="{{ route('cart.show') }}" style="color: #3498db; text-decoration: none;">
                                <i class="fas fa-arrow-left"></i> Back to Cart
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function toggleShippingAddress() {
    const checkbox = document.getElementById('same-as-billing');
    const shippingFields = document.getElementById('shipping-address-fields');
    const shippingInputs = shippingFields.querySelectorAll('input');
    
    if (checkbox.checked) {
        shippingFields.style.display = 'none';
        // Remove required attribute from shipping fields
        shippingInputs.forEach(input => input.removeAttribute('required'));
    } else {
        shippingFields.style.display = 'block';
        // Add required attribute to shipping fields
        shippingInputs.forEach(input => input.setAttribute('required', 'required'));
    }
}

// Handle form submission
document.getElementById('checkout-form').addEventListener('submit', function(e) {
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    
    // If same as billing is checked, copy billing address to shipping
    const sameAsBilling = document.getElementById('same-as-billing').checked;
    if (sameAsBilling) {
        const billingFields = {
            'first_name': 'billing_address[first_name]',
            'last_name': 'billing_address[last_name]',
            'address': 'billing_address[address]',
            'city': 'billing_address[city]',
            'state': 'billing_address[state]',
            'zip_code': 'billing_address[zip_code]',
            'country': 'billing_address[country]'
        };
        
        Object.keys(billingFields).forEach(field => {
            const billingInput = document.querySelector(`[name="${billingFields[field]}"]`);
            const shippingInput = document.createElement('input');
            shippingInput.type = 'hidden';
            shippingInput.name = `shipping_address[${field}]`;
            shippingInput.value = billingInput.value;
            e.target.appendChild(shippingInput);
        });
    }
});
</script>

<style>
.content-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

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

@media (max-width: 1024px) {
    #checkout-form > div:first-child {
        grid-template-columns: 1fr !important;
    }
}
</style>
@endsection
