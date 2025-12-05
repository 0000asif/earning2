<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::latest()->get();
        return view('backend.content.questions.index', compact('questions'));
    }

    public function create()
    {
        return view('backend.content.questions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question_text' => 'required|string|max:255',
            'answer_text' => 'required|string',
        ]);

        Question::create($request->only('question_text', 'answer_text'));

        return redirect()->route('admin.faq.index')->with('success', 'FAQ created successfully.');
    }

    public function edit(Question $faq)
    {
        return view('backend.content.questions.edit', compact('faq'));
    }

    public function update(Request $request, Question $faq)
    {
        $request->validate([
            'question_text' => 'required|string|max:255',
            'answer_text' => 'required|string',
        ]);

        $faq->update($request->only('question_text', 'answer_text'));

        return redirect()->route('admin.faq.index')->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Question $faq)
    {
        $faq->delete();
        return redirect()->route('admin.faq.index')->with('success', 'FAQ deleted.');
    }
}