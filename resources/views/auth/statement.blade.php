@extends('webview.master')

@section('maincontent')
@section('title')
{{ env('APP_NAME') }} - User Profile
@endsection
@php
$member = App\Models\TeamMember::where('user_id', Auth::guard('web')->user()->id)->first();
@endphp
@php
$totaldebit = 0;
$totalcredit = 0;
$balance = 0;
@endphp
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

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Stats Cards -->

                @include('auth.card')

                <!-- Profile Update Form -->
                <div class="card profile-card">
                    <div class="card-header bg-white">
                        <h5 class="box-title">Statement</h5>
                        <b></b>
                    </div>
                    <div class="card-body">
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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