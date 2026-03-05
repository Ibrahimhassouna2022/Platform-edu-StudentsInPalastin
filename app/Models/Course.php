<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description', 
        'price',
         'videos_count',
         'image'
        
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    public function units()
    {
        return $this->hasMany(Unit::class);
    }
    // subscriptions relationship
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
    //  active subscriptions relationship
    public function activeSubscriptions()
    {
        return $this->subscriptions()->where('status', 'completed')
            ->where('end_date', '>', now());
    }
    // it is helper function that returns the count of active subscriptions
    public function getActiveSubscriptionsCountAttribute()
    {
        return $this->activeSubscriptions()->count();
    }

    public function courseQuizzes()
    {
        return $this->quizzes()->whereNull('unit_id')->whereNull('lesson_id');
    }

    // علاقة جديدة: الحصول على جميع الدروس عبر الوحدات
    public function lessons()
    {
        return $this->hasManyThrough(Lesson::class, Unit::class);
    }

    // relationship: الحصول على جميع الطلاب المشتركين
    public function students()
    {
        return $this->belongsToMany(Student::class, 'subscriptions')
            ->withPivot('status', 'start_date', 'end_date')
            ->withTimestamps();
    }

}
