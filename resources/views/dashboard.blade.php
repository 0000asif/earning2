@extends('webview.master')

@php
    use App\Models\Package;
    $packages = Package::where('status', 'active')->paginate(12);
    $setting = App\Models\Setting::first();
    $basicinfo = App\Models\Basicinfo::first();
@endphp

@if ($setting->maintain_mode == 1)
    @section('maincontent')
        <style>
            .body {
                background: linear-gradient(135deg, #1f1c2c, #928DAB);
                color: #fff;
                font-family: 'Poppins', sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
                text-align: center;
            }

            .maintenance-container {
                max-width: 600px;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 20px;
                padding: 50px 30px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
                backdrop-filter: blur(8px);
            }

            .maintenance-container img {
                width: 150px;
                height: auto;
                margin-bottom: 20px;
            }

            h1 {
                font-size: 2.2rem;
                font-weight: 700;
                margin-bottom: 15px;
                color: #fff;
            }

            p {
                font-size: 1rem;
                line-height: 1.6;
                color: #ddd;
                margin-bottom: 25px;
            }

            .spinner {
                width: 50px;
                height: 50px;
                border: 4px solid rgba(255, 255, 255, 0.3);
                border-top: 4px solid #fff;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin: 0 auto 20px;
            }

            @keyframes spin {
                0% {
                    transform: rotate(0deg);
                }

                100% {
                    transform: rotate(360deg);
                }
            }

            .contact-info {
                font-size: 0.9rem;
                color: #bbb;
            }

            .contact-info a {
                color: #fff;
                text-decoration: underline;
            }

            @media (max-width: 600px) {
                .maintenance-container {
                    padding: 30px 20px;
                }

                h1 {
                    font-size: 1.8rem;
                }
            }
        </style>

        <div class="body">
            <div class="maintenance-container">
                <img src="{{ asset('images/maintenance.png') }}" alt="Maintenance Mode">
                <div class="spinner"></div>
                <h1>We’re Under Maintenance</h1>
                <p>Our website is currently undergoing scheduled maintenance.<br>
                    We’ll be back shortly. Thank you for your patience!</p>

                <div class="contact-info">
                    <p>Need immediate help? Contact us at <a
                            href="mailto:{{ $basicinfo->email }}">{{ $basicinfo->email }}</a>
                        <br>
                    </p>
                </div>
            </div>
        </div>
    @endsection
@else
    @section('maincontent')
    @section('title')
        -User Dashboard
    @endsection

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

    <style>
        .card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .table th {
            background-color: #4e73df !important;
            color: #fff;
            vertical-align: middle;
        }

        .table td,
        .table th {
            padding: 12px 10px;
        }

        .badge {
            font-size: 0.9rem;
            padding: 6px 10px;
        }
    </style>

    <div class="outer-top-xs outer-bottom-xs">

        @php
            $allnotices = App\Models\Bannar::where('all_user', 1)->where('status', 1)->get();

            $thisusernotices = App\Models\Bannar::where('user_id', Auth::user()->id)
                ->where('status', 1)
                ->orderBy('id', 'desc')
                ->get();
        @endphp

        {{-- Show All Notices --}}
        @if ($allnotices->count() > 0)
            <p class="p-2 border bg-light">
                <marquee behavior="scroll" direction="left" scrollamount="4">
                    @foreach ($allnotices as $notice)
                        <span class="text-primary fw-bold">{!! $notice->content !!}</span>
                        @if (!$loop->last)
                            &nbsp; | &nbsp;
                        @endif
                    @endforeach
                </marquee>
            </p>
        @endif

        @if ($thisusernotices->count() > 0)
            <div class="modal fade show" id="noticeModal" tabindex="-1" aria-labelledby="noticeModalLabel"
                style="display: block; background-color: rgba(0, 0, 0, 0.7);" aria-modal="true" role="dialog">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content shadow-lg rounded-4 overflow-hidden">
                        <!-- Modal Header -->
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="bi bi-megaphone-fill"></i> Latest Announcements
                            </h5>
                            <button type="button" class="btn-close btn-close-white" aria-label="Close"
                                onclick="closeNoticeModal()"></button>
                        </div>

                        <!-- Modal Body with Carousel -->
                        <div class="modal-body p-0">
                            <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel"
                                data-bs-interval="4000">
                                <!-- Scroll Indicators -->
                                <div class="carousel-indicators">
                                    @foreach ($thisusernotices as $key => $notice)
                                        <button type="button" data-bs-target="#bannerCarousel"
                                            data-bs-slide-to="{{ $key }}"
                                            class="{{ $key == 0 ? 'active' : '' }}"
                                            aria-current="{{ $key == 0 ? 'true' : 'false' }}"
                                            aria-label="Slide {{ $key + 1 }}"></button>
                                    @endforeach
                                </div>

                                <!-- Carousel Inner -->
                                <div class="carousel-inner" style="max-height: 450px; overflow-y: auto;">
                                    @foreach ($thisusernotices as $key => $notice)
                                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                            <a href="#" style="text-decoration: none; color: inherit;">
                                                @if (!empty($notice->image))
                                                    <img src="{{ asset('public/uploads/bannar/' . $notice->image) }}"
                                                        class="d-block w-100" alt="Banner Image"
                                                        style="max-height: 350px; object-fit: cover;">
                                                @endif
                                                <!-- Scrollable Content if too large -->
                                                <div class="p-4 text-center">
                                                    <h5>{{ $notice->title }}</h5>
                                                    <p class="mb-0">{!! nl2br(e($notice->content)) !!}</p>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Carousel Controls -->
                                <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel"
                                    data-bs-slide="prev">
                                    <span
                                        class="d-flex align-items-center justify-content-center bg-dark rounded-circle"
                                        style="width:40px;height:40px;">
                                        <i class="fa fa-chevron-left text-white"></i>
                                    </span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel"
                                    data-bs-slide="next">
                                    <span
                                        class="d-flex align-items-center justify-content-center bg-dark rounded-circle"
                                        style="width:40px;height:40px;">
                                        <i class="fa fa-chevron-right text-white"></i>
                                    </span>
                                </button>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-outline-secondary"
                                onclick="closeNoticeModal()">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function closeNoticeModal() {
                    document.getElementById('noticeModal').remove();
                }
            </script>
        @endif

        <div class="container pt-4 mt-4">
            <div class="row">
                <!-- Sidebar Menu -->

                @include('auth.sidebar')

                <div class="col-lg-9">
                    <div class="p-2 pt-0">
                        <div class="container mb-4">

                            <!-- Stats Cards -->
                            @include('auth.card')

                            <!-- ======== Active Packages Section ======== -->
                            @if ($packages->count() > 0)
                                <div class="card mt-5">
                                    <div class="card-header bg-white text-white text-center p-4">
                                        <h5 class="mb-0">Available Packages</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table
                                                class="table table-striped table-hover mb-0 align-middle text-center">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Package Name</th>
                                                        <th>Base Price (৳)</th>
                                                        <th>Daily Profit (৳)</th>
                                                        <th>Withdraw Amount (৳)</th>
                                                        <th>Referral Bonus (৳)</th>
                                                        <th>Task Limit</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($packages as $index => $package)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $package->name }}</td>
                                                            <td>{{ number_format($package->base_price, 2) }}</td>
                                                            <td>{{ $package->daily_profit }}</td>
                                                            <td>{{ number_format($package->withdraw_amount, 2) }}</td>
                                                            <td>{{ $package->referral_bonus }}</td>
                                                            <td>{{ $package->task_limit }}</td>
                                                            <td>
                                                                <a href="{{ route('package.buy', ['id' => Crypt::encrypt($package->id)]) }}"
                                                                    class="btn btn-sm btn-primary">
                                                                    BuyNow
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="card-footer d-flex justify-content-center">
                                        {{ $packages->links() }}
                                    </div>
                                </div>
                            @else
                                <p class="text-center text-muted mt-5">No active packages available right now.</p>
                            @endif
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
@endif
