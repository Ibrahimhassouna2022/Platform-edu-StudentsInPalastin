@extends('layouts.app')

@section('title', $lesson->title . ' - ' . $course->title)

@push('style')
<style>
    /* توحيد الألوان والخطوط */
    :root {
        --primary-dark: #1a1e29;
        --accent-green: #9bce4e;
        --text-grey: #555;
        --bg-light: #f4f6f9;
    }

    body {
        font-family: 'Cairo', sans-serif;
        background-color: var(--bg-light);
    }

    /* تخطيط الصفحة: Grid System */
    .lesson-container {
        display: grid;
        grid-template-columns: 350px 1fr; /* Sidebar fixed, Content flexible */
        gap: 25px;
        align-items: start;
        padding: 30px 20px;
        direction: rtl;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* 1. تصميم السايدبار (الفهرس) */
    .course-sidebar {
        background: #fff;
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05); /* ظل ناعم */
        position: sticky;
        top: 20px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
    }

    /* رأس الفهرس */
    .sidebar-header {
        background: var(--primary-dark);
        color: #fff;
        padding: 20px;
        border-bottom: 4px solid var(--accent-green);
    }
    .sidebar-header h5 {
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 1.1rem;
    }
    .progress-custom {
        height: 6px;
        background-color: rgba(255,255,255,0.2);
        border-radius: 10px;
        overflow: hidden;
    }
    .progress-bar-custom {
        background-color: var(--accent-green);
        height: 100%;
    }

    /* وحدات الكورس (الأكورديون) */
    .unit-item {
        border-bottom: 1px solid #f0f0f0;
    }
    .unit-header {
        width: 100%;
        text-align: right;
        background: #fff;
        border: none;
        padding: 15px 20px;
        font-weight: 700;
        color: var(--primary-dark);
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: 0.3s;
        cursor: pointer;
    }
    .unit-header:hover {
        background-color: #f8f9fa;
        color: var(--accent-green);
    }
    .unit-header.active {
        color: var(--accent-green);
        background-color: #f9fff9; 
    }

    /* قائمة الدروس */
    .unit-content {
        display: none;
        background-color: #fff;
    }
    .unit-content.open {
        display: block;
        animation: fadeIn 0.3s ease;
    }
    
    .lesson-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 20px 12px 15px;
        text-decoration: none;
        color: var(--text-grey);
        font-size: 0.95rem;
        transition: all 0.2s;
        border-right: 3px solid transparent;
    }
    .lesson-link:hover {
        background-color: #fafafa;
        color: var(--primary-dark);
        padding-right: 25px; /* حركة للإزاحة */
    }
    .lesson-link.active {
        background-color: #f0f9f0; /* خلفية خضراء باهتة */
        color: var(--primary-dark);
        font-weight: 700;
        border-right-color: var(--accent-green); /* الشريط الأخضر المميز */
    }

    /* أيقونات الحالة */
    .status-icon {
        font-size: 0.9rem;
        width: 25px;
        display: inline-block;
        text-align: center;
    }
    .fa-play-circle { color: var(--accent-green); }
    .fa-lock { color: #ccc; }

    /* 2. منطقة العنوان والزر (فوق الفيديو) */
    .lesson-header-area {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    .lesson-title {
        color: var(--primary-dark);
        font-weight: 800;
        font-size: 1.5rem;
        margin: 0;
    }

    /* زر العودة المخصص */
    .btn-custom-outline {
        color: var(--primary-dark);
        border: 2px solid #e0e0e0;
        border-radius: 50px;
        padding: 6px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: 0.3s;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-custom-outline:hover {
        border-color: var(--accent-green);
        background-color: var(--accent-green);
        color: #1a1e29;
    }

    /* إطار الفيديو */
    .video-frame {
        width: 100%;
        background: #000;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15); /* ظل فخم */
        position: relative;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .lesson-container {
            grid-template-columns: 1fr; /* Stack columns */
        }
        .course-sidebar {
            position: static;
            margin-bottom: 30px;
            max-height: none;
            order: 2; /* Sidebar below video */
        }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@section('content')

<div class="lesson-container">

    {{-- 1. العمود الجانبي (يمين) --}}
    <aside class="course-sidebar">
        <div class="sidebar-header">
            <h5>{{ $course->title }}</h5>
            {{-- شريط التقدم --}}
            <div class="d-flex justify-content-between text-white small mb-1">
                <span>التقدم في الدورة</span>
                <span>{{ $progressPercentage ?? 0 }}%</span>
            </div>
            <div class="progress-custom">
                <div class="progress-bar-custom" style="width: {{ $progressPercentage ?? 0 }}%"></div>
            </div>
        </div>
        
        <div class="units-list">
            @foreach($units as $unit)
                <div class="unit-item">
                    {{-- زر الوحدة --}}
                    <button class="unit-header {{ $unit->lessons->contains('id', $lesson->id) ? 'active' : '' }}" 
                            onclick="toggleUnit('unit-{{ $unit->id }}', this)">
                        <span>{{ $unit->title }}</span>
                        <i class="fas fa-chevron-down small"></i>
                    </button>

                    {{-- قائمة الدروس --}}
                    <div id="unit-{{ $unit->id }}" class="unit-content {{ $unit->lessons->contains('id', $lesson->id) ? 'open' : '' }}">
                        @foreach($unit->lessons as $l)
                            @php
                                $isActive = $l->id == $lesson->id;
                                // هنا يمكن إضافة منطق قفل الدروس مستقبلاً
                                $isLocked = false; 
                            @endphp
                            
                            <a href="{{ $isLocked ? '#' : route('lessons.show', $l->id) }}" 
                               class="lesson-link {{ $isActive ? 'active' : '' }}">
                                
                                <div class="d-flex align-items-center">
                                    <span class="status-icon me-2">
                                        @if($isActive)
                                            <i class="fas fa-play-circle fa-lg"></i>
                                        @elseif($isLocked)
                                            <i class="fas fa-lock"></i>
                                        @else
                                            <i class="far fa-circle text-muted"></i>
                                        @endif
                                    </span>
                                    <span class="text-truncate" style="max-width: 180px;">{{ $l->title }}</span>
                                </div>
                                <span class="small text-muted" dir="ltr">{{ $l->duration_minutes ?? '10' }}m</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </aside>

    {{-- 2. منطقة المحتوى والفيديو (يسار) --}}
    <main class="video-area">
        @php
            // استرجاع الفيديو
            $video = $lesson->videos->sortByDesc('created_at')->first();
            $bunnyLibraryId = config('services.bunny.library_id');
        @endphp

        <div class="lesson-header-area">
            <h4 class="lesson-title">{{ $lesson->title }}</h4>
            <a href="{{ route('courses.show', $course->id) }}" class="btn-custom-outline">
                عودة للدورة <i class="fas fa-arrow-left ms-2"></i>
            </a>
        </div>

        <div class="video-frame">
            <!-- Ratio 16x9 Container -->
            <div style="padding-top: 56.25%; position: relative;">
                @if($video && $video->bunny_video_id && $video->status == 'ready' && $bunnyLibraryId)
                    <iframe src="https://iframe.mediadelivery.net/embed/{{ $bunnyLibraryId }}/{{ $video->bunny_video_id }}?autoplay=false&loop=false&muted=false&preload=true&responsive=true" 
                        allow="accelerometer;gyroscope;autoplay;encrypted-media;picture-in-picture;" 
                        allowfullscreen="true"
                        frameborder="0"
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
                    </iframe>
                @elseif($video && $video->status == 'processing')
                     <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #000; color: #fff;">
                        <div class="text-center">
                            <i class="fas fa-cog fa-spin fa-2x mb-2" style="color: var(--accent-green);"></i>
                            <p class="m-0 mt-2">جاري المعالجة...</p>
                        </div>
                    </div>
                @else
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #000; color: #fff;">
                         <p class="m-0">لا يوجد فيديو لعرضه</p>
                    </div>
                @endif
            </div>
        </div>
        
    </main>

</div>

{{-- سكريبت جافاسكربت بسيط للتحكم بالأكورديون --}}
<script>
    function toggleUnit(unitId, btn) {
        var content = document.getElementById(unitId);
        if (content.classList.contains('open')) {
            content.classList.remove('open');
            btn.classList.remove('active');
        } else {
            // (اختياري) أغلق الأخريات إذا أردت سلوك الأكورديون الصارم
            // document.querySelectorAll('.unit-content').forEach(el => el.classList.remove('open'));
            // document.querySelectorAll('.unit-header').forEach(el => el.classList.remove('active'));

            content.classList.add('open');
            btn.classList.add('active');
        }
    }
</script>
@endsection
