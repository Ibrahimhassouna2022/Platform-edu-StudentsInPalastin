<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الكويز | لوحة التحكم</title>
    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #0f172a;
            --bg-card: #1e293b;
            --accent-blue: #3b82f6;
            --accent-green: #10b981;
            --accent-red: #ef4444;
            --text-main: #ffffff;
            --text-muted: #94a3b8;
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            padding: 20px;
        }
        
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: var(--bg-card);
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.05);
        }
        
        .form-control, .form-select {
            background-color: rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
        }
        
        .form-control:focus, .form-select:focus {
            background-color: rgba(0,0,0,0.3);
            border-color: var(--accent-blue);
            color: white;
            box-shadow: none;
        }
        
        .btn-primary {
            background: var(--accent-blue);
            border: none;
            padding: 10px 30px;
        }
        
        .btn-secondary {
            background: var(--text-muted);
            border: none;
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">تعديل الكويز: {{ $quiz->title }}</h3>
        <a href="{{ route('teacher.quizzes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-right me-2"></i> رجوع
        </a>
    </div>
    
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
<form action="{{ route('quiz.update', $quiz->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row mb-3">
            <div class="col-md-12">
                <label for="title" class="form-label">عنوان الكويز</label>
                <input type="text" class="form-control" id="title" name="title" 
                       value="{{ old('title', $quiz->title) }}" required>
                @error('title')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-12">
                <label for="description" class="form-label">الوصف</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $quiz->description) }}</textarea>
                @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="passing_grade" class="form-label">درجة النجاح (%)</label>
                <input type="number" class="form-control" id="passing_grade" name="passing_grade" 
                       min="0" max="100" value="{{ old('passing_grade', $quiz->passing_grade) }}" required>
                @error('passing_grade')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            
            <div class="col-md-6">
                <label for="course_id" class="form-label">الكورس</label>
                <select class="form-select" id="course_id" name="course_id">
                    <option value="">اختر كورس</option>
                    @foreach(\App\Models\Course::all() as $course)
                        <option value="{{ $course->id }}" {{ $quiz->course_id == $course->id ? 'selected' : '' }}>
                            {{ $course->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-6">
                <label for="unit_id" class="form-label">الوحدة</label>
                <select class="form-select" id="unit_id" name="unit_id">
                    <option value="">اختر وحدة</option>
                    @foreach(\App\Models\Unit::all() as $unit)
                        <option value="{{ $unit->id }}" {{ $quiz->unit_id == $unit->id ? 'selected' : '' }}>
                            {{ $unit->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-6">
                <label for="lesson_id" class="form-label">الدرس</label>
                <select class="form-select" id="lesson_id" name="lesson_id">
                    <option value="">اختر درس</option>
                    @foreach(\App\Models\Lesson::all() as $lesson)
                        <option value="{{ $lesson->id }}" {{ $quiz->lesson_id == $lesson->id ? 'selected' : '' }}>
                            {{ $lesson->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="d-flex justify-content-between mt-4 mb-4">
            <h4 class="fw-bold"><i class="fas fa-list-ol me-2"></i> أسئلة الكويز ({{ $quiz->questions->count() }})</h4>
            <a href="{{ route('questions.create', $quiz->id) }}" class="btn btn-sm btn-success">
                <i class="fas fa-plus me-1"></i> إضافة سؤال جديد
            </a>
        </div>

        <div class="card bg-dark border-secondary mb-4">
            <div class="card-body p-0">
                @if($quiz->questions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0" style="background-color: transparent;">
                        <thead>
                            <tr>
                                <th style="background-color: rgba(255,255,255,0.05);">#</th>
                                <th style="background-color: rgba(255,255,255,0.05);">السؤال</th>
                                <th style="background-color: rgba(255,255,255,0.05);">النوع</th>
                                <th style="background-color: rgba(255,255,255,0.05);">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($quiz->questions as $index => $question)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ Str::limit($question->question_text, 50) }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $question->question_type }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('questions.edit', $question->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('questions.destroy', $question->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا السؤال؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger" onclick="if(confirm('هل أنت متأكد؟')) this.closest('form').submit();">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center p-4 text-muted">
                    <i class="fas fa-question-circle fa-3x mb-3"></i>
                    <p>لا توجد أسئلة مضافة لهذا الكويز بعد.</p>
                </div>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <div>
                 {{-- Removed old manage button as it's now integrated --}}
            </div>
            
            <div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> حفظ بيانات الكويز
                </button>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Optional: Add AJAX for dependent dropdowns
    document.addEventListener('DOMContentLoaded', function() {
        const courseSelect = document.getElementById('course_id');
        const unitSelect = document.getElementById('unit_id');
        
        if (courseSelect) {
            courseSelect.addEventListener('change', function() {
                // يمكنك إضافة AJAX لجلب الوحدات الخاصة بالكورس المحدد
            });
        }
    });
</script>
</body>
</html>