<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Answer;
use App\Models\Question;

class AnswerController extends Controller
{
    public function create($questionId)
    {
        $question = Question::findOrFail($questionId);
        return view('answers.create', compact('question'));
    }
    
    public function store(Request $request, $questionId)
    {
        $request->validate([
            'option_text' => 'required|string',
            'is_correct' => 'boolean'
        ]);
        
        Answer::create([
            'question_id' => $questionId,
            'option_text' => $request->option_text,
            'is_correct' => $request->is_correct ?? false
        ]);
        
        return redirect()->route('questions.show', $questionId)
                         ->with('success', 'تم إضافة الإجابة بنجاح');
    }
    
    public function edit($id)
    {
        $answer = Answer::with('question')->findOrFail($id);
        return view('answers.edit', compact('answer'));
    }
    
    public function update(Request $request, $id)
    {
        $answer = Answer::findOrFail($id);
        
        $request->validate([
            'option_text' => 'required|string',
            'is_correct' => 'boolean'
        ]);
        
        $answer->update([
            'option_text' => $request->option_text,
            'is_correct' => $request->is_correct ?? false
        ]);
        
        return redirect()->route('questions.show', $answer->question_id)
                         ->with('success', 'تم تحديث الإجابة بنجاح');
    }
    
    public function destroy($id)
    {
        $answer = Answer::findOrFail($id);
        $questionId = $answer->question_id;
        $answer->delete();
        
        return redirect()->route('questions.show', $questionId)
                         ->with('success', 'تم حذف الإجابة بنجاح');
    }
}