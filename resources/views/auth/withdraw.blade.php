@extends('webview.master')

@section('maincontent')
@section('title')
{{ env('APP_NAME') }} - User Profile
@endsection

<style>
    .profile-image-container {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto;
        border: 3px solid #eee;
        position: relative;
    }

    .profile-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-upload-btn {
        position: absolute;
        bottom: 10px;
        right: 5px;
        background: #4e73df;
        color: white;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .profile-upload-btn input {
        display: none;
    }

    .profile-card {
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    .profile-menu-item {
        padding: 12px 15px;
        border-bottom: 1px solid #f1f1f1;
        transition: all 0.3s;
    }

    .profile-menu-item:hover {
        background-color: #f8f9fa;
    }

    .profile-menu-item.active {
        background-color: #4e73df;
        color: white;
    }

    .profile-menu-item i {
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }

    .stat-card {
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        color: white;
        margin-bottom: 20px;
        transition: transform 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-card i {
        font-size: 30px;
        margin-bottom: 15px;
    }

    .form-label {
        font-weight: 600;
        color: #5a5c69;
    }

    .required-field::after {
        content: "*";
        color: red;
        margin-left: 4px;
    }
</style>
<div class="outer-top-xs outer-bottom-xs">
    <div class="container py-4">
        <div class="row">
            @include('auth.sidebar')

            <div class="col-lg-9">
                @include('auth.card')

                {{-- Flash Messages --}}
                @php
                $alertTypes = [
                'error' => 'danger',
                'failed' => 'danger',
                'success' => 'success',
                'warning' => 'warning',
                'info' => 'info',
                ];
                @endphp

                @foreach ($alertTypes as $key => $type)
                @if (session($key))
                <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                    {{ session($key) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                @endforeach

                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="card profile-card">
                    <div class="card-header">
                        <h5 class="box-title">Create Withdraw Request</h5>
                    </div>
                    <div class="card-body">

                        {{-- Select Withdraw Package --}}
                        <select name="package" id="package" class="form-control mb-5">
                            <option value="">Select Withdraw Package</option>
                            @forelse($packages as $package)
                            <option value="{{ $package->id }}" data-amount="{{ $package->package->withdraw_amount }}">
                                {{ $package->package->name }} — {{ $package->package->withdraw_amount }}
                            </option>
                            @empty
                            <option value="">No Package Available</option>
                            @endforelse
                        </select>

                        {{-- If already a pending request --}}
                        @if (count($status) > 0)
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            Already Request Pending
                        </div>
                        @else
                        {{-- Withdraw Form --}}
                        <div id="withdraw-form-wrapper" style="display: none;">
                            <form action="{{ route('withdraw.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="package_id" id="package_id">
                                <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">

                                <input type="hidden" name="request_date" value="{{ date('Y-m-d') }}">

                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <div class="form-group mb-4">
                                            <label>Withdraw Balance</label>
                                            <input class="form-control" type="text" value="{{ $balance }}" id="balance"
                                                disabled>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group mb-4">
                                            <label>Withdraw Amount</label>
                                            <input class="form-control" type="number" name="amount"
                                                placeholder="Withdraw Request Amount" required>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group mb-4">
                                            <label>Payment Method</label>
                                            <select class="form-control" name="payment_method" required>
                                                <option value="">Select Payment Method</option>
                                                <option value="bkash">Bkash</option>
                                                <option value="nagad">Nagad</option>
                                                <option value="rocket">Rocket</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group mb-4">
                                            <label>Account Number</label>
                                            <input class="form-control" type="number" name="account_number"
                                                placeholder="Account Number" required>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group mb-4">
                                            <label>Remarks</label>
                                            <textarea name="remarks" id="remarks" rows="2"
                                                class="form-control"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <button class="btn btn-success" type="submit">Submit</button>
                                </div>
                            </form>
                        </div>

                        {{-- Message shown if balance != withdraw_amount --}}
                        <div id="task-warning" class="alert alert-warning" style="display: none;">
                            First complete the task to enable withdraw.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✅ Script to handle balance vs package withdraw_amount --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const packageSelect = document.getElementById('package');
        const balance = parseFloat('{{ $balance }}');
        const formWrapper = document.getElementById('withdraw-form-wrapper');
        const warning = document.getElementById('task-warning');

        packageSelect.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const withdrawAmount = parseFloat(selected.getAttribute('data-amount')) || 0;
            
            if(selected.value === "") {
                formWrapper.style.display = 'none';
                warning.style.display = 'none';
                return;
            }

            document.getElementById('package_id').value = this.value;

            if (withdrawAmount <= balance) {
                formWrapper.style.display = 'block';
                warning.style.display = 'none';
            } else {
                formWrapper.style.display = 'none';
                warning.style.display = 'block';
            }
        });
    });
</script>
<script>
    // Preview profile image before upload
    document.getElementById('profileImageInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileImagePreview').src = e.target.result;
                // Auto submit the form when image is selected
                document.getElementById('profileImageForm').submit();
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection