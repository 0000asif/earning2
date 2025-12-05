@extends('backend.master')

@section('maincontent')


    <div class="container-fluid pt-4 px-4">

        {{-- PAGE HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">Member Details</h3>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
        </div>

        {{-- MEMBER DETAILS CARD --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">

                <h5 class="mb-3">Basic Information</h5>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">UID:</div>
                    <div class="col-md-8">#{{ $user->uid }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Name:</div>
                    <div class="col-md-8">{{ $user->name }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Email:</div>
                    <div class="col-md-8">{{ $user->email }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Phone:</div>
                    <div class="col-md-8">{{ $user->phone }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Password:</div>
                    <div class="col-md-8">{{ $user->plain_password ?? '' }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Status:</div>
                    <div class="col-md-8">
                        <span class="badge {{ $user->status == 'Active' ? 'bg-success' : 'bg-danger' }}">
                            {{ $user->status }}
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Balance:</div>
                    <div class="col-md-8">{{ $balance }} TAKA</div>
                </div>

                <div class="row">
                    <div class="col-md-4 fw-bold">Joined:</div>
                    <div class="col-md-8">{{ $user->created_at->format('d M, Y') }}</div>
                </div>

            </div>
        </div>

        {{-- REFERRED MEMBERS SECTION --}}
        <div class="card shadow-sm border-0">
            <div class="card-body">

                <h5 class="mb-3">Referred Members ({{ $members->count() }})</h5>

                @if ($members->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>UID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($members as $index => $ref)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>#{{ $ref->uid }}</td>
                                        <td>{{ $ref->name }}</td>
                                        <td>{{ $ref->email }}</td>
                                        <td>{{ $ref->phone }}</td>
                                        <td>
                                            <span
                                                class="badge {{ $ref->status == 'Active' ? 'bg-success' : 'bg-danger' }}">
                                                {{ $ref->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No referred members found.</p>
                @endif

            </div>
        </div>


        @php
            $totaldebit = 0;
            $totalcredit = 0;
            $balance = 0;
        @endphp
        {{-- TRANSACTION / STATEMENT SECTION --}}
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-body">

                <h5 class="mb-3">Transaction Statements ({{ $selectStatements->count() }})</h5>

                @if ($selectStatements->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered w-100" id="dt-responsive">

                            <thead class="thead-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Reference</th>
                                    <th>Narration</th>
                                    <th>Debit</th>
                                    <th>Credit</th>
                                    <th>Balance</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($selectStatements as $withdraw)
                                    @php
                                        $totaldebit += $withdraw->debit;
                                        $totalcredit += $withdraw->credit;

                                        $balance += $withdraw->credit - $withdraw->debit;
                                    @endphp
                                    <tr>

                                        <td>{{ date('d-M-Y', strtotime($withdraw->date)) }}</td>
                                        <td>{{ $withdraw->transaction_id }}</td>
                                        <td>
                                            {{ $withdraw->naration }}
                                            {{-- Type : <b>{{ $withdraw->payment_method->paymentType->name }}</b> <br>
                                            Payment Method : <b>{{ $withdraw->payment_method->paymentMethod->name }}</b>
                                            <br>
                                            Account Name : <b>{{ $withdraw->payment_method->account_name }}</b> <br>
                                            Account No : <b>{{ $withdraw->payment_method->account_no }}</b> <br> --}}
                                        </td>
                                        <td>{{ $withdraw->debit }}</td>
                                        <td>{{ $withdraw->credit }}</td>
                                        <td>{{ $balance }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <th colspan="3">Total</th>
                                <th>{{ $totaldebit }}</th>
                                <th>{{ $totalcredit }}</th>
                                <th>{{ $balance }}</th>
                            </tfoot>


                        </table>
                    </div>
                @else
                    <p class="text-muted">No transaction statements found.</p>
                @endif

            </div>
        </div>


    </div>

@endsection
