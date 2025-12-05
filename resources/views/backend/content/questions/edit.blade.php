@extends('backend.master')

@section('title', 'Edit FAQ')

@section('maincontent')
    <div class="container mt-4">
        <h2>Edit FAQ</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.faq.update', $faq->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="question_text" class="form-label">Question</label>
                <input type="text" name="question_text" id="question_text" class="form-control"
                    value="{{ $faq->question_text }}" required>
            </div>
            <div class="mb-3">
                <label for="answer_text" class="form-label">Answer</label>
                <textarea name="answer_text" id="answer_text" class="form-control" rows="5" required>{{ $faq->answer_text }}</textarea>
            </div>
            <a href="{{ route('admin.faq.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
