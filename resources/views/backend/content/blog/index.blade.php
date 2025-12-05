@extends('backend.master')

@section('title')
    {{ env('APP_NAME') }} - Blog List
@endsection

@section('maincontent')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-secondary rounded p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="mb-0">Blog List</h6>
                <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">Add New Blog</a>
            </div>

            <div class="table-responsive">
                <table class="table table-dark" id="blogTable" style="text-align: center;">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Title</th>
                            <th>Content</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($blogs as $blog)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ date('d/m/Y', strtotime($blog->created_at)) }}</td>
                                <td>{{ $blog->title }}</td>
                                <td>{{ Str::limit(strip_tags($blog->content), 50) }}</td>
                                <td>
                                    @if ($blog->image)
                                        <img src="{{ asset('public/uploads/blogs/' . $blog->image) }}" width="60">
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $blog->status ? 'bg-success' : 'bg-danger' }}">
                                        {{ $blog->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.blog.edit', $blog->id) }}" class="btn btn-warning btn-sm"><i
                                            class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('admin.blog.destroy', $blog->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this blog?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#blogTable').DataTable();
        });
    </script>
@endsection
