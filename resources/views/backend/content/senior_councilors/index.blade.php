@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Senior Councilors
@endsection

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-0">Senior Councilors List</h6>
            <a href="{{ route('senior_councilors.create') }}" class="btn btn-primary">Add New</a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark" id="roleinfo" width="100%" style="text-align: center;">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Photo</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Balance</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($seniorCouncilors as $councilor)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>
                                @if ($councilor->photo)
                                    <img src="{{ asset('public/storage/' . $councilor->photo) }}" width="50"
                                        class="rounded-circle">
                                @else
                                    <div class="bg-dark rounded-circle" style="width: 50px; height: 50px;"></div>
                                @endif
                            </td>
                            <td>{{ $councilor->name }}</td>
                            <td>{{ $councilor->email }}</td>
                            <td>{{ $councilor->phone ?? 'N/A' }}</td>
                            <td>{{ $councilor->balance }}</td>
                            <td>
                                <span class="badge {{ $councilor->active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $councilor->active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('senior_councilors.edit', $councilor->id) }}"
                                        class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('senior_councilors.destroy', $councilor->id) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this councilor?')"><i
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
