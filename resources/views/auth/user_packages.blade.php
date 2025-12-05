@extends('webview.master')

@section('maincontent')
@section('title')
- User Profile
@endsection
@php
$member = App\Models\TeamMember::where('user_id', Auth::guard('web')->user()->id)->first();
@endphp
@php
$totaldebit = 0;
$totalcredit = 0;
$balance = 0;
@endphp
<style>
  .profile-image-container {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto;
    border: 3px solid #eee;
    position: relative;
  }

  .profile-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .profile-upload-btn {
    position: absolute;
    bottom: 10px;
    right: 5px;
    background: #4e73df;
    color: white;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  }

  .profile-upload-btn input {
    display: none;
  }

  .profile-card {
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
  }

  .profile-menu-item {
    padding: 12px 15px;
    border-bottom: 1px solid #f1f1f1;
    transition: all 0.3s;
  }

  .profile-menu-item:hover {
    background-color: #f8f9fa;
  }

  .profile-menu-item.active {
    background-color: #4e73df;
    color: white;
  }

  .profile-menu-item i {
    margin-right: 10px;
    width: 20px;
    text-align: center;
  }

  .stat-card {
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    color: white;
    margin-bottom: 20px;
    transition: transform 0.3s;
  }

  .stat-card:hover {
    transform: translateY(-5px);
  }

  .stat-card i {
    font-size: 30px;
    margin-bottom: 15px;
  }

  .form-label {
    font-weight: 600;
    color: #5a5c69;
  }

  .required-field::after {
    content: "*";
    color: red;
    margin-left: 4px;
  }
</style>

<div class="outer-top-xs outer-bottom-xs">
  <div class="container py-4">
    <div class="row">
      @include('auth.sidebar')

      <!-- Main Content -->
      <div class="col-lg-9">
        <!-- Stats Cards -->

        @include('auth.card')

        <!-- Profile Update Form -->
        <div class="card profile-card">
          <div class="card-header bg-white">
            <h5 class="box-title">Your Packages</h5>
            <b></b>
          </div>
          <div class="card-body">
            <div class="table-responsive">


              <table class="table table-bordered w-100 table-striped" id="dt-responsive">

                <thead class="thead-light">
                  <tr>
                    <th>#</th>
                    <th>Package Name</th>
                    <th>Base Price</th>
                    <th>Daily Profit</th>
                    <th>Withdraw </th>
                    <th>Status</th>
                    <th>Task Limit</th>
                    <th>Action</th>
                  </tr>
                </thead>

                <tbody>

                  @foreach ($purchases as $index => $data)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $data->package->name }}</td>
                    <td>{{ number_format($data->package->base_price, 2) }}</td>
                    <td>{{ $data->package->daily_profit }}</td>
                    <td>{{ number_format($data->package->withdraw_amount, 2) }}</td>
                    <td>
                      @if($data->is_active)
                      <span class="badge bg-success">Active</span>
                      @else
                      <span class="badge bg-danger">Inactive</span>
                      @endif
                    </td>
                    <td>{{ $data->package->task_limit }}</td>
                    <td>
                      @if ($data->is_active == 0)
                      <span class="badge bg-warning text-dark">Pending</span>
                      @elseif($data->is_active == 2)
                      <span class="badge bg-danger">Completed</span>
                      @else
                      <a href="{{ route('user.package.details', ['id' => Crypt::encrypt($data->id)]) }}"
                        class="btn btn-sm btn-primary">
                        ViewMore
                      </a>
                      @endif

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
  </div>
</div>

<script>
  // Preview profile image before upload
    document.getElementById('profileImageInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileImagePreview').src = e.target.result;
                // Auto submit the form when image is selected
                document.getElementById('profileImageForm').submit();
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection