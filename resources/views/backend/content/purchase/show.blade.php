@extends('backend.master')
@section('title', env('APP_NAME').' - View Purchase')

@section('maincontent')
<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between mb-3">
            <h6>Purchase Details</h6>
            <a href="{{ route('purchasepackages.index') }}" class="btn btn-danger btn-sm"><i
                    class="fas fa-arrow-left"></i>
                Back</a>
        </div>

        <table class="table table-bordered table-striped bg-white p-4">
            <tr>
                <th>User</th>
                <td>{{ $purchase->user->name ?? 'N/A' }} - {{ $purchase->user->phone }}</td>
            </tr>
            <tr>
                <th>Package</th>
                <td>{{ $purchase->package->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Amount</th>
                <td>{{ $purchase->amount }}</td>
            </tr>
            <tr>
                <th>Task</th>
                <td>{{ $purchase->package->task_limit ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Payment Method</th>
                <td>{{ ucfirst($purchase->payment_method) }}</td>
            </tr>
            <tr>
                <th>Sender Number</th>
                <td>{{ $purchase->number }}</td>
            </tr>
            <tr>
                <th>Transaction ID</th>
                <td>{{ $purchase->trans_id }}</td>
            </tr>
            <tr>
                <th>Payment Note</th>
                <td>{{ $purchase->note ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $purchase->payment_status }}</td>
            </tr>
            <tr>
                <th>Activated At</th>
                <td>{{ $purchase->activated_at ?? 'Not activated' }}</td>
            </tr>
            <tr>
                <th>Completed At</th>
                <td>{{ $purchase->completed_at ?? 'Not completed' }}</td>
            </tr>
            <tr>
                <th>Is Active</th>
                <td>{{ $purchase->is_active ? 'Yes' : 'No' }}</td>
            </tr>
        </table>
        <a href="{{ route('purchasepackages.edit',$purchase->id) }}" class="btn bg-primary text-white"><i
                class="bi bi-pencil-square"></i> Edit</a>
    </div>
</div>
@endsection