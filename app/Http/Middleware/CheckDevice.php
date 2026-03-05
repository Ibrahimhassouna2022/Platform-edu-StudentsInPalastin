<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckDevice
{
   public function handle(Request $request, Closure $next)
{
    if (Auth::check()) {

        $student = Auth::user();

        // إذا لم يكن لديه بصمة → مرّره عادي
        if (empty($student->device_fingerprint)) {
            return $next($request);
        }

        // 📌 اجلب البصمة القادمة من الجافاسكربت التي تُرسل مع كل طلب
        $currentFingerprint = $request->header('X-Device-Fingerprint');

        // إذا لم تصل → لا تمنعه (حتى لا يعمل لوغ اوت فجأة)
        if (!$currentFingerprint) {
            return $next($request);
        }

        // 🔥 قارن البصمتين
        if ($student->device_fingerprint !== $currentFingerprint) {

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
 dd([
            'user_authenticated' => $student->email,
            'has_fingerprint' => !empty($student->device_fingerprint),
            'current_fingerprint' => $request->device_fingerprint_js
        ]);
        
            return redirect()->route('login')->withErrors([
                'device' => 'غير مسموح لك بالدخول من هذا الجهاز. يرجى استخدام الجهاز المسجل.'
            ]);
        }
    }

    return $next($request);
}

}