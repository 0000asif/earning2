@extends('backend.master')

@section('title')
{{ env('APP_NAME') }}-Admin
@endsection

@section('maincontent')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            @can('dashboard.edit')
                <div class="col-sm-12 col-xl-6">
                    <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                        <i class="fa fa-chart-line fa-3x text-primary"></i>
                        <div class="ms-3">
                            <p class="mb-2">Total Users</p>
                            <h6 class="mb-0">{{ App\Models\User::get()->count() }}</h6>
                        </div>
                    </div>
                </div>
            @endcan
            @can('dashboard.edit')
                <div class="col-sm-12 col-xl-6">
                    <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                        <i class="fa fa-chart-bar fa-3x text-primary"></i>
                        <div class="ms-3">
                            <p class="mb-2">Active Package</p>
                            <h6 class="mb-0">
                                {{ App\Models\Package::where('status', 'active')->get()->count() }}
                            </h6>
                        </div>
                    </div>
                </div>
            @endcan
            @can('dashboard.edit')
                <div class="col-sm-12 col-xl-6">
                    <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                        <i class="fa fa-chart-area fa-3x text-primary"></i>
                        <div class="ms-3">
                            <p class="mb-2">Company Fund</p>
                            @php

                                $admin = Illuminate\Support\Facades\Auth::guard('admin')->user();
                                $balance = 0;
                                $selectStatements = collect(); // Default: empty collection

                                if ($admin) {
                                    $query = null;

                                    // Determine filtering logic based on role and non-null ID
                                    if ($admin->hasrole('superadmin') && $admin->id) {
                                        $query = Illuminate\Support\Facades\DB::table('user_transactions')->where(
                                            'admin_id',
                                            $admin->id,
                                        );
                                    }

                                    if ($query) {
                                        // Only calculate balance if a valid query was built
                                        $result = $query
                                            ->select(
                                                Illuminate\Support\Facades\DB::raw('SUM(debit) as total_debit, SUM(credit) as
                    total_credit'),
                                            )
                                            ->first();
                                        $balance = ($result->total_credit ?? 0) - ($result->total_debit ?? 0);
                                    }
                                }
                            @endphp
                            <h6 class="mb-0">{{ $balance }}</h6>
                        </div>
                    </div>
                </div>
            @endcan
            @can('dashboard.view')
                <div class="col-sm-12 col-xl-6">
                    <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                        <i class="fa fa-chart-pie fa-3x text-primary"></i>
                        <div class="ms-3">
                            <p class="mb-2">Withdraw Request</p>
                            <h6 class="mb-0">{{ App\Models\WithdrawRequest::where('status', '0')->get()->count() }}</h6>
                        </div>
                    </div>
                </div>
            @endcan
        </div>
    </div>
@endsection