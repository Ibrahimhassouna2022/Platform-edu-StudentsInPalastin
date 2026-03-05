<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [ 
        'email', 
        'phone', 
        'password',  
        'statues',
        'codeNumber',
        'password',
        'last_name',
        'first_name',
        'device_fingerprint',
        'device_name',
        'device_platform',
        'device_browser',
        'device_metadata',
    ];

    protected $hidden = [
        'password', 
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // العلاقة مع الاشتراكات
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    // العلاقة مع محاولات الاختبار
    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    // التحقق من وجود اشتراك نشط
    public function hasActiveSubscription($courseId)
    {
        return $this->subscriptions()
            ->where('course_id', $courseId)
            ->where('status', 'completed')
            ->where('end_date', '>', now())
            ->exists();
    }

    // الحصول على الاشتراكات النشطة
    public function activeSubscriptions()
    {
        return $this->subscriptions()
            ->where('status', 'completed')
            ->where('end_date', '>', now());
    }
    
     public function courses()
    {
        return $this->belongsToMany(Course::class, 'subscriptions')
        //  withPivot:
        // تُستخدم لإخبار لارافل بجلب أعمدة إضافية موجودة في الجدول الوسيط
        // بدونها: لن تستطيع الوصول لأي معلومة داخل جدول subscriptions سوى الـ ID.

            ->withPivot('status', 'start_date', 'end_date', 'amount')
            ->withTimestamps();
    }

    // علاقة جديدة: الحصول على محاولات الاختبار مع معلومات الاختبار
    public function quizAttemptsWithQuiz()
    {
        return $this->hasMany(QuizAttempt::class)->with('quiz');
    }
    public function devices()
    {

    return $this->hasMany(Device::class, 'student_id');

        }

}