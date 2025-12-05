@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Packages
@endsection

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-0"> Packages List</h6>
            <a href="{{ route('packages.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Add Packages
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark" id="adsTable" width="100%" style="text-align: center;">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">SL</th>
                        <th scope="col">Date</th>
                        <th scope="col">Name</th>
                        <th scope="col">Price</th>
                        <th scope="col">WithDraw Limit</th>
                        <th scope="col">Daily Profit</th>
                        <th scope="col">Refferal Bonus</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($packages as $key => $data)
                        <tr>
                            <th scope="row">{{ $key + 1 }}</th>
                            <td>{{ date('d/m/Y', strtotime($data->created_at)) }}</td>
                            <td>{{ $data->name }}</td>
                            <td>{{ $data->base_price }}</td>

                            <td>{{ $data->withdraw_amount }}</td>
                            <td>{{ $data->daily_profit }}</td>
                            <td>{{ $data->referral_bonus }}</td>

                            <td>
                                <span class="badge {{ $data->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $data->status == 'active' ? 'Active' : 'InActive' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('packages.edit', $data->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('packages.destroy', $data->id) }}" method="POST"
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
