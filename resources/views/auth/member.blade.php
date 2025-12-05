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

                <!-- Profile Update Form -->
                <div class="card profile-card">
                    <div class="card-header bg-white" style="display: flex; justify-content: space-between;">
                        <h4 class="mb-0">Member Reffered By <strong> {{ Auth::guard('web')->user()->name }}</strong>
                        </h4>
                        <a href="{{ route('user.reffermemberform') }}" class="btn btn-success btn-sm">Add New</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table " id="roleinfo" width="100%" style="text-align: center;">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">#</th>
                                        {{-- <th scope="col">Photo</th> --}}
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Reffered By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($members as $member)
                                        <tr>
                                            <th scope="row">{{ $loop->iteration }}</th>
                                            {{-- <td>
                                            @if ($member->teamMembers->photo)
                                            <img src="{{ asset('public/storage/' . $member->teamMembers->photo) }}"
                                                width="50" class="rounded-circle">
                                            <img src="{{ asset('public/storage/' . $member->teamMembers->photo) }}"
                                                width="50" class="rounded-circle">
                                            @else
                                            <div class="bg-dark rounded-circle" style="width: 50px; height: 50px;">
                                            </div>
                                            <div class="bg-dark rounded-circle" style="width: 50px; height: 50px;">
                                            </div>
                                            @endif
                                        </td> --}}
                                            <td>{{ $member->name }}</td>
                                            <td>{{ $member->email }}</td>
                                            <td>{{ $member->referrer->name ?? 'N/A' }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#roleinfo').DataTable();
    });
</script>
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
