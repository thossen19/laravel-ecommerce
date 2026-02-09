@extends('dashboard.admin')

@section('title', 'Orders Management')

@section('content')
<div class="content-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Orders Management</h2>
        <div style="display: flex; gap: 10px;">
            <select style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option>All Status</option>
                <option>Pending</option>
                <option>Processing</option>
                <option>Shipped</option>
                <option>Delivered</option>
                <option>Cancelled</option>
            </select>
        </div>
    </div>
    
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 12px; text-align: left; font-weight: 600;">Order ID</th>
                    <th style="padding: 12px; text-align: left; font-weight: 600;">Customer</th>
                    <th style="padding: 12px; text-align: left; font-weight: 600;">Total</th>
                    <th style="padding: 12px; text-align: left; font-weight: 600;">Status</th>
                    <th style="padding: 12px; text-align: left; font-weight: 600;">Date</th>
                    <th style="padding: 12px; text-align: center; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 12px; font-weight: 500;">#{{ $order->id }}</td>
                        <td style="padding: 12px;">
                            {{ $order->user ? $order->user->name : 'N/A' }}
                            <br>
                            <small style="color: #7f8c8d;">{{ $order->user ? $order->user->email : '' }}</small>
                        </td>
                        <td style="padding: 12px; font-weight: 600;">${{ number_format($order->total ?? 0, 2) }}</td>
                        <td style="padding: 12px;">
                            <span style="background: {{ 
                                $order->status == 'pending' ? '#f39c12' : 
                                ($order->status == 'processing' ? '#3498db' : 
                                ($order->status == 'shipped' ? '#9b59b6' : 
                                ($order->status == 'delivered' ? '#27ae60' : '#e74c3c'))) 
                            }}; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                {{ ucfirst($order->status ?? 'pending') }}
                            </span>
                        </td>
                        <td style="padding: 12px;">{{ $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}</td>
                        <td style="padding: 12px; text-align: center;">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="{{ route('admin.orders.show', $order) }}" 
                                   style="background: #3498db; color: white; padding: 6px 10px; border-radius: 4px; text-decoration: none; font-size: 12px;">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            style="background: #e74c3c; color: white; padding: 6px 10px; border-radius: 4px; border: none; cursor: pointer; font-size: 12px;"
                                            onclick="return confirm('Are you sure you want to delete this order?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 40px; text-align: center; color: #7f8c8d;">
                            No orders found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 20px; display: flex; justify-content: center;">
        {{ $orders->links() }}
    </div>
</div>
@endsection
