<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Isolutions')</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f9fc;
        }

        /* NAVBAR MODERN */
        .navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            padding: 14px 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999;
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(220, 38, 38, 0.1);
        }

        .navbar.scrolled {
            box-shadow: 0 10px 30px rgba(220, 38, 38, 0.15);
            background: rgba(255, 255, 255, 0.95);
        }

        /* BRAND */
        .navbar-brand span {
            font-weight: 700;
            font-size: 18px;
            background: linear-gradient(90deg, #dc2626, #b91c1c);
            -webkit-text-fill-color: transparent;
        }

        /* NAV LINK MODERN */
        .nav-link {
            font-size: 14px;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 999px;
            color: #111827 !important;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            background: linear-gradient(90deg, #dc2626, #ef4444);
            color: #fff !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.25);
        }

        .nav-link.active {
            background: linear-gradient(90deg, #dc2626, #b91c1c);
            color: #fff !important;
            box-shadow: 0 8px 20px rgba(185, 28, 28, 0.3);
        }

        /* BUTTON TOGGLER */
        .navbar-toggler {
            border: none;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* PAGE CONTENT */
        .page-content {
            padding-top: 90px;
        }

        .footer {
            background: linear-gradient(135deg, #880000, #880000);
            color: #d1d5db;
            padding: 60px 0 20px;
            margin-top: 60px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px;
        }

        .brand-title {
            font-size: 18px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .brand-desc {
            font-size: 13px;
            color: #f1f6ff;
            line-height: 1.6;
            max-width: 320px;
        }

        .footer-logo {
            max-height: 80px;
            margin-bottom: 12px;
            filter: brightness(0) invert(1);

        }

        .footer-title {
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .footer-links,
        .footer-contact {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 8px;
        }

        .footer-links a {
            text-decoration: none;
            color: #e7effd;
            font-size: 13px;
            transition: 0.2s;
        }

        .footer-links a:hover {
            color: #ffffff;
            padding-left: 4px;
        }

        .footer-contact li {
            font-size: 13px;
            margin-bottom: 8px;
            color: #e0eaf9;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: 40px;
            padding-top: 15px;
            text-align: center;
            font-size: 12px;
            color: #ffffff;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <!-- BRAND -->
            <a href="/" class="navbar-brand d-flex align-items-center">
                <img src="{{ asset('images/logo-kyla.png') }}" style="height:60px;">
            </a>

            <!-- TOGGLER -->
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- MENU -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">

                    <li class="nav-item">
                        <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/about" class="nav-link {{ request()->is('about') ? 'active' : '' }}">
                            About
                        </a>
                    </li>

                      <li class="nav-item">
                        <a href="/our-services" class="nav-link {{ request()->is('our-service') ? 'active' : '' }}">
                            Our Services
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/artikel" class="nav-link {{ request()->is('artikel*') ? 'active' : '' }}">
                            Artikel
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/contact" class="nav-link {{ request()->is('contact') ? 'active' : '' }}">
                            Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/login" class="nav-link {{ request()->is('login') ? 'active' : '' }}">
                            Admin
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <main>
        <div class="page-content">
            @yield('content')
        </div>
    </main>

    <footer class="footer">

        <div class="container">

            <div class="footer-grid">

                <!-- BRAND -->
                <div>
                    <img src="{{ asset('images/logo-kyla.png') }}" alt="iSolutions" class="footer-logo">
                    <p class="brand-desc">
                        Modern manpower and HR platform helping companies manage recruitment,
                        staffing, and workforce efficiency in the digital era.
                    </p>
                </div>

                <!-- LINKS -->
                <div>
                    <h6 class="footer-title">Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">Articles</a></li>
                        <li><a href="#">Services</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>

                <!-- CONTACT -->
                <div>
                    <h6 class="footer-title">Contact</h6>
                    <ul class="footer-contact">
                        <li>Email: support@hrsolutions.id</li>
                        <li>Phone: +62 800 123 456</li>
                        <li>Jakarta, Indonesia</li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>© 2026 HR Workforce Platform. All rights reserved.</p>
            </div>

        </div>

    </footer>

    <script>
        window.addEventListener('scroll', function() {
            let navbar = document.querySelector('.navbar');
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });
    </script>
</body>

</html>