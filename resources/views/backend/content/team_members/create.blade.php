@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Create New Team Member
@endsection

<div class="container-fluid pt-4 px-4">
    <form name="form" id="CreateTeamMember" method="POST" action="{{ route('team_members.store') }}"
        enctype="multipart/form-data">
        @csrf
        <div class="bg-secondary rounded h-100 p-4">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <h6 class="mb-4">Create New Team Member</h6>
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
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="name" id="floatingInput"
                                    placeholder="Member name" required>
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
                                    placeholder="Phone" required>
                                <label for="floatingPhone" style="color: red">Phone*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="department" id="floatingDepartment"
                                    placeholder="Department" required>
                                <label for="floatingDepartment" style="color: red">Department*</label>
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
                        <!-- Senior Leader -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <select class="form-select" name="senior_leader_id" id="floatingSeniorLeader" required>
                                    <option value="">Select Senior Leader</option>
                                    @foreach ($seniorLeaders as $leader)
                                        <option value="{{ $leader->id }}">
                                            {{ $leader->name }} ({{ $leader->position }})
                                        </option>
                                    @endforeach
                                </select>
                                <label for="floatingSeniorLeader" style="color: red">Senior Leader*</label>
                            </div>
                        </div>

                        <!-- Trainer -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <select class="form-select" name="trainer_id" id="floatingTrainer" required>
                                    <option value="">Select Trainer</option>
                                </select>
                                <label for="floatingTrainer" style="color: red">Trainer*</label>
                            </div>
                        </div>

                        <!-- Team Leader -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <select class="form-select" name="team_leader_id" id="floatingTeamLeader" required>
                                    <option value="">Select Team Leader</option>
                                </select>
                                <label for="floatingTeamLeader" style="color: red">Team Leader*</label>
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
                                <input type="date" class="form-control" name="join_date" id="floatingJoinDate"
                                    placeholder="Join Date">
                                <label for="floatingJoinDate">Join Date</label>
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
                                <input type="text" class="form-control" name="skills" id="floatingSkills"
                                    placeholder="Skill1, Skill2, Skill3">
                                <label for="floatingSkills">Skills (comma separated)</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3 mt-4 pt-4">
                        <button type="submit" class="btn btn-primary w-100 mt-3">Create Team Member</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
    function loadTrainers(leaderId, selectedTrainerId = null) {
        let trainerSelect = document.getElementById('floatingTrainer');
        trainerSelect.innerHTML = '<option value="">Select Trainer</option>';

        if (leaderId) {
            let url = "{{ route('trainer.info', ':id') }}".replace(':id', leaderId);
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    data.forEach(trainer => {
                        let option = document.createElement('option');
                        option.value = trainer.id;
                        option.text = `${trainer.name} (${trainer.specialization})`;
                        if (selectedTrainerId && trainer.id == selectedTrainerId) {
                            option.selected = true;
                        }
                        trainerSelect.appendChild(option);
                    });
                });
        }
    }

    function loadTeamLeaders(trainerId, selectedTeamLeaderId = null) {
        let teamLeaderSelect = document.getElementById('floatingTeamLeader');
        teamLeaderSelect.innerHTML = '<option value="">Select Team Leader</option>';

        if (trainerId) {
            let url = "{{ route('teamleader.info', ':id') }}".replace(':id', trainerId);
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    data.forEach(leader => {
                        let option = document.createElement('option');
                        option.value = leader.id;
                        option.text = `${leader.name} (${leader.department})`;
                        if (selectedTeamLeaderId && leader.id == selectedTeamLeaderId) {
                            option.selected = true;
                        }
                        teamLeaderSelect.appendChild(option);
                    });
                });
        }
    }

    // Events
    document.getElementById('floatingSeniorLeader').addEventListener('change', function() {
        loadTrainers(this.value);
        document.getElementById('floatingTeamLeader').innerHTML =
            '<option value="">Select Team Leader</option>'; // reset team leaders
    });

    document.getElementById('floatingTrainer').addEventListener('change', function() {
        loadTeamLeaders(this.value);
    });

    // Auto-load on edit
    document.addEventListener('DOMContentLoaded', function() {
        let currentLeaderId = "{{ old('senior_leader_id', $model->senior_leader_id ?? '') }}";
        let currentTrainerId = "{{ old('trainer_id', $model->trainer_id ?? '') }}";
        let currentTeamLeaderId = "{{ old('team_leader_id', $model->team_leader_id ?? '') }}";

        if (currentLeaderId) {
            loadTrainers(currentLeaderId, currentTrainerId);
        }
        if (currentTrainerId) {
            loadTeamLeaders(currentTrainerId, currentTeamLeaderId);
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
