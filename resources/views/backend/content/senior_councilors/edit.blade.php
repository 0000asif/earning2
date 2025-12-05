@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Edit Councilor
@endsection

<div class="container-fluid pt-4 px-4">
    <form method="POST" action="{{ route('senior_councilors.update', $councilor->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="bg-secondary rounded h-100 p-4">
            <div class="row">
                <div class="col-12">
                    <h6 class="mb-4">Edit Councilor</h6>

                    <div class="row">
                        <div class="col-md-6">
                            <!-- Name -->
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="name" value="{{ $councilor->name }}"
                                    required>
                                <label style="color: red">Name*</label>
                            </div>

                            <!-- Email -->
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" name="email" readonly
                                    value="{{ $councilor->email }}" required>
                                <label style="color: red">Email address*</label>
                            </div>
                            <!-- Start Date -->
                            <div class="form-floating mb-4">
                                <input type="date" class="form-control" name="start_date"
                                    value="{{ date('Y-m-d', strtotime($councilor->start_date)) }}">
                                <label>Start Date</label>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch mb-3">
                                    <input type="hidden" name="active" value="0">
                                    <input class="form-check-input" type="checkbox" name="active" value="1"
                                        id="flexSwitchCheckChecked" {{ $councilor->active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>

                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <!-- Phone -->
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="phone"
                                    value="{{ $councilor->phone }}" required>
                                <label style="color: red">Phone*</label>
                            </div>

                            <!-- Photo -->
                            <div class="mb-3">
                                <label for="formFile" class="form-label">Photo</label>
                                <input class="form-control bg-dark" type="file" name="photo">
                                @if ($councilor->photo)
                                    <img src="{{ asset('storage/' . $councilor->photo) }}" width="80"
                                        class="mt-2">
                                @endif
                            </div>


                        </div>
                    </div>

                    <div class="form-floating mb-3 mt-4 pt-4">
                        <button type="submit" class="btn btn-primary w-100 mt-3">Update Councilor</button>
                    </div>

                </div>
            </div>
        </div>
    </form>
</div>
@endsection
