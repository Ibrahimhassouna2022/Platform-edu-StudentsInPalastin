<style>
    /* تنسيقات الهيدر: دمج المحتوى الأصلي مع الستايل الجديد الداكن */
    .main-header {
        background-color: var(--primary-dark) !important; /* استخدام المتغير الديناميكي */
        color: #fff;
        height: 74px; 
        display: flex;
        align-items: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.25);
        position: relative;
        z-index: 1000;
        font-family: 'Cairo', sans-serif;
        border-bottom: 1px solid rgba(255,255,255,0.05); 
    }

    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 25px;
    }

    /* 1. الشعار */
    .header-logo {
        display: flex;
        align-items: center;
        text-decoration: none;
        color: #fff;
        transition: transform 0.2s;
    }
    .header-logo:hover {
        transform: scale(1.02);
        color: #fff;
    }
    .header-logo .icon {
        background: linear-gradient(135deg, #fff, #e0e0e0);
        color: var(--primary-dark); /* استخدام المتغير هنا أيضاً */
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 1.4rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .header-logo .text {
        margin-right: 12px;
        display: flex;
        flex-direction: column;
        line-height: 1.1;
    }
    .header-logo .text h1 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.5px;
    }
    .header-logo .text p {
        margin: 0;
        font-size: 0.65rem;
        color: #bbb;
        font-weight: 400;
    }

    /* 2. الروابط (نفس الروابط الأصلية) */
    .header-nav {
        display: flex;
        gap: 5px;
        background: rgba(255,255,255,0.05); 
        padding: 5px;
        border-radius: 50px;
    }
    .header-nav a {
        color: #e0e0e0;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        padding: 8px 18px;
        border-radius: 50px;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .header-nav a i {
        font-size: 0.9rem;
        color: var(--accent-green);
    }
    .header-nav a:hover {
        background-color: rgba(255,255,255,0.1);
        color: #fff;
    }
    .header-nav a.active {
        background-color: var(--primary-dark);
        color: #fff;
    }

    /* 3. الأزرار */
    .header-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    /* الزر الأخضر (تسجيل الدخول / الملف الشخصي) */
    .btn-green-auth {
        background: linear-gradient(135deg, var(--accent-green), #8bc34a);
        color: var(--primary-dark);
        font-weight: 700;
        border-radius: 50px;
        padding: 8px 24px;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(139, 195, 74, 0.4);
    }
    .btn-green-auth:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 195, 74, 0.6);
        color: #000;
    }

    /* زر الخروج الأحمر */
    .btn-red-outline {
        border: 2px solid rgba(220, 53, 69, 0.6);
        color: #ff6b6b;
        border-radius: 50px;
        padding: 6px 16px;
        font-size: 0.85rem;
        font-weight: 600;
        background: transparent;
        transition: all 0.2s;
        display: flex; align-items: center; gap: 5px;
    }
    .btn-red-outline:hover {
        background: #dc3545;
        color: #fff;
        border-color: #dc3545;
    }

     /* زر ثانوي (اختباراتي / إنشاء حساب) */
    .btn-transaprent {
        color: #fff;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 8px 15px;
        border-radius: 8px;
        transition: 0.2s;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-transaprent:hover {
        background: rgba(255,255,255,0.1);
        color: var(--accent-green);
    }

    /* استجابة للجوال */
    @media (max-width: 992px) {
        .header-nav { display: none; }
        .header-logo .text { display: none; }
    }
</style>

<header class="main-header" style="background-color: var(--primary-dark) !important;">
    <div class="header-container">
        
        {{-- 1. الشعار (يمين) --}}
        <div class="d-flex align-items-center">
            <a href="{{ url('/') }}" class="header-logo">
                <div class="icon">ت</div>
                <div class="text">
                    <h1>منصة التعليم</h1>
                    <p>التميز في اللغة العربية للثانوية العامة</p>
                </div>
            </a>
        </div>

        {{-- 2. الروابط الأصلية (وسط) --}}
        <nav class="header-nav">
            <a href="{{ url('/') }}">
               <i class="fas fa-home"></i> الرئيسية
            </a>
            <a href="#about">
               <i class="fas fa-user-tie"></i> عن الأستاذ
            </a>
            <a href="#books">
               <i class="fas fa-book"></i> الكتب المتاحة
            </a>
            <a href="#contact">
               <i class="fas fa-phone"></i> اتصل بنا
            </a>
        </nav>

        {{-- 3. الأزرار الأصلية (يسار) --}}
        <div class="header-actions">
            @auth
                {{-- للمستخدم المسجل: ملفي، اختباراتي، خروج --}}
                
                <a href="{{ route('profile.myQuizzes') }}" class="btn-transaprent" title="اختباراتي">
                    <i class="fas fa-clipboard-list"></i> <span class="d-none d-lg-inline">اختباراتي</span>
                </a>

                <a href="{{ route('profile.show') }}" class="btn-green-auth">
                    <i class="fas fa-user"></i> ملفي الشخصي
                </a>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn-red-outline" title="تسجيل الخروج">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>

            @else
                {{-- للزائر: دخول، تسجيل --}}
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-transaprent">
                        <i class="fas fa-user-plus"></i> إنشاء حساب
                    </a>
                @endif

                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn-green-auth">
                        تسجيل الدخول <i class="fas fa-sign-in-alt ms-2"></i>
                    </a>
                @endif
            @endauth
        </div>

    </div>
</header>