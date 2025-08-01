@extends('layouts.nav')

@section('title', 'Edit question')

@section('content')
    <h1>Edit Question for {{ $quiz->title }}</h1>

    <form action="{{ route('quizzes.questions.update', [$quiz->id, $question->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="question_text">Question Text</label>
            <input type="text" name="question_text" id="question_text" class="form-control" value="{{ $question->question_text }}" required>
        </div>
        <div class="form-group">
            <label for="option1">Option 1</label>
            <input type="text" name="option1" id="option1" class="form-control" value="{{ $question->option1 }}" required>
        </div>
        <div class="form-group">
            <label for="option2">Option 2</label>
            <input type="text" name="option2" id="option2" class="form-control" value="{{ $question->option2 }}" required>
        </div>
        <div class="form-group">
            <label for="option3">Option 3</label>
            <input type="text" name="option3" id="option3" class="form-control" value="{{ $question->option3 }}" required>
        </div>
        <div class="form-group">
            <label for="option4">Option 4</label>
            <input type="text" name="option4" id="option4" class="form-control" value="{{ $question->option4 }}" required>
        </div>
        <div class="form-group">
            <label for="correct_option">Correct Option</label>
            <input type="text" name="correct_option" id="correct_option" class="form-control" value="{{ $question->correct_option }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Question</button>
    </form>
@endsection