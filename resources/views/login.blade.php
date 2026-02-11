@extends('Layouts.app')
@section('title', 'Login')
@section('content')
<div class="login-container">
    <div class="login-wrapper">
        <div class="login-header">
            <h1 class="login-title">Welcome Back</h1>
            <p class="login-subtitle">Please enter your credentials to access your account</p>
        </div>
        
        <form class="login-form" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-input @error('email') is-invalid @enderror" 
                       placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="password-input-wrapper">
                    <input type="password" id="password" name="password" 
                           class="form-input @error('password') is-invalid @enderror" 
                           placeholder="Enter your password" required>
                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="eye-icon">👁️</i>
                    </button>
                </div>
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-options">
                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">Remember me</label>
                </div>
                <a href="#" class="forgot-password">Forgot password?</a>
            </div>
            
            <button type="submit" class="login-button">Sign In</button>
            
            <div class="divider">
                <span>Or continue with</span>
            </div>
            
            <div class="social-login">
                <button type="button" class="social-button google">
                    <i class="social-icon">G</i>
                    <span>Google</span>
                </button>
                <button type="button" class="social-button github">
                    <i class="social-icon">Fb</i>
                    <span>Facebook</span>
                </button>
            </div>
            
            <div class="signup-link">
                Don't have an account? <a href="{{ route('register') }}">Sign up</a>
            </div>
        </form>
    </div>
</div>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }
    
    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8fafc;
        padding: 20px;
    }
    
    .login-wrapper {
        width: 100%;
        max-width: 420px;
        background-color: white;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        padding: 40px;
        border: 1px solid #e2e8f0;
    }
    
    .login-header {
        text-align: center;
        margin-bottom: 32px;
    }
    
    .login-title {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }
    
    .login-subtitle {
        color: #64748b;
        font-size: 15px;
        line-height: 1.5;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #334155;
        font-size: 14px;
    }
    
    .form-input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.2s;
        background-color: #f8fafc;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #3b82f6;
        background-color: white;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-input.is-invalid {
        border-color: #ef4444;
    }
    
    .password-input-wrapper {
        position: relative;
    }
    
    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: #64748b;
        padding: 4px;
        font-size: 18px;
    }
    
    .error-message {
        color: #ef4444;
        font-size: 13px;
        margin-top: 6px;
    }
    
    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        font-size: 14px;
    }
    
    .remember-me {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .remember-me input {
        width: 16px;
        height: 16px;
        accent-color: #3b82f6;
    }
    
    .forgot-password {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 500;
    }
    
    .forgot-password:hover {
        text-decoration: underline;
    }
    
    .login-button {
        width: 100%;
        padding: 14px;
        background-color: #3b82f6;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
        margin-bottom: 24px;
    }
    
    .login-button:hover {
        background-color: #2563eb;
    }
    
    .divider {
        display: flex;
        align-items: center;
        margin-bottom: 24px;
        color: #64748b;
        font-size: 14px;
    }
    
    .divider::before,
    .divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background-color: #e2e8f0;
    }
    
    .divider span {
        padding: 0 16px;
    }
    
    .social-login {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
    }
    
    .social-button {
        flex: 1;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background-color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .social-button:hover {
        background-color: #f8fafc;
        border-color: #94a3b8;
    }
    
    .social-button.google {
        color: #334155;
    }
    
    .social-button.github {
        color: #334155;
    }
    
    .social-icon {
        font-weight: 700;
        font-size: 16px;
    }
    
    .signup-link {
        text-align: center;
        font-size: 14px;
        color: #64748b;
    }
    
    .signup-link a {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 500;
        margin-left: 4px;
    }
    
    .signup-link a:hover {
        text-decoration: underline;
    }
    
    /* Responsive adjustments */
    @media (max-width: 480px) {
        .login-wrapper {
            padding: 28px 24px;
        }
        
        .social-login {
            flex-direction: column;
        }
        
        .form-options {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.querySelector('.eye-icon').textContent = type === 'password' ? '👁️' : '🙈';
            });
        }
        
        // Form validation
        const loginForm = document.querySelector('.login-form');
        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                const email = document.getElementById('email');
                const password = document.getElementById('password');
                
                // Basic validation
                if (!email.value.trim()) {
                    e.preventDefault();
                    alert('Please enter your email address');
                    email.focus();
                    return;
                }
                
                if (!password.value.trim()) {
                    e.preventDefault();
                    alert('Please enter your password');
                    password.focus();
                    return;
                }
                
                // Email format validation
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email.value.trim())) {
                    e.preventDefault();
                    alert('Please enter a valid email address');
                    email.focus();
                    return;
                }
            });
        }
        
        // Auto-focus on email input
        const emailInput = document.getElementById('email');
        if (emailInput && !emailInput.value) {
            emailInput.focus();
        }
    });
</script>
@endsection