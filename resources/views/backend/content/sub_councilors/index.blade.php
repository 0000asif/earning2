@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Sub-Councilors List
@endsection

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex justify-content-between mb-4">
            <h6 class="mb-0">Sub-Councilors List</h6>
            <a href="{{ route('sub_councilors.create') }}" class="btn btn-success btn-sm">+ Add New Sub-Councilor</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show text-start" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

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
                        <th scope="col">Start Date</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subCouncilors as $key => $councilor)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                @if ($councilor->photo)
                                    <img src="{{ asset('pubilc/storage/' . $councilor->photo) }}" width="50"
                                        class="rounded-circle">
                                @else
                                    <span class="text-muted">No Photo</span>
                                @endif
                            </td>
                            <td>{{ $councilor->name }}</td>
                            <td>{{ $councilor->email }}</td>
                            <td>{{ $councilor->phone }}</td>
                            <td>{{ $councilor->balance }}</td>
                            <td>{{ \Carbon\Carbon::parse($councilor->start_date)->format('d M, Y') }}</td>
                            <td>
                                <a href="{{ route('sub_councilors.edit', $councilor->id) }}"
                                    class="btn btn-sm btn-primary">Edit</a>

                                {{-- Optional Delete Button --}}
                                <form action="{{ route('sub_councilors.destroy', $councilor->id) }}" method="POST"
                                    style="display: inline-block;"
                                    onsubmit="return confirm('Are you sure you want to delete this sub-councilor?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No Sub-Councilors Found</td>
                        </tr>
                    @endforelse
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
