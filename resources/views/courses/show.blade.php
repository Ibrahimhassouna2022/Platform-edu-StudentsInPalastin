@extends('layouts.app')

@section('content')
<div class="container">

    <style>
        .accordion-item {
            background: #fff;
            border-radius: 10px;
            margin-bottom: 10px;
            border: 1px solid #e5e5e5;
        }

        .accordion-title {
            width: 100%;
            text-align: right;
            padding: 15px 25px;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 10px;
            transition: background 0.3s;
        }

        .accordion-title:hover {
            background: #e9ecef;
        }

        .accordion-title span {
            font-size: 24px;
            transition: transform 0.3s;
        }

        .accordion-content {
            padding: 15px 25px;
            display: none;
            background: #fff;
            border-radius: 0 0 10px 10px;
        }

        .locked-lesson {
            color: #dc3545;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: #fff5f5;
            border-radius: 8px;
            margin-bottom: 8px;
            border: 1px solid #ffc1c1;
        }

        .unlocked-lesson {
            color: #28a745;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: #f0fff4;
            border-radius: 8px;
            margin-bottom: 8px;
            border: 1px solid #c3e6cb;
        }

        .locked-lesson i,
        .unlocked-lesson i {
            font-size: 18px;
        }

        .locked-lesson a,
        .unlocked-lesson a {
            text-decoration: none;
            flex: 1;
        }

        .unlocked-lesson a {
            color: #28a745;
        }

        .unlocked-lesson a:hover {
            text-decoration: underline;
        }

        .whatsapp-btn {
            background: #25D366;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: background 0.3s;
        }

        .whatsapp-btn:hover {
            background: #128C7E;
            color: white;
        }

        .subscription-badge {
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 20px;
        }

        .subscription-info {
            background: #e7f3ff;
            border: 1px solid #b3d7ff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .subscribe-btn {
            background: #007bff;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .subscribe-btn:hover {
            background: #0056b3;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.3);
        }

        .course-header {
            position: relative;
            margin-bottom: 30px;
        }

        .course-status {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 10;
        }
    </style>

    {{-- صورة الكورس --}}
    {{-- كارت الكورس (صورة + عنوان + وصف) --}}
    <div class="course-header text-center mx-auto" style="width: 320px; margin-top: 50px;">
        <div class="course-status">
            @if($isSubscribed)
                <div class="subscription-badge">
                    <i class="fas fa-crown"></i> مشترك حتى {{ $subscription->end_date->format('Y-m-d') }}
                </div>
            @endif
        </div>
        <img src="{{ asset($course->image) }}" style="width: 100%; border-radius:15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        
        <h2 class="mt-4 fs-4 fw-bold">{{ $course->title }}</h2>
        <p class="text-muted mt-2">{{ $course->description }}</p>
    </div>

    {{-- معلومات الاشتراك --}}
    @if(auth()->check())
        @if($isSubscribed)
            <div class="subscription-info text-center">
                <h5><i class="fas fa-check-circle text-success"></i> أنت مشترك في هذا الكورس</h5>
                <p class="mb-1">
                    <strong>تاريخ انتهاء الاشتراك:</strong> 
                    {{ $subscription->end_date->format('Y-m-d') }}
                </p>
                <p class="mb-0">
                    <strong>المدة المتبقية:</strong> 
                    {{ now()->diffInDays($subscription->end_date) }} يوم
                </p>
            </div>
        @else
            <div class="text-center my-4">
                <a href="#" class="subscribe-btn" data-bs-toggle="modal" data-bs-target="#subscribeModal">
                    <i class="fas fa-shopping-cart"></i> اشترك الآن
                </a>
                <p class="text-muted mt-2">اشترك لمشاهدة جميع الدروس</p>
            </div>
        @endif
    @else
        <div class="text-center my-4">
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i>
                يجب <a href="{{ route('login') }}">تسجيل الدخول</a> أولاً للاشتراك في الكورس
            </div>
        </div>
    @endif

    <hr>

    <h3 class="mt-5 mb-3">منهج الدورة</h3>

    <div class="accordion">
        @foreach($course->units as $unit)
            <div class="accordion-item">
                <button class="accordion-title">
                    <span>+</span> {{ $unit->title }}
                </button>

                <div class="accordion-content">
                    <ul style="list-style: none; padding: 0;">
                        @foreach($unit->lessons as $lesson)
                            <li>
                                @if($lesson->is_free)
                                    {{-- الدرس مفتوح للجميع --}}
                                    <div class="unlocked-lesson">
                                        <i class="fas fa-unlock"></i>
                                        <a href="{{ route('lessons.show', $lesson->id) }}">
                                            {{ $lesson->title }}
                                        </a>
                                        <span class="text-muted">({{ $lesson->duration_minutes }} دقيقة)</span>
                                    </div>
                                @else
                                    {{-- درس مدفوع --}}
                                    @if($isSubscribed)
                                        {{-- إذا كان مشتركاً - يمكنه المشاهدة --}}
                                        <div class="unlocked-lesson">
                                            <i class="fas fa-unlock"></i>
                                            <a href="{{ route('lessons.show', $lesson->id) }}">
                                                {{ $lesson->title }}
                                            </a>
                                            <span class="text-muted">({{ $lesson->duration_minutes }} دقيقة)</span>
                                        </div>
                                    @else
                                        {{-- إذا لم يكن مشتركاً --}}
                                        @auth
                                            {{-- للمستخدمين المسجلين: عرض رسالة الدعم الفني --}}
                                            <div class="locked-lesson">
                                                <i class="fas fa-lock"></i>
                                                <span>{{ $lesson->title }}</span>
                                                <span class="text-muted">({{ $lesson->duration_minutes }} دقيقة)</span>
                                                
                                                {{-- زر مراسلة الدعم الفني على واتساب --}}
                                                @php
                                                    $message = "مرحباً، أريد الاشتراك في الكورس: {$course->title}\n\n";
                                                    $message .= "اسم المستخدم: " . auth()->user()->first_name . " " . auth()->user()->last_name . "\n";
                                                    $message .= "البريد الإلكتروني: " . auth()->user()->email . "\n";
                                                    $message .= "اسم الدرس: " . $lesson->title . "\n";
                                                    $message .= "اسم الوحدة: " . $unit->title . "\n";
                                                    $message .= "اسم الكورس: " . $course->title;
                                                    
                                                    $whatsappNumber = "972599000000"; // استبدل برقم الواتساب الفعلي
                                                    $whatsappUrl = "https://wa.me/" . $whatsappNumber . "?text=" . urlencode($message);
                                                @endphp
                                                
                                                <a href="{{ $whatsappUrl }}" target="_blank" class="whatsapp-btn">
                                                    <i class="fab fa-whatsapp"></i> اطلب الاشتراك
                                                </a>
                                            </div>
                                        @else
                                            {{-- للمستخدمين غير المسجلين: رابط تسجيل الدخول --}}
                                            <div class="locked-lesson">
                                                <i class="fas fa-lock"></i>
                                                <span>{{ $lesson->title }}</span>
                                                <span class="text-muted">({{ $lesson->duration_minutes }} دقيقة)</span>
                                                <a href="{{ route('login') }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                                                </a>
                                            </div>
                                        @endauth
                                    @endif
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</div>

 

<script>
document.querySelectorAll('.accordion-title').forEach(button => {
    button.addEventListener('click', () => {
        const content = button.nextElementSibling;
        const arrow = button.querySelector('span');
        
        if (content.style.display === 'block') {
            content.style.display = 'none';
            arrow.textContent = '+';
            arrow.style.transform = 'rotate(0deg)';
        } else {
            content.style.display = 'block';
            arrow.textContent = '−';
            arrow.style.transform = 'rotate(180deg)';
        }
    });
});

// فتح أول وحدة تلقائياً
document.addEventListener('DOMContentLoaded', function() {
    const firstAccordion = document.querySelector('.accordion-item');
    if (firstAccordion) {
        const firstButton = firstAccordion.querySelector('.accordion-title');
        const firstContent = firstAccordion.querySelector('.accordion-content');
        const firstArrow = firstButton.querySelector('span');
        
        firstContent.style.display = 'block';
        firstArrow.textContent = '−';
        firstArrow.style.transform = 'rotate(180deg)';
    }
    
    // إظهار رسائل التنبيه
    @if(session('success'))
        alert('{{ session('success') }}');
    @endif
    
    @if(session('error'))
        alert('{{ session('error') }}');
    @endif
});
</script>

@endsection