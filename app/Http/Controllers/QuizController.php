<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     * فلسفة: "أعطني جميع الاختبارات الموجودة"
     */
    public function index(Request $request)
    {
        $query = Quiz::with(['course', 'unit', 'lesson'])->withCount('questions');

        if ($request->has('search') && $request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->has('course_id') && $request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $quizzes = $query->latest()->paginate(12);

        return view('teacher.dashboard.manage-quizzes', compact('quizzes'));
    }

    /**
     * Show the form for creating a new resource.
     * فلسفة: "أعطني النموذج لأضيف اختبار جديد"
     */
    public function create()
    {
        return response()->json([
            'message' => 'استخدم دالة store() لإنشاء اختبار جديد',
            'required_fields' => ['title', 'description', 'passing_grade'],
            'note' => 'يجب تحديد أحد الحقول: course_id أو unit_id أو lesson_id'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * فلسفة: "احفظ لي هذا الاختبار الجديد"
     */
  public function store(Request $request)
{
    // 1. Validate the incoming request data
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string|max:255',
        'passing_grade' => 'required|integer|min:0|max:100',
        'course_id' => 'nullable|exists:courses,id',
        'unit_id' => 'nullable|exists:units,id',
        'lesson_id' => 'nullable|exists:lessons,id',
    ]);

    // 2. Implement the Arabic logic: "Ensure at least one level is selected"
    // 'يجب تحديد مستوى كورس أو وحدة أو درس واحد على الأقل'
    // The previous logic checked if ALL three were present, which is likely the opposite of what you intended.
    if (!($validated['course_id'] || $validated['unit_id'] || $validated['lesson_id'])) {
        return response()->json([
            'success' => false,
            'message' => 'يجب تحديد المستوى كورس أو وحدة أو درس واحد على الأقل'
        ], 422);
    }

    // 3. Create the Quiz record using the validated data
    // Using $validated directly is more secure and cleaner than accessing $request again.
    $quiz = Quiz::create($validated);

    // 4. Load relationships (optional, if you need them immediately after creation)
    // The original code used 'load', which is correct for retrieving relations on the current model instance.
   
    $quiz->load(['course', 'unit', 'lesson']);

    // 5. Redirect to the `questions.create` route, passing the newly created quiz's ID
    // The error "Undefined variable quizzes" occurred because you were trying to pass a non-existent variable.
    // We pass the specific $quiz model or its ID to the route.
    return redirect()->route('questions.create', ['quiz' => $quiz->id]);
}

    /**
     * Display the specified resource.
     * فلسفة: "أعطيني معلومات هذا الاختبار المحدد"
     */
    public function show(string $id)
    {
        $quiz = Quiz::with(['course', 'unit', 'lesson', 'questions.answers'])->find($id);

        if (!$quiz) {
            return response()->json([
                'success' => false,
                'message' => 'الاختبار غير موجود'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $quiz,
            'quiz_type' => $quiz->quiz_type,
            'message' => 'تم جلب بيانات الاختبار بنجاح'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     * فلسفة: "أعطيني نموذج التعديل لهذا الاختبار"
     */
    public function edit(string $id)
    {
        $quiz = Quiz::with(['course', 'unit', 'lesson', 'questions'])->find($id);
         
        if (!$quiz) {
            
            return redirect()->back()->with('error', 'الاختبار غير موجود');
        }
 
        return view('teacher.dashboard.edit-quiz', compact('quiz'));
    }

    /**
     * Update the specified resource in storage.
     * فلسفة: "حدث بيانات هذا الاختبار"
     */
    public function update(Request $request, string $id)
{
    $quiz = Quiz::find($id);

    if (!$quiz) {
        return redirect()->back()->with('error', 'الاختبار غير موجود');
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'passing_grade' => 'required|integer|min:0|max:100',
        'course_id' => 'nullable|exists:courses,id',
        'unit_id' => 'nullable|exists:units,id',
        'lesson_id' => 'nullable|exists:lessons,id'
    ]);

    $quiz->update($validated);
    
    return redirect()->route('teacher.dashboard')
                     ->with('success', 'تم تحديث الكويز بنجاح');
}

    /**
     * Remove the specified resource from storage.
     * فلسفة: "احذف هذا الاختبار من النظام"
     */
    public function destroy($id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->delete();

        return redirect()->route('teacher.quizzes.index')
            ->with('success', 'تم حذف الاختبار بنجاح');
    }

    /**
     * دالة إضافية: جلب اختبارات كورس معين
     * فلسفة: "أعطيني جميع اختبارات هذا الكورس"
     */
    public function getCourseQuizzes($courseId)
    {
        $quizzes = Quiz::where('course_id', $courseId)
                      ->whereNull('unit_id')
                      ->whereNull('lesson_id')
                      ->with(['questions.answers'])
                      ->get();

        return response()->json([
            'success' => true,
            'data' => $quizzes,
            'message' => 'تم جلب اختبارات الكورس بنجاح',
            'course_id' => $courseId,
            'count' => $quizzes->count()
        ]);
    }

    /**
     * دالة إضافية: جلب اختبارات وحدة معينة
     * فلسفة: "أعطيني جميع اختبارات هذه الوحدة"
     */
    public function getUnitQuizzes($unitId)
    {
        // اختبارات مرتبطة مباشرة بالوحدة
        $directQuizzes = Quiz::where('unit_id', $unitId)
                           ->whereNull('lesson_id')
                           ->with(['questions.answers'])
                           ->get();

        // اختبارات مرتبطة عبر جدول quiz_unit
        $quizUnit = \DB::table('quiz_unit')
                      ->where('unit_id', $unitId)
                      ->pluck('quiz_id');
        
        $pivotQuizzes = Quiz::whereIn('id', $quizUnit)
                           ->with(['questions.answers'])
                           ->get();

        $allQuizzes = $directQuizzes->merge($pivotQuizzes)->unique('id');

        return response()->json([
            'success' => true,
            'data' => $allQuizzes,
            'message' => 'تم جلب اختبارات الوحدة بنجاح',
            'unit_id' => $unitId,
            'count' => $allQuizzes->count(),
            'direct_count' => $directQuizzes->count(),
            'pivot_count' => $pivotQuizzes->count()
        ]);
    }

    /**
     * دالة إضافية: جلب إحصائيات الاختبار
     * فلسفة: "أعطيني إحصائيات هذا الاختبار"
     */
    public function getQuizStatistics($id)
    {
        $quiz = Quiz::withCount(['questions', 'attempts'])
                   ->with(['attempts' => function($query) {
                       $query->orderBy('score', 'desc')->take(5);
                   }])
                   ->find($id);

        if (!$quiz) {
            return response()->json([
                'success' => false,
                'message' => 'الاختبار غير موجود'
            ], 404);
        }

        // حساب المتوسط
        $averageScore = $quiz->attempts()->avg('score') ?? 0;
        $passedCount = $quiz->attempts()->where('status', 'passed')->count();
        $failedCount = $quiz->attempts()->where('status', 'failed')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'quiz' => $quiz,
                'statistics' => [
                    'questions_count' => $quiz->questions_count,
                    'attempts_count' => $quiz->attempts_count,
                    'average_score' => round($averageScore, 2),
                    'passed_count' => $passedCount,
                    'failed_count' => $failedCount,
                    'pass_rate' => $quiz->attempts_count > 0 
                        ? round(($passedCount / $quiz->attempts_count) * 100, 2) 
                        : 0
                ],
                'top_attempts' => $quiz->attempts
            ],
            'message' => 'تم جلب إحصائيات الاختبار بنجاح'
        ]);
    }
}