@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Create New Trainer
@endsection

<div class="container-fluid pt-4 px-4">
    <form name="form" id="CreateTrainer" method="POST" action="{{ route('trainers.store') }}"
        enctype="multipart/form-data">
        @csrf
        <div class="bg-secondary rounded h-100 p-4">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <h6 class="mb-4">Create New Trainer</h6>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <select class="form-select mb-3" name="senior_leader_id" id="senior_leader_id"
                                style="font-size: 1rem;" aria-label=".form-select-lg example">
                                <option value="" style="color: red">Select Senior Leader</option>
                                @forelse ($leaders as $leader)
                                    <option value="{{ $leader->id }}">{{ $leader->name }}-{{ $leader->phone }}
                                    </option>
                                @empty
                                @endforelse
                            </select>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="name" id="floatingInput"
                                    placeholder="Trainer name" required>
                                <label for="floatingInput" style="color: red">Name*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" name="email" id="floatingInput"
                                    placeholder="name@example.com" required>
                                <label for="floatingInput" style="color: red">Email address*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="specialization"
                                    id="floatingSpecialization" placeholder="Specialization" required>
                                <label for="floatingSpecialization" style="color: red">Specialization*</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" name="password" id="floatingPassword"
                                    placeholder="Password" required>
                                <label for="floatingPassword" style="color: red">Password*</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="phone" id="floatingPhone"
                                    placeholder="Phone">
                                <label for="floatingPhone">Phone</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="certification"
                                    id="floatingCertification" placeholder="Certification">
                                <label for="floatingCertification">Certification</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="experience_years"
                                    id="floatingExperience" placeholder="0" min="0">
                                <label for="floatingExperience">Years of Experience</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" onchange="checkpassword()"
                                    name="password_confirmation" id="floatingConfirmPassword"
                                    placeholder="Confirm Password" required>
                                <label for="floatingConfirmPassword" style="color: red">Confirm Password*</label>
                                <label for="floatingPassword" id="checkText" style="color: red;display:none">Password
                                    does not match!</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="formFile" class="form-label">Photo</label>
                                <input class="form-control bg-dark" type="file" name="photo" id="formFile">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="skills" id="floatingSkills"
                                    placeholder="Skill1, Skill2, Skill3">
                                <label for="floatingSkills">Skills (comma separated)</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" name="bio" id="floatingBio" style="height: 100px" placeholder="Biography"></textarea>
                                <label for="floatingBio">Biography</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3 mt-4 pt-4">
                        <button type="submit" class="btn btn-primary w-100 mt-3">Create Trainer</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function checkpassword() {
        var pass = $('#floatingPassword').val();
        var confirmpass = $('#floatingConfirmPassword').val();
        if (pass === confirmpass) {
            $('#floatingConfirmPassword').css('border', '1px solid green');
            $('#checkText').hide();
        } else {
            $('#floatingConfirmPassword').css('border', '1px solid red');
            $('#checkText').show();
        }
    }
</script>
@endsection
