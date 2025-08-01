<?php

namespace App\Http\Controllers;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        // Get all quizzes
        return Quiz::all();
    }
    public function getQuizTitle($id)
{
    $quiz = Quiz::findOrFail($id);
    return response()->json(['title' => $quiz->title]);
}
public function getQuizSlug($id)
{
    $quiz = Quiz::findOrFail($id);
    return response()->json(['slug' => $quiz->slug]);
}

}