<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'student_id', 
        'score', 
        'status', 
        'submitted_at'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'score' => 'integer'
    ];

    // العلاقة مع الاختبار
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    // العلاقة مع الطالب
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // العلاقة مع إجابات المحاولة
    public function attemptAnswers()
    {
        return $this->hasMany(QuizAttemptAnswer::class, 'attempt_id');
    }

    // حساب النسبة المئوية للنتيجة
    public function getPercentageAttribute()
    {
        $totalQuestions = $this->quiz->questions->count();
        return $totalQuestions > 0 ? round(($this->score / $totalQuestions) * 100, 2) : 0;
    }
}