@extends('layouts.app')

@section('content')
{{-- Custom Styles for this Page --}}
<style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --bg-light: #f8f9fa;
        --text-dark: #2b2d42;
        --text-muted: #8d99ae;
        --white: #ffffff;
    }

    .page-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem 1rem;
        font-family: 'Cairo', sans-serif;
    }

    /* Header & Stats */
    .header-section {
        text-align: center;
        margin-bottom: 3rem;
    }
    .stats-container {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
        flex-wrap: wrap;
        margin-bottom: 2.5rem;
    }
    .stat-card {
        background: var(--white);
        border-radius: 16px;
        padding: 1.5rem;
        min-width: 160px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: 1px solid rgba(0,0,0,0.05);
        text-align: center;
        transition: transform 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 0.25rem;
        line-height: 1;
    }
    .stat-label {
        color: var(--text-muted);
        font-size: 0.9rem;
        font-weight: 600;
    }

    /* Filter Tabs */
    .filter-container {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 3rem;
    }
    .filter-btn {
        background: transparent;
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
        padding: 0.5rem 1.5rem;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .filter-btn:hover, .filter-btn.active {
        background: var(--primary-color);
        color: var(--white);
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
    }

    /* Quizzes Grid */
    .quizzes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
    }
    .quiz-card {
        background: var(--white);
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.08);
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
    }
    .quiz-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    .card-header-badge {
        position: absolute;
        top: 1rem;
        left: 1rem; /* RTL: right side visually typically, but let's stick to standard */
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary-color);
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
    }
    .quiz-content {
        padding: 1.5rem;
        margin-top: 2rem; /* space for badge */
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .quiz-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.75rem;
    }
    .quiz-desc {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .quiz-meta {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        font-size: 0.85rem;
        color: var(--text-muted);
    }
    .meta-item i {
        color: var(--primary-color);
        margin-left: 0.25rem;
    }
    
    .btn-start {
        background: var(--primary-color);
        color: var(--white);
        width: 100%;
        padding: 0.75rem;
        border-radius: 12px;
        border: none;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        transition: background 0.3s;
        margin-top: auto;
    }
    .btn-start:hover {
        background: var(--secondary-color);
        color: var(--white);
    }
    .btn-retry {
        background: transparent;
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
    }
    .btn-retry:hover {
        background: var(--primary-color);
        color: var(--white);
    }

    /* Animation */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .fade-in {
        animation: fadeIn 0.4s ease forwards;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 1rem;
        background: var(--bg-light);
        border-radius: 20px;
    }
</style>

<div class="page-container">
    
    {{-- Header Section --}}
    <div class="header-section">
        <h1 style="font-weight: 800; margin-bottom: 0.5rem; color: #2b2d42;">بنك الاختبارات</h1>
        <p style="color: #6c757d; font-size: 1.1rem;">اختر المادة واستعرض الاختبارات المتاحة لتقييم مستواك</p>
    </div>

    @if(isset($hasActiveSubscriptions) && $hasActiveSubscriptions)
       
        @php
            $allQuizzes = $courses->pluck('quizzes')->collapse();
            $totalQuizzes = $allQuizzes->count();
        @endphp

        @if($totalQuizzes > 0)
            {{-- Stats Cards --}}
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-number">{{ $totalQuizzes }}</div>
                    <div class="stat-label">إجمالي الاختبارات</div>
                </div>
                @foreach($courses as $course)
                    <div class="stat-card">
                        <div class="stat-number">{{ $course->quizzes->count() }}</div>
                        <div class="stat-label">{{ Str::limit($course->title, 20) }}</div>
                    </div>
                @endforeach
            </div>

            {{-- Filter Tabs --}}
            <div class="filter-container">
                <button class="filter-btn active" data-filter="all">
                    جميع المواد
                </button>
                @foreach($courses as $course)
                    <button class="filter-btn" data-filter="course-{{ $course->id }}">
                        {{ $course->title }}
                    </button>
                @endforeach
            </div>

            {{-- Quizzes Grid --}}
            <div class="quizzes-grid" id="quizzes-grid">
                @foreach($courses as $course)
                    @foreach($course->quizzes as $quiz)
                        @php
                            $lastAttempt = $quiz->attempts->first(); 
                            $isCompleted = $lastAttempt && $lastAttempt->status == 'completed';
                            $score = $isCompleted ? $lastAttempt->score : null;
                        @endphp
                        
                        <div class="quiz-card fade-in" data-category="course-{{ $course->id }}" style="display: flex;">
                            <div class="card-header-badge">
                                {{ $course->title }}
                            </div>

                            <div class="quiz-content">
                                <h3 class="quiz-title">{{ $quiz->title }}</h3>
                                
                                <p class="quiz-desc">
                                    {{ $quiz->description ?? 'اختبار شامل لقياس مدى فهمك للمفاهيم الأساسية والمتقدمة في هذا المساق.' }}
                                </p>

                                <div class="quiz-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-clock"></i> {{ $quiz->duration }} دقيقة
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-question-circle"></i> {{ $quiz->questions_count }} سؤال
                                    </div>
                                </div>
                                
                                @if($isCompleted)
                                    <div class="text-center mb-3" style="color: #2a9d8f; font-weight: bold;">
                                        <i class="fas fa-check-circle"></i> مكتمل - النتيجة: {{ $score }}%
                                    </div>
                                    <a href="{{ route('student.quiz.take', $quiz->id) }}" class="btn-start btn-retry" onclick="return confirm('تنبيه: مسموح لك بالتقدم للاختبار مرتين فقط. عند استنفاد المحاولات، ستتمكن فقط من مراجعة إجابات المحاولة الأخيرة.\n\nهل تريد المتابعة؟')">
                                        إعادة المحاولة
                                    </a>
                                @else
                                    <a href="{{ route('student.quiz.take', $quiz->id) }}" class="btn-start" onclick="return confirm('تنبيه: مسموح لك بالتقدم للاختبار مرتين فقط. عند استنفاد المحاولات، ستتمكن فقط من مراجعة إجابات المحاولة الأخيرة.\n\nهل تريد بدء الاختبار الآن؟')">
                                        ابدأ الاختبار الآن
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>

        @else
             <div class="empty-state">
                <i class="fas fa-clipboard-list fa-5x" style="color: #cbd5e1; margin-bottom: 1.5rem;"></i>
                <h3 style="color: #64748b;">لا توجد اختبارات متاحة حالياً</h3>
                <p style="color: #94a3b8;">سيتم إضافة اختبارات جديدة قريباً، يرجى التحقق لاحقاً.</p>
             </div>
        @endif

    @else
         <div class="empty-state" style="margin-top: 3rem;">
             <div style="margin-bottom: 2rem;">
                 <span class="fa-stack fa-4x">
                   <i class="fas fa-circle fa-stack-2x" style="color: #e2e8f0;"></i>
                   <i class="fas fa-lock fa-stack-1x" style="color: #94a3b8;"></i>
                 </span>
             </div>
             <h3>المحتوى مقفل</h3>
             <p style="max-width: 500px; margin: 1rem auto; color: #64748b;">
                 عذراً، يجب عليك الاشتراك في الكورسات أولاً للوصول إلى بنك الاختبارات.
             </p>
             <a href="{{ url('/') }}#courses" class="btn-start" style="width: auto; padding: 0.75rem 2.5rem; display: inline-block;">
                 تصفح الكورسات
             </a>
         </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const quizCards = document.querySelectorAll('.quiz-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Update Active State
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            quizCards.forEach(card => {
                if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                    card.style.display = 'flex';
                    // Re-trigger animation
                    card.classList.remove('fade-in');
                    void card.offsetWidth; // trigger reflow
                    card.classList.add('fade-in');
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endsection
