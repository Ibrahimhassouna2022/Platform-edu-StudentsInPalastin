@extends('layouts.app')

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
 
    
@section('content')
<div class="register-wrapper">
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <h1>تسجيل طالب جديد</h1>
                <p>ستقوم بربط جهازك عند أول دخول للمنصة</p>
            </div>
            
            <div class="register-body">
                @if ($errors->any())
                    <div class="errors">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('register-save') }}">
                    @csrf
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">الاسم الأول *</label>
                            <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}" required class="form-control" placeholder="الاسم الأول">
                        </div>
                        
                        <div class="form-group">
                            <label for="last_name">اسم العائلة *</label>
                            <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" required class="form-control" placeholder="اسم العائلة">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">البريد الإلكتروني *</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-control" placeholder="example@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">رقم الهاتف *</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required class="form-control" placeholder="0599XXXXXX">
                    </div>
                    
                    <div class="form-group">
                        <label for="codeNumber">رقم الطالب (اختياري)</label>
                        <input id="codeNumber" type="number" name="codeNumber" value="{{ old('codeNumber') }}" class="form-control" placeholder="00125458">
                        <span class="input-hint">هذا الرقم يعطى لك من قبل الأستاذ فقط</span>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">كلمة المرور *</label>
                        <input id="password" type="password" name="password" required class="form-control" placeholder="كلمة مرور قوية (8 أحرف على الأقل)">
                    </div>
                    
                    <div class="form-group">
                        <label for="password_confirmation">تأكيد كلمة المرور *</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control" placeholder="أعد إدخال كلمة المرور">
                    </div>
                    
                    <div class="form-group">
                        <input type="checkbox" name="terms" id="terms" required>
                        <label for="terms" style="display: inline; margin-right: 5px;">
                            أوافق على شروط الاستخدام
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        تسجيل الطالب
                    </button>
                </form>
                
                <div class="register-footer">
                    <p>لديك حساب بالفعل؟ <a href="{{ route('login') }}">سجل دخولك هنا</a></p>
                </div>
            </div>
        </div>
        
        <div class="back-home">
            <a href="{{ url('/') }}">
                ← العودة إلى الصفحة الرئيسية
            </a>
        </div>
    </div>
</div>

<style>
    .register-wrapper {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 140px);
        padding: 20px;
        box-sizing: border-box;
    }

    .register-container {
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
    }
    
    .register-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .register-header {
        background: linear-gradient(135deg, #1a73e8, #1a3a6b);
        color: white;
        padding: 30px 20px;
        text-align: center;
    }
    
    .register-header h1 {
        font-size: 1.8rem;
        margin-bottom: 10px;
    }
    
    .register-header p {
        opacity: 0.9;
    }
    
    .register-body {
        padding: 30px;
    }
    
    .form-row {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }
    
    .form-row .form-group {
        flex: 1;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 16px;
        transition: border-color 0.3s;
        box-sizing: border-box;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #1a73e8;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    }
    
    .register-container .btn {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        background-color: #1a73e8;
        color: white;
        margin-top: 10px;
    }
    
    .register-container .btn-primary:hover {
        background-color: #0d47a1;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(26, 115, 232, 0.3);
    }
    
    .register-footer {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #eee;
        text-align: center;
        font-size: 14px;
        color: #666;
    }
    
    .register-footer a {
        color: #1a73e8;
        text-decoration: none;
        font-weight: 600;
    }
    
    .register-footer a:hover {
        text-decoration: underline;
        color: #0d47a1;
    }
    
    .errors {
        background: #fee;
        border: 1px solid #fcc;
        border-radius: 6px;
        padding: 15px;
        margin-bottom: 20px;
        color: #c00;
    }
    
    .errors ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    
    .back-home {
        text-align: center;
        margin-top: 20px;
    }
    
    .back-home a {
        color: #1a73e8;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-weight: 500;
        transition: color 0.3s;
    }
    
    .back-home a:hover {
        color: #0d47a1;
        text-decoration: underline;
    }
    
    .input-hint {
        font-size: 12px;
        color: #666;
        margin-top: 5px;
        display: block;
    }
    
    /* تحسينات للشاشات الصغيرة */
    @media (max-width: 768px) {
        .register-container {
            max-width: 100%;
            padding: 15px;
        }
        
        .register-body {
            padding: 20px;
        }
        
        .form-row {
            flex-direction: column;
            gap: 0;
        }
    }
</style>
@endsection