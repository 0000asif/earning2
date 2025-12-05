@extends('backend.master')
@section('title', env('APP_NAME').' - Edit Purchase')

@section('maincontent')
<div class="container-fluid pt-4 px-4">
    <form method="POST" action="{{ route('purchasepackages.update', $purchase->id) }}">
        @csrf
        @method('PUT')
        <div class="bg-secondary rounded p-4">
            <div class="d-flex justify-content-between mb-4">
                <h6>Edit Purchase</h6>
                <a href="{{ route('purchasepackages.index') }}" class="btn btn-danger"><i class="fas fa-arrow-left"></i>
                    Back</a>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="text" readonly value="{{ $purchase->user->name ?? 'N/A' }}" class="form-control">
                        <label>User</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="text" readonly value="{{ $purchase->package->name ?? 'N/A' }}"
                            class="form-control">
                        <label>Package</label>
                    </div>
                </div>
                @if ($purchase->payment_status == 'Completed')

                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="text" readonly value="Completed" class="form-control">
                        <label>Payment Status</label>
                    </div>
                </div>
                @else
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <select name="payment_status" id="payment_status" class="form-select" required>
                            <option value="Pending" {{ $purchase->payment_status == 'Pending' ? 'selected' : ''
                                }}>Pending</option>
                            <option value="Completed" {{ $purchase->payment_status == 'Completed' ? 'selected' : ''
                                }}>Completed</option>
                            <option value="Failed" {{ $purchase->payment_status == 'Failed' ? 'selected' : '' }}>Failed
                            </option>
                        </select>
                        <label for="payment_status" style="color:red;">Payment Status*</label>
                    </div>
                </div>
                @endif

                <div class="col-md-6">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{
                            $purchase->is_active ==1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active Package</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-sync-alt"></i> Update Purchase
                </button>
            </div>
        </div>
    </form>
</div>
@endsection