<!-- Sidebar Menu -->
@php
    $user = Auth::guard('web')->user();
    $userPackages = App\Models\PurchasePackage::where('user_id', $user->id)->where('is_active', 1)->get();
@endphp
<style>
    /* Sidebar */
    .sidebar-nav {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        transition: all 0.3s ease;
    }

    .sidebar-link {
        display: block;
        padding: 10px;
        margin-bottom: 8px;
        border-radius: 5px;
        color: #333;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.2s;
    }

    .sidebar-link i {
        margin-right: 10px;
    }

    .sidebar-link:hover {
        background: #40ff36;
    }

    .sidebar-link.active {
        background: #38b359dc;
        color: #fff;
    }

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
    /* Mobile Menu Grid */
    .mobile-menu {
        background: #fff;
        padding: 10px;
        border-radius: 10px;
        box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
    }

    .menu-item {
        background: #f8f9fa;
        border-radius: 10px;
        text-align: center;
        padding: 15px 5px;
        color: #333;
        font-size: 13px;
        text-decoration: none;
        transition: all 0.3s;
    }

    .menu-item i {
        font-size: 22px;
        color: #4e73df;
        margin-bottom: 8px;
        display: block;
    }

    .menu-item.active,
    .menu-item:hover {
        background: #38b359dc;
        color: #fff;
    }

    .menu-item.active i,
    .menu-item:hover i {
        color: #fff;
    }

    @media (min-width: 768px) {
        .mobile-menu {
            display: none;
        }
    }
</style>

