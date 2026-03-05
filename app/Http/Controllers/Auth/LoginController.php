<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\User;
use App\Models\Device;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;
class LoginController extends Controller
{

    public function create()
    {
        return view('auth.login');
    }

 public function store(Request $request)
{
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $student = Student::where('email', $request->email)->first();
    $teacher = User::where('email', $request->email)->first();

    // ---------- تحقق الدخول ----------
    if (!$student || !Hash::check($request->password, $student->password)) {
        if ($teacher) {
            Auth::login($teacher, $request->boolean('remember'));
            $request->session()->regenerate();
            return redirect()->route('teacher.dashboard');
        }

        return back()->withErrors([
            'login' => 'بيانات الدخول غير صحيحة.'
        ])->onlyInput('email');
    }

    // ---------- منطق الجهاز (المهم) ----------
    # ان وجد كوكيز 
    $deviceToken = $request->cookie('device_token');
    # ان وجد جهاز نشط 
    $activeDevice = $student->devices()
        ->whereNull('revoked_at')// تعني ان الجهاز لم يتم الغاء تفعيله 
        ->first();
    # ان لم يوجد جهاز نشط 
    if (!$activeDevice) {
        // أول جهاز
        $rawToken = Str::uuid()->toString();

        $student->devices()->create([
            'device_token' => hash('sha256', $rawToken),
            'last_used_at' => now(),
        ]);
        # انشاء كوكيز 
        Cookie::queue(
            Cookie::make(
                'device_token',
                $rawToken,
                60 * 24 * 365, 
                null,
                null,
                true,
                true
            )
        );

    } else {
        # الشرح 
        # اذا لم يوجد كوكيز 
        # او اذا كان الكوكيز غير متطابق مع الجهاز النشط 
        if (
            !$deviceToken ||
            !hash_equals(
                $activeDevice->device_token,
                hash('sha256', $deviceToken)
            )
        ) {
            return back()->withErrors([
                'device' => 'هذا الحساب مرتبط بجهاز آخر. تواصل مع المدرس لإعادة التفعيل.'
            ]);
        }

        // تحديث آخر استخدام
        $activeDevice->update([
            'last_used_at' => now()
        ]);
    }

    // ---------- تسجيل الدخول ----------
    Auth::login($student, $request->boolean('remember'));

    $request->session()->regenerate();

    return redirect()->route('welcome');
}


    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();// the guard is used to logout the user
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}