<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * عرض صفحة الاشتراك
     */
    public function create(Course $course)
    {
        // تحقق إذا كان المستخدم مشتركاً بالفعل
        $hasSubscription = Auth::user()->hasActiveSubscription($course->id);
        
        if ($hasSubscription) {
            return redirect()->route('courses.show', $course->id)
                ->with('success', 'أنت مشترك بالفعل في هذا الكورس!');
        }
        
        return view('subscriptions.create', compact('course'));
    }

    /**
     * حفظ الاشتراك
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'payment_method' => 'required|in:manual,bank_transfer,online',
        ]);
        
        $user = Auth::user();
        $course = Course::findOrFail($request->course_id);
        
        // تحقق من عدم وجود اشتراك نشط
        $existingSubscription = Subscription::where('student_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'completed')
            ->where('end_date', '>', now())
            ->first();
            
        if ($existingSubscription) {
            return redirect()->route('courses.show', $course->id)
                ->with('error', 'لديك اشتراك نشط بالفعل في هذا الكورس');
        }
        
        // إنشاء الاشتراك
        $subscription = Subscription::create([
            'student_id' => $user->id,
            'course_id' => $course->id,
            'amount' => $course->price,
            'status' => 'pending', // سيكون pending حتى تأكيد الدفع
            'start_date' => now(),
            'end_date' => now()->addYear(), // افترض أن الاشتراك لمدة سنة
        ]);
        
        // حسب طريقة الدفع
        if ($request->payment_method == 'manual') {
            return redirect()->route('subscription.pending', $subscription->id)
                ->with('success', 'تم إنشاء طلب الاشتراك. يرجى انتظار تفعيله من الإدارة');
        }
        
        // هنا يمكنك إضافة المنطق لطرق الدفع الأخرى
        
        return redirect()->route('courses.show', $course->id)
            ->with('success', 'تم الاشتراك بنجاح!');
    }
}