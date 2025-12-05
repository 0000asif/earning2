@extends('backend.master')

@section('maincontent')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-secondary rounded p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="mb-0">Referred Members of {{ $user->name }}</h6>
                <a href="{{ route('referral.list') }}" class="btn btn-sm btn-outline-light">Back</a>
            </div>

            <table class="table table-dark table-striped text-center">
                <thead>
                    <tr>
                        <th>UID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($user->referrals as $key => $ref)
                        <tr>
                            <td>#{{ $ref->uid }}</td>
                            <td>{{ $ref->name }}</td>
                            <td>{{ $ref->email }}</td>
                            <td>{{ $ref->phone }}</td>
                            <td>
                                <span class="badge {{ $ref->status == 'Active' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $ref->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No referred members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
