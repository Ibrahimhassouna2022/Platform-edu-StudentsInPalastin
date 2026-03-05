<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Subscription;
class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     * فلسفة: "أعطني جميع الكورسات الموجودة"
     * مثل صفحة الفهرس أو القائمة الرئيسية للكورسات
     */
    public function index()
    {
        // جلب جميع الكورسات من قاعدة البيانات
        $courses = Course::all();
        // $courses2 = Course::query()->get();
        // إرجاع البيانات كـ JSON للاستخدام في API
        return response()->json([
            'success' => true,
            'data' => $courses,
            'message' => 'تم جلب جميع الكورسات بنجاح',
            'count' => $courses->count()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * فلسفة: "أعطني النموذج لأضيف كورس جديد"
     * في نظام API، عادة ما يكون فارغاً لأن النموذج في Frontend
     */
    public function create()
    {
        // في أنظمة API، هذه الدالة عادة ما تكون فارغة
        // لأن عملية الإنشاء تتم من خلال store()
        // أو قد نعيد بيانات مساعدة مثل التصنيفات المتاحة
        return response()->json([
            'message' => 'استخدم دالة store() لإنشاء كورس جديد',
            'required_fields' => ['title', 'description', 'price', 'videos_count']
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * فلسفة: "احفظ لي هذا الكورس الجديد"
     * مثل زر "حفظ" أو "إنشاء كورس"
     */
    public function store(Request $request)
    {
        // التحقق من صحة البيانات المدخلة
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'videos_count' => 'required|integer|min:0',
            'image' => 'nullable|string'
        ]);

        // dd($validated);
        // إنشاء كورس جديد في قاعدة البيانات
        $course = Course::query()->create($validated);
        // $course2 = Course->query()->create($validated);
        // $course2=Course->query()->insert($validated);
        
        // إرجاع رسالة نجاح مع بيانات الكورس المنشأ
        return response()->json([
            'success' => true,
            'data' => $course,
            'message' => 'تم إنشاء الكورس بنجاح'
        ], 201); // 201 = Created
    }

    /**
     * this fuuction is used to show a specific course
     * it returns the course with its units and lessons 
     */
    public function show($id)
      {
        $course = Course::with(['units.lessons'])->findOrFail($id);
        
        $isSubscribed = false;
        $subscription = null;
        
        // التحقق من اشتراك المستخدم المسجل
        if (auth()->check()) {
            $student = auth()->user();
            
            // البحث عن اشتراك فعال للطالب في هذا الكورس
            $subscription = Subscription::where('student_id', $student->id)
                ->where('course_id', $course->id)
                ->where('status', 'completed')
                ->where('end_date', '>', now())
                ->first();
            
            $isSubscribed = !is_null($subscription);
        }
        
        return view('courses.show', compact('course', 'isSubscribed', 'subscription'));
    }

    /**
     * Show the form for editing the specified resource.
     * فلسفة: "أعطيني نموذج التعديل لهذا الكورس"
     * عادة ما يعيد بيانات الكورس الحالية للتعديل
     */
    public function edit(string $id)
    {
        // البحث عن الكورس
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'الكورس غير موجود'
            ], 404);
        }

        // إرجاع بيانات الكورس للتعديل
        return response()->json([
            'success' => true,
            'data' => $course,
            'message' => 'بيانات الكورس جاهزة للتعديل'
        ]);
    }

    /**
     * Update the specified resource in storage.
     * فلسفة: "حدث بيانات هذا الكورس"
     * مثل زر "حفظ التعديلات"
     */
    public function update(Request $request, string $id)
    {
        // $c=Course->query()->where($id,'id')->update([
        //     $request->name,$request->image]);

        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'الكورس غير موجود'
            ], 404);
        }

        // التحقق من صحة البيانات
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'videos_count' => 'sometimes|integer|min:0',
            'image' => 'nullable|string'
        ]);

        // تحديث بيانات الكورس
        $course->update($validated);

        // إرجاع رسالة نجاح
        return response()->json([
            'success' => true,
            'data' => $course,
            'message' => 'تم تحديث الكورس بنجاح'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * فلسفة: "احذف هذا الكورس من النظام"
     * مثل زر "حذف" مع تأكيد
     */
    public function destroy(string $id)
    {
        // البحث عن الكورس
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'الكورس غير موجود'
            ], 404);
        }

        // حذف الكورس من قاعدة البيانات
        $course->delete();

        // إرجاع رسالة نجاح
        return response()->json([
            'success' => true,
            'message' => 'تم حذف الكورس بنجاح'
        ]);
    }
    public function showLesson($id)
    {
        $lesson = Lesson::with(['unit.course'])->findOrFail($id);
        $course = $lesson->unit->course;
        
        $canAccess = false;
        $isSubscribed = false;
        
        // إذا كان الدرس مجاني
        if ($lesson->is_free) {
            $canAccess = true;
        }
        // إذا كان المستخدم مسجلاً
        elseif (auth()->check()) {
            $student = auth()->user();
            
            // التحقق من الاشتراك
            $subscription = Subscription::where('student_id', $student->id)
                ->where('course_id', $course->id)
                ->where('status', 'completed')
                ->where('end_date', '>', now())
                ->first();
            
            $isSubscribed = !is_null($subscription);
            $canAccess = $isSubscribed;
        }
        
        // إذا لم يكن لديه صلاحية الوصول
        if (!$canAccess) {
            return redirect()->route('courses.show', $course->id)
                ->with('error', 'عذراً، يجب عليك الاشتراك في الكورس لمشاهدة هذا الدرس');
        }
        
        return view('lessons.show', compact('lesson', 'course', 'isSubscribed'));
    }
}