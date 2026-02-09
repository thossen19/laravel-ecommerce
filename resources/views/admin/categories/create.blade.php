@extends('dashboard.admin')

@section('title', 'Create Category')

@section('content')
<div class="content-card">
    <h2>Create New Category</h2>
    
    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="name">Category Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                @error('name')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="icon">Font Awesome Icon</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon') }}" placeholder="e.g., fas fa-home"
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                <small style="color: #7f8c8d; font-size: 12px; display: block; margin-top: 4px;">Enter Font Awesome 5 icon class (e.g., fas fa-home, fas fa-shopping-cart)</small>
                @error('icon')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="icon_color">Icon Color</label>
                <input type="text" id="icon_color" name="icon_color" value="{{ old('icon_color') }}" placeholder="e.g., #3498db or blue"
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                <small style="color: #7f8c8d; font-size: 12px; display: block; margin-top: 4px;">Enter color name or hex code (e.g., blue, #3498db)</small>
                @error('icon_color')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="is_active">Status</label>
                <div style="display: flex; align-items: center; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #f8f9fa;">
                    <input type="checkbox" id="is_active" name="is_active" value="1" checked
                           style="margin-right: 8px;">
                    <label for="is_active" style="margin: 0; cursor: pointer;">Active</label>
                </div>
                @error('is_active')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Optional category description..."
                          style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">{{ old('description') }}</textarea>
                @error('description')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <!-- Category Guidelines -->
        <div style="margin: 30px 0; padding: 20px; background: #e3f2fd; border-radius: 8px; border-left: 4px solid #3498db;">
            <h3 style="margin-bottom: 15px; color: #1976d2;">Category Guidelines</h3>
            <ul style="margin: 0; padding-left: 20px; color: #424242;">
                <li style="margin-bottom: 8px;">Use descriptive and clear category names</li>
                <li style="margin-bottom: 8px;">Keep category names concise (under 50 characters)</li>
                <li style="margin-bottom: 8px;">Use proper capitalization (e.g., "Electronics" not "electronics")</li>
                <li style="margin-bottom: 8px;">Consider how categories will be organized hierarchically</li>
                <li>Categories can be activated/deactivated at any time</li>
            </ul>
        </div>
        
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Create Category
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-danger" style="background: #95a5a6;">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection
