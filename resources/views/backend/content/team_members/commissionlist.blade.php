@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Commissions
@endsection

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="mb-0">Commissions</h6>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>


        <div class="table-responsive">
            <table class="table table-dark" id="roleinfo" width="100%" style="text-align: center;">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Photo</th>
                        <th scope="col">Member</th>
                        <th scope="col">Reffered Amount
                        </th>
                        <th scope="col">Team Leader Amount</th>
                        <th scope="col">Trainer Amount</th>
                        <th scope="col">Senior Leader amount</th>
                        <th scope="col">Senior Councilor amount</th>
                        <th scope="col">Sub Councilor amount</th>
                        <th scope="col">Ownar amount</th>
                        {{-- <th scope="col">Actions</th> --}}
                    </tr>
                </thead>
                <tbody>
                    @foreach ($membercommissions as $member)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>
                                @if ($member->teamMember->photo)
                                    <img src="{{ asset('public/storage/' . $member->photo) }}" width="50"
                                        class="rounded-circle">
                                @else
                                    <div class="bg-dark rounded-circle" style="width: 50px; height: 50px;"></div>
                                @endif
                            </td>
                            <td>{{ $member->teamMember->name }} <br> {{ $member->teamMember->email }}</td>
                            <td>
                                {{ $member->refference_amount ?? '0' }}
                            </td>
                            <td>
                                {{ $member->team_leader_amount ?? '0' }}
                            </td>
                            <td>
                                {{ $member->trainer_amount ?? '0' }}
                            </td>
                            <td>
                                {{ $member->senior_leader_amount ?? '0' }}
                            </td>
                            <td>
                                {{ $member->senior_councilor_amount ?? '0' }}
                            </td>
                            <td>
                                {{ $member->sub_councilor_amount ?? '0' }}
                            </td>
                            <td>
                                {{ $member->admin_amount ?? '0' }}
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
