@extends('backend.master')

@section('maincontent')


@section('title')
{{ env('APP_NAME') }} - Withdraw List
@endsection
@php


$total = 0;
@endphp


<div class="container-fluid pt-4 px-4">
  <div class="bg-secondary rounded p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h6 class="mb-0">All Withdraw List </h6>
    </div>

    <div class="table-responsive">
      <table class="table table-dark" id="roleinfo" width="100%" style="text-align: center;">
        <thead class="thead-light">
          <tr>
            <th scope="col">SL</th>
            <th scope="col">Date</th>
            <th scope="col">UserID</th>
            <th scope="col">Name</th>
            <th scope="col">Payment Method</th>
            <th scope="col">Account No</th>
            <th scope="col">Amount</th>
            <th scope="col">Status</th>
            <th scope="col">Remarks</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($withdraws as $withdraw)
          @php
          $total += $withdraw->amount;
          @endphp
          <tr>
            <td scope="row">{{ $loop->iteration }}</td>
            <td>{{ date('d-M-Y', strtotime($withdraw->request_date)) }}</td>
            <td>#{{ $withdraw->user->uid }}</td>
            <td>{{ $withdraw->user ? $withdraw->user->name : "" }}</td>
            <td>{{ $withdraw->payment_method }}</td>
            <td>{{ $withdraw->account_number }}</td>
            <td>{{ $withdraw->amount }}</td>
            <td>{{ $withdraw->remarks }}</td>
            <td>
              @if ($withdraw->status == 0)
              <span class="badge bg-warning">Pending</span>
              @elseif($withdraw->status == 1)
              <span class="badge bg-success">Approved</span>
              @elseif($withdraw->status == 2)
              <span class="badge bg-danger">Rejected</span>
              @else
              <span class="badge bg-info">N/A</span>
              @endif
            </td>


          </tr>
          @endforeach
        </tbody>
        <tfoot>
          <th colspan="6">Total</th>
          <th>{{ $total }}</th>
          <th></th>
          <th></th>
        </tfoot>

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