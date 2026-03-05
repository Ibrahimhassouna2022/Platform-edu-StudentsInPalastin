<div class="container py-5" style="direction: rtl;">
    <style>
        /* Custom Dark Theme for Quiz Creator */
        .quiz-creator-wrapper {
            background-color: #0f252aff; /* Slate 900 */
            min-height: 100vh;
            color: #f1f5f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .question-card {
            background-color: #1e293b; /* Slate 800 */
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .question-card:hover {
            border-color: #475569;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.4);
        }

        .card-header-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #334155;
        }

        .question-badge {
            background-color: #3b82f6; /* Blue 500 */
            color: white;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .form-label {
            color: #94a3b8; /* Slate 400 */
            font-size: 0.9rem;
            margin-bottom: 8px;
            display: block;
            text-align: right;
        }

        .custom-input,
        .custom-select {
            background-color: #0f172a; /* Slate 900 */
            border: 1px solid #334155;
            color: #f8fafc;
            border-radius: 8px;
            padding: 12px 16px;
            width: 100%;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .custom-input:focus,
        .custom-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        .custom-input::placeholder {
            color: #475569;
        }

        .answers-area {
            background-color: #0f172a;
            border-radius: 8px;
            padding: 16px;
            margin-top: 16px;
            border: 1px solid #334155;
        }

        .answer-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        
        .answer-row:last-child {
            margin-bottom: 0;
        }

        .radio-custom {
            accent-color: #3b82f6;
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .btn-action {
            background-color: #3b82f6;
            color: white;
            border: none;
            padding: 12px 32px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-action:hover {
            background-color: #2563eb;
        }
    </style>

    <div class="card mb-5 border-0 shadow-sm" style="background-color: #1e293b;">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center p-4">
            <div>
                <h3 class="fw-bold mb-2 text-white">إعداد الأسئلة</h3>
                <div class="d-flex align-items-center" style="color: #94a3b8;">
                    <span class="ms-2">📝</span>
                    <span>{{ $quiz->title }}</span>
                </div>
            </div>
            
            <div class="d-flex align-items-center p-3 rounded-3 mt-3 mt-md-0" style="background-color: #0f172a; border: 1px solid #334155;">
                <label class="mb-0 text-white fw-bold ms-3" style="font-size: 1.1rem; white-space: nowrap;">عدد الأسئلة المطلوب:</label>
                <input type="number" 
                       wire:model.live="numberOfQuestions" 
                       class="custom-input text-center fw-bold text-white shadow-none" 
                       style="width: 100px; font-size: 1.25rem; height: 50px; background-color: #1e293b; border-color: #475569;" 
                       min="1"
                       placeholder="0">
            </div>
        </div>
    </div>

    @if($numberOfQuestions > 0)
        <form wire:submit.prevent="save">

            @foreach($questions as $index => $q)
                <div class="question-card">
                    <div class="card-header-custom">
                        <span class="question-badge">سؤال {{ $index + 1 }}</span>
                    </div>

                    <div class="row g-3">
                        <!-- Question Text -->
                        <div class="col-12">
                            <label class="form-label">نص السؤال</label>
                            <input type="text"
                                   class="custom-input"
                                   wire:model.live="questions.{{ $index }}.text"
                                   placeholder="أدخل نص السؤال هنا..."
                                   required>
                        </div>

                        <!-- Question Type -->
                        <div class="col-12">
                            <label class="form-label">نوع السؤال</label>
                            <select class="custom-select"
                                    wire:model.live="questions.{{ $index }}.type"
                                    required>
                                <option value="">-- اختر النوع --</option>
                                <option value="MCQ">اختيار من متعدد</option>
                                <option value="True/False">صح / خطأ</option>
                                <option value="Text">نصي (إجابة كتابية)</option>
                            </select>
                        </div>

                        <!-- Answers Section -->
                        @if(isset($q['answers']) && count($q['answers']) > 0)
                            <div class="col-12 mt-2">
                                @if($q['type'] == 'Text')
                                    <label class="form-label text-info">الإجابة النموذجية</label>
                                @else
                                    <label class="form-label text-warning">الخيارات (حدد الاجابة الصحيحة)</label>
                                @endif

                                <div class="answers-area">
                                    @foreach($q['answers'] as $aIndex => $answer)
                                        <div class="answer-row">
                                            
                                            <!-- Inputs -->
                                            <input type="text"
                                                   class="custom-input"
                                                   style="background-color: #1e293b;"
                                                   @if($q['type'] == 'True/False') disabled @endif
                                                   wire:model.live="questions.{{ $index }}.answers.{{ $aIndex }}.text"
                                                   placeholder="{{ $q['type'] == 'Text' ? 'اكتب الإجابة النموذجية...' : 'خيار رقم ' . ($aIndex + 1) }}">

                                            <!-- Correct Selection -->
                                            @if($q['type'] != 'Text')
                                                <div class="d-flex align-items-center" title="حدد كإجابة صحيحة">
                                                    <input type="radio"
                                                           name="correct_{{ $index }}"
                                                           class="radio-custom"
                                                           wire:model.live="questions.{{ $index }}.answers.{{ $aIndex }}.correct"
                                                           value="1">
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="d-grid gap-2 mt-4 pb-5">
                <button type="submit" class="btn-action">
                    حفظ ونشر الاختبار
                </button>
            </div>

        </form>
    @else
        <div class="text-center py-5 text-muted">
            <div style="font-size: 3rem; opacity: 0.3;">📝</div>
            <p class="mt-3">الرجاء تحديد عدد الأسئلة للبدء</p>
        </div>
    @endif
</div>