@extends('layouts.nav')

@section('title', 'Quiz Form')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="alert text-center category-heading text-white"><b>Question List</b></div>
                <div class="col-md-12">
                    
                    <div>
                        <form method="POST" action="{{ route('quizzes-form.store') }}">
                            @csrf
                            <div class="form-group">
                                <label for="quiz-text">Question Text</label>
                                <textarea class="form-control" id="quiz-text" name="quiz_text" rows="8" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="quiz-name">Quiz Title : </label>
                                <select name="quiz_id" required>
                                    @foreach($quizzes as $quiz)
                                        <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-secondary">Submit</button>
                        </form>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
