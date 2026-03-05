<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     * فلسفة: "أعطني جميع الوحدات الموجودة"
     * مثل صفحة قائمة الوحدات أو عرض وحدات كورس معين
     */
    public function index()
    {
        // جلب جميع الوحدات مع الكورس التابعة له
        $units = Unit::with('course')->get();
        
        // إرجاع البيانات كـ JSON
        return response()->json([
            'success' => true,
            'data' => $units,
            'message' => 'تم جلب جميع الوحدات بنجاح',
            'count' => $units->count()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * فلسفة: "أعطني النموذج لأضيف وحدة جديدة"
     * في نظام API، قد يعيد بيانات مساعدة مثل قائمة الكورسات
     */
    public function create()
    {
        // في الأنظمة الحقيقية، قد نعيد هنا قائمة الكورسات
        // لاختيار الكورس الذي نريد إضافة وحدة له
        return response()->json([
            'message' => 'استخدم دالة store() لإنشاء وحدة جديدة',
            'required_fields' => ['title', 'course_id', 'order'],
            'optional_fields' => ['description']
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * فلسفة: "احفظ لي هذه الوحدة الجديدة"
     * مثل إضافة وحدة جديدة لكورس معين
     */
    public function store(Request $request)
    {
        // التحقق من صحة البيانات
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'required|integer|min:0',
            'course_id' => 'required|exists:courses,id'
        ]);

        // إنشاء الوحدة الجديدة
        $unit = Unit::create($validated);

        // تحميل علاقة الكورس مع البيانات
        $unit->load('course');

        return response()->json([
            'success' => true,
            'data' => $unit,
            'message' => 'تم إنشاء الوحدة بنجاح'
        ], 201);
    }

    /**
     * Display the specified resource.
     * فلسفة: "أعطيني معلومات هذه الوحدة المحددة"
     * مثل النقر على وحدة لرؤية تفاصيلها ودروسها
     */
    public function show(string $id)
    {
        // البحث عن الوحدة مع تحميل الكورس والدروس
        $unit = Unit::with(['course', 'lessons'])->find($id);

        if (!$unit) {
            return response()->json([
                'success' => false,
                'message' => 'الوحدة غير موجودة'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $unit,
            'message' => 'تم جلب بيانات الوحدة بنجاح'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     * فلسفة: "أعطيني نموذج التعديل لهذه الوحدة"
     * يعيد بيانات الوحدة الحالية للتعديل
     */
    public function edit(string $id)
    {
        $unit = Unit::with('course')->find($id);

        if (!$unit) {
            return response()->json([
                'success' => false,
                'message' => 'الوحدة غير موجودة'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $unit,
            'message' => 'بيانات الوحدة جاهزة للتعديل',
            'editable_fields' => ['title', 'description', 'order', 'course_id']
        ]);
    }

    /**
     * Update the specified resource in storage.
     * فلسفة: "حدث بيانات هذه الوحدة"
     * مثل تعديل ترتيب الوحدة أو عنوانها
     */
    public function update(Request $request, string $id)
    {
        $unit = Unit::find($id);

        if (!$unit) {
            return response()->json([
                'success' => false,
                'message' => 'الوحدة غير موجودة'
            ], 404);
        }

        // التحقق من صحة البيانات (sometimes = اختياري)
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'order' => 'sometimes|integer|min:0',
            'course_id' => 'sometimes|exists:courses,id'
        ]);

        // تحديث البيانات
        $unit->update($validated);
        $unit->load('course'); // تحديث العلاقة

        return response()->json([
            'success' => true,
            'data' => $unit,
            'message' => 'تم تحديث الوحدة بنجاح'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * فلسفة: "احذف هذه الوحدة من النظام"
     * سيحذف أيضاً جميع الدروس المرتبطة بها (بسبب cascade)
     */
    public function destroy(string $id)
    {
        $unit = Unit::find($id);

        if (!$unit) {
            return response()->json([
                'success' => false,
                'message' => 'الوحدة غير موجودة'
            ], 404);
        }

        // حذف الوحدة (سيحذف الدروس تلقائياً بسبب onDelete cascade)
        $unit->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الوحدة بنجاح'
        ]);
    }

    /**
     * دالة إضافية: جلب وحدات كورس معين
     * فلسفة: "أعطيني جميع وحدات هذا الكورس"
     * هذه دالة إضافية ليست من الـ CRUD الأساسي
     */
    public function getCourseUnits($courseId)
    {
        $units = Unit::where('course_id', $courseId)
                    ->with('lessons')
                    ->orderBy('order')
                    ->get();

        return response()->json([
            'success' => true,
            'data' => $units,
            'message' => 'تم جلب وحدات الكورس بنجاح',
            'course_id' => $courseId,
            'count' => $units->count()
        ]);
    }
}