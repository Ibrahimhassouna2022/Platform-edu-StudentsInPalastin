<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
  // Route::get('/dashboard', [App\Http\Controllers\StudentDashboardController::class, 'index'])->name('dashboard');

    public function index()
    {
        
        $student = Auth::user();

        // استخدام التابع الموجود في مودل Student لجلب الاشتراكات النشطة
        if (method_exists($student, 'activeSubscriptions')) {
            $activeCourseIds = $student->activeSubscriptions()->pluck('course_id');
        } else {
            // fallback if auth user is not Student instance but has subscriptions relation
            $activeCourseIds = $student->subscriptions()
                ->where('status', 'completed')
                ->where('end_date', '>', now())
                ->pluck('course_id');
        }
            
        // جلب الكويزات المرتبطة بهذه الكورسات فقط
        $quizzes = collect();
        if($activeCourseIds->isNotEmpty()) {
            $quizzes = Quiz::whereIn('course_id', $activeCourseIds)
                        ->with('course')
                        ->latest()
                        ->get();
        }
        
        $hasActiveSubscriptions = $activeCourseIds->isNotEmpty();
        
        return view('dashboard', compact('quizzes', 'hasActiveSubscriptions'));
    }

   
                
}
