<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LAD Enterprises OPC - Solar Power Systems, CCTV, Deep Well Drilling, Glass & Aluminum in Batangas, Philippines">
    <title>@yield('title', 'LAD Enterprises OPC – Power, Innovation & Sustainability')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- AOS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @yield('head')
</head>
<body>

    <!-- ══════════════ CURSOR ══════════════ -->
    <div class="cursor-dot" id="cursorDot"></div>
    <div class="cursor-ring" id="cursorRing"></div>

    <!-- ══════════════ NAVBAR ══════════════ -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="nav-logo">
                <img src="{{ asset('images/logo.png') }}" alt="LAD Enterprises logo" class="site-logo" />
            </a>

            <ul class="nav-links" id="navLinks">
                <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
                <li><a href="{{ route('projects') }}" class="nav-link {{ request()->routeIs('projects') ? 'active' : '' }}">Projects</a></li>
                <li><a href="{{ route('products') }}" class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}">Products</a></li>
                <li><a href="{{ route('discover') }}" class="nav-link {{ request()->routeIs('discover') ? 'active' : '' }}">Discover More</a></li>
            </ul>

            <a href="{{ route('contact') }}" class="nav-cta">Contact Us</a>

            <button class="nav-hamburger" id="hamburger" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- Mobile Drawer -->
    <div class="mobile-drawer" id="mobileDrawer">
        <button class="drawer-close" id="drawerClose"><i class="fa fa-xmark"></i></button>
        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('about') }}">About</a></li>
            <li><a href="{{ route('projects') }}">Projects</a></li>
            <li><a href="{{ route('products') }}">Products</a></li>
            <li><a href="{{ route('discover') }}">Discover More</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>
        <a href="{{ route('contact') }}" class="drawer-cta">Contact Us</a>
    </div>
    <div class="drawer-overlay" id="drawerOverlay"></div>

    <!-- ══════════════ MAIN CONTENT ══════════════ -->
    <main>
        @yield('content')
    </main>

    <!-- ══════════════ FOOTER ══════════════ -->
    <footer class="footer">
        <div class="footer-glow"></div>
        <div class="footer-container">
            <div class="footer-top">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <img src="{{ asset('images/logo.png') }}" alt="LAD Enterprises logo" class="footer-logo-img" />
                    </div>
                    <p>Powering communities with clean energy, advanced security, and precision-built infrastructure since 2010.</p>
                    <div class="footer-socials">
                        <a href="https://www.facebook.com/LADEnterprises1007" target="_blank" rel="noopener" class="social-pill" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.youtube.com/@ladenterprises1007?reload=9" target="_blank" rel="noopener" class="social-pill" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="https://www.instagram.com/ladenterprisesopc/" target="_blank" rel="noopener" class="social-pill" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.tiktok.com/@ladenterprisesopc" target="_blank" rel="noopener" class="social-pill" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>

                <div class="footer-links-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('projects') }}">Projects</a></li>
                        <li><a href="{{ route('products') }}">Products</a></li>
                        <li><a href="{{ route('discover') }}">Discover More</a></li>
                    </ul>
                </div>


                <div class="footer-contact-col">
                    <h4>Get in Touch</h4>
                    <address>
                        <p><i class="fa fa-location-dot"></i> Gloria Marris St. Cuta 4200<br>Batangas City, Batangas, Philippines</p>
                        <p><i class="fa fa-phone"></i> <a href="tel:+63">+63 933 852 2703</a></p>
                        <p><i class="fa fa-envelope"></i> <a href="mailto:ladenterprises1007@gmail.com">ladenterprises1007@gmail.com</a></p>
                    </address>
                </div>
            </div>

            <div class="footer-bottom">
                <p>© {{ date('Y') }} LAD Enterprises OPC. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts')
</body>
</html>
