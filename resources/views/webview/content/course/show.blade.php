@extends('webview.master')

@section('title', $course->title)

@section('maincontent')
    <div class="container py-5">
        <div class="row">
            <!-- Course Main Content -->
            <div class="col-lg-8">
                <!-- Course Image -->
                <div class="mb-4">
                    @if ($course->image)
                        <img src="{{ asset('public/uploads/courses/' . $course->image) }}" class="img-fluid rounded"
                            alt="{{ $course->title }}">
                    @else
                        <img src="https://via.placeholder.com/800x400?text={{ urlencode($course->title) }}"
                            class="img-fluid rounded" alt="{{ $course->title }}">
                    @endif
                </div>

                <!-- Course Title -->
                <h2 class="mb-3">{{ $course->title }}</h2>

                <!-- Meta Info -->
                <ul class="list-inline text-muted mb-4">
                    <li class="list-inline-item me-4">
                        <i class="far fa-clock me-1"></i> {{ $course->duration }}
                    </li>
                    <li class="list-inline-item me-4">
                        <i class="fas fa-layer-group me-1"></i> {{ $course->level }}
                    </li>
                    <li class="list-inline-item">
                        <i class="fas fa-dollar-sign me-1"></i> {{ number_format($course->price, 2) }}
                    </li>
                </ul>

                <!-- Full Description -->
                <div class="course-description">
                    {!! nl2br(e($course->full_desc)) !!}
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Course Summary</h5>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2">
                                <strong>Duration:</strong> {{ $course->duration }}
                            </li>
                            <li class="mb-2">
                                <strong>Level:</strong> {{ $course->level }}
                            </li>
                            <li class="mb-2">
                                <strong>Price:</strong> ${{ number_format($course->price, 2) }}
                            </li>
                        </ul>
                        <a href="#" class="btn btn-primary w-100">Enroll Now</a>
                    </div>
                </div>

                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h6>Need Help?</h6>
                        <p class="small mb-0">Contact our support team for questions about enrollment or course materials.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
