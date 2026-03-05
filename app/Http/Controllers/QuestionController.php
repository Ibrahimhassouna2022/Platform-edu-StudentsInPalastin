<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Quiz;
use Illuminate\Support\ViewErrorBag; // Import this class

class QuestionController extends Controller
{
    /**
     * عرض صفحة إنشاء سؤال جديد
     */
    public function create(Quiz $quiz)
    {
        // تعريف أنواع الأسئلة
        $questionTypes = [
            'MCQ' => 'اختيار من متعدد (MCQ)',
            'TrueFalse' => 'صح/خطأ',
            // أضف أي أنواع أخرى هنا
        ];

        // تمرير المتغيرات $quiz و $questionTypes إلى الـ View
        return view('questions.create-livewire', compact('quiz', 'questionTypes'));
    }

    /**
     * حفظ السؤال الجديد
     */
    public function store(Request $request)
    {
        // التحقق من البيانات
        $validated = $request->validate([
            'quiz_id' => 'nullable|exists:quizzes,id',
            'question_text' => 'required|string',
            'question_type' => 'required|in:MCQ,True/False,Text'
        ]);

        // إنشاء السؤال
        $question = Question::create($validated);

        // إذا كان السؤال متعدد الخيارات، نعالج الإجابات
        if ($validated['question_type'] === 'MCQ' && $request->has('answers')) {
            foreach ($request->answers as $answerData) {
                Answer::create([
                    'question_id' => $question->id,
                    'option_text' => $answerData['text'],
                    'is_correct' => $answerData['is_correct'] ?? false
                ]);
            }
        }

        // إعادة التوجيه مع رسالة نجاح
        return redirect()->route('teacher.quizzes.edit', $validated['quiz_id'])
                         ->with('success', 'تم إنشاء السؤال بنجاح');
    }

    /**
     * عرض صفحة تعديل سؤال
     */
    public function edit($id)
    {
        $question = Question::with('answers')->findOrFail($id);
        $questionTypes = ['MCQ' => 'اختيار متعدد', 'True/False' => 'صح/خطأ', 'Text' => 'نصي'];

        return view('questions.edit', compact('question', 'questionTypes'));
    }

    /**
     * تحديث السؤال
     */
    public function update(Request $request, $id)
    {
        $question = Question::findOrFail($id);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:MCQ,True/False,Text'
        ]);

        $question->update($validated);

        // تتبع معرفات الإجابات التي تم تحديثها أو إنشاؤها (للحفاظ عليها)
        $keptIds = [];

        if ($validated['question_type'] === 'MCQ') {
            if ($request->has('answers')) {
                foreach ($request->answers as $index => $answerData) {
                    $data = [
                        'question_id' => $question->id,
                        'option_text' => $answerData['text'],
                        'is_correct' => $answerData['is_correct'] ?? 0
                    ];

                    if (!empty($answerData['id'])) {
                        // تحديث إجابة موجودة
                        $answer = Answer::find($answerData['id']);
                        if ($answer) {
                            $answer->update($data);
                            $keptIds[] = $answer->id;
                        }
                    } else {
                        // إنشاء إجابة جديدة
                        $newAnswer = Answer::create($data);
                        $keptIds[] = $newAnswer->id;
                    }
                }
            }
        } elseif ($validated['question_type'] === 'True/False') {
            // في حالة الصح/خطأ، نقوم بإعادة الإنشاء لضمان النظافة (أو يمكن تحديثها بذكاء مستقبلاً)
            $isTrue = $request->tf_correct == '1';
            $a1 = Answer::create(['question_id' => $question->id, 'option_text' => 'صح', 'is_correct' => $isTrue]);
            $a2 = Answer::create(['question_id' => $question->id, 'option_text' => 'خطأ', 'is_correct' => !$isTrue]);
            $keptIds[] = $a1->id;
            $keptIds[] = $a2->id;
        
        } elseif ($validated['question_type'] === 'Text') {
            if ($request->filled('text_answer')) {
                $a = Answer::create([
                    'question_id' => $question->id, 
                    'option_text' => $request->text_answer, 
                    'is_correct' => true
                ]);
                $keptIds[] = $a->id;
            }
        }

        // حذف الإجابات التي لم تعد موجودة (سواء تم حذفها من الواجهة أو تغيير نوع السؤال)
        $question->answers()->whereNotIn('id', $keptIds)->delete();

        return redirect()->route('teacher.quizzes.edit', $question->quiz_id)
                         ->with('success', 'تم تحديث السؤال بنجاح');
    }

    /**
     * عرض صفحة السؤال
     */
    public function show($id)
    {
        $question = Question::with(['quiz', 'answers'])->findOrFail($id);

        return view('questions.show', compact('question'));
    }

    /**
     * عرض قائمة الأسئلة
     */
    public function index()
    {
        $questions = Question::with('quiz')->paginate(10);

        return view('questions.index', compact('questions'));
    }

    /**
     * حذف سؤال
     */
    public function destroy($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return redirect()->back()
                         ->with('success', 'تم حذف السؤال بنجاح');
    }
}