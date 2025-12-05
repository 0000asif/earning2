@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Members Tokens
@endsection

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-0">Team Members Tokens</h6>
        </div>


        <div class="table-responsive">
            <table class="table table-dark" id="roleinfo" width="100%" style="text-align: center;">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Photo</th>
                        <th scope="col">Name</th>
                        <th scope="col">Tokens</th>
                        <th scope="col">Generated At</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($members as $member)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>
                                @if ($member->member->photo)
                                    <img src="{{ asset('public/storage/' . $member->member->photo) }}" width="50"
                                        class="rounded-circle">
                                @else
                                    <div class="bg-dark rounded-circle" style="width: 50px; height: 50px;"></div>
                                @endif
                            </td>
                            <td>{{ $member->member->name }}</td>
                            <td>{{ $member->referral_code }}</td>
                            <td>{{ $member->approved_at ?? 'N/A' }}</td>
                            <td>
                                <span class="badge {{ $member->member->active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $member->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#roleinfo').DataTable();
    });
</script>
@endsection
