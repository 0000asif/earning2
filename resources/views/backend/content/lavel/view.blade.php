@extends('backend.master')

@section('maincontent')
<div class="container-fluid pt-4 px-4">
  <div class="bg-secondary rounded p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="mb-0">Members in Level {{ $level }}</h6>
      <a href="{{ route('lavel.member') }}" class="btn btn-sm btn-outline-light">Back</a>
    </div>

    <table class="table table-dark table-striped text-center">
      <thead>
        <tr>
          <th>UID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Referrals</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($members as $key => $user)
        <tr>
          <td>#{{ $user->uid }}</td>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>{{ $user->phone }}</td>
          <td>{{ $user->referrals_count }}</td>
          <td>
            <span class="badge {{ $user->status == 'Active' ? 'bg-success' : 'bg-danger' }}">
              {{ $user->status }}
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6">No members found in this level.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection