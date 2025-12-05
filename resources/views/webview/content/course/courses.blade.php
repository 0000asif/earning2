@extends('webview.master')

@section('title', 'All Courses')

@section('maincontent')
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Browse Our Courses</h2>
            <p class="text-muted">Explore top-rated courses in web development, marketing, design, and more.</p>
        </div>

        @if ($courses->count())
            <div class="row">
                @foreach ($courses as $course)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="course-card h-100 shadow-sm border rounded overflow-hidden">
                            <div class="course-img">
                                @if ($course->image)
                                    <img src="{{ asset('public/uploads/courses/' . $course->image) }}" class="img-fluid"
                                        alt="{{ $course->title }}">
                                @else
                                    <img src="https://via.placeholder.com/400x300?text={{ urlencode($course->title) }}"
                                        class="img-fluid" alt="{{ $course->title }}">
                                @endif
                            </div>
                            <div class="p-3">
                                <h5 class="mb-2">{{ $course->title }}</h5>
                                <div class="text-muted small mb-2">
                                    <i class="far fa-clock me-1"></i>{{ $course->duration }} |
                                    <i class="fas fa-user-graduate me-1"></i>{{ $course->level }}
                                </div>
                                <p class="mb-3 text-muted">{{ Str::limit($course->short_desc, 100) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary">{{ number_format($course->price, 2) }} ৳</span>
                                    <a href="{{ route('course.show', $course->id) }}"
                                        class="btn btn-sm btn-outline-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-4 d-flex justify-content-center">
                {{ $courses->links() }}
            </div>
        @else
            <p class="text-center text-muted">No courses available at the moment.</p>
        @endif
    </div>
@endsection
