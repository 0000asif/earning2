@extends('webview.master')

@section('title')
    {{ env('APP_NAME') }} - Register Referral Member
@endsection

@section('maincontent')

    <div class="outer-top-xs outer-bottom-xs">
        <div class="container py-4">
            <div class="row">

                {{-- LEFT SIDEBAR --}}
                @include('auth.sidebar')

                {{-- MAIN CONTENT --}}
                <div class="col-lg-9">

                    <div class="card profile-card">
                        <div class="card-body">

                            <div class="text-center mb-4">
                                <h3 class="mb-1">Register New Referral Member</h3>
                                <p class="text-muted">Fill in details to register your team member</p>
                            </div>

                            {{-- SUCCESS --}}
                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            {{-- ERRORS --}}
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- REGISTRATION FORM --}}
                            <form method="POST" action="{{ route('user.register.store') }}">
                                @csrf

                                {{-- FULL NAME --}}
                                <div class="mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" value="{{ old('name') }}"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Enter full name" required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- EMAIL --}}
                                <div class="mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control @error('email') is-invalid @enderror" placeholder="Enter email"
                                        required>
                                    @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- PHONE --}}
                                <div class="mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="text" name="number" value="{{ old('number') }}"
                                        class="form-control @error('number') is-invalid @enderror"
                                        placeholder="Enter phone number" required>
                                    @error('number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- PASSWORD --}}
                                <div class="mb-3">
                                    <label class="form-label">Password *</label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Create password" required>
                                    @error('password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- CONFIRM PASSWORD --}}
                                <div class="mb-3">
                                    <label class="form-label">Confirm Password *</label>
                                    <input type="password" name="password_confirmation" class="form-control"
                                        placeholder="Confirm password" required>
                                </div>

                                {{-- REFERRAL CODE (AUTO-FILLED) --}}
                                <div class="mb-3">
                                    <label class="form-label">Referral Code *</label>
                                    <input type="text" name="referral_code" value="{{ Auth::user()->referral_code }}"
                                        class="form-control" readonly>
                                </div>

                                {{-- SUBMIT --}}
                                <div class="mt-4">
                                    <button type="submit" class="theme-btn w-100 py-3">
                                        <i class="fas fa-user-plus me-2"></i>
                                        Register Referral Member
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

@endsection
