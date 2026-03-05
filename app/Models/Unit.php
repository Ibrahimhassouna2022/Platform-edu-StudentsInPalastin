<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Factories\UnitFactory;
use Database\Factories\Unites\UnitFactory;
class Unit extends Model
{
    use HasFactory;

       protected $fillable = [
        'title',
        'description', 
        'order',
        'course_id'
    ];
   protected static function newFactory()
    {
        
        return UnitFactory::new();
    }
     public function course()
    {
    return $this->belongsTo(Course::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public function quizzes()
    {
        return $this->belongsToMany(Quiz::class, 'quiz_unit');
    }

    // explain lessons how to order them
    public function orderedLessons()
    {
        return $this->lessons()->orderBy('order');
    }

}
