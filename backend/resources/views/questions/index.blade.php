@extends('layouts.nav')

@section('title', 'All Questions')

@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="display-4">Questions for "{{ $quiz->title }}"</h1>
            <a href="{{ route('quizzes.questions.create', $quiz->id) }}" class="btn btn-success btn-lg">
                <i class="fas fa-plus-circle"></i> Add Question
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if($questions->isEmpty())
            <div class="alert alert-warning text-center" role="alert">
                No questions available. Click the button above to add your first question!
            </div>
        @else
            <div class="row">
                @foreach ($questions as $question)
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">{{ $question->question_text }}</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <span class="badge badge-secondary">a </span> {{ $question->option1 }}
                                    </li>
                                    <li class="mb-2">
                                        <span class="badge badge-secondary">b</span> {{ $question->option2 }}
                                    </li>
                                    <li class="mb-2">
                                        <span class="badge badge-secondary">c</span> {{ $question->option3 }}
                                    </li>
                                    <li>
                                        <span class="badge badge-secondary">d</span> {{ $question->option4 }}
                                    </li><br>
                                    <li>
                                        <span class="badge badge-success">Correct Ans:</span> {{ $question->correct_option }}
                                    </li>
                                </ul>
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('quizzes.questions.edit', [$quiz->id, $question->id]) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('quizzes.questions.destroy', [$quiz->id, $question->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this question?');" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
