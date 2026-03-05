@extends('layouts.app')

 
    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
 
    
    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
@section('content')
<div class="login-wrapper">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1><i class="fas fa-sign-in-alt"></i> تسجيل الدخول</h1>
                 
            </div>
            
            <div class="login-body">
             
                
                @if ($errors->any())
                    <div class="errors">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @if (session('status'))
                    <div class="success-message">
                        {{ session('status') }}
                    </div>
                @endif
                
                <!-- نموذج تسجيل الدخول -->
                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf
                    <input type="hidden" name="resolution" id="resolution">
                    <input type="hidden" name="device_fingerprint_js" id="deviceFingerprint">
                    <input type="hidden" name="device_info" id="deviceInfo">
                    
                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> البريد الإلكتروني
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" 
                               required class="form-control" 
                               placeholder="أدخل بريدك الإلكتروني">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> كلمة المرور
                        </label>
                        <input id="password" type="password" name="password" required 
                               class="form-control" placeholder="أدخل كلمة المرور">
                    </div>
                    
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" name="remember" id="remember">
                            <label for="remember">تذكرني</label>
                        </div>
                        
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-password">
                                نسيت كلمة المرور؟
                            </a>
                        @endif
                    </div>
                    
                    <button type="submit" class="btn btn-primary" id="submitBtn"  >
                        سجل الدخول 
                    </button>
                </form>
                
                <div class="login-footer">
                    <p>ليس لديك حساب؟ 
                        <a href="{{ route('register') }}" class="register-link">
                            <i class="fas fa-user-plus"></i> أنشئ حساباً جديداً
                        </a>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="back-home">
            <a href="{{ url('/') }}">
                <i class="fas fa-home"></i> العودة إلى الصفحة الرئيسية
            </a>
        </div>
    </div>
</div>

<style>
    .login-wrapper {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 140px);
    }

    .login-container {
        width: 100%;
        max-width: 420px;
        padding: 20px;
    }
    
    .login-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    
    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    }
    
    .login-header {
        background: linear-gradient(135deg, var(--primary), #1a3a6b);
        color: white;
        padding: 30px 20px;
        text-align: center;
    }
    
    .login-header h1 {
        font-size: 1.8rem;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    
    .login-header p {
        opacity: 0.9;
        font-size: 0.95rem;
    }
    
    .login-body {
        padding: 30px;
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .form-control {
        width: 100%;
        padding: 14px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 16px;
        transition: all 0.3s;
        background: #fafafa;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    }
    
    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    
    .remember-me {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .remember-me input[type="checkbox"] {
        width: 18px;
        height: 18px;
    }
    
    .forgot-password {
        color: var(--primary);
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s;
    }
    
    .forgot-password:hover {
        color: #0d47a1;
        text-decoration: underline;
    }
    
    .login-container .btn {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    
    .login-container .btn-primary {
        background: linear-gradient(135deg, var(--secondary), #0a58ca);
        color: white;
    }
    
    .login-container .btn-primary:hover:not(:disabled) {
        background: linear-gradient(135deg, #0a58ca, #084298);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(10, 88, 202, 0.3);
    }
    
    .login-container .btn-primary:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }
    
    .login-footer {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #eee;
        text-align: center;
        font-size: 0.95rem;
        color: #666;
    }
    
    .register-link {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: color 0.3s;
    }
    
    .register-link:hover {
        color: #0d47a1;
        text-decoration: underline;
    }
    
    .errors {
        background: #fee;
        border: 1px solid #fcc;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        color: #c00;
    }
    
    .errors ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    
    .success-message {
        background: #dff0d8;
        border: 1px solid #d6e9c6;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        color: #3c763d;
    }
    
    .back-home {
        text-align: center;
        margin-top: 25px;
    }
    
    .back-home a {
        color: var(--primary);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        transition: color 0.3s;
    }
    
    .back-home a:hover {
        color: #0d47a1;
        text-decoration: underline;
    }
    
  
    
    .spinner {
        width: 20px;
        height: 20px;
        border: 3px solid #f3f3f3;
        border-top: 3px solid #3498db;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
 
 @endsection