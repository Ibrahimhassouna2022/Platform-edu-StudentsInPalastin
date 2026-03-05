<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 
        'course_id', 
        'status', 
        'start_date', 
        'end_date'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    // العلاقة مع الطالب
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // العلاقة مع الكورس
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // الحصول على حالة النشاط
    public function getIsActiveAttribute()
    {
        return $this->status === 'completed' && 
               $this->end_date && 
               $this->end_date->gt(now());
    }
}