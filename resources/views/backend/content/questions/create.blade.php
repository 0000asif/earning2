@extends('backend.master')

@section('title', 'Create FAQ')

@section('maincontent')
    <div class="container mt-4">
        <h2>Create FAQ</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.faq.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="question_text" class="form-label">Question</label>
                <input type="text" name="question_text" id="question_text" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="answer_text" class="form-label">Answer</label>
                <textarea name="answer_text" id="answer_text" class="form-control" rows="5" required></textarea>
            </div>
            <a href="{{ route('admin.faq.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-success">Create</button>
        </form>
    </div>
@endsection
