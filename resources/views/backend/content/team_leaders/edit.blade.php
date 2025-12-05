@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Edit Team Leader
@endsection

<div class="container-fluid pt-4 px-4">
    <form name="form" id="EditTeamLeader" method="POST" action="{{ route('team_leaders.update', $teamLeader->id) }}"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="bg-secondary rounded h-100 p-4">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <h6 class="mb-4">Edit Team Leader</h6>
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
                                @foreach ($seniorLeaders as $leader)
                                    <option value="{{ $leader->id }}"
                                        {{ old('senior_leader_id', $teamLeader->senior_leader_id) == $leader->id ? 'selected' : '' }}>
                                        {{ $leader->name }} - {{ $leader->phone }}
                                    </option>
                                @endforeach
                            </select>

                            <select class="form-select mb-3" name="trainer_id" id="trainer_id" style="font-size: 1rem;"
                                aria-label=".form-select-lg example">
                                <option value="" style="color: red">Select Trainer</option>
                            </select>


                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="name" id="floatingInput"
                                    value="{{ old('name', $teamLeader->name) }}" placeholder="Team leader name"
                                    required>
                                <label for="floatingInput" style="color: red">Name*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" name="email" id="floatingInput"
                                    value="{{ old('email', $teamLeader->email) }}" placeholder="name@example.com"
                                    required>
                                <label for="floatingInput" style="color: red">Email address*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="position" id="floatingPosition"
                                    value="{{ old('position', $teamLeader->position) }}" placeholder="Position"
                                    required>
                                <label for="floatingPosition" style="color: red">Position*</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="phone" id="floatingPhone"
                                    value="{{ old('phone', $teamLeader->phone) }}" placeholder="Phone">
                                <label for="floatingPhone">Phone</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="department" id="floatingDepartment"
                                    value="{{ old('department', $teamLeader->department) }}" placeholder="Department"
                                    required>
                                <label for="floatingDepartment" style="color: red">Department*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="team_size" id="floatingTeamSize"
                                    value="{{ old('team_size', $teamLeader->team_size) }}" placeholder="0"
                                    min="0">
                                <label for="floatingTeamSize">Team Size</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="formFile" class="form-label">Photo</label>
                                <input class="form-control bg-dark" type="file" name="photo" id="formFile">
                                @if ($teamLeader->photo)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $teamLeader->photo) }}" width="100"
                                            class="img-thumbnail">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" name="start_date" id="floatingStartDate"
                                    value="{{ old('start_date', $teamLeader->start_date ? $teamLeader->start_date->format('Y-m-d') : '') }}"
                                    placeholder="Start Date">
                                <label for="floatingStartDate">Start Date</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" name="bio" id="floatingBio" style="height: 100px" placeholder="Biography">{{ old('bio', $teamLeader->bio) }}</textarea>
                                <label for="floatingBio">Biography</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="responsibilities"
                                    id="floatingResponsibilities"
                                    value="{{ old('responsibilities', $teamLeader->responsibilities ? implode(', ', $teamLeader->responsibilities) : '') }}"
                                    placeholder="Responsibility1, Responsibility2">
                                <label for="floatingResponsibilities">Responsibilities (comma separated)</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-3">
                                <input type="hidden" name="active" value="0">
                                <input class="form-check-input" type="checkbox" name="active" value="1"
                                    id="flexSwitchCheckChecked" {{ $teamLeader->active ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3 mt-4 pt-4">
                        <button type="submit" class="btn btn-primary w-100 mt-3">Update Team Leader</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function loadTrainers(leaderId, selectedTrainerId = null) {
        let trainerSelect = document.getElementById('trainer_id');
        trainerSelect.innerHTML = '<option value="" style="color:red">Select Trainer</option>';

        if (leaderId) {
            let url = "{{ route('trainer.info', ':id') }}".replace(':id', leaderId);

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    data.forEach(trainer => {
                        let option = document.createElement('option');
                        option.value = trainer.id;
                        option.text = `${trainer.name} - ${trainer.phone}`;
                        if (selectedTrainerId && trainer.id == selectedTrainerId) {
                            option.selected = true;
                        }
                        trainerSelect.appendChild(option);
                    });
                });
        }
    }

    // When leader changes
    document.getElementById('senior_leader_id').addEventListener('change', function() {
        loadTrainers(this.value);
    });

    // Auto-load on edit page
    document.addEventListener('DOMContentLoaded', function() {
        let currentLeaderId = "{{ old('senior_leader_id', $teamLeader->senior_leader_id) }}";
        let currentTrainerId = "{{ old('trainer_id', $teamLeader->trainer_id) }}";
        if (currentLeaderId) {
            loadTrainers(currentLeaderId, currentTrainerId);
        }
    });
</script>
@endsection
