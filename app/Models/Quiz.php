<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
       'title',
        'description',
        'passing_grade',
        'course_id',
        'unit_id',
        'lesson_id'
    ];

    public function course() { return $this->belongsTo(Course::class); }
    public function unit() { return $this->belongsTo(Unit::class); }
    public function lesson() { return $this->belongsTo(Lesson::class); }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }
    
       public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
     // العلاقة مع الوحدات عبر pivot
    public function units()
    {
        return $this->belongsToMany(Unit::class, 'quiz_unit');
    }

    // العلاقة مع الدروس عبر pivot
    public function lessons()
    {
        return $this->belongsToMany(Lesson::class, 'quiz_lesson');
    }

    // الحصول على نوع الاختبار
    public function getQuizTypeAttribute()
    {
        if ($this->lesson_id) {
            return 'lesson';
        } elseif ($this->unit_id) {
            return 'unit';
        } else {
            return 'course';
        }
    }
}
