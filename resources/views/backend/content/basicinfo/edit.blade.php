@extends('backend.master')

@section('maincontent')

@section('title')
{{ env('APP_NAME') }} - Site Settings
@endsection

<div class="container-fluid pt-4 px-4">
  <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="bg-secondary rounded h-100 p-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h6 class="mb-4">Update Site Settings</h6>
      </div>

      {{-- Show success or error messages --}}
      @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      <div class="row">
        <div class="col-md-6">
          {{-- Welcome Text --}}
          <div class="form-floating mb-3">
            <textarea class="form-control" id="welcome_text" name="welcome_text"
              style="height: 120px;">{{ old('welcome_text', $setting->welcome_text ?? '') }}</textarea>
            <label for="welcome_text">Welcome Text</label>
          </div>

          {{-- About Us --}}
          <div class="form-floating mb-3">
            <textarea class="form-control" id="about_us" name="about_us"
              style="height: 200px;">{{ old('about_us', $setting->about_us ?? '') }}</textarea>
            <label for="about_us">About Us</label>
          </div>
        </div>

        <div class="col-md-6">
          {{-- Current Image --}}
          @if(!empty($setting->image))
          <div class="mb-3">
            <label>Current Image:</label><br>
            <img src="{{ asset('public/uploads/settings/'.$setting->image) }}" alt="Setting Image" width="200">
          </div>
          @endif

          {{-- Upload New Image --}}
          <div class="form-floating mb-3">
            <input type="file" class="form-control" name="image" id="image">
            <label for="image">Upload New Image</label>
          </div>

          {{-- Bkash Number --}}
          <div class="form-floating mb-3">
            <input type="number" value="{{ old('bkash', $setting->bkash ?? '') }}" class="form-control" name="bkash"
              id="bkash">
            <label for="bkash">Bkash Number</label>
          </div>

          {{-- Nagad Number --}}
          <div class="form-floating mb-3">
            <input type="number" value="{{ old('nagad',$setting->nagad) }}" class="form-control" name="nagad"
              id="nagad">
            <label for="nagad">Nagad Number</label>
          </div>
          {{-- Rocket Number --}}
          <div class="form-floating mb-3">
            <input type="number" class="form-control" value="{{ old('rocket',$setting->rocket) }}" name="rocket"
              id="rocket">
            <label for="rocket">Nagad Number</label>
          </div>

          {{-- Bank Account --}}
          <div class="form-floating mb-3">
            <input type="text" class="form-control" value="{{ old('bank_account',$setting->bank_account) }}"
              name="bank_account" id="bank_account">
            <label for="bank_account">Bank Account</label>
          </div>


          {{-- Maintenance Mode --}}
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="maintain_mode" name="maintain_mode" value="1" {{
              (isset($setting->maintain_mode) && $setting->maintain_mode) ? 'checked' : '' }}>
            <label class="form-check-label" for="maintain_mode">Maintenance Mode</label>
          </div>

          <div class="form-floating mb-3 mt-3">
            <button type="submit" class="btn btn-primary w-100 mt-3">Update Settings</button>
          </div>
        </div>
      </div>

    </div>
  </form>
</div>

@endsection