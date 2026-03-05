@extends('layouts.app')

@section('content')
<style>
    /* LMS/Moodle-like Theme for Results */
    body {
        background-color: #f2f2f2;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* General Layout */
    .result-header {
        background: #fff;
        border: 1px solid #dcdcdc;
        padding: 20px;
        margin-bottom: 30px;
        border-top: 3px solid #0f6cb4; /* Moodle Blue */
    }

    .summary-table {
        width: 100%;
        font-size: 0.9rem;
    }
    .summary-table td {
        padding: 8px;
        border-bottom: 1px solid #eee;
    }
    .summary-table td:first-child {
        font-weight: bold;
        text-align: right;
        color: #c02424;
        width: 150px;
    }

    /* Question Block */
    .question-block {
        display: flex;
        background-color: #fff;
        border: 1px solid #dee2e6;
        margin-bottom: 30px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    /* Info Box */
    .q-info-box {
        width: 140px;
        min-width: 140px;
        background-color: #f8f9fa;
        border-left: 1px solid #dee2e6; /* RTL */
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
        font-weight: bold;
    }

    .q-score {
        display: block;
        line-height: 1.2;
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 10px;
        margin-bottom: 5px;
    }

    /* Content Box */
    .q-content-box {
        flex-grow: 1;
        padding: 25px;
        background-color: #e7f3f5; /* Light blue tint */
        display: flex;
        flex-direction: column;
    }

    .q-text {
        font-size: 1.1rem;
        font-weight: 500;
        margin-bottom: 20px;
        color: #212529;
        line-height: 1.7;
    }

    /* Answers */
    .answer-row {
        margin-bottom: 12px;
        background: transparent;
        position: relative;
    }

    .answer-label {
        display: flex;
        gap: 12px;
        padding: 8px;
        align-items: flex-start;
        border-radius: 4px;
        width: 100%;
    }
    
    .answer-radio {
        margin-top: 6px;
        transform: scale(1.2);
    }

    .answer-text {
        font-size: 1rem;
        flex-grow: 1;
    }

    /* Feedback Section */
    .feedback-box {
        margin-top: 25px;
        background-color: #fcf8e3; /* Yellowish feedback bg */
        border: 1px solid #faebcc;
        color: #8a6d3b;
        padding: 15px;
        border-radius: 2px;
        font-size: 0.95rem;
    }
    
    .status-icon {
        font-size: 1.2rem;
    }

    .nav-grid-container {
        position: sticky;
        top: 20px;
    }

    .nav-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 5px;
    }
    
    .nav-sq {
        aspect-ratio: 1;
        border: 1px solid #ccc;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        cursor: pointer;
        position: relative;
    }
    
    .nav-sq.correct {
        border-bottom: 4px solid #198754;
    }
    .nav-sq.wrong {
        border-bottom: 4px solid #dc3545;
    }

    .q-correct-icon {
        color: #198754;
        margin-right: 10px;
    }
    .q-wrong-icon {
        color: #dc3545;
        margin-right: 10px;
    }

</style>

<div class="container py-4" style="direction: rtl;">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-9">
            
            <!-- Result Header/Summary -->
            <div class="result-header shadow-sm">
                <h4 class="mb-3 fw-bold text-dark">{{ $attempt->quiz->title }}</h4>
                <table class="summary-table">
                    <tr>
                        <td>الحالة:</td>
                        <td>منتهية</td>
                    </tr>
                    <tr>
                        <td>وقت التسليم:</td>
                        <td style="direction: ltr; text-align: right;">{{ $attempt->submitted_at->format('l, d F Y, h:i A') }}</td>
                    </tr>
                    <tr>
                        <td>الوقت المستغرق:</td>
                        <td>
                            @php
                                $start = \Carbon\Carbon::parse($attempt->created_at);
                                $end = \Carbon\Carbon::parse($attempt->submitted_at);
                                $diff = $end->diff($start);
                                echo $diff->format('%H:%I:%S');
                            @endphp
                        </td>
                    </tr>
                    <tr>
                        <td>العلامة:</td>
                        <td><b>{{ $attempt->score }}</b> من {{ $attempt->quiz->questions->count() }} ({{ round($attempt->percentage) }}%)</td>
                    </tr>
                </table>
            </div>

            <!-- Questions Loop -->
            @foreach($attempt->quiz->questions as $index => $question)
                @php
                    $userAnswer = $attempt->attemptAnswers->where('question_id', $question->id)->first();
                    $userAnswerId = $userAnswer ? $userAnswer->answer_id : null;
                    $isCorrect = $userAnswer ? $userAnswer->is_correct : false;
                    
                    // Correct answer object
                    $correctAnswerObj = $question->answers->where('is_correct', true)->first();
                @endphp
                
                <div class="question-block rounded-1 overflow-hidden" id="q{{ $index }}">
                    <!-- Info Box -->
                    <div class="q-info-box border-end-0 border-start">
                        <span class="q-number text-primary">سؤال {{ $index + 1 }}</span>
                        
                        @if($isCorrect)
                            <span class="q-status text-success">صحيح</span>
                        @else
                            <span class="q-status text-danger">خطأ</span>
                        @endif

                        <span class="q-score text-muted small">العلامة {{ $isCorrect ? '1.00' : '0.00' }} من 1.00</span>
                        
                        <div class="mt-auto pt-3 border-top">
                            <div class="q-flag small text-muted">
                                <i class="far fa-flag"></i> علم السؤال
                            </div>
                        </div>
                    </div>

                    <!-- Content Box -->
                    <div class="q-content-box">
                        <div class="q-text">
                            {!! nl2br(e($question->question_text)) !!}
                        </div>

                        <div class="q-answers">
                            @if($question->question_type === 'Text')
                                <div class="p-3 mb-2 {{ $isCorrect ? 'bg-success bg-opacity-10 border border-success' : 'bg-danger bg-opacity-10 border border-danger' }}">
                                    @if($isCorrect)
                                        <i class="fas fa-check-circle text-success me-2"></i> <strong>إجابتك مطابقة للإجابة النموذجية</strong>
                                    @else
                                        <i class="fas fa-times-circle text-danger me-2"></i> <strong>إجابتك غير مطابقة للإجابة النموذجية</strong>
                                    @endif
                                    <div class="mt-2 text-muted small">
                                        (يتم تصحيح الأسئلة النصية آلياً بناءً على تطابق النص)
                                    </div>
                                </div>
                            @else
                                @foreach($question->answers as $aIndex => $answer)
                                    @php
                                        $isSelected = ($userAnswerId == $answer->id);
                                        $isThisCorrect = $answer->is_correct;
                                    @endphp
                                    <div class="answer-row">
                                        <label class="answer-label">
                                            <input type="radio" 
                                                   class="answer-radio form-check-input mt-1" 
                                                   disabled
                                                   {{ $isSelected ? 'checked' : '' }}>
                                            
                                            <span class="answer-text text-dark">
                                                <span class="fw-bold me-1 text-muted">{{ chr(97 + $loop->index) }}.</span> 
                                                {{ $answer->option_text }}
                                            </span>

                                            <!-- Icons -->
                                            @if($isSelected && $isThisCorrect)
                                                <i class="fas fa-check text-success fs-5 q-correct-icon"></i>
                                            @elseif($isSelected && !$isThisCorrect)
                                                <i class="fas fa-times text-danger fs-5 q-wrong-icon"></i>
                                            @elseif(!$isSelected && $isThisCorrect)
                                                <i class="fas fa-check text-success fs-5 q-correct-icon opacity-50"></i>
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <!-- Feedback Box -->
                        <div class="feedback-box">
                            @if($isCorrect)
                                <div class="text-success fw-bold mb-1">إجابتك صحيحة</div>
                            @else
                                <div class="text-danger fw-bold mb-1">إجابتك خاطئة</div>
                            @endif
                            
                            <div class="mt-2">
                                الإجابة الصحيحة هي: 
                                <strong>{{ $correctAnswerObj->option_text ?? 'غير محدد' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            
             <div class="text-center mt-4 mb-5">
                <a href="{{ route('profile.myQuizzes') }}" class="btn btn-primary px-4 rounded-0">إنهاء المراجعة</a>
            </div>

        </div>

        <!-- Sidebar Navigation (Read Only) -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-0 nav-grid-container">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-bold">تصفح الاختبار</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light rounded p-2 d-flex align-items-center gap-2">
                             <div style="width: 30px; height: 30px; background: #ccc; border-radius: 4px; overflow:hidden;">
                                 <!-- Profile Placeholder -->
                                 <i class="fas fa-user text-white w-100 h-100 d-flex align-items-center justify-content-center"></i>
                             </div>
                             <small class="fw-bold">{{ Auth::user()->name ?? 'الطالب' }}</small>
                        </div>
                    </div>

                    <div class="nav-grid">
                        @foreach($attempt->quiz->questions as $index => $question)
                            @php
                                $uAns = $attempt->attemptAnswers->where('question_id', $question->id)->first();
                                $navClass = ($uAns && $uAns->is_correct) ? 'correct' : 'wrong';
                            @endphp
                            <a href="#q{{ $index }}" class="nav-sq {{ $navClass }} text-dark text-decoration-none">
                                {{ $index + 1 }}
                            </a>
                        @endforeach
                    </div>
                    
                    <a href="{{ route('profile.myQuizzes') }}" class="d-block mt-3 small text-decoration-none">إنهاء المراجعة</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
