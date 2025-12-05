@extends('webview.master')

@section('maincontent')
@section('title')
{{ env('APP_NAME') }} - User Profile
@endsection
@php
$member = App\Models\TeamMember::where('user_id', Auth::guard('web')->user()->id)->first();
@endphp
<style>
    .profile-image-container {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto;
        border: 3px solid #eee;
        position: relative;
    }

    .profile-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-upload-btn {
        position: absolute;
        bottom: 10px;
        right: 5px;
        background: #4e73df;
        color: white;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .profile-upload-btn input {
        display: none;
    }

    .profile-card {
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    .profile-menu-item {
        padding: 12px 15px;
        border-bottom: 1px solid #f1f1f1;
        transition: all 0.3s;
    }

    .profile-menu-item:hover {
        background-color: #f8f9fa;
    }

    .profile-menu-item.active {
        background-color: #4e73df;
        color: white;
    }

    .profile-menu-item i {
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }

    .stat-card {
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        color: white;
        margin-bottom: 20px;
        transition: transform 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-card i {
        font-size: 30px;
        margin-bottom: 15px;
    }

    .form-label {
        font-weight: 600;
        color: #5a5c69;
    }

    .required-field::after {
        content: "*";
        color: red;
        margin-left: 4px;
    }
</style>

<div class="outer-top-xs outer-bottom-xs">
    <div class="container py-4">
        <div class="row">
            @include('auth.sidebar')

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Stats Cards -->
                @include('auth.card')

                @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif
                @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
                @endif


                <!-- Profile Update Form -->
                <div class="card profile-card">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">Update Profile Information</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ url('update/profile-info') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="name" class="form-label required-field">Full Name</label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ Auth::guard('web')->user()->name }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" id="phone" name="phone"
                                            value="{{ Auth::guard('web')->user()->phone ?? '' }}">
                                    </div>
                                </div>
                            </div>





                            <button type="submit" class="btn btn-primary px-4">Update Profile</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Preview profile image before upload
    document.getElementById('profileImageInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileImagePreview').src = e.target.result;
                // Auto submit the form when image is selected
                document.getElementById('profileImageForm').submit();
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection