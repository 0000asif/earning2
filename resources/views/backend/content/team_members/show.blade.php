@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Team Member Details
@endsection

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-0">Team Member Details</h6>
            <a href="{{ route('team_members.index') }}" class="btn btn-primary">Back to List</a>
        </div>

        <div class="row">
            <!-- Left Column - Profile Info -->
            <div class="col-md-4">
                <div class="card bg-dark text-white mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Profile Information</h5>
                    </div>
                    <div class="card-body text-center">
                        @if ($teamMember->photo)
                            <img src="{{ asset('public/storage/' . $teamMember->photo) }}"
                                class="img-thumbnail rounded-circle mb-3"
                                style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mb-3"
                                style="width: 150px; height: 150px; margin: 0 auto;">
                                <i class="fas fa-user fa-3x"></i>
                            </div>
                        @endif

                        <h4>{{ $teamMember->name }}</h4>
                        <p class="text-muted">{{ $teamMember->position }}</p>

                        <div class="d-flex justify-content-center mb-3">
                            <span class="badge {{ $teamMember->active ? 'bg-success' : 'bg-danger' }}">
                                {{ $teamMember->active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <div class="list-group list-group-flush">
                            <div class="list-group-item bg-transparent text-white">
                                <i class="fas fa-envelope me-2"></i>
                                <a href="mailto:{{ $teamMember->email }}"
                                    class="text-white">{{ $teamMember->email }}</a>
                            </div>
                            @if ($teamMember->phone)
                                <div class="list-group-item bg-transparent text-white">
                                    <i class="fas fa-phone me-2"></i>
                                    <a href="tel:{{ $teamMember->phone }}"
                                        class="text-white">{{ $teamMember->phone }}</a>
                                </div>
                            @endif
                            <div class="list-group-item bg-transparent text-white">
                                <i class="fas fa-building me-2"></i>
                                {{ $teamMember->department }}
                            </div>
                            @if ($teamMember->join_date)
                                <div class="list-group-item bg-transparent text-white">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    Joined on {{ $teamMember->join_date->format('M d, Y') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Details -->
            <div class="col-md-8">
                <div class="row">
                    <!-- Bio Card -->
                    <div class="col-md-12 mb-4">
                        <div class="card bg-dark text-white h-100">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Biography</h5>
                            </div>
                            <div class="card-body">
                                @if ($teamMember->bio)
                                    <p>{{ $teamMember->bio }}</p>
                                @else
                                    <p class="text-muted">No biography available.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Skills Card -->
                    <div class="col-md-6 mb-4">
                        <div class="card bg-dark text-white h-100">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Skills</h5>
                            </div>
                            <div class="card-body">
                                @if ($teamMember->skills && count($teamMember->skills) > 0)
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($teamMember->skills as $skill)
                                            <span class="badge bg-primary">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted">No skills listed.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Reporting Structure Card -->
                    <div class="col-md-6 mb-4">
                        <div class="card bg-dark text-white h-100">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Reporting Structure</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <h6 class="text-primary">Senior Leader</h6>
                                    @if ($teamMember->seniorLeader)
                                        <div class="d-flex align-items-center">
                                            @if ($teamMember->seniorLeader->photo)
                                                <img src="{{ asset('public/storage/' . $teamMember->seniorLeader->photo) }}"
                                                    class="rounded-circle me-2"
                                                    style="width: 40px; height: 40px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong>{{ $teamMember->seniorLeader->name }}</strong><br>
                                                <small>{{ $teamMember->seniorLeader->position }}</small>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-muted">No senior leader assigned.</p>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <h6 class="text-primary">Trainer</h6>
                                    @if ($teamMember->trainer)
                                        <div class="d-flex align-items-center">
                                            @if ($teamMember->trainer->photo)
                                                <img src="{{ asset('public/storage/' . $teamMember->trainer->photo) }}"
                                                    class="rounded-circle me-2"
                                                    style="width: 40px; height: 40px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong>{{ $teamMember->trainer->name }}</strong><br>
                                                <small>{{ $teamMember->trainer->specialization }}</small>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-muted">No trainer assigned.</p>
                                    @endif
                                </div>

                                <div>
                                    <h6 class="text-primary">Team Leader</h6>
                                    @if ($teamMember->teamLeader)
                                        <div class="d-flex align-items-center">
                                            @if ($teamMember->teamLeader->photo)
                                                <img src="{{ asset('public/storage/' . $teamMember->teamLeader->photo) }}"
                                                    class="rounded-circle me-2"
                                                    style="width: 40px; height: 40px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong>{{ $teamMember->teamLeader->name }}</strong><br>
                                                <small>{{ $teamMember->teamLeader->department }} Team</small>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-muted">No team leader assigned.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="col-md-12">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('team_members.edit', $teamMember->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <form action="{{ route('team_members.destroy', $teamMember->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this team member?')">
                                    <i class="fas fa-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    .card-header {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .list-group-item {
        border-color: rgba(255, 255, 255, 0.1);
    }
    .card-title {
        color: #fff!important;
    }
</style>
@endsection
