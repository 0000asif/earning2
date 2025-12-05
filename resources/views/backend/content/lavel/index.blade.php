@extends('backend.master')

@section('maincontent')

<div class="container-fluid pt-4 px-4">
  <div class="row">
    <div class="col-sm-12 col-md-12 col-xl-12">
      <div class="h-100 bg-secondary rounded p-4 pb-0">
        <div class="d-flex align-items-center justify-content-between" style="width: 50%;float:left;">
          <h6 class="mb-0">Referral Level Summary</h6>
        </div>
      </div>
    </div>

    <div class="col-sm-12 col-md-12 col-xl-12">
      <div class="bg-secondary rounded h-100 p-4">
        <div class="data-tables">
          <table class="table table-dark" id="roleinfo" width="100%" style="text-align: center;">
            <thead class="thead-light">
              <tr></tr>
              <th>Level</th>
              <th>Total Members</th>
              <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($levels as $levelName => $members)
              <tr>
                <td>{{ $levelName }}</td>
                <td>{{ $members->count() }}</td>
                <td>
                  @php
                  $num = preg_replace('/\D/', '', $levelName); // Extract number (0–5)
                  @endphp
                  <a href="{{ route('lavel.member.view', $num) }}" class="btn btn-sm btn-outline-info">
                    View Members
                  </a>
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

@endsection