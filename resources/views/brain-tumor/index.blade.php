<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Brain Scan Interpreter - Virtual Doctor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* أنماط عامة - تصميم أزرق احترافي */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e3f2fd 0%, #f5fbff 100%);
            min-height: 100vh;
            color: #2c3e50;
        }

        /* زر الترجمة */
        .translate-btn {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 1000;
            background: linear-gradient(135deg, #1976d2, #0d47a1);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 20px rgba(25, 118, 210, 0.3);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .translate-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(25, 118, 210, 0.4);
            background: linear-gradient(135deg, #1565c0, #0a3d91);
        }

        /* الحاوية الرئيسية */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 20px 40px;
        }

        /* الهيدر */
        .header {
            text-align: center;
            margin-bottom: 50px;
            padding: 40px;
            background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);
            border-radius: 24px;
            color: white;
            box-shadow: 0 15px 35px rgba(13, 71, 161, 0.2);
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #64b5f6, #1976d2);
        }

        .header h1 {
            font-size: 2.8rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 800px;
            margin: 0 auto 25px;
        }

        .header-features {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .feature-badge {
            background: rgba(255, 255, 255, 0.15);
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 0.9rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* بطاقة المحتوى */
        .content-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 50px;
        }

        @media (max-width: 900px) {
            .content-card {
                grid-template-columns: 1fr;
            }
        }

        /* قسم تحميل الصورة */
        .upload-section {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(13, 71, 161, 0.1);
            transition: transform 0.3s ease;
            border: 1px solid #e1f5fe;
        }

        .upload-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(13, 71, 161, 0.15);
        }

        .section-title {
            color: #1565c0;
            font-size: 1.6rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .upload-area {
            border: 2px dashed #90caf9;
            border-radius: 16px;
            padding: 50px 30px;
            text-align: center;
            background: #f8fdff;
            transition: all 0.3s ease;
            margin-top: 20px;
            cursor: pointer;
        }

        .upload-area:hover {
            border-color: #64b5f6;
            background: #f0f9ff;
        }

        .upload-area.dragover {
            border-color: #1976d2;
            background: #e3f2fd;
        }

        .upload-icon {
            font-size: 60px;
            color: #1976d2;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .upload-area h3 {
            color: #0d47a1;
            margin-bottom: 15px;
            font-size: 1.4rem;
        }

        .upload-area p {
            color: #546e7a;
            margin-bottom: 25px;
            font-size: 1rem;
        }

        .file-input {
            display: none;
        }

        .file-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #1976d2, #0d47a1);
            color: white;
            padding: 14px 28px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(25, 118, 210, 0.3);
        }

        .file-label:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(25, 118, 210, 0.4);
        }

        .preview-container {
            margin-top: 25px;
            text-align: center;
        }

        .image-preview {
            max-width: 100%;
            max-height: 300px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: none;
            border: 1px solid #e1f5fe;
        }

        /* زر التحليل */
        .analyze-btn {
            width: 100%;
            background: linear-gradient(135deg, #1976d2, #0d47a1);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 14px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 25px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(25, 118, 210, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .analyze-btn:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(25, 118, 210, 0.4);
            background: linear-gradient(135deg, #1565c0, #083d8a);
        }

        .analyze-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* قسم النتائج */
        .results-section {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(13, 71, 161, 0.1);
            border: 1px solid #e1f5fe;
        }

        .results-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e3f2fd;
        }

        .results-header h2 {
            color: #1565c0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.6rem;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .status-ready {
            background: #e3f2fd;
            color: #1565c0;
        }

        .status-analyzing {
            background: #fff3cd;
            color: #856404;
        }

        .status-complete {
            background: #d1fae5;
            color: #065f46;
        }

        .results-content {
            background: #f8fdff;
            border-radius: 16px;
            padding: 25px;
            min-height: 300px;
            max-height: 500px;
            overflow-y: auto;
            border: 1px solid #e1f5fe;
        }

        .loading {
            display: none;
            text-align: center;
            padding: 50px;
        }

        .loading.active {
            display: block;
        }

        .loading-spinner {
            border: 4px solid #e3f2fd;
            border-top: 4px solid #1976d2;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .result-text {
            font-size: 1rem;
            line-height: 1.7;
            color: #37474f;
        }

        .result-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 4px solid #1976d2;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .result-card h3 {
            color: #0d47a1;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .diagnosis-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .diagnosis-badge.glioma {
            background: #fee2e2;
            color: #991b1b;
        }

        .diagnosis-badge.meningioma {
            background: #fef3c7;
            color: #92400e;
        }

        .diagnosis-badge.notumor {
            background: #d1fae5;
            color: #065f46;
        }

        .diagnosis-badge.pituitary {
            background: #dbeafe;
            color: #1e40af;
        }

        .confidence-meter {
            margin-top: 25px;
        }

        .confidence-label {
            font-weight: 600;
            margin-bottom: 10px;
            color: #1565c0;
            display: flex;
            justify-content: space-between;
        }

        .confidence-bar {
            height: 12px;
            background: #e3f2fd;
            border-radius: 6px;
            overflow: hidden;
        }

        .confidence-fill {
            height: 100%;
            background: linear-gradient(90deg, #64b5f6, #1976d2);
            width: 0%;
            transition: width 1s ease;
            border-radius: 6px;
        }

        .probabilities-grid {
            display: grid;
            gap: 15px;
            margin-top: 20px;
        }

        .probability-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .probability-label {
            min-width: 120px;
            font-weight: 600;
            color: #37474f;
        }

        .probability-bar-container {
            flex: 1;
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
        }

        .probability-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #3b82f6, #1d4ed8);
            transition: width 1s ease;
            border-radius: 4px;
        }

        .probability-value {
            min-width: 50px;
            text-align: right;
            font-weight: 600;
            color: #1976d2;
        }

        /* قسم الميزات */
        .features-section {
            background: white;
            border-radius: 20px;
            padding: 35px;
            margin-top: 30px;
            box-shadow: 0 10px 30px rgba(13, 71, 161, 0.1);
            border: 1px solid #e1f5fe;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 25px;
        }

        .feature-card {
            background: #f8fdff;
            padding: 25px;
            border-radius: 16px;
            text-align: center;
            transition: transform 0.3s ease;
            border-left: 4px solid #1976d2;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            background: #f0f9ff;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #1976d2, #0d47a1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 24px;
        }

        .feature-card h3 {
            color: #0d47a1;
            margin-bottom: 10px;
            font-size: 1.2rem;
        }

        .feature-card p {
            color: #546e7a;
            font-size: 0.95rem;
        }

        /* اتجاه الصفحة */
        [dir="rtl"] {
            text-align: right;
        }

        [dir="ltr"] {
            text-align: left;
        }

        /* تصميم متجاوب */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            
            .content-card {
                gap: 20px;
            }
            
            .upload-section, .results-section, .features-section {
                padding: 25px;
            }
            
            .upload-area {
                padding: 40px 20px;
            }
            
            .translate-btn {
                top: 15px;
                right: 15px;
                padding: 10px 20px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <!-- زر الترجمة -->
    <button class="translate-btn" id="translateBtn">
        <i class="fas fa-language"></i>
        <span id="translate-text">AR / العربية</span>
    </button>

    <div class="container">
        <div class="header">
            <h1 id="page-title">AI Brain Scan Interpreter</h1>
            <p id="page-description">Upload your brain CT/MRI scan and get instant AI-powered analysis and interpretation</p>
            <div class="header-features">
                <div class="feature-badge">
                    <i class="fas fa-brain"></i> <span id="feature1">Brain Tumor Detection</span>
                </div>
                <div class="feature-badge">
                    <i class="fas fa-bolt"></i> <span id="feature2">Instant Results</span>
                </div>
                <div class="feature-badge">
                    <i class="fas fa-user-md"></i> <span id="feature3">Medical Grade</span>
                </div>
            </div>
        </div>

        <div class="content-card">
            <!-- قسم تحميل الصورة -->
            <div class="upload-section">
                <h2 class="section-title" id="upload-title">
                    <i class="fas fa-cloud-upload-alt"></i> <span>Upload Scan</span>
                </h2>
                <p id="upload-desc">Supported formats: JPG, PNG, DICOM (Max 10MB)</p>
                
                <form id="uploadForm" enctype="multipart/form-data">
                    @csrf
                    <div class="upload-area" id="uploadArea">
                        <i class="fas fa-file-medical-alt upload-icon" id="upload-icon"></i>
                        <h3 id="upload-area-title">Drag & Drop or Click to Upload</h3>
                        <p id="upload-area-desc">Upload your brain CT or MRI scan for analysis</p>
                        <input type="file" id="fileInput" name="image" class="file-input" accept=".jpg,.jpeg,.png">
                        <label for="fileInput" class="file-label" id="file-label">
                            <i class="fas fa-folder-open"></i> <span id="choose-file">Choose File</span>
                        </label>
                    </div>

                    <div class="preview-container">
                        <img id="imagePreview" class="image-preview" alt="Image Preview">
                    </div>

                    <button type="submit" class="analyze-btn" id="analyzeBtn" disabled>
                        <i class="fas fa-brain"></i> <span id="analyze-text">Analyze Scan</span>
                    </button>
                </form>
            </div>

            <!-- قسم النتائج -->
            <div class="results-section">
                <div class="results-header">
                    <h2 id="results-title">
                        <i class="fas fa-chart-line"></i> <span>Analysis Results</span>
                    </h2>
                    <span class="status-badge status-ready" id="results-status">Ready</span>
                </div>

                <div class="results-content">
                    <div class="loading" id="loadingIndicator">
                        <div class="loading-spinner"></div>
                        <p id="loading-text">Analyzing your scan...</p>
                    </div>

                    <div class="result-text" id="resultText">
                        <p id="default-result">No scan uploaded yet. Please upload a brain CT or MRI scan to get started.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- قسم الميزات -->
        <div class="features-section">
            <h2 class="section-title" id="features-title">
                <i class="fas fa-star"></i> <span>Key Features</span>
            </h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 id="feature1-title">Fast Analysis</h3>
                    <p id="feature1-desc">Get results in seconds with our advanced AI algorithms</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 id="feature2-title">Secure & Private</h3>
                    <p id="feature2-desc">Your medical data is encrypted and never stored</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 id="feature3-title">Accurate Results</h3>
                    <p id="feature3-desc">Trained on thousands of medical scans for precision</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3 id="feature4-title">Medical Grade</h3>
                    <p id="feature4-desc">Designed for healthcare professionals and patients</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // إعداد CSRF Token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // المتغيرات
        let currentLang = 'en';
        let currentImage = null;

        // الترجمات
        const translations = {
            en: {
                translateText: "AR / العربية",
                pageTitle: "AI Brain Scan Interpreter",
                pageDescription: "Upload your brain CT/MRI scan and get instant AI-powered analysis and interpretation",
                feature1: "Brain Tumor Detection",
                feature2: "Instant Results",
                feature3: "Medical Grade",
                uploadTitle: "Upload Scan",
                uploadDesc: "Supported formats: JPG, PNG, DICOM (Max 10MB)",
                uploadAreaTitle: "Drag & Drop or Click to Upload",
                uploadAreaDesc: "Upload your brain CT or MRI scan for analysis",
                chooseFile: "Choose File",
                analyzeText: "Analyze Scan",
                resultsTitle: "Analysis Results",
                statusReady: "Ready",
                statusAnalyzing: "Analyzing...",
                statusComplete: "Complete",
                loadingText: "Analyzing your scan...",
                defaultResult: "No scan uploaded yet. Please upload a brain CT or MRI scan to get started.",
                confidenceLabel: "Analysis Confidence:",
                featuresTitle: "Key Features",
                feature1Title: "Fast Analysis",
                feature1Desc: "Get results in seconds with our advanced AI algorithms",
                feature2Title: "Secure & Private",
                feature2Desc: "Your medical data is encrypted and never stored",
                feature3Title: "Accurate Results",
                feature3Desc: "Trained on thousands of medical scans for precision",
                feature4Title: "Medical Grade",
                feature4Desc: "Designed for healthcare professionals and patients",
                diagnosisTitle: "Diagnosis:",
                descriptionTitle: "Description:",
                recommendationTitle: "Recommendation:",
                probabilitiesTitle: "All Probabilities:",
                glioma: "Glioma Tumor",
                meningioma: "Meningioma Tumor",
                notumor: "No Tumor Detected",
                pituitary: "Pituitary Tumor"
            },
            ar: {
                translateText: "EN / English",
                pageTitle: "مترجم صور الدماغ بالذكاء الاصطناعي",
                pageDescription: "قم بتحميل صورة التصوير المقطعي أو الرنين المغناطيسي للدماغ واحصل على تحليل فوري مدعوم بالذكاء الاصطناعي",
                feature1: "كشف أورام الدماغ",
                feature2: "نتائج فورية",
                feature3: "درجة طبية",
                uploadTitle: "تحميل الصورة",
                uploadDesc: "الصيغ المدعومة: JPG, PNG, DICOM (الحد الأقصى 10 ميجابايت)",
                uploadAreaTitle: "اسحب وأفلت أو انقر للتحميل",
                uploadAreaDesc: "قم بتحميل صورة التصوير المقطعي أو الرنين المغناطيسي للدماغ للتحليل",
                chooseFile: "اختر ملف",
                analyzeText: "تحليل الصورة",
                resultsTitle: "نتائج التحليل",
                statusReady: "جاهز",
                statusAnalyzing: "جاري التحليل...",
                statusComplete: "مكتمل",
                loadingText: "جاري تحليل الصورة...",
                defaultResult: "لم يتم تحميل أي صورة بعد. يرجى تحميل صورة تصوير مقطعي أو رنين مغناطيسي للدماغ للبدء.",
                confidenceLabel: "ثقة التحليل:",
                featuresTitle: "المميزات الرئيسية",
                feature1Title: "تحليل سريع",
                feature1Desc: "احصل على النتائج في ثوانٍ باستخدام خوارزميات الذكاء الاصطناعي المتقدمة",
                feature2Title: "آمن وخاص",
                feature2Desc: "بياناتك الطبية مشفرة ولا يتم تخزينها أبداً",
                feature3Title: "نتائج دقيقة",
                feature3Desc: "مدرب على آلاف الصور الطبية لتحقيق الدقة",
                feature4Title: "درجة طبية",
                feature4Desc: "مصمم لمقدمي الرعاية الصحية والمرضى",
                diagnosisTitle: "التشخيص:",
                descriptionTitle: "الوصف:",
                recommendationTitle: "التوصية:",
                probabilitiesTitle: "جميع الاحتمالات:",
                glioma: "ورم دبقي",
                meningioma: "ورم سحائي",
                notumor: "لا يوجد ورم",
                pituitary: "ورم نخامي"
            }
        };

        // تطبيق الترجمة
        function applyTranslation(lang) {
            const trans = translations[lang];
            
            document.getElementById('translate-text').textContent = trans.translateText;
            document.getElementById('page-title').textContent = trans.pageTitle;
            document.getElementById('page-description').textContent = trans.pageDescription;
            document.getElementById('feature1').textContent = trans.feature1;
            document.getElementById('feature2').textContent = trans.feature2;
            document.getElementById('feature3').textContent = trans.feature3;
            document.getElementById('upload-desc').textContent = trans.uploadDesc;
            document.getElementById('upload-area-title').textContent = trans.uploadAreaTitle;
            document.getElementById('upload-area-desc').textContent = trans.uploadAreaDesc;
            document.getElementById('choose-file').textContent = trans.chooseFile;
            document.getElementById('analyze-text').textContent = trans.analyzeText;
            document.getElementById('loading-text').textContent = trans.loadingText;
            document.getElementById('default-result').textContent = trans.defaultResult;
            document.getElementById('feature1-title').textContent = trans.feature1Title;
            document.getElementById('feature1-desc').textContent = trans.feature1Desc;
            document.getElementById('feature2-title').textContent = trans.feature2Title;
            document.getElementById('feature2-desc').textContent = trans.feature2Desc;
            document.getElementById('feature3-title').textContent = trans.feature3Title;
            document.getElementById('feature3-desc').textContent = trans.feature3Desc;
            document.getElementById('feature4-title').textContent = trans.feature4Title;
            document.getElementById('feature4-desc').textContent = trans.feature4Desc;
            
            document.documentElement.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');
            document.documentElement.setAttribute('lang', lang);
            document.title = trans.pageTitle;
            
            localStorage.setItem('interpreterLang', lang);
        }

        // تبديل اللغة
        function toggleLanguage() {
            currentLang = currentLang === 'en' ? 'ar' : 'en';
            applyTranslation(currentLang);
        }

        // معاينة الصورة
        function showImagePreview(file) {
            const reader = new FileReader();
            const preview = document.getElementById('imagePreview');
            const analyzeBtn = document.getElementById('analyzeBtn');
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                analyzeBtn.disabled = false;
                currentImage = file;
            }
            
            if (file) {
                reader.readAsDataURL(file);
            }
        }

        // تحليل الصورة
        async function analyzeImage(e) {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const loadingIndicator = document.getElementById('loadingIndicator');
            const resultText = document.getElementById('resultText');
            const resultsStatus = document.getElementById('results-status');
            const analyzeBtn = document.getElementById('analyzeBtn');
            
            if (!currentImage) return;
            
            // إظهار التحميل
            loadingIndicator.classList.add('active');
            resultText.style.display = 'none';
            resultsStatus.textContent = translations[currentLang].statusAnalyzing;
            resultsStatus.className = 'status-badge status-analyzing';
            analyzeBtn.disabled = true;
            
            try {
                const response = await fetch('{{ route("brain-tumor.predict") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    displayResults(result.data);
                    resultsStatus.textContent = translations[currentLang].statusComplete;
                    resultsStatus.className = 'status-badge status-complete';
                } else {
                    throw new Error(result.message || 'Analysis failed');
                }
                
            } catch (error) {
                alert('Error: ' + error.message);
                resultsStatus.textContent = translations[currentLang].statusReady;
                resultsStatus.className = 'status-badge status-ready';
                resultText.style.display = 'block';
                resultText.innerHTML = '<p style="color: #ef4444;">❌ ' + error.message + '</p>';
            } finally {
                loadingIndicator.classList.remove('active');
                analyzeBtn.disabled = false;
            }
        }

        // عرض النتائج
        function displayResults(data) {
            const resultText = document.getElementById('resultText');
            const trans = translations[currentLang];
            
            const classLabel = currentLang === 'ar' ? data.predicted_class_label_ar : data.predicted_class_label;
            const diagnosis = currentLang === 'ar' ? data.diagnosis_ar : data.diagnosis_en;
            const treatment = currentLang === 'ar' ? data.treatment_ar : data.treatment_en;
            
            let html = `
                <div class="result-card">
                    <span class="diagnosis-badge ${data.predicted_class}">${classLabel}</span>
                    <h3>${trans.diagnosisTitle} ${classLabel}</h3>
                    <p style="margin-bottom: 20px;">${diagnosis}</p>
                    
                    <div class="confidence-meter">
                        <div class="confidence-label">
                            <span>${trans.confidenceLabel}</span>
                            <span>${data.confidence}%</span>
                        </div>
                        <div class="confidence-bar">
                            <div class="confidence-fill" style="width: ${data.confidence}%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="result-card">
                    <h3>${trans.recommendationTitle}</h3>
                    <p>${treatment}</p>
                </div>
                
                <div class="result-card">
                    <h3>${trans.probabilitiesTitle}</h3>
                    <div class="probabilities-grid">
            `;
            
            Object.entries(data.probabilities).forEach(([key, value]) => {
                const label = trans[key] || key;
                html += `
                    <div class="probability-item">
                        <span class="probability-label">${label}</span>
                        <div class="probability-bar-container">
                            <div class="probability-bar-fill" style="width: ${value}%"></div>
                        </div>
                        <span class="probability-value">${value}%</span>
                    </div>
                `;
            });
            
            html += `
                    </div>
                </div>
            `;
            
            resultText.innerHTML = html;
            resultText.style.display = 'block';
        }

        // تهيئة الصفحة
        document.addEventListener('DOMContentLoaded', function() {
            const savedLang = localStorage.getItem('interpreterLang') || 'en';
            currentLang = savedLang;
            applyTranslation(currentLang);
            
            document.getElementById('translateBtn').addEventListener('click', toggleLanguage);
            document.getElementById('uploadForm').addEventListener('submit', analyzeImage);
            
            const uploadArea = document.getElementById('uploadArea');
            const fileInput = document.getElementById('fileInput');
            
            uploadArea.addEventListener('click', () => fileInput.click());
            
            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            });
            
            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('dragover');
            });
            
            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                
                if (e.dataTransfer.files.length) {
                    const file = e.dataTransfer.files[0];
                    if (file.type.match('image.*') && file.size <= 10 * 1024 * 1024) {
                        fileInput.files = e.dataTransfer.files;
                        showImagePreview(file);
                    } else {
                        alert(currentLang === 'ar' 
                            ? 'الرجاء تحميل ملف صورة بحجم أقل من 10 ميجابايت' 
                            : 'Please upload an image file under 10MB');
                    }
                }
            });
            
            fileInput.addEventListener('change', (e) => {
                if (e.target.files.length) {
                    showImagePreview(e.target.files[0]);
                }
            });
        });
    </script>
</body>
</html>