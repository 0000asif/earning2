@extends('backend.master')

@section('maincontent')


@section('title')
    {{ env('APP_NAME') }} - Withdraw List
@endsection
@php
    if ($status == 0) {
        $print = 'Pending';
    } elseif ($status == 1) {
        $print = 'Approve';
    } elseif ($status == 2) {
        $print = 'Reject';
    } else {
        $print = '';
    }

    $total = 0;
@endphp


<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-0">{{ $print }} Withdraw List </h6>
        </div>

        <div class="table-responsive">
            <table class="table table-dark" id="roleinfo" width="100%" style="text-align: center;">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">SL</th>
                        <th scope="col">Date</th>
                        <th scope="col">Name</th>
                        <th scope="col">Payment Method</th>
                        <th scope="col">Account No</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Remarks</th>
                        <th scope="col">Action</th>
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
                            <td>{{ $withdraw->admin ? $withdraw->admin->name : 'N/A'; }}</td>
                            <td>{{ $withdraw->payment_method }}</td>
                            <td>{{ $withdraw->account_number }}</td>
                            <td>{{ $withdraw->amount }}</td>
                            <td>{{ $withdraw->remarks }}</td>
                            <td>
                                @if ($withdraw->status == 0)
                                    <!-- Approve Button -->
                                    <a href="#" class="btn btn-outline-success btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#approveModal{{ $withdraw->id }}">
                                        <i class="fa fa-check"></i> Approve
                                    </a>

                                    <!-- Reject Button -->
                                    <a href="#" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#rejectModal{{ $withdraw->id }}">
                                        <i class="fa fa-close"></i> Reject
                                    </a>
                                @elseif($withdraw->status == 1)
                                    <span class="badge bg-success">Approved</span>
                                @elseif($withdraw->status == 2)
                                    <span class="badge bg-warning">Rejected</span>
                                @else
                                    <span class="badge bg-info">N/A</span>
                                @endif
                            </td>
                            {{-- <td>
                                @if ($withdraw->status == 1)
                                    <a href="#" class="btn btn-outline-warning" data-toggle="modal"
                                        data-target="#modal-warning{{ $withdraw->id }}"><i class="fa fa-close"></i>
                                        Reject</a>
                                    <div class="modal fade" id="modal-warning{{ $withdraw->id }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Are You Sure ?</h4>
                                                </div>
                                                <div class="modal-body">
                                                    Do You really want to Reject {{ $withdraw->name }} ?
                                                    <form action="{{ route('reseller.status.update') }}"
                                                        method="post">
                                                        @csrf
                                                        <div class="col-12 col-md-12 col-lg-12 mt-3">
                                                            <div class="form-group mb-4">
                                                                <label>Remarks</label>
                                                                <textarea class="form-control" name="remarks" id="remarks" rows="2"></textarea>
                                                            </div>
                                                        </div>
                                                </div>
                                                <div class="modal-footer justify-content-between">
                                                    <button type="button" class="btn btn-outline-warning"
                                                        data-dismiss="modal">Close</button>

                                                    <input type="hidden" name="id" value="{{ $withdraw->id }}">
                                                    <input type="hidden" name="status" value="2">
                                                    <button type="submit"
                                                        class="btn btn-outline-priamry">Reject</button>
                                                    </form>
                                                </div>
                                            </div>
                                            <!-- /.modal-content -->
                                        </div>
                                        <!-- /.modal-dialog -->
                                    </div>
                                @elseif ($withdraw->status == 2)
                                    <a href="#" class="btn btn-outline-success" data-toggle="modal"
                                        data-target="#modal-primary{{ $withdraw->id }}"><i class="fa fa-check"></i>
                                        Approve</a>
                                    <div class="modal fade" id="modal-primary{{ $withdraw->id }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Are You Sure ?</h4>
                                                </div>
                                                <div class="modal-body">
                                                    Do You really want to Approve
                                                    {{ $withdraw->teamMember->name }}
                                                    {{ $withdraw->amount }}Tk ?
                                                    <form action="{{ route('reseller.status.update') }}"
                                                        method="post">
                                                        @csrf
                                                        <div class="col-12 col-md-12 col-lg-12">
                                                            <div class="form-group mb-4">
                                                                <label>Date <span style="color: red;">*</span></label>
                                                                <input class="form-control" type="date"
                                                                    value = "{{ $withdraw->request_date }}"
                                                                    name="request_date" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-12 col-lg-12 mt-3">
                                                            <div class="form-group mb-4">
                                                                <label>Amount <span style="color: red;">*</span></label>
                                                                <input class="form-control" type="number"
                                                                    value="{{ $withdraw->amount }}" name="amount"
                                                                    readonly step="any">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-12 col-lg-12">
                                                            <div class="form-group mb-4">
                                                                <label>Transaction Id <span
                                                                        style="color: red;">*</span></label>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Transaction Id" name="transaction_id"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-12 col-lg-12">
                                                            <div class="form-group mb-4">
                                                                <label>Remarks</label>
                                                                <textarea class="form-control" name="remarks" id="remarks" rows="2"></textarea>
                                                            </div>
                                                        </div>
                                                        <input type="hidden" name="id"
                                                            value="{{ $withdraw->id }}">
                                                        <input type="hidden" name="status" value="1">
                                                </div>
                                                <div class="modal-footer justify-content-between">
                                                    <button type="button" class="btn btn-outline-danger"
                                                        data-dismiss="modal">Cancel</button>
                                                    <button type="submit"
                                                        class="btn btn-outline-primary">Approve</button>


                                                    </form>
                                                </div>
                                            </div>
                                            <!-- /.modal-content -->
                                        </div>
                                        <!-- /.modal-dialog -->
                                    </div>
                                @else
                                    <a href="#" class="btn btn-outline-success" data-toggle="modal"
                                        data-target="#modal-primary{{ $withdraw->id }}"><i class="fa fa-check"></i>
                                        Approve</a>
                                    <a href="#" class="btn btn-outline-warning" data-toggle="modal"
                                        data-target="#modal-warning{{ $withdraw->id }}"><i class="fa fa-close"></i>
                                        Reject</a>
                                    <div class="modal fade" id="modal-primary{{ $withdraw->id }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Are You Sure ?</h4>
                                                </div>
                                                <div class="modal-body">
                                                    Do You really want to Approve
                                                    {{ $withdraw->teamMember->name }}
                                                    {{ $withdraw->amount }}Tk ?
                                                    <form action="{{ route('reseller.status.update') }}"
                                                        method="post">
                                                        @csrf
                                                        <div class="col-12 col-md-12 col-lg-12">
                                                            <div class="form-group mb-4">
                                                                <label>Date <span style="color: red;">*</span></label>
                                                                <input class="form-control" type="date"
                                                                    value = "{{ $withdraw->request_date }}"
                                                                    name="request_date" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-12 col-lg-12 mt-3">
                                                            <div class="form-group mb-4">
                                                                <label>Amount <span
                                                                        style="color: red;">*</span></label>
                                                                <input class="form-control" type="number"
                                                                    value="{{ $withdraw->amount }}" name="amount"
                                                                    readonly step="any">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-12 col-lg-12">
                                                            <div class="form-group mb-4">
                                                                <label>Transaction Id <span
                                                                        style="color: red;">*</span></label>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Transaction Id" name="transaction_id"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-12 col-lg-12">
                                                            <div class="form-group mb-4">
                                                                <label>Remarks</label>
                                                                <textarea class="form-control" name="remarks" id="remarks" rows="2"></textarea>
                                                            </div>
                                                        </div>
                                                        <input type="hidden" name="id"
                                                            value="{{ $withdraw->id }}">
                                                        <input type="hidden" name="status" value="1">
                                                </div>
                                                <div class="modal-footer justify-content-between">
                                                    <button type="button" class="btn btn-outline-danger"
                                                        data-dismiss="modal">Cancel</button>
                                                    <button type="submit"
                                                        class="btn btn-outline-primary">Approve</button>


                                                    </form>
                                                </div>
                                            </div>
                                            <!-- /.modal-content -->
                                        </div>
                                        <!-- /.modal-dialog -->
                                    </div>
                                    <div class="modal fade" id="modal-warning{{ $withdraw->id }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Are You Sure ?</h4>
                                                </div>
                                                <div class="modal-body">
                                                    Do You really want to Reject {{ $withdraw->name }} ?
                                                    <form action="{{ route('reseller.status.update') }}"
                                                        method="post">
                                                        @csrf
                                                        <div class="col-12 col-md-12 col-lg-12">
                                                            <div class="form-group mb-4">
                                                                <label>Remarks</label>
                                                                <textarea class="form-control" name="remarks" id="remarks" rows="2"></textarea>
                                                            </div>
                                                        </div>
                                                </div>
                                                <div class="modal-footer justify-content-between">
                                                    <button type="button" class="btn btn-outline-warning"
                                                        data-dismiss="modal">Close</button>


                                                    <input type="hidden" name="id"
                                                        value="{{ $withdraw->id }}">
                                                    <input type="hidden" name="status" value="2">
                                                    <button type="submit"
                                                        class="btn btn-outline-primary">Reject</button>
                                                    </form>
                                                </div>
                                            </div>
                                            <!-- /.modal-content -->
                                        </div>
                                        <!-- /.modal-dialog -->
                                    </div>
                                @endif
                            </td> --}}
                        </tr>

                        <!-- Approve Modal -->
                        <div class="modal fade" id="approveModal{{ $withdraw->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('admin.status.update') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $withdraw->id }}">
                                    <input type="hidden" name="status" value="1">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Approve Request</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Approve withdraw for <strong>{{ $withdraw->admin ? $withdraw->admin->name : 'N/A'; }}</strong>?
                                            </p>
                                            <div class="mb-3">
                                                <label>Date <span class="text-danger">*</span></label>
                                                <input type="date" name="request_date" class="form-control"
                                                    value="{{ $withdraw->request_date }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Amount</label>
                                                <input type="number" name="amount" class="form-control"
                                                    value="{{ $withdraw->amount }}" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label>Transaction ID <span class="text-danger">*</span></label>
                                                <input type="text" name="transaction_id" class="form-control"
                                                    required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Remarks</label>
                                                <textarea name="remarks" class="form-control" rows="2"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-outline-success">Approve</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Reject Modal -->
                        <div class="modal fade" id="rejectModal{{ $withdraw->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('admin.status.update') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $withdraw->id }}">
                                    <input type="hidden" name="status" value="2">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Reject Request</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Reject withdraw for <strong>{{ $withdraw->admin ? $withdraw->admin->name : 'N/A'; }}</strong>?
                                            </p>
                                            <div class="mb-3">
                                                <label>Remarks</label>
                                                <textarea name="remarks" class="form-control" rows="2"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-outline-warning">Reject</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
                <tfoot>
                    <th colspan="5">Total</th>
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
