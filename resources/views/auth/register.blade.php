<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - {{ config('app.name', 'LaraCom') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2c3e50 !important;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        .register-container {
            background: white !important;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            margin: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 700px;
        }
        
        .register-left {
            background: linear-gradient(135deg, #e74c3c, #c0392b) !important;
            color: white !important;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        
        .register-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
            pointer-events: none;
        }
        
        .register-left h2 {
            font-size: 36px !important;
            font-weight: 800 !important;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        
        .register-left p {
            font-size: 18px;
            opacity: 0.95;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
            line-height: 1.6;
        }
        
        .register-benefits {
            list-style: none;
            position: relative;
            z-index: 1;
        }
        
        .register-benefits li {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
            font-size: 16px;
        }
        
        .register-benefits i {
            margin-right: 12px;
            font-size: 18px;
            color: #f39c12 !important;
        }
        
        .register-right {
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .register-header h1 {
            font-size: 32px !important;
            font-weight: 800 !important;
            color: #2c3e50 !important;
            margin-bottom: 12px;
        }
        
        .register-header p {
            color: #7f8c8d !important;
            font-size: 16px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50 !important;
            font-size: 14px;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #e74c3c;
            background: white;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
        }
        
        .form-group input::placeholder {
            color: #95a5a6;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        
        .btn {
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: none;
            width: 100%;
            text-align: center;
        }
        
        .btn-primary {
            background: #e74c3c !important;
            color: white !important;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }
        
        .btn-primary:hover {
            background: #c0392b !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d !important;
            color: white !important;
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
            margin-top: 12px;
        }
        
        .btn-secondary:hover {
            background: #5a6268 !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
        }
        
        .form-footer {
            text-align: center;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #e9ecef;
        }
        
        .form-footer p {
            color: #7f8c8d !important;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .form-footer a {
            color: #e74c3c !important;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .form-footer a:hover {
            color: #c0392b !important;
            text-decoration: underline;
        }
        
        .alert {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .errors {
            background: #f8d7da;
            color: #721c24;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            border: 1px solid #f5c6cb;
        }
        
        .errors ul {
            margin: 0;
            padding-left: 20px;
        }
        
        .errors li {
            margin-bottom: 4px;
        }
        
        .password-strength {
            margin-top: 8px;
            font-size: 12px;
            color: #7f8c8d;
        }
        
        .password-strength.weak {
            color: #e74c3c;
        }
        
        .password-strength.medium {
            color: #f39c12;
        }
        
        .password-strength.strong {
            color: #27ae60;
        }
        
        @media (max-width: 768px) {
            .register-container {
                grid-template-columns: 1fr;
                max-width: 400px;
            }
            
            .register-left {
                display: none;
            }
            
            .register-right {
                padding: 40px 30px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .register-header h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-left">
            <h2>Join {{ config('app.name', 'LaraCom') }}!</h2>
            <p>Create your account and start enjoying amazing shopping experience.</p>
            <ul class="register-benefits">
                <li><i class="fas fa-gift"></i> Exclusive member deals</li>
                <li><i class="fas fa-truck"></i> Free shipping on orders over $50</li>
                <li><i class="fas fa-heart"></i> Save your favorite items</li>
                <li><i class="fas fa-bell"></i> Early access to sales</li>
                <li><i class="fas fa-star"></i> Earn reward points</li>
            </ul>
        </div>
        
        <div class="register-right">
            <div class="register-header">
                <h1>Create Account</h1>
                <p>Fill in the details below to get started</p>
            </div>
            
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form method="POST" action="{{ route('register.submit') }}">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" 
                               placeholder="Enter your full name" required autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" 
                               placeholder="(Optional) Enter your phone">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" 
                           placeholder="Enter your email address" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" 
                           placeholder="Create a strong password" required>
                    <div class="password-strength" id="password-strength">
                        Password must be at least 8 characters long
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" 
                           placeholder="Confirm your password" required>
                </div>
                
                <div class="form-group">
                    <label for="role">Account Type</label>
                    <select id="role" name="role" style="width: 100%; padding: 14px 16px; border: 2px solid #e9ecef; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                        <option value="customer" selected>Customer - Shop and purchase products</option>
                        <option value="seller">Seller - Sell and manage products</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
                
                <a href="/" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </form>
            
            <div class="form-footer">
                <p>Already have an account? <a href="{{ route('login') }}">Sign in here</a></p>
                <p>By creating an account, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></p>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const passwordStrength = document.getElementById('password-strength');
            
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = '';
                let className = '';
                
                if (password.length < 8) {
                    strength = 'Password must be at least 8 characters long';
                    className = 'weak';
                } else if (password.length < 12) {
                    strength = 'Medium strength password';
                    className = 'medium';
                } else {
                    strength = 'Strong password';
                    className = 'strong';
                }
                
                passwordStrength.textContent = strength;
                passwordStrength.className = 'password-strength ' + className;
            });
        });
    </script>
</body>
</html>
