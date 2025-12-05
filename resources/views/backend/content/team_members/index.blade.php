@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Team Members
@endsection

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-0">Team Members List</h6>
            <a href="{{ route('team_members.create') }}" class="btn btn-primary">Add New Team Member</a>
        </div>


        <div class="table-responsive">
            <table class="table table-dark" id="roleinfo" width="100%" style="text-align: center;">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Photo</th>
                        <th scope="col">Name</th>
                        <th scope="col">Position</th>
                        <th scope="col">Department</th>
                        <th scope="col">Team Leader</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($members as $member)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>
                                @if ($member->photo)
                                    <img src="{{ asset('public/storage/' . $member->photo) }}" width="50"
                                        class="rounded-circle">
                                @else
                                    <div class="bg-dark rounded-circle" style="width: 50px; height: 50px;"></div>
                                @endif
                            </td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->position ?? 'N/A' }}</td>
                            <td>{{ $member->department ?? 'N/A' }}</td>
                            <td>{{ $member->teamLeader->name ?? 'N/A' }}</td>
                            <td>
                                <span class="badge {{ $member->active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $member->active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    @if ($member->token == null)
                                        <a href="{{ route('token.generate', $member->id) }}"
                                            class="btn btn-sm btn-success" title="Token Generate"><i
                                                class="bi bi-key"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('team_members.show', $member->id) }}"
                                        class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('team_members.edit', $member->id) }}"
                                        class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('team_members.destroy', $member->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this team member?')"><i
                                                class="bi bi-archive"></i></button>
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
