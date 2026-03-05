<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة التحكم - المعلم')</title>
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
            /* Placeholder image style */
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

        .logout-btn {
            margin-top: auto;
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 1rem;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            transition: 0.2s;
        }
        .logout-btn:hover { background: rgba(255,255,255,0.05); color: white; }

        /* Main Content Elements */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }
        .logo-area { border-right: 3px solid var(--accent-blue); padding-right: 15px; }
        .logo-area h5 { margin: 0; font-weight: 800; }
        .date-badge {
            background: var(--bg-card);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.9rem;
            color: var(--text-muted);
            border: 1px solid rgba(255,255,255,0.05);
        }

        /* Common Elements */
        .card { background-color: var(--bg-card); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; }
        .form-control, .form-select { background-color: var(--bg-dark); border: 1px solid #334155; color: white; }
        .form-control:focus, .form-select:focus { background-color: var(--bg-dark); color: white; border-color: var(--accent-blue); box-shadow: none; }
        .table-dark { --bs-table-bg: var(--bg-card); }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <!-- User Profile -->
        <div class="user-profile">
            <div class="user-avatar"></div>
            <div class="user-info">
                <h6>{{ Auth::user()->name ?? 'المعلم' }}</h6>
                <span>اللغة العربية</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="nav-menu">
            <a href="{{ route('teacher.dashboard') }}" class="nav-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> نظرة عامة
            </a>
            <a href="{{ route('teacher.dashboard') }}#students-section" class="nav-item">
                <i class="fas fa-users"></i> إدارة الطلاب
            </a>
            <a href="{{ route('teacher.quizzes.index') }}" class="nav-item {{ request()->routeIs('teacher.quizzes.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i> إدارة الكويزات
            </a>
            <a href="{{ route('teacher.videos') }}" class="nav-item {{ request()->routeIs('teacher.videos*') ? 'active' : '' }}">
                <i class="fas fa-video"></i> إدارة الفيديوهات
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-cog"></i> الإعدادات
            </a>
        </nav>

        <!-- Logout -->
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="logout-btn">
            <i class="fas fa-sign-out-alt ms-2"></i> تسجيل الخروج
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        
        <!-- Top Bar -->
        <header class="top-bar">
            <div class="date-badge">
                <i class="far fa-calendar-alt ms-2"></i> {{ now()->format('Y-m-d') }}
            </div>
            <div class="logo-area">
                <h5>لوحة التحكم</h5>
                <span class="text-muted small">أهلاً بك في مساحتك التعليمية</span>
            </div>
        </header>

         <!-- Alert Messages -->
         @if(session('success'))
         <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.4); color: #d1fae5;">
             <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
             <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
         </div>
         @endif
         @if($errors->any())
         <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.4); color: #fee2e2;">
             <i class="fas fa-exclamation-circle me-2"></i> يرجى التحقق من المدخلات
             <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
         </div>
         @endif

        @yield('content')

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
