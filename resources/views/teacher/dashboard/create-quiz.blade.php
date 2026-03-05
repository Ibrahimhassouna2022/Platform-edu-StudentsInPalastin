<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء كويز جديد | لوحة التحكم</title>
    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @livewireStyles
    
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

        /* Form Styles */
        .form-card {
            background-color: var(--bg-card);
            border-radius: 20px;
            padding: 2.5rem;
            border: 1px solid rgba(255,255,255,0.05);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .form-label {
            color: var(--text-muted);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .form-control, .form-select {
            background-color: var(--bg-dark);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
            border-radius: 10px;
            padding: 0.8rem 1rem;
        }
        
        .form-control:focus, .form-select:focus {
            background-color: var(--bg-dark);
            color: white;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .btn-submit {
            background-color: var(--accent-blue);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 10px;
            font-weight: 700;
            width: 100%;
            margin-top: 2rem;
            transition: all 0.2s;
        }
        .btn-submit:hover {
            background-color: #2563eb;
            transform: translateY(-2px);
        }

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

        /* Livewire Styles Fix */
        select option {
            background-color: var(--bg-dark);
            color: white;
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
            <a href="#" class="nav-item active">
                <i class="fas fa-plus-circle"></i> إنشاء كويز
            </a>
             <a href="#" class="nav-item">
                <i class="fas fa-clipboard-check"></i> إدارة الكويزات
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        
        <div class="page-header">
            <div>
                <h3 class="fw-bold mb-1">إنشاء كويز جديد</h3>
                <p class="text-muted m-0">قم بإضافة اختبار جديد وتعيينه للكورس أو الوحدة المناسبة</p>
            </div>
            <a href="{{ route('teacher.dashboard') }}" class="back-btn">
                <i class="fas fa-arrow-right ms-2"></i> العودة للرئيسية
            </a>
        </div>

        <div class="form-card">
            @if ($errors->any())
                <div class="alert alert-danger mb-4" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: #fecaca;">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('teacher.quiz.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label">عنوان الكويز *</label>
                    <input type="text" name="title" class="form-control" placeholder="مثال: اختبار الوحدة الأولى - النحو" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">وصف الكويز</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="وصف قصير لمحتوى الاختبار..."></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">درجة النجاح % *</label>
                        <input type="number" name="passing_grade" class="form-control" value="50" min="0" max="100" required>
                    </div>
                </div>

                <div class="mb-4 p-3 rounded" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                    <h6 class="text-white mb-3"><i class="fas fa-filter text-primary ms-2"></i>تحديد المسار الدراسي</h6>
                    @livewire('quiz-selector')
                </div>

                <button type="submit" class="btn-submit">
                    حفظ ومتابعة لإضافة الأسئلة <i class="fas fa-arrow-left me-2"></i>
                </button>
            </form>
        </div>

    </main>
</div>

@livewireScripts
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
