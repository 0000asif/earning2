@extends('backend.master')

@section('title', 'Courses')

@section('maincontent')
    <div class="container mt-4">
        <h2>Course List</h2>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary mb-3">+ Create Course</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Duration</th>
                    <th>Level</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($courses as $course)
                    <tr>
                        <td>
                            @if ($course->image)
                                <img src="{{ asset('public/uploads/courses/' . $course->image) }}" width="60">
                            @else
                                No image
                            @endif
                        </td>
                        <td>{{ $course->title }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>{{ $course->level }}</td>
                        <td>${{ $course->price }}</td>
                        <td>
                            <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-sm btn-info">Edit</a>
                            <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST"
                                style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this course?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $courses->links() }}
    </div>
@endsection
