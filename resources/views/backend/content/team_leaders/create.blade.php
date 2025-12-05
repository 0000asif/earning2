@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Create New Team Leader
@endsection

<div class="container-fluid pt-4 px-4">
    <form name="form" id="CreateTeamLeader" method="POST" action="{{ route('team_leaders.store') }}"
        enctype="multipart/form-data">
        @csrf
        <div class="bg-secondary rounded h-100 p-4">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <h6 class="mb-4">Create New Team Leader</h6>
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
                                @forelse ($seniorLeaders as $leader)
                                    <option value="{{ $leader->id }}">{{ $leader->name }} - {{ $leader->phone }}
                                    </option>
                                @empty
                                @endforelse
                            </select>

                            <select class="form-select mb-3" name="trainer_id" id="trainer_id" style="font-size: 1rem;"
                                aria-label=".form-select-lg example">
                                <option value="" style="color: red">First Select Senior Leader</option>
                            </select>



                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="name" id="floatingInput"
                                    placeholder="Team leader name" required>
                                <label for="floatingInput" style="color: red">Name*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" name="email" id="floatingInput"
                                    placeholder="name@example.com" required>
                                <label for="floatingInput" style="color: red">Email address*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="position" id="floatingPosition"
                                    placeholder="Position" required>
                                <label for="floatingPosition" style="color: red">Position*</label>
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
                                <input type="text" class="form-control" name="department" id="floatingDepartment"
                                    placeholder="Department" required>
                                <label for="floatingDepartment" style="color: red">Department*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="team_size" id="floatingTeamSize"
                                    placeholder="0" min="0">
                                <label for="floatingTeamSize">Team Size</label>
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
                                <input type="date" class="form-control" name="start_date" id="floatingStartDate"
                                    placeholder="Start Date">
                                <label for="floatingStartDate">Start Date</label>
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
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="responsibilities"
                                    id="floatingResponsibilities" placeholder="Responsibility1, Responsibility2">
                                <label for="floatingResponsibilities">Responsibilities (comma separated)</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3 mt-4 pt-4">
                        <button type="submit" class="btn btn-primary w-100 mt-3">Create Team Leader</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('senior_leader_id').addEventListener('change', function() {
        let leaderId = this.value;
        let trainerSelect = document.getElementById('trainer_id');

        trainerSelect.innerHTML = '<option value="" style="color:red">Select Trainer</option>';

        if (leaderId) {
            // Generate route URL from Laravel and replace placeholder
            let url = "{{ route('trainer.info', ':id') }}".replace(':id', leaderId);

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    data.forEach(trainer => {
                        let option = document.createElement('option');
                        option.value = trainer.id;
                        option.text = `${trainer.name} - ${trainer.phone}`;
                        trainerSelect.appendChild(option);
                    });
                });
        }
    });
</script>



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
