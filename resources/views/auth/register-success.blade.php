@extends('webview.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }}-Registration Successful
@endsection
<div class="container mt-5 mb-5">
    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Thank You For Registration</h3>
        </div>
        <div class="card-body">
            <p class="mb-4">You Need to Wait, Unill Admin Review Your Profile.</p>

            <table class="table table-bordered">
                <tr>
                    <th>Name</th>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td>{{ $user->phone ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($user->status == 'Inactive')
                            <span class="badge bg-danger">Inactive</span>
                        @else
                            <span class="badge bg-success">Active</span>
                        @endif
                    </td>
                </tr>
            </table>

        </div>
    </div>
</div>
@endsection
