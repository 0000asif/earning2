@extends('backend.master')

@section('maincontent')

@section('title')
{{ env('APP_NAME') }} - Cut Balance
@endsection

<div class="container-fluid pt-4 px-4">
  <form name="bonusForm" id="GiveBonus" method="POST" action="{{ route('bonus.cutting') }}">
    @csrf
    <div class="bg-secondary rounded h-100 p-4">
      <div class="row">
        <div class="col-sm-12 col-md-12">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-4">Balance Cut to User</h6>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary">Back</a>
          </div>

          {{-- showing error here --}}
          @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          @endif

          @if (session('success'))
          <div class="alert alert-success">
            {{ session('success') }}
          </div>
          @endif

          <div class="row">
            <div class="col-md-6">
              {{-- Select User --}}
              <div class="form-floating mb-3">
                <select name="user_id" class="form-select" id="floatingSelect" required>
                  <option value="">-- Select User --</option>
                  @foreach($users as $user)
                  <option value="{{ $user->id }}">#{{ $user->id }} {{ $user->name }} ({{ $user->email }})</option>
                  @endforeach
                </select>
                <label for="floatingSelect" style="color: red">Select User</label>
              </div>

              {{-- Amount Field --}}
              <div class="form-floating mb-3">
                <input type="number" step="0.01" class="form-control" name="amount" id="floatingAmount"
                  placeholder="Enter Bonus Amount" required>
                <label for="floatingAmount" style="color: red">Amount</label>
              </div>
            </div>

            <div class="col-md-6">
              {{-- Narration Field --}}
              <div class="form-floating mb-3">
                <textarea class="form-control" name="narration" id="floatingNarration" placeholder="Narration"
                  style="height: 150px;" required></textarea>
                <label for="floatingNarration" style="color: red">Narration / Reason</label>
              </div>

              {{-- Submit Button --}}
              <div class="form-floating mb-3 mt-3">
                <button type="submit" class="btn btn-primary w-100 mt-3"> Cut Balance</button>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </form>
</div>

@endsection