<div class="col-lg-3 mb-4">
    <div class="card profile-card">
        <div class="card-body text-center">
            {{-- Profile Section --}}
            <form id="profileImageForm" action="{{ url('update/profile') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="profile-image-container">
                    <img src="{{ asset($user->profile ?? 'public/backend/img/user.jpg') }}" class="profile-image"
                        id="profileImagePreview">
                    <label class="profile-upload-btn"><i class="fas fa-camera"></i>
                        <input type="file" name="profile" id="profileImageInput" accept="image/*">
                    </label>
                </div>
            </form>

            <h5 class="mt-3">{{ $user->name }}</h5>
            <p class="text-muted">{{ $user->phone }}</p>
            @if ($userPackages->count() > 0)
                <p>UserID <span class="text-success">#{{ $user->uid }}</span></p>
                <p class="text-success">Active Packages: {{ $userPackages->count() }}</p>


                @if ($user->referral_code)
                    <div class="referral-wrapper d-flex align-items-center position-relative">
                        <input type="text" id="referralCode" class="form-control form-control-sm me-2"
                            value="{{ $user->referral_code }}" readonly
                            style="max-width: 220px; cursor: pointer; background: #f8f9fa;">

                        <button type="button" id="copyButton" class="btn btn-outline-primary btn-sm position-relative"
                            onclick="copyReferralCode()">
                            <i class="fa fa-copy me-1"></i> <span>Copy</span>
                            <span id="copyTooltip"
                                class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-success"
                                style="display:none; transform: translate(-50%, -120%); font-size: 0.7rem;">
                                Copied!
                            </span>
                        </button>
                    </div>
                @endif

                <script>
                    function copyReferralCode() {
                        const input = document.getElementById('referralCode');
                        const copyButton = document.getElementById('copyButton');
                        const tooltip = document.getElementById('copyTooltip');

                        // Try using Clipboard API
                        if (navigator.clipboard && window.isSecureContext) {
                            navigator.clipboard.writeText(input.value).then(() => showCopied());
                        } else {
                            // Fallback method
                            input.select();
                            input.setSelectionRange(0, 99999);
                            try {
                                const success = document.execCommand('copy');
                                if (success) showCopied();
                                else alert('Failed to copy. Please copy manually.');
                            } catch (err) {
                                alert('Clipboard not supported. Please copy manually.');
                            }
                        }

                        function showCopied() {
                            // Change button text temporarily
                            const btnText = copyButton.querySelector('span');
                            btnText.textContent = 'Copied!';
                            copyButton.classList.replace('btn-outline-primary', 'btn-success');

                            // Show tooltip
                            tooltip.style.display = 'inline';
                            tooltip.style.opacity = '1';

                            // Reset after 1.5 seconds
                            setTimeout(() => {
                                btnText.textContent = 'Copy';
                                copyButton.classList.replace('btn-success', 'btn-outline-primary');
                                tooltip.style.display = 'none';
                            }, 1500);
                        }
                    }
                </script>

                <style>
                    .referral-wrapper input:focus {
                        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
                    }

                    #copyButton {
                        transition: all 0.2s ease;
                    }

                    #copyButton:active {
                        transform: scale(0.95);
                    }

                    #copyTooltip {
                        transition: opacity 0.3s ease;
                    }
                </style>

            @endif


            <hr>

            {{-- Sidebar Navigation --}}
            <div class="sidebar-nav d-none d-md-block" id="sidebarMenu">
                <a href="{{ url('user/dashboard') }}"
                    class="sidebar-link {{ Request::is('user/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>

                <a href="{{ url('user/reffer_member') }}"
                    class="sidebar-link {{ Request::is('user/reffer_member') ? 'active' : '' }}">
                    <i class="fas fa-user"></i> Referred Members
                </a>

                <a href="{{ route('withdraw.request') }}"
                    class="sidebar-link {{ Request::is('withdrawRequest') ? 'active' : '' }}">
                    <i class="fas fa-wallet"></i> Withdraw Request
                </a>

                <a href="{{ route('user.packages') }}"
                    class="sidebar-link {{ Request::is('user/packages') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> Your Packages
                </a>

                <a href="{{ route('user.withdraw.list', 1) }}"
                    class="sidebar-link {{ Request::is('resellerWithdraw/1') ? 'active' : '' }}">
                    <i class="fas fa-hand-holding-usd"></i> Approve Withdraw
                </a>

                <a href="{{ route('user.withdraw.list', 2) }}"
                    class="sidebar-link {{ Request::is('resellerWithdraw/2') ? 'active' : '' }}">
                    <i class="fa fa-ban" aria-hidden="true"></i>Rejected Withdraw
                </a>

                <a href="{{ route('reseller.statement') }}"
                    class="sidebar-link {{ Request::is('userStatement') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice-dollar"></i> Statement
                </a>

                <a href="{{ url('user/profile') }}"
                    class="sidebar-link {{ Request::is('user/profile') ? 'active' : '' }}">
                    <i class="fas fa-user-cog"></i> Manage Profile
                </a>

                <a href="{{ url('user/info') }}" class="sidebar-link {{ Request::is('user/info') ? 'active' : '' }}">
                    <i class="fas fa-lock"></i> Change Password
                </a>

                <a href="{{ route('user.inbox') }}" class="sidebar-link {{ Request::is('inbox') ? 'active' : '' }}">
                    <i class="fas fa-envelope"></i> Messages
                </a>

                <a href="{{ url('logout') }}" class="sidebar-link text-danger"
                    onclick="return confirm('Are you sure you want to logout?');">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>

            {{-- Mobile Icon Grid --}}
            <div class="mobile-menu d-md-none">
                <div class="menu-grid">
                    <a href="{{ url('user/dashboard') }}"
                        class="menu-item {{ Request::is('user/dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ url('user/reffer_member') }}"
                        class="menu-item {{ Request::is('user/reffer_member') ? 'active' : '' }}">
                        <i class="fas fa-user-friends"></i>
                        <span>Refers</span>
                    </a>

                    <a href="{{ route('withdraw.request') }}"
                        class="menu-item {{ Request::is('withdrawRequest') ? 'active' : '' }}">
                        <i class="fas fa-wallet"></i>
                        <span>Withdraw</span>
                    </a>

                    <a href="{{ route('user.packages') }}"
                        class="menu-item {{ Request::is('user/packages') ? 'active' : '' }}">
                        <i class="fas fa-box"></i>
                        <span>Packages</span>
                    </a>

                    <a href="{{ route('user.withdraw.list', 1) }}"
                        class="menu-item {{ Request::is('resellerWithdraw/1') ? 'active' : '' }}">
                        <i class="fas fa-hand-holding-usd"></i>
                        <span>Approve</span>
                    </a>

                    <a href="{{ route('user.withdraw.list', 2) }}"
                        class="menu-item {{ Request::is('resellerWithdraw/2') ? 'active' : '' }}">
                        <i class="fa fa-ban" aria-hidden="true"></i>
                        <span>Rejected</span>
                    </a>

                    <a href="{{ route('reseller.statement') }}"
                        class="menu-item {{ Request::is('userStatement') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <span>Statement</span>
                    </a>

                    <a href="{{ url('user/profile') }}"
                        class="menu-item {{ Request::is('user/profile') ? 'active' : '' }}">
                        <i class="fas fa-user-cog"></i>
                        <span>Profile</span>
                    </a>

                    <a href="{{ url('user/info') }}"
                        class="menu-item {{ Request::is('user/info') ? 'active' : '' }}">
                        <i class="fas fa-lock"></i>
                        <span>Password</span>
                    </a>

                    <a href="{{ route('user.inbox') }}"
                        class="menu-item {{ Request::is('inbox') ? 'active' : '' }}">
                        <i class="fas fa-envelope"></i>
                        <span>Inbox</span>
                    </a>

                    <a href="{{ url('logout') }}" onclick="return confirm('Logout now?')"
                        class="menu-item text-danger">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
