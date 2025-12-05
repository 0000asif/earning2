@extends('backend.master')

@section('maincontent')
@section('title')
{{ env('APP_NAME') }} - @isset($package)
Edit Package
@else
Add Package
@endisset
@endsection

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css"
    integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog=="
    crossorigin="anonymous" />
@endpush

<div class="container-fluid pt-4 px-4">
    <form method="POST"
        action="{{ isset($package) ? route('packages.update', $package->id) : route('packages.store') }}"
        enctype="multipart/form-data">
        @csrf
        @isset($package)
        @method('PUT')
        @endisset

        <div class="bg-secondary rounded h-100 p-4">
            <div class="d-flex justify-content-between mb-4">
                <h6 class="mb-0">
                    @isset($package)
                    Edit Package
                    @else
                    Add Package
                    @endisset
                </h6>
                <a href="{{ route('packages.index') }}" class="btn btn-danger">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>

            <div class="row">

                <!-- Package Name -->
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="text" name="name" id="floatingName"
                            class="form-control @error('name') is-invalid @enderror" placeholder="Package Name"
                            value="{{ old('name', $package->name ?? '') }}" required>
                        <label for="floatingName" style="color:red;">Name*</label>
                        @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Base Price -->
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="number" step="0.01" name="base_price" id="floatingBasePrice"
                            class="form-control @error('base_price') is-invalid @enderror" placeholder="Base Price"
                            value="{{ old('base_price', $package->base_price ?? '') }}" required>
                        <label for="floatingBasePrice" style="color:red;">Base Price*</label>
                        @error('base_price')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Daily Profit -->
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="number" step="0.01" name="daily_profit" id="floatingDailyProfit"
                            class="form-control @error('daily_profit') is-invalid @enderror" placeholder="Daily Profit"
                            value="{{ old('daily_profit', $package->daily_profit ?? '') }}" required>
                        <label for="floatingDailyProfit" style="color:red;">Daily Profit*</label>
                        @error('daily_profit')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Withdraw Amount -->
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="number" step="0.01" name="withdraw_amount" id="floatingWithdrawAmount"
                            class="form-control @error('withdraw_amount') is-invalid @enderror"
                            placeholder="Withdraw Amount"
                            value="{{ old('withdraw_amount', $package->withdraw_amount ?? '') }}" required>
                        <label for="floatingWithdrawAmount" style="color:red;">Withdraw Amount*</label>
                        @error('withdraw_amount')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Referral Bonus -->
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="number" step="0.01" name="referral_bonus" id="floatingReferralBonus"
                            class="form-control @error('referral_bonus') is-invalid @enderror"
                            placeholder="Referral Bonus"
                            value="{{ old('referral_bonus', $package->referral_bonus ?? '') }}">
                        <label for="floatingReferralBonus" style="color: red">Referral Bonus*</label>
                        @error('referral_bonus')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Task Limit -->
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="number" name="task_limit" id="floatingTaskLimit"
                            class="form-control @error('task_limit') is-invalid @enderror" placeholder="Task Limit"
                            value="{{ old('task_limit', $package->task_limit ?? '') }}">
                        <label for="floatingTaskLimit" style="color: red">Task Limit*</label>
                        @error('task_limit')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <select name="status" id="floatingStatus"
                            class="form-select @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', $package->status ?? '') == 'active' ? 'selected' :
                                '' }}>
                                Active
                            </option>
                            <option value="inactive" {{ old('status', $package->status ?? '') == 'inactive' ? 'selected'
                                : '' }}>
                                Inactive
                            </option>
                        </select>
                        <label for="floatingStatus" style="color:red;">Status*</label>
                        @error('status')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-floating mb-3">
                        <textarea class="form-control" name="content" placeholder="Content" id="content"
                            style="height: 100px">{{ old('content', $package->content ?? '') }}</textarea>
                        <label for="content">Rules</label>
                    </div>
                </div>
            </div>

            <div class="form-floating mt-4 pt-2">
                <button type="submit" class="btn btn-primary w-100">
                    @isset($package)
                    <i class="fas fa-sync-alt"></i> Update Package
                    @else
                    <i class="fas fa-plus-circle"></i> Add Package
                    @endisset
                </button>
            </div>
        </div>
    </form>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"
    integrity="sha512-6vLJx9Mn0DT5t9/nRA8mhYAsSZLzCm5UkBslS0PzEtg5YubqozjySkv7CQ0q3pMtLWmZnpA75nPf2uNpe1r3jg=="
    crossorigin="anonymous"></script>
<script>
    $(function() {
        $('.dropify').dropify();
    });
</script>

@endsection