@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }}- Referral List
@endsection


<style>
    div#roleinfo_length {
        color: red;
    }

    div#roleinfo_filter {
        color: red;
    }

    div#roleinfo_info {
        color: red;
    }
</style>

<div class="container-fluid pt-4 px-4">
    <div class="row">
        <div class="col-sm-12 col-md-12 col-xl-12">
            <div class="h-100 bg-secondary rounded p-4 pb-0">
                <div class="d-flex align-items-center justify-content-between" style="width: 50%;float:left;">
                    <h6 class="mb-0">Referral List</h6>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-xl-12">
            <div class="bg-secondary rounded h-100 p-4">
                <div class="data-tables">
                    <table class="table table-dark" id="roleinfo" width="100%" style="text-align: center;">
                        <thead class="thead-light">
                            <tr>
                                <th>UserID</th>
                                <th>Date</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Referral Code</th>
                                <th>Total Referred</th>
                                <th>Lavel</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $key => $user)
                                <tr>
                                    <td>#{{ $user->uid }}</td>
                                    <td>{{ date('d/m/Y', strtotime($user->created_at)) }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone }}</td>
                                    <td>{{ $user->referral_code ?? 'N/A' }}</td>
                                    <td>
                                        {{ $user->referrals_count }}
                                    </td>
                                    <td>
                                        @if ($user->referrals_count >= 100)
                                            Lavel 5
                                        @elseif ($user->referrals_count >= 80)
                                            Lavel 4
                                        @elseif ($user->referrals_count >= 50)
                                            Lavel 3
                                        @elseif ($user->referrals_count >= 30)
                                            Lavel 2
                                        @elseif ($user->referrals_count >= 10)
                                            Lavel 1
                                        @else
                                            Lavel 0
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.users.referrals', $user->id) }}" type="button"
                                            class="btn btn-success btn-sm mt-2"><i class="bi bi-eye"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
@endsection
