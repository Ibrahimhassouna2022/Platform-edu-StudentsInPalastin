<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;

use Livewire\Attributes\Computed;
use Livewire\Attributes\On;

class CreateQuestions extends Component
{
    public $quiz;
    public $numberOfQuestions = 0;
    public $questions = [];

    public function mount(Quiz $quiz)
    {
        $this->quiz = $quiz;
    }

    public function updatedNumberOfQuestions()
    {
        $this->questions = [];

        for ($i = 0; $i < $this->numberOfQuestions; $i++) {
            $this->questions[$i] = [
                'text' => '',
                'type' => '',
                'answers' => []
            ];
        }
    }

    public function updatedQuestions($value, $key)
    {
        // explode the key to get the index and the key(type question)
        $parts = explode('.', $key);
        // if the updated key is questions.type this mean that the type of the question is changed
        if (count($parts) == 2 && $parts[1] == 'type') {
            $index = $parts[0];// index of the question

            if ($value == 'MCQ') {
                $this->questions[$index]['answers'] = [
                    ['text' => '', 'correct' => false],
                    ['text' => '', 'correct' => false],
                    ['text' => '', 'correct' => false],
                    ['text' => '', 'correct' => false],
                ];
            }

            elseif ($value == 'True/False') {
                $this->questions[$index]['answers'] = [
                    ['text' => 'صحيح', 'correct' => false],
                    ['text' => 'خطأ', 'correct' => false],
                ];
            }

            elseif ($value == 'Text') {
                $this->questions[$index]['answers'] = [
                    ['text' => '', 'correct' => true],
                ];
            }
        }
    }

    public function save()
    {
        foreach ($this->questions as $q) {

            $question = Question::create([
                'quiz_id' => $this->quiz->id,
                'question_text' => $q['text'],
                'question_type' => $q['type']
            ]);
// 
            foreach ($q['answers'] as $a) {
                Answer::create([
                    'question_id' => $question->id,
                    'option_text' => $a['text'],
                    'is_correct' => $a['correct'] ?? false,
                ]);
            }
        }

        session()->flash('success', 'تم حفظ الأسئلة بنجاح');
        return redirect()->route('teacher.dashboard');
    }
// this function is used to render the view 
// render is send new html to the browser 
    public function render()
    {
        return view('livewire.create-questions');
    }
}