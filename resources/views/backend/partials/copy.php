{{-- resources/views/backend/layouts/sidebar.blade.php --}}
<div class="sidebar pe-4 pb-3">
  <nav class="navbar bg-secondary navbar-dark">
    {{-- Logo --}}
    <a href="{{ url('/admin/dashboard') }}" class="navbar-brand mx-4 mb-3">
      <h3 class="text-primary">
        <img src="{{ asset(\App\Models\Basicinfo::first()->logo ?? 'public/backend/img/logo.png') }}" alt="logo"
          style="width:100%">
      </h3>
    </a>

    {{-- Profile Info --}}
    <div class="d-flex align-items-center ms-4 mb-4">
      <div class="position-relative">
        <img class="rounded-circle"
          src="{{ asset(Auth::guard('admin')->user()->profile ?? 'public/backend/img/user.jpg') }}" alt="profile"
          style="width: 40px; height: 40px;">
        <div class="bg-success rounded-circle border border-2 border-white 
                            position-absolute end-0 bottom-0 p-1">
        </div>
      </div>
      <div class="ms-3">
        <h6 class="mb-0">{{ Auth::guard('admin')->user()->name }}</h6>
        <span>{{ implode(', ', Auth::guard('admin')->user()->getRoleNames()->toArray()) }}</span>
      </div>
    </div>

    {{-- Sidebar Menu --}}
    <div class="navbar-nav w-100">

      {{-- Dashboard --}}
      <a href="{{ url('/admin/dashboard') }}"
        class="nav-item nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
        <i class="fa fa-tachometer-alt me-2"></i>Dashboard
      </a>

      {{-- Admins --}}
      @can('manage admins')
      <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <i class="fa fa-users-cog me-2"></i>Admins
        </a>
        <div class="dropdown-menu bg-transparent border-0">
          <a href="{{ route('admin.roles.index') }}" class="dropdown-item">Roles & Permissions</a>
          <a href="{{ route('admin.admins.index') }}" class="dropdown-item">Admins</a>
        </div>
      </div>
      @endcan

      {{-- Users --}}
      @can('manage users')
      <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <i class="fa fa-users me-2"></i>Users
        </a>
        <div class="dropdown-menu bg-transparent border-0">
          <a href="{{ route('admin.userroles.index') }}" class="dropdown-item">Roles & Permissions</a>
          <a href="{{ route('admin.users.index') }}" class="dropdown-item">Users</a>
        </div>
      </div>
      @endcan

      {{-- Senior Leader --}}
      @can('manage leaders')
      <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <i class="fa fa-user-tie me-2"></i>Senior Leader
        </a>
        <div class="dropdown-menu bg-transparent border-0">
          <a href="{{ route('senior_leaders.create') }}" class="dropdown-item">Create Leader</a>
          <a href="{{ route('senior_leaders.index') }}" class="dropdown-item">Leaders List</a>
        </div>
      </div>
      @endcan

      {{-- Trainers --}}
      @can('manage trainers')
      <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <i class="fa fa-chalkboard-teacher me-2"></i>Trainers
        </a>
        <div class="dropdown-menu bg-transparent border-0">
          <a href="{{ route('trainers.create') }}" class="dropdown-item">Create Trainer</a>
          <a href="{{ route('trainers.index') }}" class="dropdown-item">Trainers List</a>
        </div>
      </div>
      @endcan

      {{-- Team Leaders --}}
      @can('manage team leaders')
      <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <i class="fa fa-users me-2"></i>Team Leaders
        </a>
        <div class="dropdown-menu bg-transparent border-0">
          <a href="{{ route('team_leaders.create') }}" class="dropdown-item">Create Leader</a>
          <a href="{{ route('team_leaders.index') }}" class="dropdown-item">Leaders List</a>
        </div>
      </div>
      @endcan

      {{-- Team Members --}}
      @can('manage members')
      <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <i class="fa fa-user-friends me-2"></i>Team Members
        </a>
        <div class="dropdown-menu bg-transparent border-0">
          <a href="{{ route('team_members.create') }}" class="dropdown-item">Create Member</a>
          <a href="{{ route('team_members.index') }}" class="dropdown-item">Members List</a>
          <a href="{{ route('member.tokens') }}" class="dropdown-item">Members Tokens</a>
        </div>
      </div>
      @endcan

      {{-- Commission --}}
      @can('manage commission')
      <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <i class="fa fa-money-bill me-2"></i>Commission
        </a>
        <div class="dropdown-menu bg-transparent border-0">
          <a href="{{ route('member.commission') }}" class="dropdown-item">Members List</a>
          <a href="{{ route('transactions.index') }}" class="dropdown-item">Transactions</a>
        </div>
      </div>
      @endcan

      {{-- Withdraw --}}
      @can('manage withdraws')
      <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <i class="fa fa-wallet me-2"></i>Withdraw Request
        </a>
        <div class="dropdown-menu bg-transparent border-0">
          <a href="{{ route('withdraw.list', 0) }}" class="dropdown-item">Pending</a>
          <a href="{{ route('withdraw.list', 1) }}" class="dropdown-item">Approved</a>
          <a href="{{ route('withdraw.list', 2) }}" class="dropdown-item">Rejected</a>
        </div>
      </div>
      @endcan

      {{-- Products --}}
      @can('manage products')
      <a href="{{ route('admin.products.index') }}"
        class="nav-item nav-link {{ request()->is('admin/products*') ? 'active' : '' }}">
        <i class="fa fa-box me-2"></i>Products
      </a>
      @endcan

      {{-- Orders --}}
      @can('manage orders')
      <a href="{{ url('order/dashboard') }}" class="nav-item nav-link {{ request()->is('order/*') ? 'active' : '' }}">
        <i class="fa fa-shopping-cart me-2"></i>Order Panel
      </a>
      @endcan

      {{-- Pages --}}
      @can('manage pages')
      <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <i class="fa fa-file-alt me-2"></i>Pages
        </a>
        <div class="dropdown-menu bg-transparent border-0">
          <a href="{{ url('admin/information/about_us') }}" class="dropdown-item">About Us</a>
          <a href="{{ url('admin/information/contact_us') }}" class="dropdown-item">Contact Us</a>
          <a href="{{ url('admin/information/terms_codition') }}" class="dropdown-item">Terms &
            Conditions</a>
          <a href="{{ url('admin/information/shipping_guide') }}" class="dropdown-item">Shipping Guide</a>
          <a href="{{ url('admin/information/investor_relation') }}" class="dropdown-item">Investor
            Relation</a>
          <a href="{{ url('admin/information/company') }}" class="dropdown-item">Company</a>
          <a href="{{ url('admin/information/customer_service') }}" class="dropdown-item">Customer
            Service</a>
          <a href="{{ url('admin/information/help_center') }}" class="dropdown-item">Help Center</a>
          <a href="{{ url('admin/information/faq') }}" class="dropdown-item">FAQ</a>
        </div>
      </div>
      @endcan

      {{-- Web Settings --}}
      @can('manage settings')
      <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <i class="fas fa-cog fa-spin me-2"></i>Web Settings
        </a>
        <div class="dropdown-menu bg-transparent border-0">
          <a href="{{ route('admin.servicepackages.index') }}" class="dropdown-item">Service Package</a>
          <a href="{{ route('admin.basicinfos.index') }}" class="dropdown-item">Basic Info</a>
          <a href="{{ route('admin.paymenticons.index') }}" class="dropdown-item">Payment Icon</a>
          <a href="{{ url('/policy') }}?type=privacy_policy" class="dropdown-item">Privacy Policy</a>
          <a href="{{ url('/policy') }}?type=return_policy" class="dropdown-item">Return Policy</a>
          <a href="{{ url('/policy') }}?type=shipping" class="dropdown-item">Shipping</a>
          <a href="{{ url('/policy') }}?type=terms_conditions" class="dropdown-item">Terms & Conditions</a>
          <a href="{{ url('/policy') }}?type=cancle_policy" class="dropdown-item">Cancel Policy</a>
          <a href="{{ url('/policy') }}?type=refund_policy" class="dropdown-item">Refund Policy</a>
        </div>
      </div>
      @endcan

      {{-- Support --}}
      <a href="https://m.me/official.elitedesign" class="nav-item nav-link">
        <i class="fab fa-facebook-messenger me-2"></i>Get Support
      </a>
    </div>
  </nav>
</div>