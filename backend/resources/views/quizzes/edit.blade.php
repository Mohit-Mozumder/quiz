@extends('layouts.nav')

@section('title', 'Add quiz')

@section('content')
    <h1>Edit Quiz</h1>

    <form action="{{ route('quizzes.update', $quiz->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $quiz->title }}" required>
        </div>
        <div class="form-group">
            <label for="title">Slug</label>
            <input type="text" name="slug" id="slug" class="form-control" value="{{ $quiz->slug }}" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control">{{ $quiz->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection