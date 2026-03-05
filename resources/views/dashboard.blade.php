@extends('layouts.app')

@section('content')
<div class="dashboard-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 text-center">
                <div class="student-avatar">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
            <div class="col-md-9">
                <h1 class="display-5 fw-bold">مرحباً بعودتك، {{ auth()->user()->first_name }}!</h1>
                <p class="lead mb-0">أنت الآن في لوحة تحكم طالب منصة التعليم</p>
            </div>
        </div>
    </div>
</div>

<div class="container">
    

    <div class="row g-4">
        <!-- بطاقة معلومات الطالب -->
        <div class="col-md-6">
            <div class="card card-hover stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle p-3 me-3">
                            <i class="fas fa-user text-white fs-4"></i>
                        </div>
                        <h3 class="card-title mb-0">معلومات الطالب</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <th width="40%"><i class="fas fa-id-card text-primary me-2"></i>الاسم الكامل:</th>
                                    <td>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-envelope text-primary me-2"></i>البريد الإلكتروني:</th>
                                    <td>{{ auth()->user()->email }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-phone text-primary me-2"></i>رقم الهاتف:</th>
                                    <td>{{ auth()->user()->phone }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-hashtag text-primary me-2"></i>رقم الطالب:</th>
                                    <td>
                                        @if(auth()->user()->codeNumber)
                                            {{ auth()->user()->codeNumber }}
                                        @else
                                            <span class="text-muted">غير محدد</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-calendar text-primary me-2"></i>تاريخ التسجيل:</th>
                                    <td>{{ auth()->user()->created_at->format('Y-m-d') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- بطاقة حالة النظام -->
        <div class="col-md-6">
            <div class="card card-hover stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success rounded-circle p-3 me-3">
                            <i class="fas fa-shield-alt text-white fs-4"></i>
                        </div>
                        <h3 class="card-title mb-0">حالة النظام</h3>
                    </div>
                    
                    <div class="alert alert-success">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle fs-4 me-3"></i>
                            <div>
                                <h5 class="alert-heading mb-1">✅ الجهاز مثبت</h5>
                                <p class="mb-0">تم ربط حسابك بهذا الجهاز بنجاح</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle fs-4 me-3"></i>
                            <div>
                                <h5 class="alert-heading mb-1">ℹ️ حماية الجهاز</h5>
                                <p class="mb-0">لا يمكنك تسجيل الدخول من أجهزة أخرى</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert {{ auth()->user()->statues == 'true' ? 'alert-success' : 'alert-warning' }}">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-user-check fs-4 me-3"></i>
                            <div>
                                <h5 class="alert-heading mb-1">
                                    @if(auth()->user()->statues == 'true')
                                        ✅ الحساب مفعل
                                    @else
                                        ⚠️ الحساب قيد المراجعة
                                    @endif
                                </h5>
                                <p class="mb-0">
                                    @if(auth()->user()->statues == 'true')
                                        يمكنك الوصول إلى جميع الميزات
                                    @else
                                        حسابك قيد المراجعة من قبل الإدارة
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- بطاقات سريعة -->
        <div class="col-md-4">
            <div class="card card-hover text-center h-100">
                <div class="card-body">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-4 d-inline-block mb-3">
                        <i class="fas fa-book-open text-primary fs-1"></i>
                    </div>
                    <h4 class="card-title">الكتب المتاحة</h4>
                    <p class="card-text">تصفح واشترك في الكتب التعليمية</p>
                    <a href="{{ url('/') }}#books" class="btn btn-primary">استعراض الكتب</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card card-hover text-center h-100">
                <div class="card-body">
                    <div class="bg-success bg-opacity-10 rounded-circle p-4 d-inline-block mb-3">
                        <i class="fas fa-video text-success fs-1"></i>
                    </div>
                    <h4 class="card-title">فيديوهات تعليمية</h4>
                    <p class="card-text">شاهد الدروس والفيديوهات التعليمية</p>
                    <button class="btn btn-success" disabled>قريباً</button>
                </div>
            </div>
        </div>
        
        <!-- بطاقة الاختبارات (ديناميكية) -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                            <i class="fas fa-clipboard-list text-warning fs-4"></i>
                        </div>
                        <h4 class="mb-0">الاختبارات والكويزات</h4>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if(isset($hasActiveSubscriptions) && $hasActiveSubscriptions)
                        @if($quizzes->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                                <h5>أنت مشترك في الكورسات، ولكن لا توجد اختبارات مضافة حالياً.</h5>
                            </div>
                        @else
                            <div class="row g-3">
                                @foreach($quizzes as $quiz)
                                <div class="col-md-6 col-lg-4">
                                    <div class="card h-100 border-start border-4 border-primary">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h5 class="card-title fw-bold">{{ $quiz->title }}</h5>
                                                <span class="badge bg-primary">{{ $quiz->course->title ?? 'كورس عام' }}</span>
                                            </div>
                                            <p class="text-muted small mb-3">
                                                <i class="far fa-clock me-1"></i> مدة الاختبار: {{ $quiz->duration ?? 30 }} دقيقة
                                                <br>
                                                <i class="far fa-question-circle me-1"></i> عدد الأسئلة: {{ $quiz->questions_count ?? $quiz->questions()->count() }}
                                            </p>
                                            <a href="{{ route('student.quiz.take', $quiz->id) }}" class="btn btn-outline-primary w-100">
                                                ابدأ الاختبار <i class="fas fa-arrow-left ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <!-- حالة القفل (لا توجد اشتراكات) -->
                        <div class="text-center py-5 opacity-75">
                            <div class="mb-3 position-relative d-inline-block">
                                <i class="fas fa-clipboard-list fa-4x text-muted"></i>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <i class="fas fa-lock fa-2x text-danger"></i>
                                </div>
                            </div>
                            <h5 class="mt-3 text-muted">الاختبارات مقفلة</h5>
                            <p class="text-muted mb-0">اشترك في أحد الكورسات لفتح الاختبارات الخاصة به.</p>
                            <a href="{{ url('/') }}#courses" class="btn btn-primary mt-3">تصفح الكورسات</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- رسالة ترحيبية -->
        <div class="col-12">
            <div class="card welcome-card border-0">
                <div class="card-body p-5">
                    <div class="row