@php
    $user = Auth::user();
    $balance = DB::table('user_transactions')
        ->where('user_id', $user->id)
        ->orWhere('referral_id', $user->id)
        ->select(DB::raw('SUM(debit) as debit, SUM(credit) as credit'))
        ->first();

    $balance = $balance->credit - $balance->debit;
@endphp
<style>
    @media (max-width: 767px) {
        .mobileviewdisplaynone {
            display: none;
        }
    }
</style>


<div class="row mb-4  {{ Request::is('user/dashboard') ? '' : 'mobileviewdisplaynone' }}">
    <div class="col-md-4">
        <div class="stat-card bg-primary">
            <i class="fas fa-user"></i>
            <h3>{{ App\Models\User::where('referred_by', Auth::user()->id)->get()->count() }}</h3>
            <p>Member Referred</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-info">
            <i class="fa fa-usd"></i>
            <h3>{{ $balance }}</h3>
            <p>TAKA Balance</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-success">
            <i class="fas fa-heart"></i>
            <h3>{{ App\Models\PurchasePackage::where('user_id', Auth::user()->id)->where('is_active', 1)->get()->count() }}
            </h3>
            <p>Package</p>
        </div>
    </div>
</div>
