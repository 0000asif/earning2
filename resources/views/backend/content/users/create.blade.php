@extends('backend.master')

@section('maincontent')

@section('title')
{{ env('APP_NAME') }}-Create New User
@endsection

<div class="container-fluid pt-4 px-4">
    <form name="form" id="CreateRole" method="POST" action="{{ route('admin.users.store') }}"
        enctype="multipart/form-data">
        @csrf
        <div class="bg-secondary rounded h-100 p-4">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="mb-4">Create New User</h6>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary">
                            Back
                        </a>
                    </div>

                    {{-- showing error here --}}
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
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="name" id="floatingInput"
                                    placeholder="Your name here" required>
                                <label for="floatingInput" style="color: red">Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" name="email" id="floatingInput"
                                    placeholder="name@ayebazar.com" required>
                                <label for="floatingInput" style="color: red">Email address</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" name="password" id="floatingPassword"
                                    placeholder="Password" required>
                                <label for="floatingPassword" style="color: red">Password</label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" name="confirmpassword"
                                    id="floatingConfirmPassword" placeholder="Confirm Password"
                                    onkeyup="checkPassword()" required>
                                <label for="floatingConfirmPassword" style="color: red">Confirm Password</label>
                                <small id="checkText" style="color: red; display: none;">Passwords do not match!</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="phone" id="floatingInput"
                                    placeholder="Type Phone" required>
                                <label for="floatingInput" style="color: red">Phone</label>
                            </div>


                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="referral_code" id="floatingInput"
                                    placeholder="Refferal Code">
                                <label for="floatingInput">Referral Code <small>(If Any)</small></label>
                            </div>

                            <div class="form-floating mb-3 mt-4 pt-4">
                                <button type="submit" id="submit" class="btn btn-primary w-100 mt-3">Create
                                    User</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function checkPassword() {
    let pass = $('#floatingPassword').val();
    let confirmPass = $('#floatingConfirmPassword').val();

    if (confirmPass === '') {
        $('#checkText').hide();
        $('#floatingConfirmPassword').css('border', '');
        return;
    }

    if (pass === confirmPass) {
        $('#checkText').hide();
        $('#floatingConfirmPassword').css('border', '1px solid green');
        $('#submit').prop('disabled', false);
    } else {
        $('#checkText').show();
        $('#floatingConfirmPassword').css('border', '1px solid red');
        $('#submit').prop('disabled', true);
    }
}
</script>

@endsection