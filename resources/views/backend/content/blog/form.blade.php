@extends('backend.master')

@section('title')
    {{ env('APP_NAME') }} - @isset($blog)
        Edit Blog
    @else
        Add Blog
    @endisset
@endsection

@section('maincontent')
    <div class="container-fluid pt-4 px-4">
        <form method="POST" action="{{ isset($blog) ? route('admin.blog.update', $blog->id) : route('admin.blog.store') }}"
            enctype="multipart/form-data">
            @csrf
            @isset($blog)
                @method('PUT')
            @endisset

            <div class="bg-secondary rounded h-100 p-4">
                <div class="d-flex justify-content-between mb-4">
                    <h6 class="mb-0">
                        @isset($blog)
                            Edit Blog
                        @else
                            Add Blog
                        @endisset
                    </h6>
                    <a href="{{ route('admin.blog.index') }}" class="btn btn-danger"><i class="fas fa-arrow-left"></i> Back</a>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <input type="text" name="title" id="title" placeholder="Title" class="form-control"
                                value="{{ old('title', $blog->title ?? '') }}" required>
                            <label for="title">Title*</label>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control" name="content" placeholder="Content" id="content" style="height: 100px">{{ old('content', $blog->content ?? '') }}</textarea>
                            <label for="content">Content</label>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label text-white">Image</label>
                            <input type="file" name="image" id="image" class="form-control dropify"
                                data-default-file="{{ isset($blog->image) ? asset('storage/' . $blog->image) : '' }}">
                            @if (isset($blog->image))
                                <img src="{{ asset('public/uploads/blogs/' . $blog->image) }}" width="60">
                            @else
                                N/A
                            @endif
                        </div>

                        <div class="form-check form-switch mb-3">
                            <!-- hidden input ensures value 0 is sent when unchecked -->
                            <input type="hidden" name="status" value="0">

                            <input class="form-check-input" type="checkbox" id="status" name="status" value="1"
                                {{ old('status', $blog->status ?? 1) ? 'checked' : '' }}>
                            <label class="form-check-label" for="status">Status (Active)</label>
                        </div>


                        <div class="form-floating mt-4 pt-2">
                            <button type="submit" class="btn btn-primary w-100">
                                @isset($blog)
                                    Update Blog
                                @else
                                    Add Blog
                                @endisset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('js')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
        <script>
            $('.dropify').dropify();
        </script>
    @endpush
@endsection
