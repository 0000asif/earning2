@extends('backend.master')

@section('title')
    {{ env('APP_NAME') }} - Edit User
@endsection

@section('maincontent')

    <div class="container-fluid pt-4 px-4">
        <form name="form" id="EditUser" method="POST" action="{{ route('admin.users.update', $user->id) }}"
            enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="bg-secondary rounded h-100 p-4">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h6 class="mb-0">Edit User - {{ $user->name }}</h6>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary">Back</a>
                        </div>

                        {{-- Display Validation Errors --}}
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
                            {{-- Left Column --}}
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="name" id="floatingName"
                                        placeholder="Your name here" value="{{ old('name', $user->name) }}" required>
                                    <label for="floatingName" style="color: red">Name</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control" name="email" id="floatingEmail"
                                        placeholder="name@ayebazar.com" value="{{ old('email', $user->email) }}" required>
                                    <label for="floatingEmail" style="color: red">Email Address</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control" name="password" id="floatingPassword"
                                        placeholder="Password">
                                    <label for="floatingPassword" style="color: red">Password</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control" name="confirmpassword"
                                        id="floatingConfirmPassword" placeholder="Confirm Password"
                                        onkeyup="checkPassword()">
                                    <label for="floatingConfirmPassword" style="color: red">Confirm Password</label>
                                    <small id="checkText" style="color: red; display: none;">Passwords do not match!</small>
                                </div>
                            </div>

                            {{-- Right Column --}}
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="phone" id="floatingPhone"
                                        placeholder="Type Phone" value="{{ old('phone', $user->phone) }}" required>
                                    <label for="floatingPhone" style="color: red">Phone</label>
                                </div>

                                <select class="form-select mb-3" name="status" required id="status"
                                    style="font-size: 1rem;">
                                    <option value="">Select Status</option>
                                    <option value="Active" {{ $user->status == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ $user->status == 'Inactive' ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>

                                <label class="mb-1" style="color: rgb(245, 245, 245)">Referred By</label>
                                <select class="form-select mb-3" name="referred_by" id="referred_by"
                                    style="font-size: 1rem;">
                                    <option value="">Select a Member</option>
                                    @foreach ($users as $u)
                                        <option value="{{ $u->id }}"
                                            {{ $user->referred_by == $u->id ? 'selected' : '' }}>{{ $u->uid }} -
                                            {{ $u->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="mt-4">
                                    <button type="submit" id="submit" class="btn btn-primary w-100">Update User</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Password Match Script --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function checkPassword() {
            let pass = $('#floatingPassword').val();
            let confirmPass = $('#floatingConfirmPassword').val();

            if (confirmPass === '') {
                $('#checkText').hide();
                $('#floatingConfirmPassword').css('border', '');
                $('#submit').prop('disabled', false);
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
