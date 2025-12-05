@extends('backend.master')

@section('title', isset($course) ? 'Edit Course' : 'Create Course')

@section('maincontent')
    <div class="container mt-4">
        <h2>{{ isset($course) ? 'Edit' : 'Create' }} Course</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($course) ? route('admin.courses.update', $course->id) : route('admin.courses.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if (isset($course))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $course->title ?? '') }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Duration</label>
                <input type="text" name="duration" class="form-control"
                    value="{{ old('duration', $course->duration ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label>Level</label>
                <select name="level" class="form-control" required>
                    @foreach (['Beginner', 'Intermediate', 'Advanced'] as $level)
                        <option value="{{ $level }}"
                            {{ old('level', $course->level ?? '') == $level ? 'selected' : '' }}>{{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Short Description</label>
                <textarea name="short_desc" class="form-control" required>{{ old('short_desc', $course->short_desc ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Price ($)</label>
                <input type="number" name="price" step="0.01" class="form-control"
                    value="{{ old('price', $course->price ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label>Full Description</label>
                <textarea name="full_desc" class="form-control" rows="5" required>{{ old('full_desc', $course->full_desc ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control">
                @if (isset($course) && $course->image)
                    <img src="{{ asset('public/uploads/courses/' . $course->image) }}" width="100" class="mt-2">
                @endif
            </div>

            <button type="submit" class="btn btn-success">{{ isset($course) ? 'Update' : 'Create' }}</button>
        </form>
    </div>
@endsection
