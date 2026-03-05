<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل السؤال | لوحة التحكم</title>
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
    </style>
</head>
<body>

<div class="form-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">تعديل السؤال</h3>
        <a href="{{ route('teacher.quizzes.edit', $question->quiz_id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-right me-2"></i> رجوع للكويز
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <form action="{{ route('questions.update', $question->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">نص السؤال</label>
            <input type="text" name="question_text" class="form-control" value="{{ $question->question_text }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">نوع السؤال</label>
            <select name="question_type" class="form-select" id="questionType" required onchange="toggleAnswers()">
                <option value="MCQ" {{ $question->question_type == 'MCQ' ? 'selected' : '' }}>اختيار من متعدد</option>
                <option value="True/False" {{ $question->question_type == 'True/False' ? 'selected' : '' }}>صح / خطأ</option>
               <option value="Text" {{ $question->question_type == 'Text' ? 'selected' : '' }}>نصي</option>

            </select>
        </div>

        <!-- MCQ Answers Section -->
        <div id="answersSection" class="{{ $question->question_type == 'MCQ' ? '' : 'd-none' }}">
            <h5 class="mt-4 mb-3">الإجابات (اختيار من متعدد)</h5>
            <div id="answersContainer">
                @foreach($question->answers as $index => $answer)
                <div class="input-group mb-2" id="row-{{ $index }}">
                    <input type="hidden" name="answers[{{ $index }}][id]" value="{{ $answer->id }}">
                    <div class="input-group-text">
                        <input class="form-check-input mt-0" type="radio" name="correct_answer" value="{{ $index }}" {{ $answer->is_correct ? 'checked' : '' }}>
                    </div>
                    <input type="text" name="answers[{{ $index }}][text]" class="form-control" value="{{ $answer->option_text }}" placeholder="نص الإجابة">
                    <input type="hidden" name="answers[{{ $index }}][is_correct]" class="is-correct-input" value="{{ $answer->is_correct ? '1' : '0' }}">
                    <button type="button" class="btn btn-outline-danger" onclick="removeAnswer({{ $index }})"><i class="fas fa-trash"></i></button>
                </div>
                @endforeach
                @if($question->answers->count() == 0)
                    @for($i=0; $i<4; $i++)
                    <div class="input-group mb-2" id="row-{{ $i }}">
                        <div class="input-group-text">
                            <input class="form-check-input mt-0" type="radio" name="correct_answer" value="{{ $i }}" {{ $i==0 ? 'checked' : '' }}>
                        </div>
                        <input type="text" name="answers[{{ $i }}][text]" class="form-control" placeholder="الإجابة {{ $i+1 }}">
                        <input type="hidden" name="answers[{{ $i }}][is_correct]" class="is-correct-input" value="{{ $i==0 ? '1' : '0' }}">
                        <button type="button" class="btn btn-outline-danger" onclick="removeAnswer({{ $i }})"><i class="fas fa-trash"></i></button>
                    </div>
                    @endfor
                @endif
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addAnswer()">
                <i class="fas fa-plus"></i> إضافة خيار
            </button>
            <div class="text-muted mt-2"><small><i class="fas fa-info-circle"></i> اختر الدائرة بجانب الإجابة الصحيحة.</small></div>
        </div>
        
        <!-- True/False Answers Section -->
        <div id="trueFalseSection" class="{{ $question->question_type == 'True/False' ? '' : 'd-none' }}">
             <h5 class="mt-4 mb-3">الإجابة الصحيحة</h5>
             <div class="d-flex gap-4 p-3 border rounded border-secondary bg-opacity-10 bg-secondary">
                 <div class="form-check">
                     <input class="form-check-input" type="radio" name="tf_correct" id="tf_true" value="1" 
                        {{ $question->answers->where('option_text', 'صح')->where('is_correct', 1)->count() > 0 ? 'checked' : '' }}>
                     <label class="form-check-label text-white" for="tf_true">صح</label>
                 </div>
                 <div class="form-check">
                     <input class="form-check-input" type="radio" name="tf_correct" id="tf_false" value="0"
                        {{ $question->answers->where('option_text', 'خطأ')->where('is_correct', 1)->count() > 0 ? 'checked' : '' }}>
                     <label class="form-check-label text-white" for="tf_false">خطأ</label>
                 </div>
             </div>
        </div>

        <!-- Text Answer Section -->
        <div id="textSection" class="{{ $question->question_type == 'Text' ? '' : 'd-none' }}">
             <h5 class="mt-4 mb-3">الإجابة النموذجية</h5>
             <input type="text" name="text_answer" class="form-control" 
                value="{{ $question->question_type == 'Text' && $question->answers->first() ? $question->answers->first()->option_text : '' }}" 
                placeholder="أدخل الإجابة النصية الصحيحة (سيتم مطابقتها مع إجابة الطالب)">
        </div>

        <div class="mt-4 d-flex justify-content-between align-items-center">
            <a href="{{ route('teacher.quizzes.edit', $question->quiz_id) }}" class="btn btn-secondary">
                <i class="fas fa-times me-1"></i> إلغاء
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> حفظ التعديلات
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Initialize index counter based on existing answers
    let answerIndex = {{ $question->answers->count() > 0 ? $question->answers->count() : 4 }};

    function toggleAnswers() {
        const type = document.getElementById('questionType').value;
        const answersSection = document.getElementById('answersSection');
        const trueFalseSection = document.getElementById('trueFalseSection');
        const textSection = document.getElementById('textSection');
        
        answersSection.classList.add('d-none');
        trueFalseSection.classList.add('d-none');
        textSection.classList.add('d-none');
        
        if (type === 'MCQ') {
            answersSection.classList.remove('d-none');
        } else if (type === 'True/False') {
            trueFalseSection.classList.remove('d-none');
        } else if (type === 'Text') {
            textSection.classList.remove('d-none');
        }
    }

    function addAnswer() {
        const container = document.getElementById('answersContainer');
        const html = `
            <div class="input-group mb-2" id="row-${answerIndex}">
                <div class="input-group-text">
                    <input class="form-check-input mt-0" type="radio" name="correct_answer" value="${answerIndex}">
                </div>
                <input type="text" name="answers[${answerIndex}][text]" class="form-control" placeholder="خيـار جديد">
                <input type="hidden" name="answers[${answerIndex}][is_correct]" class="is-correct-input" value="0">
                <button type="button" class="btn btn-outline-danger" onclick="removeAnswer(${answerIndex})"><i class="fas fa-trash"></i></button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        answerIndex++;
    }

    function removeAnswer(index) {
        const el = document.getElementById(`row-${index}`);
        if(el) el.remove();
    }

    // Event delegation for radio button changes
    document.addEventListener('change', function(e) {
        if (e.target.name === 'correct_answer') {
            document.querySelectorAll('.is-correct-input').forEach(input => input.value = '0');
            const idx = e.target.value;
            const hidden = document.querySelector(`input[name="answers[${idx}][is_correct]"]`);
            if (hidden) hidden.value = '1';
        }
    });

    // Update hidden inputs when radio changes (Backup for direct clicks if delegation misses)
    /*
    document.querySelectorAll('input[name="correct_answer"]').forEach(radio => {
        radio.addEventListener('change', function() {
            // ... Logic handled by delegation above
        });
    });
    */
</script>
</body>
</html>
