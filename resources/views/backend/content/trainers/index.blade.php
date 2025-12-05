@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Trainers
@endsection

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-0">Trainers List</h6>
            <a href="{{ route('trainers.create') }}" class="btn btn-primary">Add New Trainer</a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark" id="roleinfo" width="100%" style="text-align: center;">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Photo</th>
                        <th scope="col">S.Leader</th>
                        <th scope="col">Name</th>
                        <th scope="col">Specialization</th>
                        <th scope="col">Experience</th>
                        <th scope="col">Email</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($trainers as $trainer)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>
                                @if ($trainer->photo)
                                    <img src="{{ asset('public/storage/' . $trainer->photo) }}" width="50"
                                        class="rounded-circle">
                                @else
                                    <div class="bg-dark rounded-circle" style="width: 50px; height: 50px;"></div>
                                @endif
                            </td>
                            <td>{{ $trainer->leader->name }}</td>
                            <td>{{ $trainer->name }}</td>
                            <td>{{ $trainer->specialization }}</td>
                            <td>{{ $trainer->experience_years }} years</td>
                            <td>{{ $trainer->email }}</td>
                            <td>
                                <span class="badge {{ $trainer->active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $trainer->active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('trainers.edit', $trainer->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('trainers.destroy', $trainer->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this trainer?')">Delete</button>
                                    </form>
                                </div>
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
        $('#roleinfo').DataTable();
    });
</script>
@endsection
