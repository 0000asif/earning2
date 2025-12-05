@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Team Leaders
@endsection

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-0">Team Leaders List</h6>
            <a href="{{ route('team_leaders.create') }}" class="btn btn-primary">Add New Team Leader</a>
        </div>


        <div class="table-responsive">
            <table class="table table-dark" id="roleinfo" width="100%" style="text-align: center;">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Photo</th>
                        <th scope="col">S.Leader</th>
                        <th scope="col">Trainer</th>
                        <th scope="col">Name</th>
                        <th scope="col">Position</th>
                        <th scope="col">Department</th>
                        <th scope="col">Team Size</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($teamLeaders as $leader)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>
                                @if ($leader->photo)
                                    <img src="{{ asset('public/storage/' . $leader->photo) }}" width="50"
                                        class="rounded-circle">
                                @else
                                    <div class="bg-dark rounded-circle" style="width: 50px; height: 50px;"></div>
                                @endif
                            </td>
                            <td>{{ $leader->leader->name ?? 'N/A' }}</td>
                            <td>{{ $leader->trainer->name ?? 'N/A' }}</td>
                            <td>{{ $leader->name }}</td>
                            <td>{{ $leader->position }}</td>
                            <td>{{ $leader->department }}</td>
                            <td>{{ $leader->team_size }}</td>
                            <td>
                                <span class="badge {{ $leader->active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $leader->active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('team_leaders.edit', $leader->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('team_leaders.destroy', $leader->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this team leader?')">Delete</button>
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
