<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل الدخول - Virtual Doctor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #ac90ca 0%, #93abd3 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            direction: rtl;
            position: relative;
        }

        .translate-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .translate-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            animation: fadeIn 0.8s ease-out;
        }

        .login-card {
            background-color: #fff;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            padding: 40px 35px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, #6a11cb, #2575fc);
        }

        .login-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo-icon {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 28px;
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
        }

        .logo h2 {
            color: #333;
            font-size: 28px;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        .logo h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            right: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            border-radius: 2px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
            animation: slideDown 0.3s ease;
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

        .login-form {
            display: flex;
            flex-direction: column;
        }

        .input-group {
            margin-bottom: 25px;
            position: relative;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }

        .input-group input {
            width: 100%;
            padding: 16px 50px 16px 16px;
            border: 2px solid #e1e5ee;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        .input-group input:focus {
            outline: none;
            border-color: #6a11cb;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.1);
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 42px;
            color: #6a11cb;
            font-size: 18px;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-left: 8px;
            accent-color: #6a11cb;
            transform: scale(1.2);
        }

        .remember-me label {
            color: #555;
            font-size: 15px;
            cursor: pointer;
            font-weight: 500;
        }

        .forgot-password {
            color: #6a11cb;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .forgot-password:hover {
            color: #2575fc;
        }

        .login-btn {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 10px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
            position: relative;
        }

        .login-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(106, 17, 203, 0.6);
        }

        .login-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .register-link {
            text-align: center;
            color: #666;
            font-size: 15px;
        }

        .register-link a {
            color: #6a11cb;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .register-link a:hover {
            color: #2575fc;
        }

        .welcome-message {
            text-align: center;
            margin-top: 25px;
            padding: 15px;
            background: linear-gradient(to right, rgba(106, 17, 203, 0.1), rgba(37, 117, 252, 0.1));
            border-radius: 10px;
            border-right: 4px solid #6a11cb;
        }

        .welcome-message p {
            color: #555;
            font-size: 14px;
            font-weight: 500;
        }

        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 3px solid rgba(255, 255, 255, .3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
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

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 25px;
            }

            .options {
                flex-direction: column;
                align-items: flex-start;
            }

            .forgot-password {
                margin-top: 15px;
            }
        }
    </style>
</head>

