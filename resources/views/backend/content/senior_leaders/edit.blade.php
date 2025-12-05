@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Edit Leader
@endsection

<div class="container-fluid pt-4 px-4">
    <form name="form" id="EditRole" method="POST" action="{{ route('senior_leaders.update', $seniorLeader->id) }}"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="bg-secondary rounded h-100 p-4">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <h6 class="mb-4">Edit Leader</h6>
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
                                    value="{{ old('name', $seniorLeader->name) }}" placeholder="Your name here"
                                    required>
                                <label for="floatingInput" style="color: red">Name*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" name="email" id="floatingInput"
                                    value="{{ old('email', $seniorLeader->email) }}" placeholder="name@example.com"
                                    required>
                                <label for="floatingInput" style="color: red">Email address*</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="position" id="floatingPosition"
                                    value="{{ old('position', $seniorLeader->position) }}" placeholder="Position"
                                    required>
                                <label for="floatingPosition" style="color: red">Position*</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="phone" id="floatingPhone"
                                    value="{{ old('phone', $seniorLeader->phone) }}" placeholder="Phone">
                                <label for="floatingPhone">Phone</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="department" id="floatingDepartment"
                                    value="{{ old('department', $seniorLeader->department) }}" placeholder="Department">
                                <label for="floatingDepartment">Department</label>
                            </div>
                            <div class="mb-3">
                                <label for="formFile" class="form-label">Photo</label>
                                <input class="form-control bg-dark" type="file" name="photo" id="formFile">
                                @if ($seniorLeader->photo)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $seniorLeader->photo) }}" width="100"
                                            class="img-thumbnail">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" name="bio" id="floatingBio" style="height: 100px" placeholder="Biography">{{ old('bio', $seniorLeader->bio) }}</textarea>
                                <label for="floatingBio">Biography</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" name="start_date" id="floatingStartDate"
                                    value="{{ old('start_date', $seniorLeader->start_date ? date('Y-m-d', strtotime($seniorLeader->start_date)) : '') }}"
                                    placeholder="Start Date">
                                <label for="floatingStartDate">Start Date</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-3">
                                <input type="hidden" name="active" value="0">
                                <input class="form-check-input" type="checkbox" name="active" value="1"
                                    id="flexSwitchCheckChecked" {{ $seniorLeader->active ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>

                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3 mt-4 pt-4">
                        <button type="submit" class="btn btn-primary w-100 mt-3">Update Leader</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
