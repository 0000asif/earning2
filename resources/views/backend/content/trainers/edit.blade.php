@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Edit Trainer
@endsection

<div class="container-fluid pt-4 px-4">
    <form name="form" id="EditTrainer" method="POST" action="{{ route('trainers.update', $trainer->id) }}"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="bg-secondary rounded h-100 p-4">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <h6 class="mb-4">Edit Trainer</h6>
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
                                    <option value="{{ $leader->id }}"
                                        {{ $leader->id == $trainer->leader->id ? 'selected' : '' }}>
                                        {{ $leader->name }}-{{ $leader->phone }}
                                    </option>
                                @empty
                                @endforelse
                            </select>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="name" id="floatingInput"
                                    value="{{ old('name', $trainer->name) }}" placeholder="Trainer name" required>
                                <label for="floatingInput" style="color: red">Name*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" name="email" id="floatingInput"
                                    value="{{ old('email', $trainer->email) }}" placeholder="name@example.com" required>
                                <label for="floatingInput" style="color: red">Email address*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="specialization"
                                    id="floatingSpecialization"
                                    value="{{ old('specialization', $trainer->specialization) }}"
                                    placeholder="Specialization" required>
                                <label for="floatingSpecialization" style="color: red">Specialization*</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="phone" id="floatingPhone"
                                    value="{{ old('phone', $trainer->phone) }}" placeholder="Phone">
                                <label for="floatingPhone">Phone</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="certification"
                                    id="floatingCertification"
                                    value="{{ old('certification', $trainer->certification) }}"
                                    placeholder="Certification">
                                <label for="floatingCertification">Certification</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="experience_years"
                                    id="floatingExperience"
                                    value="{{ old('experience_years', $trainer->experience_years) }}" placeholder="0"
                                    min="0">
                                <label for="floatingExperience">Years of Experience</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="formFile" class="form-label">Photo</label>
                                <input class="form-control bg-dark" type="file" name="photo" id="formFile">
                                @if ($trainer->photo)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $trainer->photo) }}" width="100"
                                            class="img-thumbnail">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="skills" id="floatingSkills"
                                    value="{{ old('skills', $trainer->skills ? implode(', ', $trainer->skills) : '') }}"
                                    placeholder="Skill1, Skill2, Skill3">
                                <label for="floatingSkills">Skills (comma separated)</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" name="bio" id="floatingBio" style="height: 100px" placeholder="Biography">{{ old('bio', $trainer->bio) }}</textarea>
                                <label for="floatingBio">Biography</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-3">
                                <input type="hidden" name="active" value="0">
                                <input class="form-check-input" value="1" type="checkbox" name="active"
                                    id="flexSwitchCheckChecked" {{ $trainer->active ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3 mt-4 pt-4">
                        <button type="submit" class="btn btn-primary w-100 mt-3">Update Trainer</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
