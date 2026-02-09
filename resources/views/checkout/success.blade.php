@extends('layouts.app')

@section('title', 'Order Successful')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="max-width: 600px; margin: 0 auto; text-align: center;">
        <!-- Success Message -->
        <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.1);">
            <div style="color: #27ae60; font-size: 64px; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <h2 style="color: #2c3e50; margin-bottom: 10px;">Order Placed Successfully!</h2>
            <p style="color: #7f8c8d; margin-bottom: 30px; font-size: 16px;">
                Thank you for your order. We've received it and will start processing it right away.
            </p>
            
            <!-- Order Details -->
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px; text-align: left;">
                <h3 style="margin-bottom: 15px; color: #2c3e50;">Order Details</h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <p style="margin: 0 0 5px 0; color: #7f8c8d; font-size: 14px;">Order Number:</p>
                        <p style="margin: 0; font-weight: 600; color: #2c3e50;">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p style="margin: 0 0 5px 0; color: #7f8c8d; font-size: 14px;">Total Amount:</p>
                        <p style="margin: 0; font-weight: 600; color: #e74c3c;">${{ number_format($order->total_amount, 2) }}</p>
                    </div>
                    <div>
                        <p style="margin: 0 0 5px 0; color: #7f8c8d; font-size: 14px;">Payment Status:</p>
                        <p style="margin: 0;">
                            @if($order->payment_status === 'paid')
                                <span style="background: #27ae60; color: white; padding: 2px 8px; border-radius: 4px; font-size: 12px;">Paid</span>
                            @else
                                <span style="background: #f39c12; color: white; padding: 2px 8px; border-radius: 4px; font-size: 12px;">Pending</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p style="margin: 0 0 5px 0; color: #7f8c8d; font-size: 14px;">Order Status:</p>
                        <p style="margin: 0;">
                            <span style="background: #3498db; color: white; padding: 2px 8px; border-radius: 4px; font-size: 12px;">{{ ucfirst($order->status) }}</span>
                        </p>
                    </div>
                </div>
                
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #dee2e6;">
                    <p style="margin: 0 0 5px 0; color: #7f8c8d; font-size: 14px;">Shipping Address:</p>
                    <p style="margin: 0; color: #2c3e50;">
                        {{ $order->shipping_address['first_name'] }} {{ $order->shipping_address['last_name'] }}<br>
                        {{ $order->shipping_address['address'] }}<br>
                        {{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['zip_code'] }}<br>
                        {{ $order->shipping_address['country'] }}
                    </p>
                </div>
            </div>
            
            <!-- Order Items -->
            <div style="background: white; border: 1px solid #dee2e6; border-radius: 8px; margin-bottom: 30px; text-align: left;">
                <div style="padding: 20px; border-bottom: 1px solid #dee2e6;">
                    <h3 style="margin: 0; color: #2c3e50;">Order Items</h3>
                </div>
                <div style="padding: 20px;">
                    @foreach($order->items as $item)
                        <div style="display: flex; align-items: center; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                            <div style="flex: 1;">
                                <h4 style="margin: 0 0 5px 0; font-size: 14px; color: #2c3e50;">{{ $item->product->name }}</h4>
                                <p style="margin: 0; font-size: 13px; color: #7f8c8d;">${{ number_format($item->price, 2) }} × {{ $item->quantity }}</p>
                            </div>
                            <div style="font-weight: 600; color: #2c3e50;">
                                ${{ number_format($item->total, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Next Steps -->
            <div style="background: #e8f5e8; padding: 20px; border-radius: 8px; margin-bottom: 30px; text-align: left;">
                <h3 style="margin-bottom: 15px; color: #27ae60;">What's Next?</h3>
                <ul style="margin: 0; padding-left: 20px; color: #2c3e50;">
                    <li style="margin-bottom: 8px;">You'll receive an email confirmation shortly</li>
                    <li style="margin-bottom: 8px;">We'll process your order within 1-2 business days</li>
                    <li style="margin-bottom: 8px;">You'll receive tracking information once your order ships</li>
                    <li>You can check your order status in your account dashboard</li>
                </ul>
            </div>
            
            <!-- Action Buttons -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-shopping-bag"></i> Continue Shopping
                </a>
                <a href="{{ route('dashboard.customer.orders') }}" class="btn btn-primary">
                    <i class="fas fa-list"></i> View Orders
                </a>
            </div>
        </div>
    </div>
</div>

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
    border: 2px solid;
    gap: 8px;
}

.btn-primary {
    background: #3498db !important;
    color: white !important;
    border-color: #3498db !important;
    box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
}

.btn-primary:hover {
    background: #2980b9 !important;
    border-color: #2980b9 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
}

.btn-outline-primary {
    background: transparent !important;
    color: #3498db !important;
    border-color: #3498db !important;
}

.btn-outline-primary:hover {
    background: #3498db !important;
    color: white !important;
    transform: translateY(-2px);
}

@media (max-width: 640px) {
    .container > div > div > div:last-child > div:last-child {
        grid-template-columns: 1fr !important;
    }
}
</style>
@endsection
