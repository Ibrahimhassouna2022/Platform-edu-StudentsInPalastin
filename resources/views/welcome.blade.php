<!DOCTYPE html>
@extends('layouts.app')
 
 
@section('content')
    @push('style')
    <style>
        .hero-buttons .btn {
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        /* زر تسجيل الدخول - تصميم أبيض صلب وجذاب */
        .btn-outline {
            background: #ffffff;
            color: var(--primary-dark) !important;
            border: 2px solid #ffffff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-outline:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.4);
            background: #f0f0f0;
        }

        /* زر الفيديو - تصميم شفاف عصري */
        button.btn-outline[style*="font-size: 1.1rem"] {
            background: rgba(20, 57, 97, 0.6);
            color: #fff !important;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            margin-top: 20px;
            min-width: 300px;
        }
        
        button.btn-outline[style*="font-size: 1.1rem"] i {
            color: #ffc107; /* أيقونة ذهبية للتشغيل */
            font-size: 1.4rem;
            animation: pulse 2s infinite;
        }

        button.btn-outline[style*="font-size: 1.1rem"]:hover {
            background: var(--primary-dark);
            border-color: var(--accent-green);
            color: #fff !important;
            transform: scale(1.02);
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
    </style>
    @endpush
 
    <!-- خلفية متحركة بأشكال تعليمية -->
    <div class="bg-animation">
        <div class="edu-shape"></div>
        <div class="edu-shape"></div>
        <div class="edu-shape"></div>
    </div>

    <!-- قسم الهيرو -->
    <section class="hero" id="home">
        <div class="container hero-content">
            <div class="hero-text">
                <h1 class="hero-title">منصة التعليم التفاعلية للغة العربية</h1>
                <p class="hero-subtitle">استعد لامتحان التوجيهي مع أفضل المدرسين الخصوصيين في اللغة العربية بطريقة تفاعلية وشاملة</p>
                
                <div class="hero-buttons">
                    @auth
                        <!-- زر واحد للملف الشخصي - سيؤدي إلى صفحة بها جميع الخيارات -->
                        <a href="{{ route('profile.show') }}" class="btn btn-hero btn-primary">
                            <i class="fas fa-user"></i> ملفي الشخصي
                        </a>
                    @else
                        <!-- إذا كان غير مسجل دخول -->
                        @if (Route::has('login'))
                        <!-- cheak if the route exists --> 
                            <a href="{{ route('login') }}" class="btn btn-hero btn-outline">
                                <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                            </a>
                        @endif
                        
                        @if (Route::has('register'))
                        <!-- cheak if the route exists --> 
                            <a href="{{ route('register') }}" class="btn btn-hero btn-primary">
                                <i class="fas fa-user-plus"></i> إنشاء حساب جديد
                            </a>
                        @endif
                    @endauth
                </div>
                
                <div style="margin-top: 40px;">
                    <button class="btn btn-outline" style="padding: 15px 35px; font-size: 1.1rem;">
                        <i class="fas fa-play-circle"></i> فيديو توضيحي لكيفية التسجيل في المنصة
                    </button>
                </div>
            </div>
            
            <div class="hero-image">
                <img src="{{ asset('images/palestinian_book.png') }}" 
                     alt="كتاب اللغة العربية - المنهاج الفلسطيني">
            </div>
        </div>
    </section>

    <!-- باقي الصفحة (بدون تغيير) -->
    <!-- قسم عن الأستاذ -->
    <section class="teacher-section" id="about">
        <div class="container">
            <div class="section-title">
                <h2>عن الأستاذ</h2>
            </div>
            <div class="teacher-profile">
                <div class="teacher-avatar">
                    <span>👨‍🏫</span>
                </div>
                <div class="teacher-bio">
                    <h3>الأستاذ/ [اسم المعلم]</h3>
                    <p>مدرس لغة عربية متخصص في تدريس منهج التوجيهي الفلسطيني مع أكثر من 15 عامًا من الخبرة في مجال التعليم.</p>
                    <p>ساعدت أكثر من 1000 طالب وطالبة على تحقيق نتائج ممتازة في امتحان التوجيهي.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم الكتب -->
    <section class="books-section" id="books">
        <div class="container">
            <div class="section-title">
                <h2>الكتب المتاحة</h2>
            </div>
            <!-- محتوى الكتب -->
            <div class="books-grid">
                <!-- الكتاب الأول -->
                <div class="book-card">
                    <div class="book-header">
                        <i class="fas fa-book book-icon"></i>
                        <h3 class="book-title">اللغة العربية (1)</h3>
                        <p>الفصل الدراسي الأول - المطالعة والقواعد والعروض</p>
                    </div>
                    <div class="book-content">
                        <ul class="features-list">
                            <li><i class="fas fa-video"></i> <span>شرح مصور بجودة عالية 4K</span></li>
                            <li><i class="fas fa-file-pdf"></i> <span>دوسيات وملخصات شاملة</span></li>
                            <li><i class="fas fa-tasks"></i> <span>أوراق عمل واختبارات دورية</span></li>
                            <li><i class="fas fa-comments"></i> <span>متابعة مستمرة وإجابة للاستفسارات</span></li>
                        </ul>
                        
                        <a href="{{ route('courses.show', 1) }}" class="btn btn-primary book-btn">
                            عرض التفاصيل والاشتراك
                        </a>
                    </div>
                </div>
                
                <!-- الكتاب الثاني -->
                <div class="book-card">
                    <div class="book-header">
                        <i class="fas fa-book-open book-icon"></i>
                        <h3 class="book-title">اللغة العربية (2)</h3>
                        <p>الفصل الدراسي الثاني - الأدب والبلاغة والنقد</p>
                    </div>
                    <div class="book-content">
                        <ul class="features-list">
                            <li><i class="fas fa-video"></i> <span>شرح تفصيلي لجميع الوحدات</span></li>
                            <li><i class="fas fa-brain"></i> <span>خرائط ذهنية لتسهيل الحفظ</span></li>
                            <li><i class="fas fa-pencil-alt"></i> <span>حل أسئلة الكتاب والسنوات السابقة</span></li>
                            <li><i class="fas fa-clock"></i> <span>مراجعات مكثفة ليلة الامتحان</span></li>
                        </ul>
                        
                        <a href="{{ route('courses.show', 2) }}" class="btn btn-primary book-btn">
                            عرض التفاصيل والاشتراك
                        </a>
                    </div>
                </div> 
            </div>
        </div>
    </section>

    <!-- زر العودة للأعلى -->
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </div>

@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // زر العودة للأعلى
            const backToTop = document.getElementById('backToTop');
            
            window.addEventListener('scroll', function() {
                if (window.scrollY > 500) {
                    backToTop.classList.add('show');
                } else {
                    backToTop.classList.remove('show');
                }
            });
            
            backToTop.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // فيديو توضيحي
            const videoBtn = document.querySelector('.btn-outline');
            if(videoBtn && videoBtn.textContent.includes('فيديو توضيحي')) {
                videoBtn.addEventListener('click', function() {
                    alert('سيتم فتح فيديو توضيحي لكيفية استخدام المنصة');
                });
            }
        });
    </script>
 @endpush