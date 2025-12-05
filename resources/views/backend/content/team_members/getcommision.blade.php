@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Get Commission
@endsection
@php
    $alreadyDistributed = isset($commission);
@endphp


<div class="container-fluid pt-4 px-4">
    <form name="form" id="EditTeamMember" method="POST"
        action="{{ route('member.commissiondistribute', $teamMember->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="bg-secondary rounded h-100 p-4">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <h6 class="mb-4">Get Commission</h6>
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
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="phone" id="floatingPhone"
                                    value="{{ old('phone', $teamMember->phone) }}" required placeholder="Phone">
                                <label for="floatingPhone" style="color: red">Phone*</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="number" id="floatingRefference" name="refference" class="form-control"
                                    value="{{ old('refference', $commission->refference_amount ?? 0) }}"
                                    {{ $alreadyDistributed ? 'readonly' : '' }}>
                                <label for="floatingRefference" style="color: red">Reffer person Amount*</label>
                            </div>
                        </div>

                        <p class="text-end">Reffered By: <strong> {{ $referrer->name }} - {{ $referrer->email }} -
                                {{ $referrer->phone }}</strong></p>
                    </div>

                    {{-- <div class="row">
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
                    </div> --}}

                    <div class="row">
                        <!-- Senior Leader (Readonly) -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingSeniorLeader"
                                    value="{{ $referrerMember->seniorLeader->name ?? 'N/A' }} ({{ $referrerMember->seniorLeader->position ?? '' }})"
                                    readonly>
                                <input type="hidden" name="senior_leader_id"
                                    value="{{ $referrerMember->senior_leader_id }}">
                                <label for="floatingSeniorLeader" style="color: red">Senior Leader*</label>
                            </div>
                        </div>

                        <!-- Trainer (Readonly) -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingTrainer"
                                    value="{{ $referrerMember->trainer->name ?? 'N/A' }} ({{ $referrerMember->trainer->specialization ?? '' }})"
                                    readonly>
                                <input type="hidden" name="trainer_id" value="{{ $referrerMember->trainer_id }}">
                                <label for="floatingTrainer" style="color: red">Trainer*</label>
                            </div>
                        </div>

                        <!-- Team Leader (Readonly) -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingTeamLeader"
                                    value="{{ $referrerMember->teamLeader->name ?? 'N/A' }} ({{ $referrerMember->teamLeader->position ?? '' }})"
                                    readonly>
                                <input type="hidden" name="team_leader_id"
                                    value="{{ $referrerMember->team_leader_id }}">
                                <label for="floatingTeamLeader" style="color: red">Team Leader*</label>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                        <!-- Senior Leader -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="number" name="senior_leader_amount" class="form-control"
                                    id="floatingTrainer"
                                    value="{{ old('senior_leader_amount', $commission->senior_leader_amount ?? 0) }}"
                                    {{ $alreadyDistributed ? 'readonly' : '' }}>

                                <label for="floatingSeniorLeader" style="color: red">Senior Leader Amount*</label>
                            </div>
                        </div>

                        <!-- Trainer -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="trainer_amount" id="floatingTrainer"
                                    value="{{ old('trainer_amount', $commission->trainer_amount ?? 0) }}"
                                    {{ $alreadyDistributed ? 'readonly' : '' }} required placeholder="Trainer Amount">
                                <label for="floatingTrainer" style="color: red">Trainer Amount*</label>
                            </div>
                        </div>

                        <!-- Team Leader -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="team_leader_amount"
                                    id="floatingTeamLeader"
                                    value="{{ old('team_leader_amount', $commission->team_leader_amount ?? 0) }}"
                                    {{ $alreadyDistributed ? 'readonly' : '' }} placeholder="Team Leader Amount"
                                    required>
                                <label for="floatingTeamLeader" style="color: red">Team Leader Amount*</label>
                            </div>
                        </div>

                        <!-- Team Leader -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="senior_councilor_amount"
                                    id="floatingTeamLeader"
                                    value="{{ old('senior_councilor_amount', $commission->senior_councilor_amount ?? 0) }}"
                                    {{ $alreadyDistributed ? 'readonly' : '' }} placeholder="Senior Councilor Amount">
                                <label for="floatingTeamLeader">Senior Councilor Amount</label>
                            </div>
                        </div>

                        <!-- Team Leader -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="sub_councilor_amount"
                                    id="floatingTeamLeader"
                                    value="{{ old('sub_councilor_amount', $commission->sub_councilor_amount ?? 0) }}"
                                    {{ $alreadyDistributed ? 'readonly' : '' }} placeholder="Sub Councilor Amount">
                                <label for="floatingTeamLeader">Sub Councilor Amount</label>
                            </div>
                        </div>

                        <!-- Admin Amount -->
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="admin_amount"
                                    id="floatingTeamLeader"
                                    value="{{ old('admin_amount', $commission->admin_amount ?? 0) }}"
                                    {{ $alreadyDistributed ? 'readonly' : '' }} placeholder="Owner Amount">
                                <label for="floatingTeamLeader">Owner Amount</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-floating mb-3 mt-4 pt-4">
                        @if (!$alreadyDistributed)
                            <button type="submit" class="btn btn-primary w-100 mt-3">Get Commission</button>
                        @else
                            <div class="alert alert-success">Commission already distributed.</div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection
