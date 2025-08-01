<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $table = 'quizzes';
    // Specify which attributes can be mass assigned
    protected $fillable = ['title','slug','description'];

    // Relationship: A quiz can have many questions
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
