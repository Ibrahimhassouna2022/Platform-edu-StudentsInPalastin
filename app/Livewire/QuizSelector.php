<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Course;
use App\Models\Unit;
use App\Models\Lesson;

class QuizSelector extends Component
{
    public $courses = [];
    public $units = [];
    public $lessons = [];

    public $course_id;
    public $unit_id;
    public $lesson_id;

    public function mount()
    {
        $this->courses = Course::all();
    }

    public function updatedCourseId()
    {
        if ($this->course_id) {
            $this->units = Unit::where('course_id', $this->course_id)->get();
        } else {
            $this->units = [];
        }
        
        $this->unit_id = null;
        $this->lessons = [];
        $this->lesson_id = null;
    }

    public function updatedUnitId()
    {
        if ($this->unit_id) {
            $this->lessons = Lesson::where('unit_id', $this->unit_id)->get();
        } else {
            $this->lessons = [];
        }
        
        $this->lesson_id = null;
    }

    public function render()
    {
        return view('livewire.quiz-selector');
    }
}