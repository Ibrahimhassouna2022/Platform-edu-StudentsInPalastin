@extends('layouts.app')

@section('content')
<style>
    /* LMS/Moodle-like Theme - Single Page View */
    body {
        background-color: #f2f2f2;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Floating Timer Header */
    .sticky-header-info {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: #fff;
        border-bottom: 2px solid #c02424;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        padding: 10px 0;
    }

    .info-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: bold;
        color: #333;
    }

    .timer-text {
        font-family: monospace;
        font-size: 1.3rem;
        color: #c02424;
    }

    /* Question Block */
    .question-block {
        display: flex; /* Side-by-side layout */
        background-color: #fff;
        border: 1px solid #dee2e6;
        margin-bottom: 30px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    /* Info Box (Left/Right side) */
    .q-info-box {
        width: 140px;
        min-width: 140px;
        background-color: #f8f9fa;
        border-left: 1px solid #dee2e6; /* In RTL */
        padding: 15px;
        font-size: 0.85rem;
        color: #666;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .q-number {
        font-size: 1.2rem;
        font-weight: bold;
        color: #c02424; 
        margin-bottom: 5px;
        display: block;
    }

    .q-status {
        display: block;
        line-height: 1.2;
    }

    .q-score {
        display: block;
        line-height: 1.2;
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 10px;
        margin-bottom: 5px;
    }

    .q-flag {
        color: #333;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
    }

    /* Content Box */
    .q-content-box {
        flex-grow: 1;
        padding: 25px;
        background-color: #e7f3f5; /* Light blue tint */
    }

    .q-text {
        font-size: 1.1rem;
        font-weight: 500;
        margin-bottom: 25px;
        color: #212529;
        line-height: 1.7;
    }

    /* Answers */
    .answer-row {
        margin-bottom: 12px;
        background: transparent;
        border: none;
    }

    .answer-label {
        display: flex;
        gap: 12px;
        cursor: pointer;
        padding: 8px;
        align-items: flex-start;
        border-radius: 4px;
        transition: background 0.2s;
    }
    
    .answer-label:hover {
        background-color: rgba(0,0,0,0.03);
    }

    .answer-radio {
        margin-top: 6px;
        transform: scale(1.2);
    }

    .answer-text {
        font-size: 1rem;
    }

    /* Submit Section */
    .submit-section {
        background: #fff;
        padding: 20px;
        border: 1px solid #dee2e6;
        text-align: center;
        margin-top: 20px;
        margin-bottom: 40px;
    }

</style>

<!-- Sticky Info Bar -->
<div class="sticky-header-info mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="info-item">
            <span class="text-muted">الاختبار:</span>
            <span>{{ $quiz->title }}</span>
        </div>
        
        <div class="info-item">
            <i class="far fa-clock"></i>
            <span class="text-muted ms-1">الوقت المتبقي:</span>
            <span id="timer" class="timer-text">--:--:--</span>
        </div>
        
        <div class="info-item d-none d-md-flex">
            <i class="fas fa-user-circle fs-5"></i>
            <span>{{ Auth::user()->name ?? 'اسم الطالب' }}</span>
        </div>
    </div>
</div>

<div class="container pb-5" style="direction: rtl; max-width: 1000px;">
    <form id="quizForm" action="{{ route('student.quiz.submit', $quiz->id) }}" method="POST">
        @csrf
        
        <div class="d-flex flex-column gap-3">
            @foreach($quiz->questions as $index => $question)
                <div class="question-slide" id="question-{{ $index }}">
                    <div class="question-block rounded-1 overflow-hidden">
                        <!-- Info Column -->
                        <div class="q-info-box border-end-0 border-start">
                            <span class="q-number text-primary">سؤال {{ $index + 1 }}</span>
                            <span class="q-status text-muted small" id="status-{{ $index }}">لم يتم الإجابة بعد</span>
                            <span class="q-score text-muted small">الدرجة من 1.00</span>
                            <div class="mt-auto pt-3 border-top">
                                <div class="q-flag small text-muted">
                                    <i class="far fa-flag"></i> علم السؤال
                                </div>
                            </div>
                        </div>

                        <!-- Content Column -->
                        <div class="q-content-box">
                            <div class="q-text">
                                {!! nl2br(e($question->question_text)) !!}
                            </div>

                            <div class="q-answers mt-4">
                                @if($question->question_type === 'Text')
                                    <div class="form-group">
                                        <label class="mb-2 fw-bold text-primary">الإجابة:</label>
                                        <textarea name="text_answers[{{ $question->id }}]" 
                                            class="form-control modern-answer-textarea" 
                                            rows="4" 
                                            placeholder="اكتب إجابتك هنا..."
                                            oninput="markAnswered({{ $index }})"></textarea>
                                    </div>
                                @else
                                    @foreach($question->answers as $aIndex => $answer)
                                        <div class="answer-row">
                                            <label class="answer-label">
                                                <input type="radio" 
                                                    class="answer-radio form-check-input mt-1" 
                                                    name="answers[{{ $question->id }}]" 
                                                    value="{{ $answer->id }}" 
                                                    onchange="markAnswered({{ $index }})">
                                                <span class="answer-text text-dark">
                                                    <span class="fw-bold me-1 text-muted">{{ chr(97 + $loop->index) }}.</span> 
                                                    {{ $answer->option_text }}
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <style>
            /* Custom Style for Text Area */
            .modern-answer-textarea {
                border: 2px solid #0f6cb4 !important; /* Moodle Blue */
                border-radius: 12px !important;
                background-color: #ffffff;
                padding: 15px;
                font-size: 1.05rem;
                box-shadow: 0 4px 10px rgba(15, 108, 180, 0.05); /* Subtle blue shadow */
                transition: all 0.3s ease;
                resize: vertical;
                min-height: 120px;
            }
            
            .modern-answer-textarea:focus {
                border-color: #0d5ca0 !important;
                box-shadow: 0 0 0 4px rgba(15, 108, 180, 0.15) !important;
                background-color: #fcfdff;
            }
            
            .modern-answer-textarea::placeholder {
                color: #a0a0a0;
                font-weight: normal;
            }
        </style>

        <!-- Final Submit Button -->
        <div class="submit-section shadow-sm rounded-1">
            <h5 class="mb-3 fw-bold">هل انتهيت من الاختبار؟</h5>
            <p class="text-muted small mb-4">تأكد من مراجعة جميع إجاباتك قبل الضغط على زر التسليم النهائي.</p>
            <button type="button" 
                    class="btn btn-primary px-5 py-2 fw-bold rounded-1" 
                    onclick="if(confirm('هل أنت متأكد من تسليم الاختبار وإنهاء المحاولة؟ لن تتمكن من التعديل بعد ذلك.')) document.getElementById('quizForm').submit();">
                تسليم المحاولة وإنهاء الاختبار
            </button>
        </div>

    </form>
</div>

<script>
    const totalQuestions = {{ $quiz->questions->count() }};
    let timeLeft = {{ ($quiz->duration ?? 60) * 60 * 1000 }}; 

    const timerEl = document.getElementById('timer');

    // Timer Interval
    const timerInterval = setInterval(() => {
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            document.getElementById('quizForm').submit();
        }
        
        let hours = Math.floor((timeLeft / (1000 * 60 * 60)) % 24);
        let minutes = Math.floor((timeLeft / (1000 * 60)) % 60);
        let seconds = Math.floor((timeLeft / 1000) % 60);

        timerEl.innerHTML = 
            (hours < 10 ? "0" + hours : hours) + ":" +
            (minutes < 10 ? "0" + minutes : minutes) + ":" +
            (seconds < 10 ? "0" + seconds : seconds);

        if (timeLeft < 5 * 60 * 1000) {
            timerEl.style.color = 'red';
            timerEl.classList.add('blink');
        }

        timeLeft -= 1000;
    }, 1000);

    function markAnswered(index) {
        // Update status text in the info box
        const statusSpan = document.getElementById(`status-${index}`);
        if(statusSpan) {
            statusSpan.innerHTML = 'تم حفظ الإجابة';
            statusSpan.classList.remove('text-muted');
            statusSpan.classList.add('text-success'); 
            statusSpan.style.fontWeight = 'bold';
        }
    }
</script>
@endsection
