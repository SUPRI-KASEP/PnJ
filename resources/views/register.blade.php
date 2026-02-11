@extends('Layouts.app')
@section('title', 'Register')
@section('content')

<div class="register-container">
    <div class="register-wrapper">
        <div class="register-header">
            <div class="logo-placeholder">
                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="40" height="40" rx="8" fill="#3b82f6"/>
                    <path d="M20 12L26 18L20 24L14 18L20 12Z" fill="white"/>
                    <circle cx="20" cy="18" r="2" fill="#3b82f6"/>
                </svg>
            </div>
            <h1 class="register-title">Create Your Account</h1>
            <p class="register-subtitle">Join our platform and unlock exclusive features</p>
        </div>

        <form action="{{ route('register.post') }}" method="POST" id="registerForm" class="register-form">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="name" class="form-label">
                        <span>Full Name</span>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input type="text" id="name" name="name" class="form-input" 
                               placeholder="John Doe" value="{{ old('name') }}" required>
                    </div>
                    @error('name') 
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">
                        <span>Email Address</span>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </svg>
                        </span>
                        <input type="email" id="email" name="email" class="form-input" 
                               placeholder="john@example.com" value="{{ old('email') }}" required>
                    </div>
                    @error('email') 
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password" class="form-label">
                        <span>Password</span>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" class="form-input" 
                               placeholder="••••••••" required>
                        <button type="button" class="password-toggle" data-target="password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    @error('password') 
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    <div class="password-strength">
                        <div class="strength-bar"></div>
                        <div class="strength-bar"></div>
                        <div class="strength-bar"></div>
                        <div class="strength-bar"></div>
                        <span class="strength-text">Password strength: <span id="strengthText">None</span></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <span>Confirm Password</span>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </span>
                        <input type="password" id="password_confirmation" name="password_confirmation" 
                               class="form-input" placeholder="••••••••" required>
                        <button type="button" class="password-toggle" data-target="password_confirmation">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="role" class="form-label">
                    <span>Register as</span>
                    <span class="required">*</span>
                </label>
                <div class="role-selector">
                    <div class="role-option" data-value="applicant">
                        <div class="role-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <div class="role-info">
                            <div class="role-title">Applicant</div>
                            <div class="role-desc">Looking for job opportunities</div>
                        </div>
                        <div class="role-check">
                            <div class="check-circle"></div>
                        </div>
                    </div>
                    
                    <div class="role-option" data-value="recruitment">
                        <div class="role-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                            </svg>
                        </div>
                        <div class="role-info">
                            <div class="role-title">Recruitment</div>
                            <div class="role-desc">Hiring for your company</div>
                        </div>
                        <div class="role-check">
                            <div class="check-circle"></div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="role" name="role" value="{{ old('role', 'applicant') }}">
                @error('role') 
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div id="recruitmentFields" class="recruitment-fields" style="display: {{ old('role') == 'recruitment' ? 'block' : 'none' }};">
                <div class="section-title">
                    <span>Company Information</span>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="company_name" class="form-label">Company Name</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                    <path d="M16 2v4"></path>
                                    <path d="M8 2v4"></path>
                                    <path d="M3 10h18"></path>
                                </svg>
                            </span>
                            <input type="text" id="company_name" name="company_name" class="form-input" 
                                   placeholder="Your Company Name" value="{{ old('company_name') }}">
                        </div>
                        @error('company_name') 
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="company_address" class="form-label">Company Address</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </span>
                            <input type="text" id="company_address" name="company_address" class="form-input" 
                                   placeholder="123 Main St, City, Country" value="{{ old('company_address') }}">
                        </div>
                        @error('company_address') 
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group terms-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="terms" required>
                    <span class="checkbox-custom"></span>
                    <span class="checkbox-text">
                        I agree to the <a href="#" class="terms-link">Terms of Service</a> and 
                        <a href="#" class="terms-link">Privacy Policy</a>
                    </span>
                </label>
                @error('terms') 
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="register-button">
                <span class="button-text">Create Account</span>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </button>

            <div class="login-link">
                Already have an account? 
                <a href="{{ route('login') }}" class="login-link-text">
                    Sign in here
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>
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
    
    .register-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding: 24px;
    }
    
    .register-wrapper {
        width: 100%;
        max-width: 800px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    
    .register-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        padding: 40px;
        text-align: center;
    }
    
    .logo-placeholder {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        margin-bottom: 20px;
    }
    
    .register-title {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .register-subtitle {
        font-size: 16px;
        opacity: 0.9;
        font-weight: 400;
    }
    
    .register-form {
        padding: 40px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }
    
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }
    
    .form-group {
        margin-bottom: 24px;
    }
    
    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #334155;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .required {
        color: #ef4444;
    }
    
    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    
    .input-icon {
        position: absolute;
        left: 16px;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .form-input {
        width: 100%;
        padding: 14px 16px 14px 48px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 15px;
        color: #334155;
        transition: all 0.3s ease;
        background: white;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    
    .form-input::placeholder {
        color: #94a3b8;
    }
    
    .password-toggle {
        position: absolute;
        right: 16px;
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 4px;
        transition: color 0.2s;
    }
    
    .password-toggle:hover {
        color: #3b82f6;
    }
    
    .password-strength {
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .strength-bar {
        flex: 1;
        height: 4px;
        background: #e2e8f0;
        border-radius: 2px;
        transition: all 0.3s ease;
    }
    
    .strength-text {
        font-size: 12px;
        color: #64748b;
        white-space: nowrap;
    }
    
    #strengthText {
        font-weight: 600;
    }
    
    .role-selector {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-top: 8px;
    }
    
    @media (max-width: 640px) {
        .role-selector {
            grid-template-columns: 1fr;
        }
    }
    
    .role-option {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
    }
    
    .role-option:hover {
        border-color: #cbd5e1;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
    
    .role-option.active {
        border-color: #3b82f6;
        background: rgba(59, 130, 246, 0.05);
    }
    
    .role-icon {
        width: 48px;
        height: 48px;
        background: #f1f5f9;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #3b82f6;
    }
    
    .role-info {
        flex: 1;
    }
    
    .role-title {
        font-weight: 600;
        color: #334155;
        margin-bottom: 4px;
    }
    
    .role-desc {
        font-size: 12px;
        color: #64748b;
    }
    
    .role-check {
        width: 24px;
        height: 24px;
        border: 2px solid #e2e8f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .role-option.active .role-check {
        border-color: #3b82f6;
        background: #3b82f6;
    }
    
    .check-circle {
        width: 12px;
        height: 12px;
        background: white;
        border-radius: 50%;
        opacity: 0;
        transition: opacity 0.2s;
    }
    
    .role-option.active .check-circle {
        opacity: 1;
    }
    
    .recruitment-fields {
        margin-top: 32px;
        padding: 24px;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .terms-group {
        margin-top: 32px;
        margin-bottom: 32px;
    }
    
    .checkbox-label {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        color: #334155;
        font-size: 14px;
    }
    
    .checkbox-label input {
        display: none;
    }
    
    .checkbox-custom {
        width: 20px;
        height: 20px;
        border: 2px solid #cbd5e1;
        border-radius: 6px;
        margin-top: 2px;
        flex-shrink: 0;
        transition: all 0.2s;
        position: relative;
    }
    
    .checkbox-label input:checked + .checkbox-custom {
        background: #3b82f6;
        border-color: #3b82f6;
    }
    
    .checkbox-label input:checked + .checkbox-custom::after {
        content: '';
        position: absolute;
        left: 6px;
        top: 2px;
        width: 5px;
        height: 10px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }
    
    .checkbox-text {
        flex: 1;
        line-height: 1.5;
    }
    
    .terms-link {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 500;
    }
    
    .terms-link:hover {
        text-decoration: underline;
    }
    
    .register-button {
        width: 100%;
        padding: 18px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 24px;
    }
    
    .register-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    }
    
    .register-button:active {
        transform: translateY(0);
    }
    
    .login-link {
        text-align: center;
        font-size: 15px;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .login-link-text {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: gap 0.2s;
    }
    
    .login-link-text:hover {
        gap: 10px;
        text-decoration: underline;
    }
    
    .error-message {
        color: #ef4444;
        font-size: 13px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .error-message::before {
        content: '⚠';
        font-size: 12px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Role selection
        const roleOptions = document.querySelectorAll('.role-option');
        const roleInput = document.getElementById('role');
        const recruitmentFields = document.getElementById('recruitmentFields');
        
        function updateRoleSelection(selectedValue) {
            roleOptions.forEach(option => {
                if (option.dataset.value === selectedValue) {
                    option.classList.add('active');
                } else {
                    option.classList.remove('active');
                }
            });
            
            roleInput.value = selectedValue;
            
            if (selectedValue === 'recruitment') {
                recruitmentFields.style.display = 'block';
            } else {
                recruitmentFields.style.display = 'none';
            }
        }
        
        roleOptions.forEach(option => {
            option.addEventListener('click', function() {
                updateRoleSelection(this.dataset.value);
            });
        });
        
        // Initialize with saved value or default
        updateRoleSelection(roleInput.value || 'applicant');
        
        // Password toggle functionality
        document.querySelectorAll('.password-toggle').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const targetId = this.dataset.target;
                const passwordInput = document.getElementById(targetId);
                const icon = this.querySelector('svg');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.innerHTML = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>`;
                } else {
                    passwordInput.type = 'password';
                    icon.innerHTML = `<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle>`;
                }
            });
        });
        
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthBars = document.querySelectorAll('.strength-bar');
        const strengthText = document.getElementById('strengthText');
        
        function checkPasswordStrength(password) {
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            return strength;
        }
        
        function updateStrengthIndicator(strength) {
            const colors = ['#ef4444', '#f97316', '#eab308', '#22c55e'];
            const texts = ['Weak', 'Fair', 'Good', 'Strong'];
            
            strengthBars.forEach((bar, index) => {
                if (index < strength) {
                    bar.style.backgroundColor = colors[strength - 1];
                } else {
                    bar.style.backgroundColor = '#e2e8f0';
                }
            });
            
            strengthText.textContent = texts[strength - 1] || 'None';
            strengthText.style.color = colors[strength - 1] || '#64748b';
        }
        
        passwordInput.addEventListener('input', function() {
            const strength = checkPasswordStrength(this.value);
            updateStrengthIndicator(strength);
        });
        
        // Form validation
        const form = document.getElementById('registerForm');
        const passwordConfirmInput = document.getElementById('password_confirmation');
        
        function validateForm() {
            let isValid = true;
            
            // Check if passwords match
            if (passwordInput.value !== passwordConfirmInput.value) {
                passwordConfirmInput.style.borderColor = '#ef4444';
                isValid = false;
            } else {
                passwordConfirmInput.style.borderColor = '#e2e8f0';
            }
            
            // Check terms agreement
            const termsCheckbox = document.querySelector('input[name="terms"]');
            if (!termsCheckbox.checked) {
                termsCheckbox.parentElement.style.color = '#ef4444';
                isValid = false;
            } else {
                termsCheckbox.parentElement.style.color = '#334155';
            }
            
            return isValid;
        }
        
        form.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                alert('Please fix the errors in the form before submitting.');
            }
        });
        
        // Auto-focus first empty field
        const fields = [
            document.getElementById('name'),
            document.getElementById('email'),
            document.getElementById('password')
        ];
        
        for (let field of fields) {
            if (field && !field.value.trim()) {
                field.focus();
                break;
            }
        }
    });
</script>

@endsection