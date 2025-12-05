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

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Stats Cards -->
                @include('auth.card')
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
                <!-- Profile Update Form -->
                <div class="card profile-card">
                    <div class="card-header bg-white">
                        <h5 class="box-title">{{ $print }} Withdraw List</h5>
                        <b></b>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-bordered w-100" id="dt-responsive">

                                <thead class="thead-light">
                                    <tr>
                                        <th>SL</th>
                                        <th>Date</th>
                                        <th>Payment Information</th>
                                        <th>Amount</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($withdraws as $withdraw)
                                    @php
                                    $total += $withdraw->amount;
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ date('d-M-Y', strtotime($withdraw->request_date)) }}</td>
                                        <td>

                                            Payment Method :
                                            <b>{{ $withdraw->payment_method }}</b>
                                            <br>
                                            Account No : <b>{{ $withdraw->account_number }}</b> <br>
                                        </td>
                                        <td>{{ $withdraw->amount }}</td>
                                        <td>{{ $withdraw->remarks }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <th colspan="3">Total</th>
                                    <th>{{ $total }}</th>
                                    <th></th>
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