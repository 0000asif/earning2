@extends('backend.master')

@section('maincontent')
    <main id="main" class="main p-4">
        <div class="pagetitle">
            <h1>Edit {{ ucfirst(str_replace('_', ' ', $policy->type)) }}</h1>
        </div>

        @if ($message = Session::get('success'))
            <div class="alert alert-success">{{ $message }}</div>
        @endif
        @if ($message = Session::get('error'))
            <div class="alert alert-danger">{{ $message }}</div>
        @endif

        <section class="section">
            <div class="card">
                <div class="card-body pt-4">

                    <form action="{{ route('policy.update', $policy->id) }}" method="POST">
                        @csrf
                        @method('put')

                        <input type="hidden" name="type" value="{{ $policy->type }}">

                        <div class="form-group mb-3">
                            <label for="title">Policy Title</label>
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title', $policy->title) }}" required>
                            @error('title')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="content">Policy Description</label>
                            <textarea name="content" class="form-control" rows="6" required>{{ old('content', $policy->content) }}</textarea>
                            @error('content')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Update Policy</button>
                    </form>

                </div>
            </div>
        </section>
    </main>
@endsection