<body>
    <button class="translate-btn" onclick="toggleLanguage()">EN / English</button>

    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h2 id="login-title">تسجيل الدخول</h2>
            </div>

            <div id="alert-message" class="alert"></div>

            <form class="login-form" id="loginForm">
                @csrf
                <div class="input-group">
                    <label for="email" id="email-label">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" placeholder="أدخل بريدك الإلكتروني" required>
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>
                <div class="input-group">
                    <label for="password" id="password-label">كلمة المرور</label>
                    <input type="password" id="password" name="password" placeholder="أدخل كلمة المرور" required>
                    <div class="input-icon">
                        <i class="fas fa-key"></i>
                    </div>
                </div>
                <div class="options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember" id="remember-label">تذكرني</label>
                    </div>
                    <a href="#" class="forgot-password" id="forgot-password">نسيت كلمة المرور؟</a>
                </div>
                <button type="submit" class="login-btn" id="loginBtn">
                    <span id="login-button">تسجيل الدخول</span>
                </button>
                <div class="register-link">
                    <p id="no-account">ليس لديك حساب؟ <a href="{{ route('signin') }}" id="create-account">إنشاء حساب
                            جديد</a></p>
                </div>
            </form>
            <div class="welcome-message">
                <p id="welcome-message">مرحباً بعودتك! يرجى تسجيل الدخول للوصول إلى حسابك.</p>
            </div>
        </div>
    </div>

    <script>
        // إعداد CSRF Token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // الترجمات
        const translations = {
            ar: {
                loginTitle: "تسجيل الدخول",
                emailLabel: "البريد الإلكتروني",
                emailPlaceholder: "أدخل بريدك الإلكتروني",
                passwordLabel: "كلمة المرور",
                passwordPlaceholder: "أدخل كلمة المرور",
                rememberLabel: "تذكرني",
                forgotPassword: "نسيت كلمة المرور؟",
                loginButton: "تسجيل الدخول",
                noAccount: "ليس لديك حساب؟",
                createAccount: "إنشاء حساب جديد",
                welcomeMessage: "مرحباً بعودتك! يرجى تسجيل الدخول للوصول إلى حسابك.",
                translateBtn: "EN / English",
                loggingIn: "جاري تسجيل الدخول...",
                loginSuccess: "تم تسجيل الدخول بنجاح!",
                loginError: "حدث خطأ. يرجى المحاولة مرة أخرى"
            },
            en: {
                loginTitle: "Login",
                emailLabel: "Email Address",
                emailPlaceholder: "Enter your email address",
                passwordLabel: "Password",
                passwordPlaceholder: "Enter your password",
                rememberLabel: "Remember me",
                forgotPassword: "Forgot password?",
                loginButton: "Login",
                noAccount: "Don't have an account?",
                createAccount: "Create new account",
                welcomeMessage: "Welcome back! Please login to access your account.",
                translateBtn: "AR / العربية",
                loggingIn: "Logging in...",
                loginSuccess: "Login successful!",
                loginError: "An error occurred. Please try again"
            }
        };

        let currentLang = 'ar';

        function applyTranslation(lang) {
            const trans = translations[lang];
            document.getElementById('login-title').textContent = trans.loginTitle;
            document.getElementById('email-label').textContent = trans.emailLabel;
            document.getElementById('email').placeholder = trans.emailPlaceholder;
            document.getElementById('password-label').textContent = trans.passwordLabel;
            document.getElementById('password').placeholder = trans.passwordPlaceholder;
            document.getElementById('remember-label').textContent = trans.rememberLabel;
            document.getElementById('forgot-password').textContent = trans.forgotPassword;
            document.getElementById('login-button').textContent = trans.loginButton;
            document.getElementById('welcome-message').textContent = trans.welcomeMessage;
            document.querySelector('.translate-btn').textContent = trans.translateBtn;

            const registerLink = document.getElementById('no-account');
            const createAccountLink = registerLink.querySelector('a');
            const createAccountHref = createAccountLink.getAttribute('href');
            registerLink.innerHTML = trans.noAccount + ' <a href="' + createAccountHref + '" id="create-account">' + trans.createAccount + '</a>';

            document.documentElement.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');
            document.documentElement.setAttribute('lang', lang);
            localStorage.setItem('loginLang', lang);
        }

        function toggleLanguage() {
            currentLang = currentLang === 'ar' ? 'en' : 'ar';
            applyTranslation(currentLang);
        }

        function showAlert(message, type) {
            const alertDiv = document.getElementById('alert-message');
            alertDiv.textContent = message;
            alertDiv.className = `alert alert-${type}`;
            alertDiv.style.display = 'block';

            setTimeout(() => {
                alertDiv.style.display = 'none';
            }, 5000);
        }

        // معالجة إرسال النموذج
        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const submitBtn = document.getElementById('loginBtn');
            const submitText = document.getElementById('login-button');

            submitBtn.disabled = true;
            submitText.innerHTML = '<span class="spinner"></span> جاري تسجيل الدخول...';

            try {
                const formData = new FormData(this);

                const response = await fetch("{{ route('login') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showAlert(data.message, 'success');
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1500);
                } else {
                    showAlert(data.message, 'error');
                    submitBtn.disabled = false;
                    submitText.textContent = 'تسجيل الدخول';
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('حدث خطأ. يرجى المحاولة مرة أخرى', 'error');
                submitBtn.disabled = false;
                submitText.textContent = 'تسجيل الدخول';
            }
        });

        // تطبيق اللغة عند التحميل
        document.addEventListener('DOMContentLoaded', function () {
            const savedLang = localStorage.getItem('loginLang') || 'ar';
            currentLang = savedLang;
            applyTranslation(currentLang);
        });
    </script>
</body>

</html>