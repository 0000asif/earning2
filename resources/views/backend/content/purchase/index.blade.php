@extends('backend.master')

@section('maincontent')
@section('title')
{{ env('APP_NAME') }} - Purchase Package
@endsection

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-0">Purchase Packages </h6>
        </div>

        <div class="table-responsive">
            <table class="table table-dark" id="adsTable" width="100%" style="text-align: center;">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">SL</th>
                        <th scope="col">Date</th>
                        <th scope="col">UID</th>
                        <th scope="col">User</th>
                        <th scope="col">Package</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Payment Method</th>
                        <th scope="col">Account Number</th>
                        <th scope="col">TransAction Id</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $key => $data)
                    <tr>
                        <th scope="row">{{ $key + 1 }}</th>
                          <td>{{ date('d/m/Y', strtotime($data->created_at)) }}</td>
                        <td>#{{ $data->user->uid }}</td>
                        <td>{{ $data->user->name }}
                            - {{ $data->user->phone }}
                        </td>
                        <td>{{ $data->package->name }}</td>
                        <td>{{ $data->amount }}</td>
                        <td>{{ $data->payment_method }}</td>
                        <td>{{ $data->number }}</td>
                        <td>{{ $data->trans_id }}</td>

                        <td>
                            <span class="badge {{ $data->is_active == 1 ? 'bg-success' : 'bg-danger' }}">
                                {{ $data->is_active == 1 ? 'Active' : 'InActive' }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('purchasepackages.show', $data->id) }}"
                                    class="btn btn-sm btn-success">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('purchasepackages.edit', $data->id) }}"
                                    class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                {{-- <form action="{{ route('purchasepackages.destroy', $data->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this?')">
                                        <i class="bi bi-archive"></i>
                                    </button>
                                </form> --}}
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