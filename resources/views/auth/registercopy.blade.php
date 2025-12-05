@extends('webview.master')

@section('maincontent')
    @section('title')
        {{ env('APP_NAME') }}-Register
    @endsection

    <div class="body-content">
        <div class="container">
            <div class="sign-in-page m-b-10">
                <div class="row">
                    <!-- create a new account -->
                    <div class="col-md-3 col-sm-2 create-new-account">

                    </div>
                    <!-- Sign-in -->
                    <div class="card col-md-6 col-sm-8 sign-in mb-4 mt-4">
                        <h4 class="checkout-subtitle m-0 pb-2 pt-4 text-center"> <b>Create a new account</b> </h4>
                        <form class="register-form outer-top-xs" method="POST" action="{{ url('register') }}" role="form">
                            @csrf
                            <div class="form-group">
                                <label class="info-title" for="exampleInputEmail1">Name <span>*</span></label>
                                <input type="text" name="name" class="form-control unicase-form-control text-input"
                                    required>
                            </div>
                            <div class="form-group">
                                <label class="info-title" for="exampleInputEmail2">Email <span>*</span></label>
                                <input type="email" name="email" class="form-control unicase-form-control text-input"
                                    required>
                            </div>
                            <div class="form-group">
                                <label class="info-title" for="exampleInputEmail2">Phone <span>*</span></label>
                                <input type="text" name="phone" class="form-control unicase-form-control text-input"
                                    required>
                            </div>
                            <!-- Division -->
                            <div class="form-group">
                                <label class="info-title">Division <span>*</span></label>
                                <select id="division" class="form-control unicase-form-control" required>
                                    <option value="">-- Select Division --</option>
                                </select>
                            </div>

                            <!-- District -->
                            <div class="form-group">
                                <label class="info-title">District <span>*</span></label>
                                <select id="district" class="form-control unicase-form-control" required>
                                    <option value="">-- Select District --</option>
                                </select>
                            </div>

                            <!-- Upazila -->
                            <div class="form-group">
                                <label class="info-title">Upazila <span>*</span></label>
                                <select id="upazila" class="form-control unicase-form-control" required>
                                    <option value="">-- Select Upazila --</option>
                                </select>
                            </div>


                            <!-- Hidden fields to store names -->
                            <input type="hidden" name="division" id="division_name">
                            <input type="hidden" name="district" id="district_name">
                            <input type="hidden" name="upazila" id="upazila_name">

                            <div class="form-group">
                                <label class="info-title" for="exampleInputEmail1">Password <span>*</span></label>
                                <input type="password" name="password" class="form-control unicase-form-control text-input"
                                    id="password" required>
                            </div>
                            <div class="form-group mb-4">
                                <label class="info-title" for="exampleInputEmail1">Confirm Password <span>*</span></label>
                                <input type="password" onkeyup="checkpass()" id="confirm_password"
                                    class="form-control unicase-form-control text-input m-0" required>
                                <small id="confirm_passwordtextmatch" style="color: deepskyblue;display:none">Password
                                    Matched</small>
                                <small id="confirm_passwordtext" style="color: red;display:none">Password Not
                                    Matched</small>
                            </div>
                            <button type="submit" id="submit-button"
                                style="background:#e62e04;border:1px #e62e04;color: white;width:100%"
                                class="btn-block btn-upper btn btn-dark checkout-page-button">Sign
                                Up</button>
                        </form>
                        <h4 class="text-center" style="margin-top: 20px;margin-bottom:20px;">
                            Already have an account? <a href="{{ url('login') }}" style="color:black"> <b>Login Now</b>
                            </a>
                        </h4>
                    </div>
                    <!-- Sign-in -->

                    <!-- create a new account -->
                    <div class="col-md-3 col-sm-2 create-new-account">

                    </div>
                    <!-- create a new account -->
                </div><!-- /.row -->
            </div><!-- /.sigin-in-->
        </div><!-- /.row -->
    </div><!-- /.sigin-in-->



    <script>
        $(document).ready(function () {

            // Load divisions
            $.get('https://sohojapi.vercel.app/api/divisions', function (data) {
                data.forEach(function (division) {
                    $('#division').append(
                        `<option value="${division.id}" data-name="${division.name}">${division.name}</option>`
                    );
                });
            });

            // On division change
            $('#division').on('change', function () {
                const divisionId = $(this).val();
                const divisionName = $('#division option:selected').data('name');
                $('#division_name').val(divisionName);

                // Reset next dropdowns
                $('#district').html('<option value="">-- Select District --</option>');
                $('#upazila').html('<option value="">-- Select Upazila --</option>');
                $('#district_name').val('');
                $('#upazila_name').val('');

                if (divisionId) {
                    $.get(`https://sohojapi.vercel.app/api/districts/${divisionId}`, function (data) {
                        data.forEach(function (district) {
                            $('#district').append(
                                `<option value="${district.id}" data-name="${district.name}">${district.name}</option>`
                            );
                        });
                    });
                }
            });

            // On district change
            $('#district').on('change', function () {
                const districtId = $(this).val();
                const districtName = $('#district option:selected').data('name');
                $('#district_name').val(districtName);

                // Reset upazila
                $('#upazila').html('<option value="">-- Select Upazila --</option>');
                $('#upazila_name').val('');

                if (districtId) {
                    $.get(`https://sohojapi.vercel.app/api/upzilas/${districtId}`, function (data) {
                        data.forEach(function (upazila) {
                            $('#upazila').append(
                                `<option value="${upazila.id}" data-name="${upazila.name}">${upazila.name}</option>`
                            );
                        });
                    });
                }
            });

            // On upazila change
            $('#upazila').on('change', function () {
                const upazilaName = $('#upazila option:selected').data('name');
                $('#upazila_name').val(upazilaName);
            });
        });
    </script>



    <script>
        function checkpass() {
            var pass = $('#password').val();
            var con_pass = $('#confirm_password').val();
            if (pass == con_pass) {
                $('#confirm_passwordtext').css('display', 'none');
                $('#confirm_passwordtextmatch').css('display', 'inline');
                $('#submit-button').prop('disabled', false);
            } else {
                $('#confirm_password').focus();
                $('#confirm_passwordtext').css('display', 'inline');
                $('#confirm_passwordtextmatch').css('display', 'none');
                $('#submit-button').prop('disabled', true);
            }
        }

        function checkunick() {
            var username = $('#username').val();
            $.ajax({
                type: "GET",
                url: "{{ url('check/username') }}/" + username,

                success: function (data) {

                    if (data == 'taken') {
                        $('#username').focus();
                        $('#submit-button').prop('disabled', true);
                        $('#avaliableusername').css('display', 'none');
                        $('#unavaliableusername').css('display', 'inline');
                    } else {
                        $('#avaliableusername').css('display', 'inline');
                        $('#unavaliableusername').css('display', 'none');
                        $('#submit-button').prop('disabled', false);
                    }
                }
            });
        }
    </script>
@endsection