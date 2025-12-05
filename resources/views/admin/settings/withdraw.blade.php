@extends('backend.master')

@section('maincontent')
    <main id="main" class="main p-4">
        @php
            use Illuminate\Support\Facades\Auth;
            use Illuminate\Support\Facades\DB;

            $admin = Auth::guard('admin')->user();
            // dd($admin);
            $balance = 0;

            if ($admin) {
                $query = DB::table('user_transactions');

                if ($admin->hasrole('superadmin') && $admin->id) {
                    $query->where('admin_id', $admin->id);
                } elseif ($admin->hasrole('team_leader') && $admin->team_leader_id) {
                    $query->where('team_leader_id', $admin->team_leader_id);
                } elseif ($admin->hasrole('senior_councilor') && $admin->senior_councilor_id) {
                    $query->where('senior_councilor_id', $admin->senior_councilor_id);
                } elseif ($admin->hasrole('sub_councilor') && $admin->sub_councilor_id) {
                    $query->where('sub_councilor_id', $admin->sub_councilor_id);
                } elseif ($admin->hasrole('trainer') && $admin->trainer_id) {
                    $query->where('trainer_id', $admin->trainer_id);
                } elseif ($admin->hasrole('senior_leader') && $admin->senior_leader_id) {
                    $query->where('senior_leader_id', $admin->senior_leader_id);
                } else {
                    // Unknown role, no balance calculated
                    $query = null;
                }
                if ($query) {
                    $result = $query
                        ->select(DB::raw('SUM(debit) as total_debit, SUM(credit) as total_credit'))
                        ->first();
                    // dd($result);
                    $balance = ($result->total_credit ?? 0) - ($result->total_debit ?? 0);
                }
            }
        @endphp

        <div class="pagetitle row">
            <div class="col-6">
                <h1><a href="{{ url('/account/settings') }}">Account Settings</a></h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">account / withdraw</li>
                    </ol>
                </nav>
            </div>
            <div class="col-6" style="text-align: right">
            </div>
        </div><!-- End Page Title -->
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>{{ $message }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($message = Session::get('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>{{ $message }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <section class="section profile">
            <div class="row">
                <div class="card profile-card">
                    <div class="card-header">
                        <h5 class="box-title">Create Withdraw Request</h5>
                    </div>
                    <div class="card-body">
                        @if (count($status) > 0)
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                Already Request Pending
                            </div>
                        @else
                            {{-- {!! Form::open(['id' => 'collection','method' => 'post','files' => true]) !!} --}}
                            <form action="{{ route('admin.withdraw.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="admin_id" value="{{ Auth::guard('admin')->user()->id }}">
                                <input type="hidden" name="request_date" value="{{ date('Y-m-d') }}">
                                <div class="row">
                                    <div class="col-12 col-md-6 col-lg-6">
                                        <div class="form-group mb-4">
                                            <label>Withdraw Balance</label>
                                            <input class="form-control" type="text" value="{{ $balance }}"
                                                id="balance" disabled>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-6">
                                        <div class="form-group mb-4">
                                            <label>Withdraw Amount</label>
                                            <input class="form-control" type="number" placeholder="Withdraw Request Amount"
                                                name="amount" autofocus required>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-6">
                                        <div class="form-group mb-4">
                                            <label>Payment Method</label>
                                            <select class="form-control" name="payment_method" id="payment_method" required>
                                                <option value="">Select Payment Mathod</option>
                                                <option value="bkash">Bkash</option>
                                                <option value="nagad">Nagad</option>
                                                <option value="rocket">Rocket</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-6">
                                        <div class="form-group mb-4">
                                            <label>Account Number</label>
                                            <input class="form-control" type="number" placeholder="Account Number"
                                                name="account_number" required>
                                        </div>
                                    </div>


                                    <div class="col-12 col-md-6 col-lg-6">
                                        <div class="form-group mb-4">
                                            <label>Remarks</label>
                                            <textarea name="remarks" id="remarks" rows="2" class="form-control"></textarea>
                                        </div>
                                    </div>




                                </div>


                                <div class="form-group"><button class="btn btn-success mr-2" type="submit"
                                        id="collection_button">Submit</button></div>
                            </form>
                            {{-- {!! Form::close() !!} --}}
                        @endif
                    </div>
                </div>
            </div>
        </section>


    </main>
@endsection
