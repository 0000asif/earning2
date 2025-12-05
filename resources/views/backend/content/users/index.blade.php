@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Users
@endsection

<style>
    /* Optional custom styles */
    #roleinfo_length,
    #roleinfo_filter,
    #roleinfo_info {
        color: red;
    }
</style>

<div class="container-fluid pt-4 px-4">

    <div class="row">
        <div class="col-12 mb-3">
            <div class="bg-secondary rounded p-4 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Users List</h6>
                <a href="{{ route('admin.users.create') }}" class="btn btn-dark" style="color:red;">+ Create User</a>
            </div>
        </div>

        <div class="col-12">
            <div class="bg-secondary rounded p-4">

                <div class="table-responsive">
                    <table class="table table-dark" id="roleinfo" style="text-align:center; width:100%;">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>UID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Referred By</th>
                                <th>Referral Code</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ date('d/m/Y', strtotime($user->created_at)) }}</td>
                                    <td>#{{ $user->uid }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->phone }}</td>
                                    <td>{{ $user->referrer->name ?? 'N/A' }}</td>
                                    <td>{{ $user->referral_code ?? 'N/A' }}</td>

                                    <td>
                                        @if ($user->status == 'Active')
                                            <span class="badge bg-success">{{ $user->status }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ $user->status }}</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="btn btn-primary btn-sm">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <a href="{{ route('admin.users.show', $user->id) }}"
                                                class="btn btn-warning btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>

</div>

<script>
    $(document).ready(function() {
        $('#roleinfo').DataTable({
            "pageLength": 10,
            "ordering": true,
            "autoWidth": false,
        });
    });
</script>

@endsection