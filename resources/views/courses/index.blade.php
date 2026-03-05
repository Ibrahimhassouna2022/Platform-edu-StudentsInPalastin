@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Header Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-primary mb-3">
                <i class="bi bi-book-half"></i> كورساتنا التعليمية
            </h1>
            <p class="lead text-muted">اختر من بين مجموعة واسعة من الكورسات التعليمية المناسبة لمستواك</p>
        </div>
    </div>

    <!-- Courses Grid -->
    <div class="row">
        @forelse($courses as $course)
        <div class="col-md-4 mb-4">
            <div class="card h-100 course-card shadow-sm border-0">
                <div class="card-img-top position-relative">
                    <img src="{{ $course->image ? asset('storage/' . $course->image) : 'https://via.placeholder.com/400x250/667eea/ffffff?text=' . urlencode($course->title) }}" 
                         class="card-img-top" 
                         alt="{{ $course->title }}"
                         style="height: 200px; object-fit: cover;">
                    
                    <!-- شارة إذا كان المستخدم مشتركاً -->
                    @auth
                        @php
                            $isSubscribed = auth()->user()->hasActiveSubscription($course->id);
                        @endphp
                        @if($isSubscribed)
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> مشترك
                                </span>
                            </div>
                        @endif
                    @endauth
                    
                    <div class="position-absolute bottom-0 start-0 m-3">
                        <span class="badge bg-primary">
                            <i class="bi bi-play-circle"></i> {{ $course->videos_count }} فيديو
                        </span>
                    </div>
                    <div class="position-absolute bottom-0 end-0 m-3">
                        <span class="badge bg-success">
                            <i class="bi bi-people"></i> {{ $course->active_subscriptions_count }}
                        </span>
                    </div>
                </div>
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-dark">{{ $course->title }}</h5>
                    <p class="card-text text-muted flex-grow-1">
                        {{ Str::limit($course->description, 120) }}
                    </p>
                    
                    <div class="course-meta mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 text-warning mb-0">
                                {{ number_format($course->price, 2) }} ر.س
                            </span>
                            <small class="text-muted">
                                <i class="bi bi-clock"></i> {{ $course->videos_count * 30 }} دقيقة
                            </small>
                        </div>
                    </div>
                    
                    <div class="mt-auto">
                        <!-- إرسال ID المستخدم الحالي إذا كان مسجلاً -->
                        @auth
                            <a href="{{ route('courses.show', ['course' => $course->id, 'user_id' => auth()->id()]) }}" 
                               class="btn btn-primary w-100">
                                <i class="bi bi-eye"></i> عرض التفاصيل
                            </a>
                        @else
                            <a href="{{ route('courses.show', $course->id) }}" 
                               class="btn btn-primary w-100">
                                <i class="bi bi-eye"></i> عرض التفاصيل
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="empty-state">
                <i class="bi bi-book display-1 text-muted"></i>
                <h3 class="text-muted mt-3">لا توجد كورسات متاحة حالياً</h3>
                <p class="text-muted">سيتم إضافة كورسات جديدة قريباً</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($courses->hasPages())
    <div class="row mt-5">
        <div class="col-12">
            <nav>
                {{ $courses->links() }}
            </nav>
        </div>
    </div>
    @endif
</div>
@endsection

@section('styles')
<style>
    .course-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
    }
    
    .course-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
    }
    
    .empty-state {
        opacity: 0.7;
    }
    
    .card-img-top {
        border-radius: 15px 15px 0 0;
    }
    
    .badge.bg-success {
        font-size: 12px;
        padding: 5px 10px;
    }
</style>
@endsection