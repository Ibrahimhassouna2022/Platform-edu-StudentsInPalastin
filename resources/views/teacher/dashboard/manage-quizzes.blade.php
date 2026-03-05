<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الكويزات | لوحة التحكم</title>
    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #0f172a;       /* Deep Navy */
            --bg-card: #1e293b;       /* Lighter Navy */
            --sidebar-width: 280px;
            --accent-blue: #3b82f6; 
            --accent-orange: #f97316;
            --accent-green: #10b981;
            --text-main: #ffffff;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            margin: 0;
            overflow-x: hidden;
        }

        /* Layout Grid */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar (Right Side) */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--bg-card);
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            border-left: 1px solid rgba(255,255,255,0.05);
            position: fixed;
            top: 0;
            bottom: 0;
            right: 0;
            z-index: 1000;
        }

        .main-content {
            margin-right: var(--sidebar-width); /* Space for sidebar */
            flex: 1;
            padding: 2rem 3rem;
            width: calc(100% - var(--sidebar-width));
        }

        /* Sidebar Elements */
        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 3rem;
        }
        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background-color: #f1f5f9;
            background-image: url('https://ui-avatars.com/api/?name=Teacher&background=random');
            background-size: cover;
        }
        .user-info h6 { margin: 0; font-weight: 700; font-size: 1rem; }
        .user-info span { font-size: 0.8rem; color: var(--text-muted); }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 0.8rem 1rem;
            border-radius: 12px;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s;
        }
        
        .nav-item i { width: 24px; margin-left: 10px; }
        
        .nav-item:hover, .nav-item.active {
            background-color: var(--accent-blue);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        /* Page Content */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        .back-btn {
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            font-weight: 600;
        }
        .back-btn:hover { color: white; }

        .quiz-card {
            background-color: var(--bg-card);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 1.5rem;
            transition: all 0.2s;
        }
        .quiz-card:hover {
            transform: translateY(-2px);
            border-color: var(--accent-blue);
        }

        .quiz-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        .quiz-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        .quiz-meta {
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        .quiz-badge {
            background: rgba(59, 130, 246, 0.1);
            color: var(--accent-blue);
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.8rem;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            border-top: 1px solid rgba(255,255,255,0.05);
            padding-top: 1rem;
        }
        .btn-action {
            flex: 1;
            padding: 0.5rem;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            transition: all 0.2s;
            border: none;
        }
        .btn-edit { background: rgba(16, 185, 129, 0.1); color: var(--accent-green); }
        .btn-edit:hover { background: var(--accent-green); color: white; }
        
        .btn-delete { background: rgba(239, 68, 68, 0.1); color: #f87171; }
        .btn-delete:hover { background: #ef4444; color: white; }

        .filter-bar {
            background: var(--bg-card);
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
        }
        .form-control, .form-select {
            background-color: var(--bg-dark);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
        }
        .form-control:focus, .form-select:focus {
            background-color: var(--bg-dark);
            color: white;
            border-color: var(--accent-blue);
            box-shadow: none;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="user-profile">
            <div class="user-avatar"></div>
            <div class="user-info">
                <h6> </h6>
                <span>اللغة العربية</span>
            </div>
        </div>

        <nav class="nav-menu">
            <a href="{{ route('teacher.dashboard') }}" class="nav-item">
                <i class="fas fa-th-large"></i> نظرة عامة
            </a>
            <a href="{{ route('teacher.dashboard') }}#students-section" class="nav-item">
                <i class="fas fa-users"></i> إدارة الطلاب
            </a>
            <a href="{{ route('teacher.quiz.create') }}" class="nav-item">
                <i class="fas fa-plus-circle"></i> إنشاء كويز
            </a>
             <a href="#" class="nav-item active">
                <i class="fas fa-clipboard-check"></i> إدارة الكويزات
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        
        <div class="page-header">
            <div>
                <h3 class="fw-bold mb-1">مكتبة الاختبارات</h3>
                <p class="text-muted m-0">قم بإدارة جميع الكويزات، التعديل عليها، أو حذفها.</p>
            </div>
            <a href="{{ route('teacher.dashboard') }}" class="back-btn">
                <i class="fas fa-arrow-right ms-2"></i> العودة للرئيسية
            </a>
        </div>

        <!-- Filter -->
        <div class="filter-bar">
            <form action="{{ route('teacher.quizzes.index') }}" method="GET" class="d-flex w-100 gap-3">
                <input type="text" name="search" class="form-control" placeholder="بحث عن اسم الكويز..." value="{{ request('search') }}">
                <select name="course_id" class="form-select" style="max-width: 200px;">
                    <option value="">كل الكورسات</option>
                    @foreach(\App\Models\Course::all() as $course)
                        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary px-4">تصفية</button>
            </form>
        </div>

        @if(session('success'))
        <div class="alert alert-success d-flex align-items-center mb-4" role="alert" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.4); color: #d1fae5;">
            <i class="fas fa-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
        @endif

        <!-- Quizzes Grid -->
        <div class="row">
            @forelse($quizzes as $quiz)
            <div class="col-md-6 col-lg-4">
                <div class="quiz-card">
                    <div class="quiz-header">
                        <div>
                            <div class="quiz-title">{{ $quiz->title }}</div>
                            <div class="quiz-meta">
                                @if($quiz->course)
                                    <span class="text-accent-blue">{{ $quiz->course->title }}</span>
                                @elseif($quiz->unit)
                                    <span class="text-info">{{ $quiz->unit->title }}</span>
                                @elseif($quiz->lesson)
                                    <span class="text-warning">{{ $quiz->lesson->title }}</span>
                                @else
                                    <span>غير محدد</span>
                                @endif
                            </div>
                        </div>
                        <span class="quiz-badge">
                            {{ $quiz->questions_count }} سؤال
                        </span>
                    </div>
                    <p class="text-muted small mb-3">{{ Str::limit($quiz->description, 80) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mb-2 small text-muted">
                        <span><i class="far fa-clock me-1"></i> {{ $quiz->created_at->format('Y/m/d') }}</span>
                        <span><i class="fas fa-check-circle me-1"></i> النجاح: {{ $quiz->passing_grade }}%</span>
                    </div>

                    <div class="action-buttons">
                        <a href="{{ route('teacher.quizzes.edit', $quiz->id) }}" class="btn-action btn-edit">
                            <i class="fas fa-edit me-1"></i> تعديل
                        </a>
                        <form action="{{ route('teacher.quizzes.destroy', $quiz->id) }}" method="POST" class="d-inline flex-fill" onsubmit="return confirm('هل أنت متأكد من حذف هذا الكويز؟');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete w-100">
                                <i class="fas fa-trash-alt me-1"></i> حذف
                            </button>
                         </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 py-5 text-center">
                <div class="text-muted mb-3" style="font-size: 3rem;"><i class="fas fa-search"></i></div>
                <h5>لا توجد كويزات مطابقة للبحث</h5>
                <p class="text-muted">جرب تغيير شروط البحث أو قم بإنشاء كويز جديد.</p>
                <a href="{{ route('teacher.quiz.create') }}" class="btn btn-primary mt-2">إنشاء كويز جديد</a>
            </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $quizzes->appends(request()->query())->links() }}
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
