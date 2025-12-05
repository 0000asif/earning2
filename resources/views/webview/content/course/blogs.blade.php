@extends('webview.master')

@section('title', 'All Blogs')

@section('maincontent')
    <div class="container py-5">
        <h1 class="mb-4 text-center">Our Blog</h1>
        <div class="row g-4">
            @foreach ($blogs as $blog)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        @if ($blog->image)
                            <img src="{{ asset('public/uploads/blogs/' . $blog->image) }}" class="card-img-top"
                                alt="{{ $blog->title }}">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $blog->title }}</h5>
                            <p class="card-text">{{ Str::limit(strip_tags($blog->content), 100) }}</p>
                            <a href="{{ route('blog.show', $blog->id) }}" class="mt-auto btn btn-primary">Read
                                More</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">
            {{ $blogs->links() }}
        </div>
    </div>
@endsection
