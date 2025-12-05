@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Edit Sub-Councilor
@endsection

<div class="container-fluid pt-4 px-4">
    <form method="POST" action="{{ route('sub_councilors.update', $subCouncilor->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="bg-secondary rounded h-100 p-4">
            <h6 class="mb-4">Edit Sub-Councilor</h6>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="text" name="name" value="{{ $subCouncilor->name }}" class="form-control"
                            required>
                        <label style="color: red">Name*</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="email" name="email" value="{{ $subCouncilor->email }}" readonly
                            class="form-control" required>
                        <label style="color: red">Email*</label>
                    </div>

                </div>

                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="text" name="phone" value="{{ $subCouncilor->phone }}" class="form-control"
                            required>
                        <label style="color: red">Phone*</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control bg-dark">
                        @if ($subCouncilor->photo)
                            <img src="{{ asset('storage/' . $subCouncilor->photo) }}" width="80" class="mt-2">
                        @endif
                    </div>


                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control" name="start_date" id="floatingStartDate"
                                value="{{ old('start_date', $subCouncilor->start_date ? date('Y-m-d', strtotime($subCouncilor->start_date)) : '') }}"
                                placeholder="Start Date">
                            <label for="floatingStartDate">Start Date</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch mb-3">
                            <input type="hidden" name="active" value="0">
                            <input class="form-check-input" type="checkbox" name="active" value="1"
                                id="flexSwitchCheckChecked" {{ $subCouncilor->active ? 'checked' : '' }}>
                            <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>

                        </div>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary w-100 mt-3">Update Sub-Councilor</button>
        </div>
    </form>
</div>
@endsection
