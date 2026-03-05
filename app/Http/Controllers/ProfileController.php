<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function show()
    {
        $student = Auth::user();

          $courses = DB::table('subscriptions')
        ->join('courses', 'subscriptions.course_id', '=', 'courses.id')
        ->where('subscriptions.student_id', $student->id)
        ->select('courses.title')
        ->get();
        return view('student.profile', compact('student','courses'));
    }



    public function update(Request $request)
    {
        $student = Auth::user();
        
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'required|string|max:20',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        // تحديث البيانات الأساسية
        $student->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

  if ($request->filled('password')) {

    if (!$request->filled('current_password')) {
        return back()->withErrors([
            'current_password' => 'يرجى إدخال كلمة المرور الحالية'
        ]);
    }

    if (!Hash::check($request->current_password, $student->password)) {
        return back()->withErrors([
            'current_password' => 'كلمة المرور الحالية غير صحيحة'
        ]);
    }

    $student->password = Hash::make($request->password);
    $student->save();
}
// dd($request->all());
        return back()->with('success', 'تم تحديث البيانات بنجاح.');
    }

    public function myQuizzes()
    {
        $student = Auth::user();

        // 1. هات الاشتراكات الفعالة فقط (المدفوعة والتي لم تنتهِ)
        $mySubscriptions = $student->subscriptions()
            ->where('status', 'completed')
            ->where('end_date', '>', now())
            ->get();

        // سنجمع الكورسات هنا
        $courses = collect();

        // 2. نمشي على كل اشتراك ونجيب الكورس تبعه
        foreach ($mySubscriptions as $subscription) {
            
            // نجيب الكورس المرتبط بهذا الاشتراك
            // (نبحث عن الكورس الذي رقم الـ id تبعه يساوي الـ course_id الموجود في الاشتراك)
            $course = \App\Models\Course::find($subscription->course_id);

            if ($course) {
                // 3. نجيب الكويزات لهذا الكورس (الأحدث أولاً)
                $quizzes = $course->quizzes()->latest()->get();

                // 4. نمشي على كويز كويز عشان نجيب محاولات الطالب عليه
                foreach ($quizzes as $quiz) {
                    
                    $myAttempts = $quiz->attempts()
                        ->where('student_id', $student->id) // شرط مهم: محاولاتي أنا فقط
                        ->latest()
                        ->get();

                    // نضيف المحاولات للكويز كخاصية عادية
                    $quiz->attempts = $myAttempts; 
                }

                // نضيف الكويزات المجهزة للكورس
                $course->quizzes = $quizzes;

                // نضيف الكورس للقائمة النهائية
                $courses->push($course);
            }
        }
        
        $hasActiveSubscriptions = $courses->isNotEmpty();
        // this here send the courses that user has  subscriptions to the view
        return view('student.my-quizzes', compact('courses', 'hasActiveSubscriptions'));
    }
}
