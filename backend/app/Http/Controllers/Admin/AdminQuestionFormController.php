<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminQuestionFormController extends Controller
{
    // Display the form
    public function create()
    {
        $quizzes = DB::table('quizzes')->get();
        return view('quiz-form', compact('quizzes'));
    }

    // Store the questions in the database
    public function store(Request $request)
{
    $request->validate([
        'quiz_text' => 'required',
        'quiz_id' => 'required|exists:quizzes,id',
    ]);

    $quizText = $request->input('quiz_text');
    $quizId = $request->input('quiz_id');

    // Split the input by double newlines to separate individual questions
    $questionBlocks = preg_split('/\r\n\r\n|\r\r|\n\n/', trim($quizText));

    Log::info('Number of questions to process: ' . count($questionBlocks));

    foreach ($questionBlocks as $questionBlock) {
        Log::info('Processing question block with ' . count(preg_split('/\r\n|\r|\n/', trim($questionBlock))) . ' lines.');
        $this->processQuestion($questionBlock, $quizId);
    }

    return redirect()->route('quizzes-form')->with('success', 'Questions have been successfully added.');
}

    // Process and save each individual question
    private function processQuestion($questionBlock, $quizId)
    {
        // Split the block into lines
        $lines = preg_split('/\r\n|\r|\n/', trim($questionBlock));
    
        // Ensure there are at least 6 lines (question + 4 options + correct answer)
        if (count($lines) < 6) {
            Log::warning('Skipping invalid question block: ' . $questionBlock);
            return;
        }
    
        // Extract the question and options
        $questionText = preg_replace('/^\d+\.\s*/', '', trim($lines[0])); // First line is the question
        $option1 = trim($lines[1]);
        $option2 = trim($lines[2]);
        $option3 = trim($lines[3]);
        $option4 = trim($lines[4]);
    
        // Extract the correct answer
        $correctAnswerLine = trim($lines[5]);
        if (strpos($correctAnswerLine, 'Correct answer is : ') === 0) {
            $correctAnswer = str_replace('Correct answer is : ', '', $correctAnswerLine);
        } else {
            Log::warning('Invalid format for correct answer: ' . $correctAnswerLine);
            return;
        }
    
        // Save the question in the database
        DB::table('questions')->insert([
            'quiz_id' => $quizId,
            'question_text' => $questionText,
            'option1' => $option1,
            'option2' => $option2,
            'option3' => $option3,
            'option4' => $option4,
            'correct_option' => $correctAnswer,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    
}
