@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Edit Team Member
@endsection

<div class="container-fluid pt-4 px-4">
    <form name="form" id="EditTeamMember" method="POST" action="{{ route('team_members.update', $teamMember->id) }}"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="bg-secondary rounded h-100 p-4">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <h6 class="mb-4">Edit Team Member</h6>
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
                                    value="{{ old('name', $teamMember->name) }}" placeholder="Member name" required>
                                <label for="floatingInput" style="color: red">Name*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" name="email" id="floatingInput"
                                    value="{{ old('email', $teamMember->email) }}" placeholder="name@example.com"
                                    required>
                                <label for="floatingInput" style="color: red">Email address*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="position" id="floatingPosition"
                                    value="{{ old('position', $teamMember->position) }}" placeholder="Position">
                                <label for="floatingPosition">Position</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="phone" id="floatingPhone"
                                    value="{{ old('phone', $teamMember->phone) }}" placeholder="Phone" required>
                                <label for="floatingPhone" style="color: red">Phone*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="department" id="floatingDepartment"
                                    value="{{ old('department', $teamMember->department) }}" placeholder="Department">
                                <label for="floatingDepartment">Department</label>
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
                                        <option value="{{ $leader->id }}"
                                            {{ old('senior_leader_id', $teamMember->senior_leader_id ?? '') == $leader->id ? 'selected' : '' }}>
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
                                @if ($teamMember->photo)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $teamMember->photo) }}" width="100"
                                            class="img-thumbnail">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" name="join_date" id="floatingJoinDate"
                                    value="{{ old('join_date', $teamMember->join_date ? $teamMember->join_date->format('Y-m-d') : '') }}"
                                    placeholder="Join Date">
                                <label for="floatingJoinDate">Join Date</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" name="bio" id="floatingBio" style="height: 100px" placeholder="Biography">{{ old('bio', $teamMember->bio) }}</textarea>
                                <label for="floatingBio">Biography</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="skills" id="floatingSkills"
                                    value="{{ old('skills', $teamMember->skills ? implode(', ', $teamMember->skills) : '') }}"
                                    placeholder="Skill1, Skill2, Skill3">
                                <label for="floatingSkills">Skills (comma separated)</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-3">
                                <input type="hidden" name="active" value="0">
                                <input class="form-check-input" value="1" type="checkbox" name="active"
                                    id="flexSwitchCheckChecked" {{ $teamMember->active ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3 mt-4 pt-4">
                        <button type="submit" class="btn btn-primary w-100 mt-3">Update Team Member</button>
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
        let currentLeaderId = "{{ old('senior_leader_id', $teamMember->senior_leader_id ?? '') }}";
        let currentTrainerId = "{{ old('trainer_id', $teamMember->trainer_id ?? '') }}";
        let currentTeamLeaderId = "{{ old('team_leader_id', $teamMember->team_leader_id ?? '') }}";

        if (currentLeaderId) {
            loadTrainers(currentLeaderId, currentTrainerId);
        }
        if (currentTrainerId) {
            loadTeamLeaders(currentTrainerId, currentTeamLeaderId);
        }
    });
</script>
@endsection
