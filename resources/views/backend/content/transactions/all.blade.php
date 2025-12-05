@extends('backend.master')

@section('maincontent')
@section('title')
{{ env('APP_NAME') }} - Transactions
@endsection

<div class="container-fluid pt-4 px-4">
  <div class="bg-secondary rounded p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h6 class="mb-0">All Transactions</h6>
      <a href="{{ route('admin.all_transactions') }}" class="btn btn-primary">Refresh</a>
    </div>


    <div class="table-responsive">
      <table class="table table-dark" id="roleinfo" width="100%" style="text-align: center;">
        <thead class="thead-light">
          <tr>
            <th>Date</th>
            <th>UserID</th>
            <th>Package</th>
            <th>Admin</th>
            <th>Transaction ID</th>
            <th>Credit</th>
            <th>Debit</th>
            <th>Status</th>
            <th>Narration</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($transactions as $txn)
          <tr>
            <td>{{ \Carbon\Carbon::parse($txn->date)->format('d M Y') }}</td>
            <td>
              @if ($txn->user)
              #{{ $txn->user->uid}}
              @else
              N/A
              @endif
            </td>
            <td>{{ $txn->package->package->name ?? 'N/A'}}</td>
            <td>{{ $txn->admin->name ?? 'N/A'}}</td>
            <td>{{ $txn->transaction_id }}</td>
            <td>{{ number_format($txn->credit, 2) }}</td>
            <td>{{ number_format($txn->debit, 2) }}</td>
            <td>{{ ucfirst($txn->status) }}</td>
            <td>{{ $txn->naration }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="10">No transactions found.</td>
          </tr>
          @endforelse
        </tbody>
        <tfoot>
          <tr>
            <th colspan="5">Total</th>
            <th>{{ number_format($transactions->sum('credit'), 2) }}</th>
            <th>{{ number_format($transactions->sum('debit'), 2) }}</th>
            <th colspan="2"></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

<script>
  $(document).ready(function() {
        $('#roleinfo').DataTable({
            "order": [[0, "desc"]] // Order by date descending
        });
    });
</script>
@endsection