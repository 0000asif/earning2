@php
$basicinfo = DB::table('basicinfos')->first();
// dd($basicinfo);
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $basicinfo->meta_tittle ?? 'Digital Earning' }}
        @yield('title')
    </title>

    <link rel="icon" href="{{ asset($basicinfo->favicon ?? '') }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --secondary: #8b5cf6;
            --accent: #ec4899;
            --dark: #1e293b;
            --light: #f8fafc;
            --success: #10b981;
            --gray: #64748b;
            --light-gray: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            color: #334155;
            line-height: 1.6;
            background: #f8fafc;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            color: var(--dark);
        }

        /* Header Styles */
        .header {
            background: linear-gradient(120deg, #4f46e5, #7c3aed);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: white !important;
            display: flex;
            align-items: center;
        }

        .navbar-brand i {
            margin-right: 10px;
            font-size: 2rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            padding: 8px 15px !important;
            margin: 0 5px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white !important;
            background: rgba(255, 255, 255, 0.15);
        }

        .navbar-toggler {
            border: none;
            color: white !important;
        }

        .btn-header {
            background: white;
            color: var(--primary);
            border-radius: 50px;
            padding: 8px 22px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-header1 {
            background: white;
            color: var(--primary);
            border-radius: 20px;
            padding: 8px 22px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary {
            background-color: transparent;
            border: none;
            color: #fff;
            /* or your theme color */
        }

        .btn-header:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-header1:hover {
            transform: translateY(-2px);
            background: #2563eb;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Banner Styles */
        .banner {
            background: linear-gradient(120deg, #4f46e5, #7c3aed);
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.5;
        }

        .banner-content {
            position: relative;
            z-index: 2;
        }

        .banner-title {
            font-size: 3.2rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .banner-text {
            font-size: 1.2rem;
            margin-bottom: 30px;
            max-width: 600px;
        }

        .banner-btn {
            background: white;
            color: var(--primary);
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        }

        .banner-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .banner-image {
            position: relative;
            z-index: 2;
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0px);
            }
        }



        /* feature section desin   */
        .features {
            padding: 80px 0;
            background: #f3f4f6;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .feature-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.07);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            height: 100%;
            border: 1px solid var(--light-gray);
        }

        .feature-card:hover {
            transform: translateY(8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;

        }

        .feature-title {
            font-size: 1.3rem;
            margin-bottom: 15px;
        }

        .feature-text {
            font-size: 1rem;
            color: var(--gray);
        }


        /* company info section  */
        .company-info {
            padding: 80px 0;
            background: var(--light);
        }

        .company-content {
            margin-bottom: 30px;
        }

        .company-title {
            font-size: 2.2rem;
            margin-bottom: 20px;
        }

        .company-text {
            font-size: 1.1rem;
            margin-bottom: 20px;
            color: var(--gray);
        }

        .company-image {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .company-image img {
            width: 100%;
            height: auto;
            display: block;
        }



        /* Courses Section */
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            position: relative;
            display: inline-block;
            padding-bottom: 15px;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .course-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.07);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            height: 100%;
        }

        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        }

        .course-img {
            height: 200px;
            overflow: hidden;
        }

        .course-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .course-card:hover .course-img img {
            transform: scale(1.05);
        }

        .course-content {
            padding: 20px;
        }

        .course-title {
            font-size: 1.3rem;
            margin-bottom: 12px;
        }

        .course-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .course-price {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.2rem;
        }

        .course-btn {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .course-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Footer */
        .footer {
            background: var(--dark);
            color: #cbd5e1;
            padding: 70px 0 20px;
        }

        .footer-title {
            color: white;
            font-size: 1.3rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--primary);
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .footer-social {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .footer-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid #334155;
            padding-top: 20px;
            margin-top: 50px;
            text-align: center;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .banner-title {
                font-size: 2.5rem;
            }

            .banner-text {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 768px) {
            .banner {
                padding: 60px 0;
            }

            .banner-title {
                font-size: 2rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .ad-card {
                padding: 20px;
            }

            .ad-card h3 {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1.5rem;
            }

            .banner-title {
                font-size: 1.8rem;
            }

            .banner-btn {
                padding: 12px 25px;
            }

            .section-title h2 {
                font-size: 1.8rem;
            }
        }

        /* dropdown section */
        .dropdown-menu {
            background: #88B42D;
            border: none;
            border-radius: 4px;
        }

        .dropdown-item {
            background: #88B42D;
            color: #fff;
            transition: background-color 0.2s ease-in-out;
        }

        .dropdown-item:hover,
        .dropdown-item:focus {
            background: #6F9324;
            color: #fff;
        }
    </style>

    {!! App\Models\Basicinfo::first()->facebook_pixel !!}
    {!! App\Models\Basicinfo::first()->google_analytics !!}
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-dark">
                <div class="container-fluid">
                    {{-- <a class="navbar-brand" href="{{ url('/') }}">
                        <i class="fas fa-graduation-cap"></i> Earning Digital
                    </a> --}}
                    <a href="{{ url('/') }}" id="logoimage">
                        <img src="{{ asset($basicinfo->logo) }}" alt="" id="logosm"
                            style="width:100%; height:60px; object-fit: contain;">
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto me-auto">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                                    href="{{ url('/') }}">Home</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('blogs') ? 'active' : '' }}"
                                    href="{{ route('blogs') }}">Blogs</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('venture/about_us') ? 'active' : '' }}"
                                    href="{{ url('venture/about_us') }}">About</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('venture/contact_us') ? 'active' : '' }}"
                                    href="{{ url('venture/contact_us') }}">Contact</a>
                            </li>
                        </ul>

                        <div class="d-flex align-items-center">
                            @guest
                            <a href="{{ route('login') }}" class="btn btn-header me-2">Login</a>
                            <a href="{{ route('registerview') }}" class="btn btn-header me-2">Register</a>
                            <a href="{{ route('admin.login') }}" class="btn btn-header me-2">Admin Login</a>
                            @else
                            <a href="{{ url('user/dashboard') }}" class="btn btn-header me-2">Dashboard</a>
                            <a href="{{ route('logout') }}" class="btn btn-header me-2 text-danger"
                                onclick="return confirm('Are you sure you want to logout?');">Logout</a>
                            @endguest


                        </div>
                    </div>

                </div>
            </nav>
        </div>
    </header>


    <!-- Body -->
    <div class="body-content" id="top-banner-and-menu">
        {{-- //main content --}}
        @yield('maincontent')
        {{-- //main content End --}}
    </div>
    <!-- Body end -->



    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <h3 class="footer-title">{{ $basicinfo->meta_tittle }}</h3>
                    {{-- <h3 class="footer-title">
                        <a href="{{ url('/') }}" id="logoimage">
                            <img src="{{ asset($basicinfo->logo) }}" alt="" id="logosm"
                                style="width:58%; height:60px; object-fit: contain;">
                    </h3> --}}
                    <p>Learn high-income digital skills from industry experts and transform your career and financial
                        future.</p>
                    <div class="footer-social">
                        <a href="{{ $basicinfo->facebook }}" target="_blank" class="me-2"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="{{ $basicinfo->youtube }}" target="_blank" class="me-2"><i
                                class="fab fa-youtube"></i></a>
                        <a href="{{ $basicinfo->linkedin }}" target="_blank" class="me-2"><i
                                class="fab fa-linkedin-in"></i></a>
                        <a href="{{ $basicinfo->twitter }}" target="_blank" class="me-2"><i
                                class="fab fa-twitter"></i></a>
                        <a href="{{ $basicinfo->pinterest }}" target="_blank" class="me-2"><i
                                class="fab fa-pinterest"></i></a>
                    </div>
                </div>

                <div class="col-md-4 col-lg-2 mb-5 mb-md-0">
                    <h3 class="footer-title">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="{{ route('blogs') }}">Blogs</a></li>
                        <li><a href="{{ url('venture/about_us') }}">About Us</a></li>
                        <li><a href="{{ url('venture/contact_us') }}">Contact</a></li>
                    </ul>
                </div>

                <div class="col-md-4 col-lg-3 mb-5 mb-md-0">
                    <h3 class="footer-title">Certificate</h3>
                    <a href="{{ asset($basicinfo->og_images) }}"><img src="{{ asset($basicinfo->og_images) }}"
                            height="100" width="150" class="img-fluid " alt="cirtificate"></a>
                </div>

                <div class="col-md-4 col-lg-3">
                    <h3 class="footer-title">Contact Info</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i>
                            {{ $basicinfo->address ?? 'No address available' }}</li>
                        <li><i class="fas fa-phone me-2"></i> {{ $basicinfo->phone_one ?? 'No phone available' }}</li>
                        <li><i class="fas fa-envelope me-2"></i> {{ $basicinfo->email ?? 'No email available' }}</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ $basicinfo->copyright ?? '' }}. All Rights Reserved. | Design & Developed by |<a
                        href="{{ url('/homepolicy?type=privacy_policy') }}">Privacy Policy</a> | <a
                        href="{{ url('/homepolicy?type=terms_codition') }}">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>