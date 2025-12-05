@extends('backend.master')

@section('maincontent')
@section('title')
{{ env('APP_NAME') }} - @isset($bannar)
Edit Notice
@else
Add Notice
@endisset
@endsection

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css"
    integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog=="
    crossorigin="anonymous" />
@endpush

<div class="container-fluid pt-4 px-4">
    <form method="POST"
        action="{{ isset($bannar) ? route('admin.bannar.update', $bannar->id) : route('admin.bannar.store') }}"
        enctype="multipart/form-data">
        @csrf
        @isset($bannar)
        @method('PUT')
        @endisset

        <div class="bg-secondary rounded h-100 p-4">
            <div class="d-flex justify-content-between mb-4">
                <h6 class="mb-0">
                    @isset($bannar)
                    Edit Notice
                    @else
                    Add Notice
                    @endisset
                </h6>
                <a href="{{ route('admin.bannar.index') }}" class="btn btn-danger"><i class="fas fa-arrow-left"></i>
                    Back</a>
            </div>

            <div class="row">
                <!-- Title -->
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <select name="user_id" id="floatingStatus"
                            class="form-select @error('user_id') is-invalid @enderror">
                            <option value="" selected>Select User</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $bannar->user_id ?? '') == $user->id ?
                                'selected' : '' }}>
                                {{ $user->name }} - {{ $user->phone }}</option>
                            @endforeach
                        </select>
                        <label for="floatingStatus" style="color:red;">User*</label>
                        @error('user_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                <!-- Content -->
                <div class="col-md-12">
                    <div class="form-floating mb-3">
                        <textarea class="form-control @error('content') is-invalid @enderror" placeholder="Notice"
                            id="floatingContent" name="content"
                            style="height: 100px">{{ old('content', $bannar->content ?? '') }}</textarea>
                        <label for="floatingContent">Notice</label>
                        @error('content')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                <!-- Status -->
                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check form-switch mt-3">
                        <input class="form-check-input" type="checkbox" id="all_user" name="all_user" value="1" {{
                            old('all_user', $bannar->all_user ?? 0) == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="all_user">All User?</label>
                    </div>
                    @error('status')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check form-switch mt-3">
                        <input class="form-check-input" type="checkbox" id="status" name="status" value="1" {{
                            old('status', $bannar->status ?? 0) == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="status">Status (Active)</label>
                    </div>
                    @error('status')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-floating mt-4 pt-2">
                <button type="submit" class="btn btn-primary w-100">
                    @isset($bannar)
                    <i class="fas fa-sync-alt"></i> Update Notice
                    @else
                    <i class="fas fa-plus-circle"></i> Add Notice
                    @endisset
                </button>
            </div>
        </div>
    </form>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"
    integrity="sha512-6vLJx9Mn0DT5t9/nRA8mhYAsSZLzCm5UkBslS0PzEtg5YubqozjySkv7CQ0q3pMtLWmZnpA75nPf2uNpe1r3jg=="
    crossorigin="anonymous"></script>
<script>
    $(function() {
        $('.dropify').dropify();
    });
</script>

@endsection