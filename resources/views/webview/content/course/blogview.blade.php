@extends('webview.master')

@section('title', $blog->title)

@section('maincontent')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="mb-3">{{ $blog->title }}</h1>
                <p class="text-muted">{{ $blog->created_at->format('F d, Y') }}</p>
                @if ($blog->image)
                    <img src="{{ asset('public/uploads/blogs/' . $blog->image) }}" class="img-fluid rounded mb-4"
                        alt="{{ $blog->title }}">
                @endif
                <div class="mb-5">{!! nl2br($blog->content) !!}</div>
                <a href="{{ route('blogs') }}" class="btn btn-secondary">Back to Blog</a>
            </div>
        </div>
    </div>
@endsection
