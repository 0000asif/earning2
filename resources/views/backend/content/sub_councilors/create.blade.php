@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Create Sub-Councilor
@endsection

<div class="container-fluid pt-4 px-4">
    <form method="POST" action="{{ route('sub_councilors.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="bg-secondary rounded h-100 p-4">
            <h6 class="mb-4">Create New Sub-Councilor</h6>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show text-start" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="row">
                <div class="col-md-6">
                    <!-- Name -->
                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control" required>
                        <label style="color: red">Name*</label>
                    </div>

                    <!-- Email -->
                    <div class="form-floating mb-3">
                        <input type="email" name="email" class="form-control" required>
                        <label style="color: red">Email address*</label>
                    </div>

                    <!-- Password -->
                    <div class="form-floating mb-3">
                        <input type="password" name="password" class="form-control" required id="password">
                        <label style="color: red">Password*</label>
                    </div>
                </div>

                <div class="col-md-6">
                    <!-- Phone -->
                    <div class="form-floating mb-3">
                        <input type="text" name="phone" class="form-control" required>
                        <label style="color: red">Phone*</label>
                    </div>

                    <!-- Photo -->
                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control bg-dark">
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-floating mb-3">
                        <input type="password" name="password_confirmation" class="form-control" required
                            id="confirm_password">
                        <label style="color: red">Confirm Password*</label>
                        <label id="checkText" style="color: red; display: none;">Password does not match!</label>
                    </div>
                </div>
            </div>

            <!-- Start Date -->
            <div class="row">
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="date" name="start_date" class="form-control">
                        <label>Start Date</label>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary w-100 mt-3">Create Sub-Councilor</button>
        </div>
    </form>
</div>

<script>
    $('#confirm_password').on('input', function() {
        let pass = $('#password').val();
        let confirm = $(this).val();
        if (pass === confirm) {
            $('#confirm_password').css('border', '1px solid green');
            $('#checkText').hide();
        } else {
            $('#confirm_password').css('border', '1px solid red');
            $('#checkText').show();
        }
    });
</script>
@endsection
