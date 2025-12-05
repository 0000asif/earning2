<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-secondary navbar-dark">


        {{-- Logo --}}
        <a href="{{ url('/admin/dashboard') }}" class="navbar-brand mx-4 mb-3">
            <img src="{{ asset(\App\Models\Basicinfo::first()->logo ?? 'public/backend/img/logo.png') }}" alt="logo"
                style="width: 100%">
            <img src="{{ asset(\App\Models\Basicinfo::first()->logo ?? 'public/backend/img/logo.png') }}" alt="logo"
                style="width: 100%">
        </a>

        {{-- Profile --}}
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                <img class="rounded-circle"
                    src="{{ asset(Auth::guard('admin')->user()->profile ?? 'public/backend/img/user.jpg') }}"
                    alt="" style="width: 40px; height: 40px;">
                <div
                    class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1">
                </div>
            </div>
            <div class="ms-3">
                <h6 class="mb-0">{{ Auth::guard('admin')->user()->name }}</h6>
                <span>{{ ucfirst(Auth::guard('admin')->user()->roles->first()->name ?? 'Admin') }}</span>
                <span>{{ ucfirst(Auth::guard('admin')->user()->roles->first()->name ?? 'Admin') }}</span>
            </div>
        </div>

        {{-- Navigation --}}
        {{-- Navigation --}}
        <div class="navbar-nav w-100">

            @can('dashboard.view')
                <a href="{{ url('/admin/dashboard') }}"
                    class="nav-item nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <a href="{{ url('/admin/dashboard') }}"
                        class="nav-item nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <i class="fa fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                @endcan

                {{-- Admins --}}
                @canany(['admin.create', 'admin.view', 'role.view'])
                    @canany(['admin.create', 'admin.view', 'role.view'])
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fa fa-users-cog me-2"></i>Moderators
                            </a>
                            <div class="dropdown-menu bg-transparent border-0">

                                @can('admin.view')
                                    <a href="{{ route('admin.admins.index') }}" class="dropdown-item">Moderator List</a>
                                @endcan
                            </div>
                        </div>
                    @endcanany

                    {{-- Users --}}
                    @can('user.view')
                        {{-- Users --}}
                        @can('user.view')
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i
                                        class="fa fa-users me-2"></i>Users</a>
                                class="fa fa-users me-2"></i>Users
                        </a>
                        <div class="dropdown-menu bg-transparent border-0">
                            @can('user.create')
                                <a href="{{ route('admin.users.create') }}" class="dropdown-item">Create User</a>
                                @can('user.create')
                                    <a href="{{ route('admin.users.create') }}" class="dropdown-item">Create User</a>
                                @endcan
                                <a href="{{ route('admin.users.index') }}" class="dropdown-item">User List</a>
                                <a href="{{ route('admin.users.index') }}" class="dropdown-item">User List</a>
                            </div>
                        </div>
                    @endcan

                    {{-- Referral --}}
                    @can('referral.view')
                        {{-- Referral --}}
                        @can('referral.view')
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i
                                        class="fa fa-link me-2"></i>Referral</a>
                                class="fa fa-link me-2"></i>Referral</a>
                                <div class="dropdown-menu bg-transparent border-0">
                                    <a href="{{ route('referral.list') }}" class="dropdown-item">Referral List</a>
                                    <a href="{{ route('lavel.member') }}" class="dropdown-item">User Levels</a>
                                    <a href="{{ route('referral.list') }}" class="dropdown-item">Referral List</a>
                                    <a href="{{ route('lavel.member') }}" class="dropdown-item">User Levels</a>
                                </div>
                            </div>
                        @endcan

                        {{-- Packages --}}
                        @can('package.view')
                            {{-- Packages --}}
                            @can('package.view')
                                <div class="nav-item dropdown">
                                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i
                                            class="fa fa-box me-2"></i>Packages</a>
                                    class="fa fa-box me-2"></i>Packages</a>
                                    <div class="dropdown-menu bg-transparent border-0">
                                        @can('package.create')
                                            <a href="{{ route('packages.create') }}" class="dropdown-item">Create Package</a>
                                            @can('package.create')
                                                <a href="{{ route('packages.create') }}" class="dropdown-item">Create Package</a>
                                            @endcan
                                            <a href="{{ route('packages.index') }}" class="dropdown-item">Packages List</a>
                                            <a href="{{ route('packages.index') }}" class="dropdown-item">Packages List</a>
                                        </div>
                                    </div>
                                @endcan

                                {{-- Purchase Packages --}}
                                @can('purchase.view')


                                    <div class="nav-item dropdown">
                                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"> <i
                                                class="fa fa-shopping-cart me-2"></i>Purchase Packages</a>
                                        <div class="dropdown-menu bg-transparent border-0">

                                            <a href="{{ route('purchasepackages.index') }}" class="dropdown-item">Purchase Packages</a>
                                        </div>
                                    </div>


                                @endcan

                                {{-- Withdraw --}}
                                    {{-- Withdraw --}}
                                    @can('withdraw.pending')
                                        <div class="nav-item dropdown">
                                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fa fa-wallet me-2"></i>Withdraw
                                                <i class="fa fa-wallet me-2"></i>Withdraw
                                            </a>
                                            <div class="dropdown-menu bg-transparent border-0">
                                                @can('withdraw.pending')
                                                    @can('withdraw.pending')
                                                        <a href="{{ route('withdraw.list', 0) }}" class="dropdown-item">Pending</a>
                                                    @endcan
                                                    @can('withdraw.approve')
                                                    @endcan
                                                    @can('withdraw.approve')
                                                        <a href="{{ route('withdraw.list', 1) }}" class="dropdown-item">Approved</a>
                                                    @endcan
                                                    @can('withdraw.reject')
                                                    @endcan
                                                    @can('withdraw.reject')
                                                        <a href="{{ route('withdraw.list', 2) }}" class="dropdown-item">Rejected</a>
                                                    @endcan
                                                    @can('withdraw.all')
                                                        <a href="{{ route('allwithdraw.list') }}" class="dropdown-item">All Withdraws</a>
                                                    @endcan
                                                @endcan
                                                @can('withdraw.all')
                                                    <a href="{{ route('allwithdraw.list') }}" class="dropdown-item">All Withdraws</a>
                                                @endcan
                                            </div>
                                        </div>
                                    @endcan

                                {{-- Transactions --}}
                                @can('transaction.view')
                                    {{-- Transactions --}}
                                    @can('transaction.view')
                                        <div class="nav-item dropdown">
                                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fa fa-exchange-alt me-2"></i>Transactions
                                                <i class="fa fa-exchange-alt me-2"></i>Transactions
                                            </a>
                                            <div class="dropdown-menu bg-transparent border-0">
                                                <a href="{{ route('admin.transaction') }}" class="dropdown-item">Admin Transactions</a>
                                                <a href="{{ route('admin.all_transactions', 1) }}" class="dropdown-item">All Transactions</a>
                                                <a href="{{ route('admin.transaction') }}" class="dropdown-item">Admin Transactions</a>
                                                <a href="{{ route('admin.all_transactions', 1) }}" class="dropdown-item">All Transactions</a>
                                            </div>
                                        </div>
                                    @endcan

                                    {{-- Bonus --}}
                                    @can('bonus.view')
                                        <div class="nav-item dropdown">
                                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i
                                                    class="fa fa-gift me-2"></i>Bonus</a>
                                            <div class="dropdown-menu bg-transparent border-0">
                                                <a href="{{ route('bonus.give') }}" class="dropdown-item">Give Bonus</a>
                                                <a href="{{ route('bonus.cut') }}" class="dropdown-item">Cut Bonus</a>
                                            </div>
                                        </div>
                                    @endcan

                                    {{-- Notice --}}
                                @endcan

                                {{-- Bonus --}}
                                @can('bonus.view')
                                    <div class="nav-item dropdown">
                                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i
                                                class="fa fa-gift me-2"></i>Bonus</a>
                                        <div class="dropdown-menu bg-transparent border-0">
                                            <a href="{{ route('bonus.give') }}" class="dropdown-item">Give Bonus</a>
                                            <a href="{{ route('bonus.cut') }}" class="dropdown-item">Cut Bonus</a>
                                        </div>
                                    </div>
                                @endcan

                                {{-- Notice --}}
                                @can('notice.view')
                                    <div class="nav-item dropdown">
                                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i
                                                class="fa fa-bullhorn me-2"></i>Notice</a>
                                        <div class="dropdown-menu bg-transparent border-0">
                                            <a href="{{ route('admin.bannar.index') }}" class="dropdown-item">All Notices</a>
                                            @can('notice.create')
                                                <a href="{{ route('admin.bannar.create') }}" class="dropdown-item">Add Notice</a>
                                            @endcan
                                        </div>
                                    </div>
                                @endcan

                                {{-- Blog --}}
                                @can('blog.view')
                                    <div class="nav-item dropdown">
                                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i
                                                class="fa fa-blog me-2"></i>Blog</a>
                                        <div class="dropdown-menu bg-transparent border-0">
                                            <a href="{{ route('admin.blog.index') }}" class="dropdown-item">All Blogs</a>
                                            @can('blog.create')
                                                <a href="{{ route('admin.blog.create') }}" class="dropdown-item">Add Blog</a>
                                            @endcan
                                        </div>
                                    </div>
                                @endcan

                                {{-- Pages --}}
                                @can('page.view')
                                    @can('page.view')
                                        <div class="nav-item dropdown">
                                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="far fa-file-alt me-2"></i>Pages
                                            </a>
                                            <div class="dropdown-menu bg-transparent border-0">
                                                <a href="{{ url('admin/information/about_us') }}" class="dropdown-item">About Us</a>
                                                <a href="{{ url('admin/information/contact_us') }}" class="dropdown-item">Contact Us</a>
                                                <a href="{{ url('admin/information/terms_codition') }}" class="dropdown-item">Terms & Conditions</a>
                                                <a href="{{ url('admin/information/privacy_policy') }}" class="dropdown-item">Privacy Policy</a>
                                                <a href="{{ url('admin/information/terms_codition') }}" class="dropdown-item">Terms & Conditions</a>
                                                <a href="{{ url('admin/information/privacy_policy') }}" class="dropdown-item">Privacy Policy</a>
                                            </div>
                                        </div>
                                    @endcan
                                @endcan

                                {{-- Messages --}}
                                @can('message.view')
                                    <a href="{{ route('admin.messages.index') }}" class="nav-item nav-link">
                                        <i class="fab fa-facebook-messenger me-2"></i>Messages
                                    </a>
                                @endcan

                                {{-- Settings --}}
                                {{-- Messages --}}
                                @can('message.view')
                                    <a href="{{ route('admin.messages.index') }}" class="nav-item nav-link">
                                        <i class="fab fa-facebook-messenger me-2"></i>Messages
                                    </a>
                                @endcan

                                {{-- Settings --}}
                                @role('superadmin')
                                    <div class="nav-item dropdown">
                                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                            <i class="fas fa-cogs me-2"></i>Web Settings
                                            <i class="fas fa-cogs me-2"></i>Web Settings
                                        </a>
                                        <div class="dropdown-menu bg-transparent border-0">
                                            <a href="{{ route('admin.basicinfos.index') }}" class="dropdown-item">Basic Info</a>
                                            <a href="{{ route('admin.settings.edit') }}" class="dropdown-item">Update Settings</a>
                                            <a href="{{ route('admin.settings.edit') }}" class="dropdown-item">Update Settings</a>
                                        </div>
                                    </div>
                                @endrole
                        </div>
                        </nav>
                        </div>
