<?php

namespace App\Http\Controllers;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function getQuestionsByQuiz($id)
    {
        // Get questions under the quiz
        return Question::where('quiz_id', $id)->get();
    }
}