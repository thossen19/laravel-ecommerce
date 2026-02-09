@extends('dashboard.admin')

@section('title', 'Products Management')

@section('content')
<div class="content-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Products Management</h2>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Product
        </a>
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
                    <th style="padding: 12px; text-align: left; font-weight: 600;">ID</th>
                    <th style="padding: 12px; text-align: left; font-weight: 600;">Image</th>
                    <th style="padding: 12px; text-align: left; font-weight: 600;">Name</th>
                    <th style="padding: 12px; text-align: left; font-weight: 600;">Category</th>
                    <th style="padding: 12px; text-align: left; font-weight: 600;">Price</th>
                    <th style="padding: 12px; text-align: left; font-weight: 600;">Stock</th>
                    <th style="padding: 12px; text-align: left; font-weight: 600;">Status</th>
                    <th style="padding: 12px; text-align: center; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 12px;">{{ $product->id }}</td>
                        <td style="padding: 12px;">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; cursor: pointer;"
                                     onclick="window.open('{{ asset('storage/' . $product->image) }}', '_blank')"
                                     onerror="this.onerror=null; this.src='https://via.placeholder.com/50x50/f8f9fa/7f8c8d?text=No+Image';">
                            @else
                                <div style="width: 50px; height: 50px; background: #f8f9fa; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #7f8c8d;">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                        </td>
                        <td style="padding: 12px; font-weight: 500;">{{ $product->name }}</td>
                        <td style="padding: 12px;">
                            @if($product->categories && $product->categories->count() > 0)
                                @foreach($product->categories as $category)
                                    <span style="background: #3498db; color: white; padding: 2px 6px; border-radius: 3px; font-size: 11px; margin-right: 4px;">
                                        {{ $category->name }}
                                    </span>
                                @endforeach
                            @else
                                <span style="color: #7f8c8d;">No categories</span>
                            @endif
                        </td>
                        <td style="padding: 12px; font-weight: 600;">${{ number_format($product->price, 2) }}</td>
                        <td style="padding: 12px;">
                            <span style="background: {{ $product->stock_quantity > 10 ? '#27ae60' : ($product->stock_quantity > 0 ? '#f39c12' : '#e74c3c') }}; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                {{ $product->stock_quantity }} in stock
                            </span>
                        </td>
                        <td style="padding: 12px;">
                            @if($product->is_active)
                                <span style="background: #27ae60; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                    Active
                                </span>
                            @else
                                <span style="background: #e74c3c; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td style="padding: 12px; text-align: center;">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="{{ route('admin.products.edit', $product) }}" 
                                   style="background: #3498db; color: white; padding: 6px 10px; border-radius: 4px; text-decoration: none; font-size: 12px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.toggle', $product) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" 
                                            style="background: {{ $product->is_active ? '#f39c12' : '#27ae60' }}; color: white; padding: 6px 10px; border-radius: 4px; border: none; cursor: pointer; font-size: 12px;"
                                            onclick="return confirm('Are you sure you want to {{ $product->is_active ? 'deactivate' : 'activate' }} this product?')">
                                        <i class="fas fa-power-off"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            style="background: #e74c3c; color: white; padding: 6px 10px; border-radius: 4px; border: none; cursor: pointer; font-size: 12px;"
                                            onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="padding: 40px; text-align: center; color: #7f8c8d;">
                            No products found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 20px; display: flex; justify-content: center;">
        {{ $products->links() }}
    </div>
</div>
@endsection
