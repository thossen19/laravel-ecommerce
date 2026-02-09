@extends('dashboard.admin')

@section('title', 'Edit Category')

@section('content')
<div class="content-card">
    <h2>Edit Category: {{ $category->name }}</h2>
    
    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="name">Category Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                @error('name')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="icon">Font Awesome Icon</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $category->icon) }}" placeholder="e.g., fas fa-home"
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                <small style="color: #7f8c8d; font-size: 12px; display: block; margin-top: 4px;">Enter Font Awesome 5 icon class (e.g., fas fa-home, fas fa-shopping-cart)</small>
                @error('icon')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="icon_color">Icon Color</label>
                <input type="text" id="icon_color" name="icon_color" value="{{ old('icon_color', $category->icon_color) }}" placeholder="e.g., #3498db or blue"
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                <small style="color: #7f8c8d; font-size: 12px; display: block; margin-top: 4px;">Enter color name or hex code (e.g., blue, #3498db)</small>
                @error('icon_color')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="is_active">Status</label>
                <div style="display: flex; align-items: center; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #f8f9fa;">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }}
                           style="margin-right: 8px;">
                    <label for="is_active" style="margin: 0; cursor: pointer;">Active</label>
                </div>
                @error('is_active')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"
                          style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <!-- Category Statistics -->
        <div style="margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 8px;">
            <h3 style="margin-bottom: 15px; color: #2c3e50;">Category Statistics</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                <div style="text-align: center; padding: 15px; background: white; border-radius: 6px;">
                    <div style="font-size: 2rem; font-weight: bold; color: #3498db;">{{ $category->products_count ?? 0 }}</div>
                    <div style="color: #7f8c8d; font-size: 14px;">Total Products</div>
                </div>
                <div style="text-align: center; padding: 15px; background: white; border-radius: 6px;">
                    <div style="font-size: 2rem; font-weight: bold; color: #27ae60;">{{ $category->is_active ? 'Active' : 'Inactive' }}</div>
                    <div style="color: #7f8c8d; font-size: 14px;">Current Status</div>
                </div>
                <div style="text-align: center; padding: 15px; background: white; border-radius: 6px;">
                    <div style="font-size: 2rem; font-weight: bold; color: #f39c12;">{{ $category->created_at ? $category->created_at->format('M d, Y') : 'N/A' }}</div>
                    <div style="color: #7f8c8d; font-size: 14px;">Created Date</div>
                </div>
            </div>
        </div>
        
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Category
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-danger" style="background: #95a5a6;">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection
