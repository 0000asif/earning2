@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Notice
@endsection

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-0"> Notice List</h6>
            <a href="{{ route('admin.bannar.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Add Notice
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark" id="adsTable" width="100%" style="text-align: center;">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">SL</th>
                        <th scope="col">Date</th>
                        <th scope="col">UserID</th>
                        <th scope="col">Description</th>
                        <th scope="col">All User ?</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bannars as $key => $data)
                        <tr>
                            <th scope="row">{{ $key + 1 }}</th>
                            <td>{{ date('d/m/Y', strtotime($data->created_at)) }}</td>
                            <td>
                                @if ($data->user)
                                    #{{ $data->user->uid }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ \Illuminate\Support\Str::words($data->content, 5, '...') }}</td>
                            <td>
                                <span class="badge {{ $data->all_user == 1 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $data->all_user == 1 ? 'YES' : 'NO' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $data->status == 1 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $data->status == 1 ? 'Active' : 'Disabled' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.bannar.edit', $data->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.bannar.destroy', $data->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this ad?')">
                                            <i class="bi bi-archive"></i>
                                        </button>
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
        $('#adsTable').DataTable();
    });
</script>
@endsection
