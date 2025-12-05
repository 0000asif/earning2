@php
$basicinfo = DB::table('basicinfos')->first();
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{ $basicinfo->meta_tittle ?? 'Digital Earning' }} | Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="zainiktheme">
    <meta name="description" content="Login to your account">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('uploads/setting/682eec1a6c4da.png') }}" type="image/png" sizes="16x16">

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('public/frontend/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="{{ asset('public/frontend/assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Custom styles -->
    <link href="{{ asset('public/frontend/assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('public/frontend/assets/css/responsive.css') }}" rel="stylesheet">

    <style>
        :root {
            --white-color: #fff;
            --theme-color: #007da3;
            --light-purple: rgba(117, 79, 254, 0.1);
            --heading-color: #001a69;
            --orange-color: #FC8068;
            --orange-deep: #FF3C16;
            --gray-color: #767588;
            --gray-color2: #929292;
            --disable-color: #B5B4BD;
            --color-green: #45C881;
            --color-light-green: rgba(69, 200, 129, 0.22);
            --color-yellow: #FFC014;
            --light-bg: #F9F8F6;
            --page-bg: #F8F6F0;
            --plyr-color-main: #007da3;
            --border-color: rgba(0, 0, 0, 0.07);
            --border-color2: rgba(0, 0, 0, 0.09);
            --body-font-family: 'Jost', sans-serif;
            --navbar-bg-color: #0081b0;
            --gradient-banner-bg: linear-gradient(to right, #ff00ff, #ff0000);
            --overlay-bg-opacity: 0;
            --gradient-overlay-bg: rgba(0, 0, 0, 0) !important;
            --footer-gradient-bg: linear-gradient(180deg, #000000, #000000);
        }

        .sign-up-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #8094b0;
            background: linear-gradient(94deg, rgba(128, 148, 176, 1) 0%, rgba(42, 219, 113, 1) 50%, rgba(70, 164, 179, 1) 100%);
        }

        .sign-up-left-content {
            background: url("{{ asset('public/frontend/assets/bgtech.jpg') }}") no-repeat center center;
            /* url('https://images.unsplash.com/photo-1517430816045-df4b7de11d1d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1351&q=80'); */
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .sign-up-left-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, var(--theme-color) 0%, transparent 100%);
            opacity: 0.3;
            z-index: 1;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 50px 30px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            width: 80%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            z-index: 2;
            animation: fadeIn 1.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .clock {
            font-size: 48px;
            font-weight: bold;
            color: #ffffff;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.7);
            margin-top: 20px;
            animation: floatText 3s ease-in-out infinite;
        }

        .welcome-text {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .feature-list {
            text-align: left;
            margin: 25px 0;
            width: 100%;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .feature-list li i {
            margin-right: 10px;
            color: #FFD700;
            font-size: 18px;
        }

        @keyframes floatText {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .sign-up-top-logo img {
            max-width: 150px;
            margin-bottom: 30px;
            filter: drop-shadow(0 2px 5px rgba(0, 0, 0, 0.3));
        }

        .sign-up-right-content {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: white;
            padding: 0 2rem;

        }

        .sign-in-form {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            animation: slideIn 1s ease-in-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .theme-btn {
            background: var(--theme-color);
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .theme-btn:hover {
            background: #006489;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 125, 163, 0.3);
        }

        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--theme-color);
            box-shadow: 0 0 0 0.2rem rgba(0, 125, 163, 0.25);
        }

        .pass-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #777;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .sign-up-left-content {
                min-height: 50vh;
            }

            .glass-effect {
                width: 90%;
                padding: 30px 20px;
            }

            .clock {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {
            .sign-up-left-content {
                min-height: 40vh;
            }


            .welcome-text {
                font-size: 20px;
            }

            .feature-list li {
                font-size: 14px;
            }
        }

        /* Animation for background elements */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1;
            overflow: hidden;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }

        .floating-element:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 20%;
            animation-delay: 0s;
            animation-duration: 20s;
        }

        .floating-element:nth-child(2) {
            width: 50px;
            height: 50px;
            top: 60%;
            left: 70%;
            animation-delay: 2s;
            animation-duration: 15s;
        }

        .floating-element:nth-child(3) {
            width: 70px;
            height: 70px;
            top: 70%;
            left: 30%;
            animation-delay: 4s;
            animation-duration: 18s;
        }

        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.7;
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
                opacity: 0.9;
            }

            100% {
                transform: translateY(0) rotate(360deg);
                opacity: 0.7;
            }
        }
    </style>
</head>

<body>


    <!-- Pre Loader -->
    <div id="preloader">
        <div id="preloader_status">
            <img src="{{ asset($basicinfo->logo) }}" alt="Loading..." />
        </div>
    </div>

    <!-- Login Section -->
    <section class="sign-up-page p-0">
        <div class="container-fluid p-0">
            <div class="row w-100 m-0">
                <div class="col-md-3"></div>

                <div class="col-md-6 p-0">
                    <div class="sign-up-right-content p-5">
                        <form method="POST" action="{{ url('login') }}" class="sign-in-form">
                            @csrf
                            <div class="text-center mb-4">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset($basicinfo->logo) }}" alt="Logo" width="120" class="mb-3">
                                </a>
                                <h3 class="mb-1">Sign In to Your Account</h3>
                                <p class="text-muted">Enter your credentials to access your account</p>

                            </div>
                            @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            {{-- <div class="row mb-4">
                                <div class="col-12">
                                    <label class="form-label" style="color:#d4af37">Email</label>
                                    <input type="text" name="email" value="{{ old('email') }}"
                                        class="form-control email" placeholder="Enter your email" required autofocus>
                                </div>
                            </div> --}}

                            <div class="row mb-4">
                                <div class="col-12">
                                    <label class="form-label" style="color:#d4af37">Phone Number</label>
                                    <input type="phone" name="phone" value="{{ old('phone') }}"
                                        class="form-control email" placeholder="Enter your Phone Number" required>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-12">
                                    <label class="form-label" style="color:#d4af37">Password</label>
                                    <div class="form-group mb-0 position-relative">
                                        <input class="form-control password" name="password"
                                            placeholder="Enter your password" type="password" required>
                                        <span class="toggle cursor fas fa-eye pass-icon"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-12 d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                        <label class="form-check-label" for="remember" style="color:#d4af37">Remember
                                            me</label>
                                    </div>
                                    <a href="{{ route('password.request') }}" class="text-decoration-none"
                                        style="color:#d4af37">Forgot
                                        Password?</a>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-12">
                                    <button type="submit" class="theme-btn theme-button1 theme-button3 w-100 py-3"
                                        style="color: #d4af37 !important;">
                                        <i class="fas fa-sign-in-alt me-2"></i> <span
                                            style="color: #d4af37 !important;">Sign In</span>
                                    </button>
                                </div>
                            </div>


                            <div class="text-center">
                                <p class="mb-0">
                                    Don't have an account?
                                    <a href="{{ url('register') }}" class="text-decoration-none fw-bold">Sign up
                                        here</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-3"></div>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="{{ asset('public/frontend/assets/vendor/jquery/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/frontend-custom.js') }}"></script>

    <script>
        // Update clock
        function updateClock() {
            const now = new Date();
            let hours = now.getHours();
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const ampm = hours >= 12 ? 'PM' : 'AM';

            // Convert 24-hour to 12-hour format
            hours = hours % 12;
            hours = hours ? hours : 12; // If 0, make it 12
            hours = String(hours).padStart(2, '0');

            document.getElementById('clock').innerText = `${hours}:${minutes}:${seconds} ${ampm}`;
        }

        setInterval(updateClock, 1000);
        updateClock(); // Initial call

        // Toggle password visibility
        document.querySelector('.pass-icon').addEventListener('click', function() {
            const passwordInput = document.querySelector('.password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });

        // Remove preloader when page loads
        window.addEventListener('load', function() {
            document.getElementById('preloader').style.display = 'none';
        });

        // Add subtle animation to form elements on focus
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });

            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
    </script>
</body>

</html>