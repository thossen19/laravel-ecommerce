@extends('dashboard.admin')

@section('title', 'Edit Product')

@section('content')
<div class="content-card">
    <h2>Edit Product: {{ $product->name }}</h2>
    
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                @error('name')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="price">Price *</label>
                <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                @error('price')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="stock_quantity">Stock Quantity *</label>
                <input type="number" id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" required
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                @error('stock_quantity')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="image">Product Image</label>
                <input type="file" id="image" name="image" accept="image/*"
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
                       onchange="previewImage(event)">
                @if($product->image)
                    <div style="margin-top: 10px;">
                        <small style="color: #7f8c8d;">Current image:</small><br>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                             style="width: 100px; height: 100px; object-fit: cover; border-radius: 4px; margin-top: 5px; cursor: pointer;"
                             onclick="window.open('{{ asset('storage/' . $product->image) }}', '_blank')"
                             onerror="this.onerror=null; this.src='https://via.placeholder.com/100x100/f8f9fa/7f8c8d?text=No+Image';">
                    </div>
                @endif
                <div id="imagePreview" style="margin-top: 10px; display: none;">
                    <small style="color: #7f8c8d;">New image preview:</small><br>
                    <img id="previewImg" src="" alt="Image preview" 
                         style="width: 150px; height: 150px; object-fit: cover; border-radius: 4px; margin-top: 5px;">
                </div>
                @error('image')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="description">Description *</label>
                <textarea id="description" name="description" rows="4" required
                          style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group" style="grid-column: 1 / -1;">
                <label>Categories *</label>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px; margin-top: 8px;">
                    @foreach($categories as $category)
                        <label style="display: flex; align-items: center; cursor: pointer; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}" 
                                   {{ old('categories', $product->categories->pluck('id')->toArray()) && in_array($category->id, old('categories', $product->categories->pluck('id')->toArray())) ? 'checked' : '' }}
                                   style="margin-right: 8px;">
                            {{ $category->name }}
                        </label>
                    @endforeach
                </div>
                @error('categories')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <div style="margin: 20px 0;">
            <label style="display: flex; align-items: center; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}
                       style="margin-right: 8px;">
                Active
            </label>
        </div>
        
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-danger" style="background: #95a5a6;">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
}
</script>
@endsection
