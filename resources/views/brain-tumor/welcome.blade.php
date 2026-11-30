<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Virtual Doctor - AI Brain Scan Analysis</title>
    <link rel="stylesheet" href="{{ asset('css/virtual-doctor.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* إضافة صورة الخلفية للهيدر */
        header {
            background-image: url('{{ asset("images/photo_2025-10-23_17-05-22.jpg") }}') !important;
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
        }

        .translate-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }

        .translate-btn:hover {
            background-color: #45a049;
        }

        footer .translate-btn {
            display: none;
        }

        /* ========== Modal Styles ========== */
        
        /* Modal Overlay */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }

        .modal-overlay.active {
            display: flex;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Modal Box */
        .modal-box {
            background: white;
            border-radius: 15px;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            transform: scale(0.7);
            opacity: 0;
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }

        .modal-overlay.active .modal-box {
            transform: scale(1);
            opacity: 1;
        }

        /* Modal Header */
        .modal-header {
            background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);
            color: white;
            padding: 25px 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
        }

        .modal-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .modal-header h3 {
            font-size: 20px;
            font-weight: 600;
            margin: 0;
        }

        /* Close Button */
        .modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        /* Modal Body */
        .modal-body {
            padding: 35px 30px;
        }

        .modal-message {
            font-size: 16px;
            color: #333;
            line-height: 1.6;
            margin: 0;
        }

        .modal-message strong {
            color: #0d47a1;
            font-weight: 600;
        }

        /* Modal Footer */
        .modal-footer {
            padding: 0 30px 30px 30px;
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }

        .modal-btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-btn-primary {
            background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(13, 71, 161, 0.3);
        }

        .modal-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 71, 161, 0.4);
        }

        .modal-btn-secondary {
            background: #f5f5f5;
            color: #666;
        }

        .modal-btn-secondary:hover {
            background: #e0e0e0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .modal-box {
                margin: 20px;
                max-width: 90%;
            }

            .modal-header {
                padding: 20px 25px;
            }

            .modal-body {
                padding: 25px 20px;
            }

            .modal-footer {
                padding: 0 20px 25px 20px;
            }

            .modal-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <header>
        <div id="navbar">
            <img src="{{ asset('images/photo_2025-10-22_19-20-56 (1).png') }}" alt="logo">
            <nav>
                <ul>
                    <li><a href="{{ route('personal-experiences') }}" id="nav-experience">Personal experiences</a></li>
                    <li><a href="{{ route('treatment') }}" id="nav-treatment">Treatment</a></li>

                    @guest
                        <li><a href="{{ route('login') }}" id="nav-login">Log in</a></li>
                        <li><a href="{{ route('signin') }}" id="nav-signin">sign in</a></li>
                    @else
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit"
                                    style="background: none; border: none; color: white; cursor: pointer; font-weight: 600; font-size: 16px; padding: 10px 20px; border-radius: 25px; transition: all 0.3s ease;">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </nav>
        </div>

        <!-- Hero Section -->
        <div class="hero-content">
            <h1 id="hero-title">WELCOME TO <span class="primary-text" id="hero-title-span">VIRTUAL</span> DOCTOR</h1>
            <p id="hero-subtitle">Your health, our priority</p>
            @auth
                <a href="{{ route('brain-tumor.index') }}" class="btn btn-primary" id="hero-btn">Interpretation</a>
            @else
                <a href="javascript:void(0)" onclick="showLoginModal()" class="btn btn-primary" id="hero-btn">Interpretation</a>
            @endguest
        </div>
    </header>

    <main>
        <!-- About Section -->
        <section id="about" class="fade-slide">
            <div class="container">
                <div class="title">
                    <h2 id="section1-title">For You</h2>
                    <p id="section1-subtitle">Ensuring your safety through intelligent medical analysis</p>
                </div>
                <div class="about-content">
                    <div class="text">
                        <p id="intro-title">🧠 Introduction</p>
                        <p id="intro-text">
                            Our AI platform analyzes brain MRI scans with precision, helping detect potential tumors
                            early. We focus
                            on safety, privacy, and accuracy, providing reliable insights for professionals and
                            patients.
                        </p>
                    </div>
                    <div class="image">
                        <img src="{{ asset('images/photo_2025-10-23_16-54-53.jpg') }}" alt="Introduction">
                    </div>
                </div>
            </div>
        </section>

        <!-- DEFINITION Section -->
        <section id="about" class="fade-slide">
            <div class="container">
                <div class="title">
                    <h2 id="section2-title">DEFINITION</h2>
                    <p id="section2-subtitle">Brain CT scan</p>
                </div>
                <div class="about-content">
                    <div class="text">
                        <p id="definition-text">
                            A brain CT scan (Computed Tomography) is a medical imaging test that uses X-rays and
                            computer technology
                            to create detailed and precise images of the brain. It is commonly performed to detect brain
                            injuries,
                            bleeding, tumors, or strokes. During the procedure, the patient lies on a table that slides
                            into a
                            circular machine which rotates around the head to capture images from different angles.
                            Sometimes, a
                            contrast dye is injected to highlight blood vessels or specific structures. The scan usually
                            takes about
                            5–10 minutes and is painless. Afterward, patients can resume normal activities immediately.
                            It provides
                            fast and accurate results, though it involves a small amount of radiation.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- importance Section -->
        <section id="about" class="fade-slide">
            <div class="container">
                <div class="title">
                    <h2 id="section3-title">What is the importance of a CT scan?</h2>
                </div>
                <div class="about-content">
                    <div class="text">
                        <p id="importance-text">
                            A CT scan is important because it allows doctors to quickly identify serious brain problems
                            such as
                            bleeding, trauma, or tumors, helping them make immediate and life-saving decisions.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- زر الترجمة -->
        <button class="translate-btn" id="translateBtn">AR / EN</button>

        <!-- areas Section -->
        <section id="about" class="fade-slide">
            <div class="container">
                <div class="title">
                    <h2 id="section4-title">Areas of Expertise in CT Scanning</h2>
                </div>
                <div class="about-content">
                    <div class="text">
                        <p id="areas-text">
                            CT scanning covers several key areas of medical imaging. These include:<br><br>
                            1. Brain CT – used to detect bleeding, tumors, or stroke.<br>
                            2. Chest CT – helps diagnose lung diseases, infections, or cancers.<br>
                            3. Abdominal and Pelvic CT – used to examine organs like the liver, kidneys, and
                            intestines.<br>
                            4. Cardiac CT – evaluates heart structure and blood vessels.<br>
                            5. Spinal CT – detects bone injuries, disc problems, or spinal tumors.<br>
                            6. CT Angiography (CTA) – visualizes arteries and veins to find blockages or aneurysms.<br>
                            7. Musculoskeletal CT – studies bones, joints, and soft tissues.<br>
                            8. Whole-body CT – used in trauma cases or cancer staging to scan the entire body quickly.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section id="statistics" class="fade-slide">
            <div class="container">
                <div class="title">
                    <h2 id="stats-title">Statistics Department</h2>
                </div>
                <div class="nots-items">
                    <img src="{{ asset('images/Screenshot 2025-11-12 003524.png') }}" alt="Statistics">
                    <img src="{{ asset('images/Screenshot 2025-11-12 003641.png') }}" alt="Statistics">
                </div>
            </div>
        </section>

        <!-- Advice Section -->
        <section id="advice" class="fade-slide">
            <div class="container">
                <div class="title">
                    <h2 id="advice-title">My Advice to You</h2>
                    <p id="advice-subtitle">To live in peace and safety</p>
                </div>
                <div class="about-content">
                    <div class="text">
                        <p id="advice-text1">Early Detection Saves Lives!</p>
                        <p id="advice-text2">Schedule regular brain scans – spot tumors before they grow.</p>
                        <p id="advice-text3">⏱️ Early action = more treatment options & better recovery.</p>
                        <p id="advice-text4">💡 Take care of your mind – book your scan today!</p>
                    </div>
                    <div class="image">
                        <img src="{{ asset('images/photo_2025-10-23_17-41-25.jpg') }}" alt="Advice">
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-section contact-section">
                <h3 class="section-title" id="footer-contact-title">Contact Information</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt contact-icon"></i>
                        <span class="contact-text" id="footer-address">Damascus, Syria</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone contact-icon"></i>
                        <span class="contact-text" id="footer-phone">+963 12 345 6789</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope contact-icon"></i>
                        <span class="contact-text" id="footer-email">info@example.com</span>
                    </div>
                </div>
            </div>

            <div class="footer-section links-section">
                <h3 class="section-title" id="footer-links-title">Quick Links</h3>
                <ul class="quick-links">
                    <li><a href="{{ route('brain-tumor.welcome') }}" class="footer-link" id="footer-home">Home</a></li>
                    <li><a href="#about" class="footer-link" id="footer-about">About Us</a></li>
                    <li><a href="{{ route('brain-tumor.index') }}" class="footer-link" id="footer-services">Services</a>
                    </li>
                    <li><a href="#" class="footer-link" id="footer-articles">Articles</a></li>
                    <li><a href="#" class="footer-link" id="footer-contact">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-section social-section">
                <h3 class="section-title" id="footer-social-title">Follow Us</h3>
                <div class="social-links">
                    <a href="https://www.facebook.com/?locale=ar_AR" class="social-link facebook">
                        <i class="fab fa-facebook-f"></i>
                        <span id="footer-facebook">Facebook</span>
                    </a>
                    <a href="https://x.com/?lang=ar" class="social-link twitter">
                        <i class="fab fa-twitter"></i>
                        <span id="footer-twitter">Twitter</span>
                    </a>
                    <a href="https://www.instagram.com" class="social-link instagram">
                        <i class="fab fa-instagram"></i>
                        <span id="footer-instagram">Instagram</span>
                    </a>
                    <a href="https://www.linkedin.com/login/ar" class="social-link linkedin">
                        <i class="fab fa-linkedin-in"></i>
                        <span id="footer-linkedin">LinkedIn</span>
                    </a>
                </div>
            </div>

            <div class="footer-section newsletter-section">
                <h3 class="section-title" id="footer-newsletter-title">Newsletter</h3>
                <p class="newsletter-desc" id="footer-newsletter-desc">Subscribe to our newsletter to receive the latest
                    news and offers</p>
                <form class="newsletter-form">
                    <input type="email" class="newsletter-input" id="newsletter-input" placeholder="Your email address"
                        required>
                    <button type="submit" class="newsletter-btn" id="newsletter-btn">Subscribe Now</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-bottom-container">
                <div class="copyright">
                    <p id="copyright-text">&copy; 2024 All rights reserved - Virtual Doctor</p>
                </div>
                <div class="footer-legal">
                    <a href="#" class="legal-link" id="footer-privacy">Privacy Policy</a>
                    <a href="#" class="legal-link" id="footer-terms">Terms of Use</a>
                    <a href="#" class="legal-link" id="footer-sitemap">Site Map</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal-overlay" id="loginModal">
        <div class="modal-box">
            <div class="modal-header">
                <button class="modal-close" onclick="closeModal()">×</button>
                <div class="modal-icon">🔒</div>
                <div>
                    <h3>Login Required</h3>
                </div>
            </div>
            <div class="modal-body">
                <p class="modal-message">
                    You need to <strong>login first</strong> to use AI Brain Scan Analysis.
                    <br><br>
                    Do you want to login now?
                </p>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-secondary" onclick="closeModal()">Cancel</button>
                <button class="modal-btn modal-btn-primary" onclick="redirectToLogin()">OK</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

    <!-- JS للترجمة والأنيميشن -->
    <script src="{{ asset('js/translations.js') }}"></script>

    <script>
        // Scroll animation
        const sections = document.querySelectorAll('.fade-slide');
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('appear');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        sections.forEach(section => observer.observe(section));

        // Modal Functions
        function showLoginModal() {
            document.getElementById('loginModal').classList.add('active');
            document.body.style.overflow = 'hidden'; // منع التمرير
        }

        function closeModal() {
            document.getElementById('loginModal').classList.remove('active');
            document.body.style.overflow = 'auto'; // إعادة التمرير
        }

        function redirectToLogin() {
            window.location.href = "{{ route('login') }}";
        }

        // إغلاق عند النقر خارج النافذة
        document.getElementById('loginModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // إغلاق عند الضغط على ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>
</html>
