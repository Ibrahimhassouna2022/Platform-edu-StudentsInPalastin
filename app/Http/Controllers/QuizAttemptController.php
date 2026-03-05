<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class QuizAttemptController extends Controller
{
    /**
     * Start the quiz and show the attempt page
     */
    public function show($id)
    {
        $quiz = Quiz::with(['questions.answers'])->findOrFail($id);
        
        // التحقق مما إذا كان الطالب لديه اشتراك فعال في الكورس الخاص بالكويز
        /** @var Student $student */
        $student = Auth::user();
        if (!$student) {
             return redirect()->route('login');
        }
        

        // Check Attempt Count
        $attemptCount = QuizAttempt::where('quiz_id', $quiz->id)
                                    ->where('student_id', $student->id)
                                    ->count();
        
        if ($attemptCount >= 2) {
             // Get the latest attempt
             $lastAttempt = QuizAttempt::where('quiz_id', $quiz->id)
                                       ->where('student_id', $student->id)
                                       ->latest()
                                       ->first();
                                       
             if ($lastAttempt) {
                 return redirect()->route('student.quiz.results', $lastAttempt->id)
                        ->with('info', 'لقد استنفذت عدد المحاولات المسموح بها (محاولتين). هذه نتيجة آخر محاولة.');
             }
        }


        return view('student.quiz.take', compact('quiz', 'student'));
    }

    /**
     * Submit and grade the quiz
     */
    public function submit(Request $request, $id)
    {
        $quiz = Quiz::with(['questions.answers'])->findOrFail($id);
        /** @var Student $student */
        $student = Auth::user();
        
        $questions = $quiz->questions;
        $totalQuestions = $questions->count();
        $score = 0;

        // إنشاء محاولة جديدة
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'score' => 0, // سيتم تحديثه
            'status' => null, // سنحدد الحالة (ناجح/راسب) بعد حساب النتيجة
            'submitted_at' => now(),
        ]);

        // معالجة الإجابات
        $submittedAnswers = $request->input('answers', []);
        $submittedTextAnswers = $request->input('text_answers', []);

        foreach ($questions as $question) {
            $isCorrect = false;
            $selectedAnswerId = null;

            if ($question->question_type === 'MCQ' || $question->question_type === 'True/False') {
                // البحث عن الإجابة المختارة
                if (isset($submittedAnswers[$question->id])) {
                    $selectedAnswerId = $submittedAnswers[$question->id];
                    $correctAnswer = $question->answers->where('is_correct', true)->first();
                    
                    if ($correctAnswer && $correctAnswer->id == $selectedAnswerId) {
                        $isCorrect = true;
                    }
                }
            } elseif ($question->question_type === 'Text') {
                // معالجة النص
                if (isset($submittedTextAnswers[$question->id])) {
                    $userText = trim($submittedTextAnswers[$question->id]);
                    // الإجابة النموذجية
                    $modelAnswer = $question->answers->where('is_correct', true)->first();
                    
                    if ($modelAnswer && trim($modelAnswer->option_text) == $userText) {
                        $isCorrect = true;
                    }
                }
            }

            if ($isCorrect) {
                $score++;
            }

            // تخزين إجابة الطالب
            QuizAttemptAnswer::create([
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'answer_id' => $selectedAnswerId, // قد يكون null في حالة النص
                'is_correct' => $isCorrect
            ]);
        }

        // حساب الحالة (ناجح/راسب) - نسبة النجاح 50%
        $passingScore = ceil($totalQuestions * 0.5);
        $finalStatus = ($score >= $passingScore) ? 'passed' : 'failed';

        // تحديث النتيجة النهائية والحالة
        $attempt->update([
            'score' => $score,
            'status' => $finalStatus
        ]);

        return redirect()->route('student.quiz.results', $attempt->id);
    }

    /**
     * Show results
     */
    public function results($attemptId)
    {
        $attempt = QuizAttempt::with(['quiz.course', 'attemptAnswers.question.answers', 'attemptAnswers.answer'])->findOrFail($attemptId);
        
        // التأكد من أن الطالب هو صاحب المحاولة
        if ($attempt->student_id != Auth::id()) {
            abort(403);
        }

        return view('student.quiz.result', compact('attempt'));
    }
}
