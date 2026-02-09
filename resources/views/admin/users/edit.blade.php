@extends('dashboard.admin')

@section('title', 'Edit User')

@section('content')
<div class="content-card">
    <h2>Edit User: {{ $user->name }}</h2>
    
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="name">Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                @error('name')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                @error('email')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password">New Password (leave blank to keep current)</label>
                <input type="password" id="password" name="password"
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                @error('password')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password_confirmation">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                @error('password_confirmation')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                @error('phone')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label>Roles *</label>
                <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                    @foreach($roles as $role)
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" name="roles[]" value="{{ $role->name }}" 
                                   {{ old('roles', $user->roles->pluck('name')->toArray()) && in_array($role->name, old('roles', $user->roles->pluck('name')->toArray())) ? 'checked' : '' }}
                                   style="margin-right: 8px;">
                            {{ ucfirst($role->name) }}
                        </label>
                    @endforeach
                </div>
                @error('roles')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <div style="margin: 20px 0;">
            <label style="display: flex; align-items: center; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }}
                       style="margin-right: 8px;">
                Active
            </label>
        </div>
        
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update User
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-danger" style="background: #95a5a6;">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection
