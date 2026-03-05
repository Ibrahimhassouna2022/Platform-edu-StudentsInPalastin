<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - المعلم</title>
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

        /* Greeting */
        .greeting-section { margin-bottom: 2rem; }
        .greeting-section h2 { font-weight: 800; font-size: 2.2rem; margin-bottom: 0.5rem; }
        .greeting-section p { color: var(--text-muted); }

        /* Stats Cards */
        .stat-card {
            background-color: var(--bg-card);
            border-radius: 16px;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .status-badge.orange { color: var(--accent-orange); border: 1px solid rgba(249, 115, 22, 0.3); }
        .status-badge.green { color: var(--accent-green); border: 1px solid rgba(16, 185, 129, 0.3); }
        .status-badge.blue { color: var(--accent-blue); border: 1px solid rgba(59, 130, 246, 0.3); }

        .stat-icon-box {
            width: 40px; 
            height: 40px; 
            border-radius: 10px;
            display: flex; 
            align-items: center; 
            justify-content: center;
            font-size: 1.2rem;
        }

        .stat-number { font-size: 2.5rem; font-weight: 800; line-height: 1; }
        .stat-label { font-size: 0.9rem; color: var(--text-muted); }
        
        /* Top border lines for cards */
        .card-line { height: 3px; width: 100px; border-radius: 2px; position: absolute; top: 0; left: 1.5rem; }

        /* Action Grid */
        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem; 
            margin-top: 2rem;
        }
        .section-header i { margin-left: 10px; color: var(--accent-blue); }
        .section-header h5 { margin: 0; font-weight: 700; font-size: 1.1rem; }

        .action-card {
            background-color: var(--bg-card);
            border-radius: 24px;
            padding: 2rem;
            text-align: center;
            transition: transform 0.2s;
            height: 100%;
            border: 1px solid rgba(255,255,255,0.02);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .action-card:hover { transform: translateY(-5px); background-color: #1a2436; }

        .action-icon-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(255,255,255,0.03);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--accent-blue);
            position: relative;
        }
        /* Small plus badge for first card */
        .icon-badge {
            position: absolute;
            top: 0; right: 0;
            width: 20px; height: 20px;
            background: var(--accent-green);
            border-radius: 50%;
            font-size: 0.7rem;
            color: white;
            display: flex; align-items: center; justify-content: center;
        }

        .action-title { font-size: 1.2rem; font-weight: 800; margin-bottom: 0.5rem; }
        .action-sub { font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.5rem; line-height: 1.5; }

        .action-btn {
            background-color: var(--accent-blue);
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            width: 100%;
            display: block;
            border: none;
        }
        .action-btn-outline {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--text-muted);
            padding: 0.8rem 2rem;
            border-radius: 12px;
            width: 100%;
        }
        .action-btn-outline:hover { border-color: var(--text-muted); color: white; }

        /* Specific modifications for "Student Management" Card */
        .btn-group-custom {
            display: flex;
            gap: 10px;
            width: 100%;
        }
        .btn-half { flex: 1; padding: 0.6rem; font-size: 0.9rem; }
        .btn-dark-grey { background-color: #334155; color: white; border: none; }

        /* Table Section (Hidden by default or shown below) */
        .student-table-container {
            margin-top: 3rem;
            background: var(--bg-card);
            border-radius: 20px;
            padding: 2rem;
        }

        /* Modal Overrides */
        .modal-content { background-color: var(--bg-card); color: white; border: 1px solid #334155; }
        .modal-header { border-bottom: 1px solid #334155; }
        .btn-close { filter: invert(1); }
        .form-control, .form-select {
            background-color: var(--bg-dark);
            border: 1px solid #334155;
            color: white;
        }
        .form-control:focus { background-color: var(--bg-dark); color: white; border-color: var(--accent-blue); box-shadow: none; }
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
                <h6> {{ $user->name }} </h6>
                <span>  اللغة العربية</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="nav-menu">
            <a href="#" class="nav-item active">
                <i class="fas fa-th-large"></i> نظرة عامة
            </a>
            <a href="#students-section" class="nav-item">
                <i class="fas fa-users"></i> إدارة الطلاب
            </a>
            <a href="{{ route('teacher.quizzes.index') }}" class="nav-item">
                <i class="fas fa-clipboard-check"></i> إدارة الكويزات
            </a>
            <a href="{{ route('teacher.videos') }}" class="nav-item">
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
                <i class="far fa-calendar-alt ms-2"></i> الإثنين، 15 أكتوبر 2023
            </div>
            <div class="logo-area">
                <h5>لوحة التحكم</h5>
                <span class="text-muted small">أهلاً بك في مساحتك التعليمية</span>
            </div>
        </header>

        <!-- Greeting -->
        <div class="greeting-section text-center">
            <h2>مرحبا بك استاذ  {{ $user->name }} 👋</h2>
            <p>إليك ملخص شامل لأداء طلاب وحالة التسجيل.</p>
        </div>

    <!-- Alerts -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.4); color: #d1fae5;">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.4); color: #fee2e2;">
        <i class="fas fa-exclamation-circle me-2"></i> يرجى التحقق من المدخلات
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Stats Row (Directly from Image) -->
        <div class="row g-4 mb-5">
            <!-- Card 1: Waiting -->
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="card-line" style="background: var(--accent-orange);"></div>
                    <div class="stat-header">
                        <span class="status-badge orange"><i class="far fa-clock ms-1"></i> الانتظار</span>
                        <div class="stat-icon-box" style="background: rgba(249, 115, 22, 0.1); color: var(--accent-orange);">
                             <i class="fas fa-user-slash"></i>
                        </div>
                    </div>
                    <div>
                        <div class="stat-label">الطلاب غير المشتركين</div>
                        <div class="stat-number">{{ $students->total() - $students->where('active_subscriptions_count', '>', 0)->count() }}</div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Active -->
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="card-line" style="background: var(--accent-green);"></div>
                    <div class="stat-header">
                        <span class="status-badge green"><i class="fas fa-check-circle ms-1"></i> نشط</span>
                        <div class="stat-icon-box" style="background: rgba(16, 185, 129, 0.1); color: var(--accent-green);">
                             <i class="fas fa-shield-alt"></i>
                        </div>
                    </div>
                    <div>
                        <div class="stat-label">الطلاب المشتركين بالكورسات</div>
                        <div class="stat-number">{{ $activeStudentsCount }}</div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Total -->
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="card-line" style="background: var(--accent-blue);"></div>
                    <div class="stat-header">
                        <span class="status-badge blue"><i class="fas fa-check-double ms-1"></i> الكل</span>
                        <div class="stat-icon-box" style="background: rgba(59, 130, 246, 0.1); color: var(--accent-blue);">
                             <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div>
                        <div class="stat-label">الطلاب المسجلين بالمنصة</div>
                        <div class="stat-number">{{ $students->total() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Header -->
        <div class="section-header">
             <i class="fas fa-layer-group"></i> <h5>إدارة شاملة</h5>
        </div>

        <!-- Action Grid -->
        <div class="row g-4">
            
            <!-- Student Management (Custom Buttons) -->
            <div class="col-md-6">
                <div class="action-card">
                    <div class="action-icon-circle" style="color: var(--accent-green);">
                        <i class="fas fa-user-cog"></i>
                        <span class="icon-badge"><i class="fas fa-check"></i></span>
                    </div>
                    <h4 class="action-title">إدارة الطلاب</h4>
                    <p class="action-sub">تحكم كامل ببيانات الطلاب، تعديل الملفات، وفك الحجب عن الطلاب في الكورسات.</p>
                    <div class="btn-group-custom">
                         <button class="action-btn btn-half" style="background-color: var(--accent-green)" onclick="document.getElementById('students-section').scrollIntoView({behavior: 'smooth'})">
                            <i class="fas fa-unlock ms-1"></i> فك الحجب 
                        </button>
                        <button class="action-btn btn-half btn-dark-grey">
                            <i class="fas fa-pen ms-1"></i> تعديل
                        </button>
                    </div>
                </div>
            </div>

            <!-- New Quiz -->
            <div class="col-md-6">
                <div class="action-card">
                    <div class="action-icon-circle" style="color: var(--accent-blue);">
                        <i class="fas fa-plus"></i>
                    </div>
                    <h4 class="action-title">إنشاء كويز جديد</h4>
                    <p class="action-sub">قم بإعداد اختبارات جديدة وتقييمات للطلاب بسهولة مع خيارات متنوعة للأسئلة.</p>
                    <a href="{{ route('teacher.quiz.create') }}" class="action-btn">
                        البدء الآن <i class="fas fa-arrow-left ms-2"></i>
                    </a>
                </div>
            </div>



            <!-- Quiz Management -->
            <div class="col-md-6">
                 <div class="action-card">
                    <div class="action-icon-circle" style="color: #8b5cf6;">
                        <i class="fas fa-list-alt"></i>
                    </div>
                    <h4 class="action-title">إدارة الكويزات</h4>
                    <p class="action-sub">استعرض الكويزات الحالية، قم بالتعديل عليها، أو اطلع على نتائج الطلاب بالتفصيل.</p>
                    <a href="{{ route('teacher.quizzes.index') }}" class="action-btn-outline">
                         عرض المكتبة
                    </a>
                </div>
            </div>

            <!-- Video Management -->
            <div class="col-md-6">
                 <div class="action-card">
                    <div class="action-icon-circle" style="color: #ef4444;">
                        <i class="fas fa-video"></i>
                    </div>
                    <h4 class="action-title">إدارة الفيديوهات</h4>
                    <p class="action-sub">إدارة مكتبة الفيديوهات، رفع دروس جديدة، ومتابعة المحتوى التعليمي.</p>
                    <div class="d-flex gap-2 w-100">
                        <a href="{{ route('teacher.videos') }}" class="action-btn-outline flex-grow-1">
                             المكتبة
                        </a>
                        <a href="{{ route('teacher.upload.video.form') }}" class="action-btn flex-grow-1">
                             <i class="fas fa-upload"></i> رفع جديد
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student List (Moved below to support functionality) -->
        <div id="students-section" class="student-table-container">
            <h5 class="mb-4 fw-bold">قائمة الطلاب والاشتراكات</h5>
            <!-- Search -->
            <form method="GET" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-9">
                        <input type="text" id="searchInput" name="search" class="form-control py-2" placeholder="بحث عن طالب..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100 h-100">بحث</button>
                    </div>
                </div>
            </form>

            <div id="search-results-container">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
                    <thead>
                        <tr class="text-muted small">
                            <th>#</th>
                            <th>الطالب</th>
                            <th>حالة الكورسات</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>
                                <div class="fw-bold">{{ $student->first_name }} {{ $student->last_name }}</div>
                                <small class="text-muted">{{ $student->email }}</small>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($allCourses as $course)
                                        @php
                                            $isSubscribed = $student->subscriptions->where('course_id', $course->id)->where('status', 'completed')->where('end_date', '>', now())->isNotEmpty();
                                        @endphp
                                        @if($isSubscribed)
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25" title="مشترك">
                                                <i class="fas fa-check-circle me-1"></i> {{ $course->title }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-muted border border-secondary border-opacity-25" title="غير مشترك">
                                                <i class="fas fa-times-circle me-1"></i> {{ $course->title }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                        <td>
    <div class="d-flex flex-column gap-2">

        <!-- فك كورس -->
        <button class="btn btn-sm btn-outline-success"
                data-bs-toggle="modal"
                data-bs-target="#unlockModal{{ $student->id }}">
            <i class="fas fa-unlock"></i> فك كورس
        </button>

        <!-- إعادة تعيين الجهاز -->
        <form method="POST"
              action="{{ route('students.resetDevice', $student->id) }}"
              onsubmit="return confirm('هل أنت متأكد من إعادة تعيين جهاز هذا الطالب؟');">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                <i class="fas fa-mobile-alt"></i> إعادة تعيين الجهاز
            </button>
        </form>

    </div>
</td>

                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted">لا يوجد طلاب</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $students->withQueryString()->links() }}
            </div>
            </div>
        </div>

    </main>
</div>

<!-- Inline Modals (Required for functionality) -->
@foreach($students as $student)
<!-- Unlock Modal -->
<div class="modal fade" id="unlockModal{{ $student->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">فك حجب كورس: {{ $student->first_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('teacher.unlock.course') }}" method="POST">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                    <div class="mb-3">
                        <label class="form-label">اختر الكورس</label>
                        <select name="course_id" class="form-select" required>
                            @foreach($allCourses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الأيام</label>
                        <input type="number" name="duration_days" class="form-control" value="30">
                    </div>
                    <button type="submit" class="btn btn-success w-100">تأكيد</button>
                </form>
            </div>
        </div>
    </div>
</div>


@endforeach

<!-- Scripts -->
<script>
    let debounceTimer;
    document.getElementById('searchInput').addEventListener('input', function(e) {
        clearTimeout(debounceTimer);
        const query = e.target.value;
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('search', query);
        currentUrl.searchParams.set('page', 1); // Reset to page 1 on new search

        debounceTimer = setTimeout(() => {
            fetch(currentUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContent = doc.getElementById('search-results-container');
                if(newContent) {
                    document.getElementById('search-results-container').innerHTML = newContent.innerHTML;
                }
                // Update URL history so refresh keeps search
                window.history.pushState({}, '', currentUrl);
            })
            .catch(err => console.error('Search Error:', err));
        }, 300);
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
