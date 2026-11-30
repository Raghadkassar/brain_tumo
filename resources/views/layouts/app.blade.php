<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Virtual Doctor - AI Brain Scan Analysis')</title>

    <!-- Fonts & Icons -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brain-favicon.svg') }}">
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('css/virtual-doctor.css') }}">

    <!-- Additional CSS -->
    @stack('styles')

    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header & Navigation */
        header {
            background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);
            position: relative;
            min-height: 80vh;
            display: flex;
            flex-direction: column;
        }

        header.small-header {
            min-height: 200px;
        }

        #navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            position: relative;
            z-index: 100;
        }

        #navbar img {
            height: 60px;
            width: auto;
        }

        #navbar nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
            align-items: center;
        }

        /* ========== تنسيق موحّد للـ Links وزر Logout ========== */
        #navbar nav ul li a,
        #navbar nav ul li form button {
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        #navbar nav ul li a:hover,
        #navbar nav ul li form button:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        #navbar nav ul li a.active {
            background-color: rgba(255, 255, 255, 0.3);
        }

        /* Form الخاص بزر Logout */
        #navbar nav ul li form {
            display: inline;
            margin: 0;
            padding: 0;
        }

        /* Hero Content */
        .hero-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 50px 20px;
            color: white;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-content .primary-text {
            color: #64b5f6;
        }

        .hero-content p {
            font-size: 1.5rem;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        /* Buttons */
        .btn {
            padding: 15px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-block;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background-color: white;
            color: #0d47a1;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 255, 255, 0.4);
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 40px 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Section Styles */
        section {
            margin-bottom: 60px;
        }

        .title {
            text-align: center;
            margin-bottom: 40px;
        }

        .title h2 {
            font-size: 2.5rem;
            color: #0d47a1;
            margin-bottom: 10px;
        }

        .title p {
            font-size: 1.2rem;
            color: #666;
        }

        /* Footer */
        .main-footer {
            background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);
            color: white;
            padding: 50px 0 20px;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h3 {
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .contact-icon {
            font-size: 1.2rem;
            color: #64b5f6;
        }

        .quick-links {
            list-style: none;
        }

        .quick-links li {
            margin-bottom: 12px;
        }

        .footer-link {
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-link:hover {
            color: #64b5f6;
            padding-left: 10px;
        }

        .social-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .social-link {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            color: #64b5f6;
            transform: translateX(5px);
        }

        .newsletter-form {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .newsletter-input {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 25px;
            outline: none;
        }

        .newsletter-btn {
            padding: 12px 25px;
            background-color: #64b5f6;
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .newsletter-btn:hover {
            background-color: #42a5f5;
            transform: translateY(-2px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 20px;
        }

        .footer-bottom-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-legal {
            display: flex;
            gap: 20px;
        }

        .legal-link {
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .legal-link:hover {
            color: #64b5f6;
        }

        /* Translation Button */
        .translate-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            padding: 12px 20px;
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            transition: all 0.3s ease;
        }

        .translate-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
        }

        /* Animations */
        .fade-slide {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .fade-slide.appear {
            opacity: 1;
            transform: translateY(0);
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #navbar {
                flex-direction: column;
                padding: 15px 20px;
            }

            #navbar nav ul {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .footer-bottom-container {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <!-- Header & Navigation -->
    <header class="@yield('header-class', '')">
        <div id="navbar">
            <img src="{{ asset('images/photo_2025-10-22_19-20-56 (1).png') }}" alt="Virtual Doctor Logo">
            <nav>
                <ul>
                    <li><a href="{{ route('personal-experiences') }}">Treatment</a></li>
                    <li><a href="{{ route('treatment') }}">Personal experiences</a></li>
                    @guest
                        <li><a href="{{ route('login') }}" class="{{ Request::routeIs('login') ? 'active' : '' }}">Log
                                in</a></li>
                        <li><a href="{{ route('signin') }}" class="{{ Request::routeIs('signin') ? 'active' : '' }}">Sign
                                in</a></li>
                    @else
                        <li><a href="{{ route('dashboard') }}"
                                class="{{ Request::routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit">Logout</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </nav>
        </div>

        @yield('hero')
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Translation Button -->
    <button class="translate-btn" id="translateBtn">AR / العربية</button>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-section contact-section">
                <h3 class="section-title">Contact Information</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt contact-icon"></i>
                        <span class="contact-text">Damascus, Syria</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone contact-icon"></i>
                        <span class="contact-text">+963 12 345 6789</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope contact-icon"></i>
                        <span class="contact-text">info@virtualdoctor.com</span>
                    </div>
                </div>
            </div>

            <div class="footer-section links-section">
                <h3 class="section-title">Quick Links</h3>
                <ul class="quick-links">
                    <li><a href="{{ route('brain-tumor.welcome') }}" class="footer-link">Home</a></li>
                    <li><a href="{{ route('personal-experiences') }}" class="footer-link">Personal Experiences</a></li>
                    <li><a href="{{ route('treatment') }}" class="footer-link">Treatment</a></li>
                    <li><a href="{{ route('brain-tumor.index') }}" class="footer-link">AI Analysis</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="footer-link">Dashboard</a></li>
                    @endauth
                </ul>
            </div>

            <div class="footer-section social-section">
                <h3 class="section-title">Follow Us</h3>
                <div class="social-links">
                    <a href="https://www.facebook.com" class="social-link facebook">
                        <i class="fab fa-facebook-f"></i>
                        <span>Facebook</span>
                    </a>
                    <a href="https://twitter.com" class="social-link twitter">
                        <i class="fab fa-twitter"></i>
                        <span>Twitter</span>
                    </a>
                    <a href="https://www.instagram.com" class="social-link instagram">
                        <i class="fab fa-instagram"></i>
                        <span>Instagram</span>
                    </a>
                    <a href="https://www.linkedin.com" class="social-link linkedin">
                        <i class="fab fa-linkedin-in"></i>
                        <span>LinkedIn</span>
                    </a>
                </div>
            </div>

            <div class="footer-section newsletter-section">
                <h3 class="section-title">Newsletter</h3>
                <p class="newsletter-desc">Subscribe to receive the latest news</p>
                <form class="newsletter-form" action="#" method="POST">
                    @csrf
                    <input type="email" class="newsletter-input" placeholder="Your email address" required>
                    <button type="submit" class="newsletter-btn">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-bottom-container">
                <div class="copyright">
                    <p>&copy; {{ date('Y') }} All rights reserved - Virtual Doctor</p>
                </div>
                <div class="footer-legal">
                    <a href="#" class="legal-link">Privacy Policy</a>
                    <a href="#" class="legal-link">Terms of Use</a>
                    <a href="#" class="legal-link">Site Map</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

    <script>
        // Scroll Animation
        document.addEventListener('DOMContentLoaded', function () {
            const sections = document.querySelectorAll('.fade-slide');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('appear');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });

            sections.forEach(section => observer.observe(section));
        });

        // Translation - بس إذا الصفحة ما عندها ترجمة خاصة فيها
        const translateBtn = document.getElementById('translateBtn');
        if (translateBtn && !translateBtn.hasAttribute('data-custom-translation')) {
            translateBtn.addEventListener('click', function () {
                alert('Translation feature coming soon!');
            });
        }
    </script>

    @stack('scripts')
</body>

</html>