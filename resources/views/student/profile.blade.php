@extends('layouts.app')

@push('style')
   <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   <style>
       
        .bg-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            background: var(--primary);
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            top: -150px;
            right: -150px;
            animation: float 20s infinite ease-in-out;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            bottom: -100px;
            left: -100px;
            animation: float 25s infinite ease-in-out reverse;
        }

        .shape-3 {
            width: 200px;
            height: 200px;
            top: 40%;
            left: 10%;
            animation: float 30s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) scale(1);
            }
            50% {
                transform: translateY(-20px) scale(1.05);
            }
        }

        /* الحاوية الرئيسية */
        .simple-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        /* الرأس البسيط */
        .simple-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .header-icon {
            width: 80px;
            height: 80px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 32px;
            box-shadow: 0 10px 20px rgba(72, 187, 120, 0.2);
            transition: var(--transition);
        }

        .header-icon:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(72, 187, 120, 0.3);
        }

        .page-title {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 15px;
        }

        .page-subtitle {
            font-size: 1.2rem;
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }

        /* مؤشر التقدم البسيط */
        .simple-progress {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            margin: 40px auto;
            position: relative;
            max-width: 400px;
        }

        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .step-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: white;
            border: 2px solid var(--gray-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--gray);
            transition: var(--transition);
        }

        .progress-step.active .step-circle {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            transform: scale(1.1);
        }

        .step-label {
            font-size: 14px;
            color: var(--gray);
            font-weight: 500;
        }

        .progress-step.active .step-label {
            color: var(--primary-dark);
            font-weight: 600;
        }

        /* البطاقة الرئيسية */
        .simple-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .simple-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        /* التبويبات البسيطة */
        .simple-tabs {
            display: flex;
            gap: 5px;
            margin-bottom: 40px;
            background: var(--light);
            padding: 8px;
            border-radius: var(--radius-md);
        }

        .simple-tab {
            flex: 1;
            padding: 18px 20px;
            background: transparent;
            border: none;
            color: var(--gray);
            font-family: 'Tajawal', sans-serif;
            font-size: 16px;
            font-weight: 600;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .simple-tab:hover {
            background: white;
            color: var(--primary);
        }

        .simple-tab.active {
            background: white;
            color: var(--primary);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* قسم الصورة */
        .avatar-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .avatar-container {
            position: relative;
            display: inline-block;
        }

        .avatar-circle {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: white;
            border: 4px solid white;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 0 auto;
            position: relative;
            transition: var(--transition);
        }

        .avatar-circle:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 35px rgba(72, 187, 120, 0.2);
        }

        .avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-upload {
            position: absolute;
            bottom: 10px;
            left: 10px;
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 50%;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(72, 187, 120, 0.3);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-upload:hover {
            background: var(--primary-dark);
            transform: scale(1.1);
        }

        /* شبكة الحقول */
        .simple-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        .form-group {
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 600;
            font-size: 15px;
        }

        .form-label i {
            margin-left: 8px;
            color: var(--primary);
        }

        .form-input {
            width: 100%;
            padding: 16px 20px;
            
            font-family: 'Tajawal', sans-serif;
            font-size: 16px;
            transition: var(--transition);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(72, 187, 120, 0.1);
        }

        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 16px;
            transition: var(--transition);
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        /* قوة كلمة المرور */
        .strength-meter {
            margin-top: 12px;
        }

        .strength-visual {
            display: flex;
            gap: 4px;
            margin-bottom: 8px;
        }

        .strength-bar {
            flex: 1;
            height: 5px;
            background: var(--gray-light);
            border-radius: 3px;
            transition: var(--transition);
        }

        .strength-text {
            font-size: 13px;
            color: var(--gray);
        }

        /* إعدادات المظهر */
        .theme-options {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }

        .theme-option {
            flex: 1;
            text-align: center;
            padding: 20px;
            background: var(--light);
            border-radius: var(--radius-md);
            border: 2px solid transparent;
            cursor: pointer;
            transition: var(--transition);
        }

        .theme-option:hover {
            background: white;
            border-color: var(--gray-light);
            transform: translateY(-3px);
        }

        .theme-option.active {
            background: white;
            border-color: var(--primary);
            box-shadow: 0 5px 15px rgba(72, 187, 120, 0.1);
        }

        .theme-preview {
            width: 60px;
            height: 45px;
            border-radius: 8px;
            margin: 0 auto 15px;
            border: 2px solid var(--gray-light);
        }

        .theme-light {
            background: linear-gradient(135deg, #F7FAFC 50%, #E2E8F0 50%);
        }

        .theme-dark {
            background: linear-gradient(135deg, #1A202C 50%, #2D3748 50%);
        }

        .theme-green {
            background: linear-gradient(135deg, #C6F6D5 50%, #9AE6B4 50%);
        }

        /* الأزرار */
        .simple-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 50px;
            padding-top: 40px;
            border-top: 2px solid var(--gray-light);
        }

        .simple-btn {
            padding: 16px 32px;
            border-radius: var(--radius-md);
            font-family: 'Tajawal', sans-serif;
            font-size: 16px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-back {
            background: transparent;
            color: var(--gray);
            border: 2px solid var(--gray-light);
        }

        .btn-back:hover {
            background: var(--light);
            color: var(--dark);
            transform: translateX(5px);
        }

        .btn-preview {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-preview:hover {
            background: var(--primary-very-light);
            transform: translateY(-3px);
        }

        .btn-save {
            background: var(--primary);
            color: white;
            box-shadow: 0 8px 20px rgba(72, 187, 120, 0.3);
        }

        .btn-save:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(72, 187, 120, 0.4);
        }

        /* البطاقات الإحصائية */
        .simple-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 40px;
        }

        .stat-card {
            background: white;
            border-radius: var(--radius-md);
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--primary-very-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: var(--primary);
            font-size: 20px;
        }

        .stat-title {
            font-size: 16px;
            color: var(--gray);
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark);
        }

        /* نافذة المعاينة */
        .preview-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(26, 32, 44, 0.8);
            backdrop-filter: blur(5px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .preview-card {
            background: white;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.4s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .preview-header {
            padding: 25px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            text-align: center;
            position: relative;
        }

        .close-preview {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
            transition: var(--transition);
        }

        .close-preview:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .preview-body {
            padding: 35px;
            text-align: center;
        }

        .preview-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin: 0 auto 25px;
            border: 4px solid var(--primary);
            overflow: hidden;
            background: var(--light);
        }

        .preview-info {
            text-align: right;
        }

        .info-item {
            margin: 15px 0;
            padding: 15px;
            background: var(--light);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .info-item i {
            color: var(--primary);
            font-size: 18px;
        }

        .preview-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        /* تحسينات للجوال */
        @media (max-width: 768px) {
            .simple-grid {
                grid-template-columns: 1fr;
            }
            
            .simple-stats {
                grid-template-columns: 1fr;
            }
            
            .simple-tabs {
                flex-direction: column;
            }
            
            .simple-actions {
                flex-direction: column;
                gap: 15px;
            }
            
            .simple-btn {
                width: 100%;
                justify-content: center;
            }
            
            .page-title {
                font-size: 2.2rem;
            }
            
            .theme-options {
                flex-direction: column;
            }
        }

        /* الـ Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 28px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--gray-light);
            transition: var(--transition);
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: var(--transition);
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: var(--primary);
        }

        input:checked + .slider:before {
            transform: translateX(22px);
        }
    
    </style>
@endpush

@section('content')
 
 <div class="simple-background"><!-- بداية simple-background -->
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>
    <div class="bg-shape shape-3"></div>
</div><!-- نهاية simple-background -->

<div class="simple-container"><!-- بداية simple-container -->

    <!-- الرأس -->
    <div class="simple-header"><!-- بداية simple-header -->
        <div class="header-icon"><!-- بداية header-icon -->
            <i class="fas fa-user-edit"></i>
        </div><!-- نهاية header-icon -->
        <h1 class="page-title">تحديث الملف الشخصي</h1>
        <p class="page-subtitle">سجل بياناتك الشخصية بشكل آمن وسهل</p>

        <!-- مؤشر التقدم -->
        <div class="simple-progress"><!-- بداية simple-progress -->
            <div class="progress-step active"><!-- بداية progress-step -->
                <div class="step-circle">1</div>
                <div class="step-label">البيانات</div>
            </div><!-- نهاية progress-step -->
        </div><!-- نهاية simple-progress -->
    </div><!-- نهاية simple-header -->

    <!-- البطاقة الرئيسية -->
    <div class="simple-card"><!-- بداية simple-card -->

        <!-- التبويبات -->
        <div class="simple-tabs"><!-- بداية simple-tabs -->
            <button class="simple-tab active" data-tab="personal">
                <i class="fas fa-user"></i>
                <span>البيانات الشخصية</span>
            </button>
           </div><!-- نهاية simple-tabs -->
         <!-- محتوى التبويب 1 -->
        <div class="tab-content" id="personal-content"><!-- بداية tab-content -->
        {{-- ✅ الفورم --}}
       <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

    <!-- صورة المستخدم -->
    <div class="avatar-section">
        <div class="avatar-container">
            <div class="avatar-circle">
                <i class="fas fa-user-circle" style="font-size:70px;color:var(--primary);line-height:140px"></i>
            </div>
 
            <input type="file" id="avatarUpload" name="avatar" accept="image/*" hidden>
        </div>
    </div>

    <div class="simple-grid">

        <div class="form-group">
            <label class="form-label"><i class="fas fa-user"></i> الاسم الأول</label>
            <input type="text" class="form-input"
                   name="first_name"
                   value="{{ old('first_name', $student->first_name) }}">
        </div>

        <div class="form-group">
            <label class="form-label"><i class="fas fa-user"></i> الاسم الأخير</label>
            <input type="text" class="form-input"
                   name="last_name"
                   value="{{ old('last_name', $student->last_name) }}">
        </div>

        <div class="form-group">
            <label class="form-label"><i class="fas fa-envelope"></i> البريد الإلكتروني</label>
            <input type="email" class="form-input"
                   name="email"
                   value="{{ old('email', $student->email) }}">
        </div>

        <div class="form-group">
            <label class="form-label"><i class="fas fa-phone"></i> رقم الهاتف</label>
            <input type="tel" class="form-input"
                   name="phone"
                   value="{{ old('phone', $student->phone) }}">
        </div>

        <div class="form-group">
            <label class="form-label"><i class="fas fa-lock"></i> كلمة المرور الحالية</label>
            <input type="password" class="form-input" name="current_password">
        </div>

        <div class="form-group">
            <label class="form-label"><i class="fas fa-key"></i> كلمة المرور الجديدة</label>
            <input type="password" class="form-input" name="password">
        </div>

    </div>

    <div class="simple-actions">
        <a href="{{ route('welcome') }}" class="simple-btn btn-back">
            <i class="fas fa-arrow-right"></i>
            العودة
        </a>
        
        <a href="{{ route('profile.myQuizzes') }}" class="simple-btn btn-back" style="color: var(--primary); border-color: var(--primary);">
            <i class="fas fa-clipboard-list"></i>
            اختباراتي
        </a>

        <button type="submit" class="simple-btn btn-save">
            <i class="fas fa-save"></i>
            حفظ
        </button>
         </div>
        </form>
         </div><!-- نهاية simple-grid -->



       
        </div><!-- نهاية tab-content -->

    </div><!-- نهاية simple-card -->

    <!-- البطاقات الإحصائية -->
    <div class="simple-stats"><!-- بداية simple-stats -->

        <div class="stat-card"><!-- بداية stat-card -->
            <div class="stat-icon"><i class="fas fa-history"></i></div>
            <div class="stat-title">آخر تحديث</div>
            <div class="stat-value"> {{$student->updated_at}} </div>
        </div><!-- نهاية stat-card -->

        <div class="stat-card"><!-- بداية stat-card -->
            <div class="stat-icon"><i class="fas fa-user-check"></i></div>
            <div class="stat-title">حالة الحساب</div>
            <div class="stat-value" style="color: var(--primary);">نشط</div>
        </div><!-- نهاية stat-card -->

        <div class="stat-card"><!-- بداية stat-card -->
            <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
            <div class="stat-title">الكورسات المشترك فيها</div>
          <div class="stat-value">
    @if($courses->count())
        <ul style="margin:0;padding:0;list-style:none">
            @foreach($courses as $course)
                <li>📘 {{ $course->title }}</li>
            @endforeach
        </ul>
    @else
        <span style="color:#999">لا يوجد كورسات مشترك فيها</span>
    @endif
</div>
        </div><!-- نهاية stat-card -->

    </div><!-- نهاية simple-stats -->

</div><!-- نهاية simple-container -->
 
   




@endsection
