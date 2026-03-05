<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     * فلسفة: "أعطني جميع الدروس الموجودة"
     */
    public function index()
    {
        $lessons = Lesson::with('unit.course')->get();
        
        return response()->json([
            'success' => true,
            'data' => $lessons,
            'message' => 'تم جلب جميع الدروس بنجاح',
            'count' => $lessons->count()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * فلسفة: "أعطني النموذج لأضيف درس جديد"
     */
    public function create()
    {
        return response()->json([
            'message' => 'استخدم دالة store() لإنشاء درس جديد',
            'required_fields' => ['title', 'unit_id', 'duration_minutes', 'order'],
            'optional_fields' => ['video_url', 'is_free']
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * فلسفة: "احفظ لي هذا الدرس الجديد"
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'video_url' => 'nullable|string|url',
            'duration_minutes' => 'required|integer|min:1',
            'order' => 'required|integer|min:0',
            'is_free' => 'boolean',
            'unit_id' => 'required|exists:units,id'
        ]);

        $lesson = Lesson::create($validated);
        $lesson->load('unit.course');

        return response()->json([
            'success' => true,
            'data' => $lesson,
            'message' => 'تم إنشاء الدرس بنجاح'
        ], 201);
    }

    /**
     * Display the specified resource.
     * فلسفة: "أعطيني معلومات هذا الدرس المحدد"
     */
   public function show($id)
    {
        $lesson = Lesson::with('videos.course', 'unit')->findOrFail($id); // Eager load unit and course for canBeViewed check

        $student = auth()->user();

        if (!$lesson->canBeViewed($student)) {
            return redirect()->back()->with('error', 'يجب عليك الاشتراك في الكورس لمشاهدة هذا الدرس.');
            // أو توجيهه لصفحة الكورس:
            // return redirect()->route('courses.show', $lesson->unit->course_id)->with('error', 'يجب عليك الاشتراك...');
        }

        // تحميل الكورس والوحدات والدروس المرتبطة لبناء القائمة الجانبية
        $course = $lesson->unit->course;
        
        // جلب الوحدات مع الدروس مرتبة
        $units = $course->units()->with(['lessons' => function($query) {
            $query->orderBy('order');
        }])->get();

        return view('lessons.show', compact('lesson', 'course', 'units'));
    }

    /**
     * Show the form for editing the specified resource.
     * فلسفة: "أعطيني نموذج التعديل لهذا الدرس"
     */
    public function edit(string $id)
    {
        $lesson = Lesson::with('unit.course')->find($id);

        if (!$lesson) {
            return response()->json([
                'success' => false,
                'message' => 'الدرس غير موجود'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $lesson,
            'message' => 'بيانات الدرس جاهزة للتعديل'
        ]);
    }

    /**
     * Update the specified resource in storage.
     * فلسفة: "حدث بيانات هذا الدرس"
     */
    public function update(Request $request, string $id)
    {
        $lesson = Lesson::find($id);

        if (!$lesson) {
            return response()->json([
                'success' => false,
                'message' => 'الدرس غير موجود'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'video_url' => 'nullable|string|url',
            'duration_minutes' => 'sometimes|integer|min:1',
            'order' => 'sometimes|integer|min:0',
            'is_free' => 'sometimes|boolean',
            'unit_id' => 'sometimes|exists:units,id'
        ]);

        $lesson->update($validated);
        $lesson->load('unit.course');

        return response()->json([
            'success' => true,
            'data' => $lesson,
            'message' => 'تم تحديث الدرس بنجاح'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * فلسفة: "احذف هذا الدرس من النظام"
     */
    public function destroy(string $id)
    {
        $lesson = Lesson::find($id);

        if (!$lesson) {
            return response()->json([
                'success' => false,
                'message' => 'الدرس غير موجود'
            ], 404);
        }

        $lesson->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الدرس بنجاح'
        ]);
    }

    /**
     * دالة إضافية: جلب دروس وحدة معينة
     * فلسفة: "أعطيني جميع دروس هذه الوحدة"
     */
    public function getUnitLessons($unitId)
    {
        $lessons = Lesson::where('unit_id', $unitId)
                        ->with('quizzes')
                        ->orderBy('order')
                        ->get();

        return response()->json([
            'success' => true,
            'data' => $lessons,
            'message' => 'تم جلب دروس الوحدة بنجاح',
            'unit_id' => $unitId,
            'count' => $lessons->count()
        ]);
    }

    /**
     * دالة إضافية: جلب الدروس المجانية
     * فلسفة: "أعطيني جميع الدروس المجانية"
     */
    public function getFreeLessons()
    {
        $lessons = Lesson::where('is_free', true)
                        ->with('unit.course')
                        ->get();

        return response()->json([
            'success' => true,
            'data' => $lessons,
            'message' => 'تم جلب الدروس المجانية بنجاح',
            'count' => $lessons->count()
        ]);
    }
}