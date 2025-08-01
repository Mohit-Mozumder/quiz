@extends('layouts.nav')

@section('title', 'Preview Questions')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="alert text-center category-heading text-white"><b>Preview Questions</b></div>
                <div class="col-md-12">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Question</th>
                                <th>Choices</th>
                                <th>Correct Answer</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($questions as $index => $questionBlock)
                                @php
                                    // Split the question block into individual lines
                                    $lines = explode("\n", trim($questionBlock));
                                @endphp
                                @if(count($lines) >= 6)
                                    <tr>
                                        <td>{{ $lines[0] }}</td>
                                        <td>
                                            <ul>
                                                <li>{{ $lines[1] }}</li>
                                                <li>{{ $lines[2] }}</li>
                                                <li>{{ $lines[3] }}</li>
                                                <li>{{ $lines[4] }}</li>
                                            </ul>
                                        </td>
                                        <td>{{ str_replace('Correct answer is : ', '', $lines[5]) }}</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="3" style="color: red;">Question {{ $index + 1 }} has an invalid format.</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                    <form method="POST" action="{{ route('quizzes-form.store') }}">
                        @csrf
                        <!-- Preserve the original text input -->
                        <input type="hidden" name="quiz_text" value="{{ old('quiz_text', implode("\n\n", $questions)) }}">
                        <input type="hidden" name="quiz_id" value="{{ $quizId }}">
                        <button type="submit" class="btn btn-primary">Submit All</button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Edit</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
