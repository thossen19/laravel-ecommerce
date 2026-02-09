@extends('dashboard.admin')

@section('title', 'Order Details')

@section('content')
<div class="content-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Order #{{ $order->id }} Details</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-danger" style="background: #95a5a6;">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
        <!-- Customer Information -->
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
            <h3 style="margin-bottom: 15px; color: #2c3e50;">Customer Information</h3>
            <p><strong>Name:</strong> {{ $order->user ? $order->user->name : 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $order->user ? $order->user->email : 'N/A' }}</p>
            <p><strong>Phone:</strong> {{ $order->user ? $order->user->phone : 'N/A' }}</p>
        </div>

        <!-- Order Information -->
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
            <h3 style="margin-bottom: 15px; color: #2c3e50;">Order Information</h3>
            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
            <p><strong>Date:</strong> {{ $order->created_at ? $order->created_at->format('M d, Y H:i') : 'N/A' }}</p>
            <p><strong>Total:</strong> ${{ number_format($order->total ?? 0, 2) }}</p>
        </div>
    </div>

    <!-- Update Status -->
    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
        <h3 style="margin-bottom: 15px; color: #2c3e50;">Update Order Status</h3>
        <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" style="display: flex; gap: 10px; align-items: center;">
            @csrf
            <select name="status" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; flex: 1;">
                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Status
            </button>
        </form>
    </div>

    <!-- Order Items -->
    <div>
        <h3 style="margin-bottom: 15px; color: #2c3e50;">Order Items</h3>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white;">
                <thead>
                    <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Product</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Quantity</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Price</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($order->items) && $order->items->count() > 0)
                        @foreach($order->items as $item)
                            <tr style="border-bottom: 1px solid #dee2e6;">
                                <td style="padding: 12px;">
                                    {{ $item->product ? $item->product->name : 'Product deleted' }}
                                </td>
                                <td style="padding: 12px;">{{ $item->quantity ?? 1 }}</td>
                                <td style="padding: 12px;">${{ number_format($item->price ?? 0, 2) }}</td>
                                <td style="padding: 12px; font-weight: 600;">
                                    ${{ number_format(($item->price ?? 0) * ($item->quantity ?? 1), 2) }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" style="padding: 40px; text-align: center; color: #7f8c8d;">
                                No items found for this order.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
