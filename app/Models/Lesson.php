<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Database\Factories\Lessons\LessonFactory; // استيراد الفاكتوري

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'title',
         'video_url',
        'duration_minutes',
        'order',
        'is_free'
    ];
     
    protected $casts = [
        'is_free' => 'boolean',
        'duration_minutes' => 'integer'
    ];


    protected static function newFactory()
    {
        return LessonFactory::new(); // ربط يدوي بسبب المجلد الفرعي
    }
    public function unit()
{
    return $this->belongsTo(Unit::class);
}

public function quizzes()
{
    return $this->belongsToMany(Quiz::class, 'quiz_lesson');
}
    public function canBeViewed($student = null)
    {
        if ($this->is_free) {
            return true;
        }

        if ($student && $student->hasActiveSubscription($this->unit->course_id)) {
            return true;
        }

        return false;
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }
    


}
