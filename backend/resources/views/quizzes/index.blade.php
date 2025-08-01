@extends('layouts.nav')

@section('title', 'Add Quiz')

@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="display-4">Quizzes</h1>
            <a href="{{ route('quizzes.create') }}" class="btn btn-success">
                <i class="fas fa-plus-circle"></i> Create New Quiz
            </a>
        </div>

        @if($quizzes->isEmpty())
            <div class="alert alert-warning" role="alert">
                No quizzes available. Click the button above to create your first quiz!
            </div>
        @else
            <div class="list-group">
                @foreach ($quizzes as $quiz)
                    <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">
                                <a href="#" class="text-dark">{{ $quiz->title }}</a><hr>
                                <i><small>slug : {{ $quiz->slug }}</small></i>
                            </h5>
                        </div>
                        <div class="btn-group" role="group">
                            <a href="{{ route('quizzes.questions.index', $quiz->id) }}" class="btn btn-outline-primary">
                                <i class="fas fa-primary"></i>Questions
                            </a>
                            <a href="{{ route('quizzes.questions.create', $quiz->id) }}" class="btn btn-outline-primary">
                                <i class="fas fa-primary"></i> Add Question
                            </a>
                            <a href="{{ route('quizzes.edit', $quiz->id) }}" class="btn btn-outline-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('quizzes.destroy', $quiz->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this quiz?');" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection