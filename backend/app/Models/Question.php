<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    // Specify which attributes can be mass assigned
    protected $fillable = [
        'quiz_id', 
        'question_text', 
        'option1', 
        'option2', 
        'option3', 
        'option4', 
        'correct_option'
    ];

    // Relationship: A question belongs to a quiz
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}
