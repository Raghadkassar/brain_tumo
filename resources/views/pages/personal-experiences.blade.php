@extends('layouts.app')

@section('title', 'Brain Tumor Treatment - Virtual Doctor')

@section('header-class', 'small-header')

@section('hero')
    <div class="hero-content">
        <h1>Brain Tumor <span class="primary-text">Treatment</span></h1>
        <p id="hero-subtitle">Comprehensive treatment information and options</p>
    </div>
@endsection

@section('content')
    <style>
        body {
            background-image: url('{{ asset('images/photo_2025-10-23_17-05-22.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(30, 60, 114, 0.85), rgba(42, 82, 152, 0.85), rgba(126, 34, 206, 0.85));
            z-index: -1;
        }

        .treatment-section {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.8s ease-out;
            transition: all 0.3s ease;
        }

        .treatment-section:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
        }

        .treatment-section h2 {
            color: #0d47a1;
            font-size: 2rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .treatment-section .emoji { font-size: 2rem; }
        
        .treatment-section p,
        .treatment-section ul {
            line-height: 1.8;
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 15px;
        }

        .treatment-section ul { padding-left: 30px; }
        .treatment-section li { margin-bottom: 12px; }

        .cta-action-section {
            background: linear-gradient(135deg, #1565c0 0%, #1976d2 50%, #42a5f5 100%);
            border-radius: 20px;
            padding: 60px 40px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(21, 101, 192, 0.4);
            animation: fadeIn 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        .cta-action-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-20px, -20px) scale(1.1); }
        }

        .cta-content { position: relative; z-index: 1; text-align: center; }

        .cta-action-section h2 {
            color: white;
            font-size: 2.5rem;
            margin-bottom: 25px;
            font-weight: 700;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .cta-action-section h2 .emoji {
            font-size: 2.5rem;
            animation: flash 2s ease-in-out infinite;
        }

        @keyframes flash {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(1.2); }
        }

        .cta-action-section p {
            font-size: 1.2rem;
            color: white;
            margin-bottom: 35px;
            line-height: 1.8;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 400;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .cta-button-wrapper { margin-top: 30px; }

        .cta-action-button {
            background: white;
            color: #1565c0;
            padding: 18px 45px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            text-decoration: none;
            display: inline-block;
        }

        .cta-action-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .treatment-section { padding: 25px; }
            .treatment-section h2 { font-size: 1.5rem; }
            .cta-action-section { padding: 40px 25px; }
            .cta-action-section h2 { font-size: 1.8rem; flex-direction: column; }
        }
    </style>

    <div class="container">
        <section class="treatment-section fade-slide">
            <h2><span class="emoji">🔍</span> <span id="txt1">Diagnosis Before CT Scans</span></h2>
            <p id="txt2">Before the invention of CT (Computed Tomography) scans, diagnosing brain tumors was extremely challenging. Physicians relied on physical examinations, neurological assessments, and patient-reported symptoms such as headaches, seizures, or vision problems. Imaging options were limited to X-rays and angiography, which often failed to detect small or deep-seated tumors.</p>
        </section>

        <section class="treatment-section fade-slide">
            <h2><span class="emoji">🖥️</span> <span id="txt3">Modern Diagnosis – CT & MRI</span></h2>
            <p id="txt4">With the introduction of CT scans and later MRI (Magnetic Resonance Imaging), the detection and diagnosis of brain tumors have dramatically improved. CT scans use X-rays to create detailed cross-sectional images of the brain, allowing doctors to see the exact location, size, and type of tumors.</p>
        </section>

        <section class="treatment-section fade-slide">
            <h2><span class="emoji">💊</span> <span id="txt5">Common Treatment Methods</span></h2>
            <ul>
                <li><strong id="txt6">Surgery:</strong> <span id="txt7">The primary treatment for most brain tumors.</span></li>
                <li><strong id="txt8">Radiation Therapy:</strong> <span id="txt9">Uses high-energy beams to destroy tumor cells.</span></li>
                <li><strong id="txt10">Chemotherapy:</strong> <span id="txt11">Drugs that kill rapidly dividing cells.</span></li>
                <li><strong id="txt12">Targeted Therapy:</strong> <span id="txt13">Focuses on specific abnormalities in tumor cells.</span></li>
                <li><strong id="txt14">Immunotherapy:</strong> <span id="txt15">Helps the immune system recognize and attack tumor cells.</span></li>
                <li><strong id="txt16">Observation:</strong> <span id="txt17">For slow-growing tumors, monitoring without immediate treatment.</span></li>
            </ul>
        </section>

        <section class="treatment-section fade-slide">
            <h2><span class="emoji">🤖</span> <span id="txt18">Role of AI in Brain Tumor Detection</span></h2>
            <p id="txt19">Artificial Intelligence (AI) has revolutionized brain tumor detection by analyzing medical images with incredible speed and accuracy.</p>
            <p id="txt20">Our Virtual Doctor platform uses advanced AI to analyze brain MRI scans, providing quick and reliable preliminary assessments.</p>
        </section>

        <section class="cta-action-section fade-slide">
            <div class="cta-content">
                <h2><span class="emoji">⚡</span> <span id="txt21">Early Detection Saves Lives</span></h2>
                <p id="txt22">If you're experiencing persistent headaches, vision problems, seizures, or other neurological symptoms, don't wait.</p>
                <div class="cta-button-wrapper">
                    @auth
                        <a href="{{ route('brain-tumor.index') }}" class="cta-action-button" id="txt23">Get AI Analysis Now</a>
                    @else
                        <a href="javascript:void(0)" onclick="showLoginModal()" class="cta-action-button" id="txt23b">Get AI Analysis Now</a>
                    @endauth
                </div>
            </div>
        </section>
    </div>

    <script>
        function showLoginModal() {
            if (confirm('You need to login first.\n\nDo you want to login now?')) {
                window.location.href = "{{ route('login') }}";
            }
        }

        // الترجمة
        const trans = {
            en: ["Diagnosis Before CT Scans","Before the invention of CT (Computed Tomography) scans, diagnosing brain tumors was extremely challenging. Physicians relied on physical examinations, neurological assessments, and patient-reported symptoms such as headaches, seizures, or vision problems. Imaging options were limited to X-rays and angiography, which often failed to detect small or deep-seated tumors.","Modern Diagnosis – CT & MRI","With the introduction of CT scans and later MRI (Magnetic Resonance Imaging), the detection and diagnosis of brain tumors have dramatically improved. CT scans use X-rays to create detailed cross-sectional images of the brain, allowing doctors to see the exact location, size, and type of tumors.","Common Treatment Methods","Surgery:","The primary treatment for most brain tumors.","Radiation Therapy:","Uses high-energy beams to destroy tumor cells.","Chemotherapy:","Drugs that kill rapidly dividing cells.","Targeted Therapy:","Focuses on specific abnormalities in tumor cells.","Immunotherapy:","Helps the immune system recognize and attack tumor cells.","Observation:","For slow-growing tumors, monitoring without immediate treatment.","Role of AI in Brain Tumor Detection","Artificial Intelligence (AI) has revolutionized brain tumor detection by analyzing medical images with incredible speed and accuracy.","Our Virtual Doctor platform uses advanced AI to analyze brain MRI scans, providing quick and reliable preliminary assessments.","Early Detection Saves Lives","If you're experiencing persistent headaches, vision problems, seizures, or other neurological symptoms, don't wait.","Get AI Analysis Now","Comprehensive treatment information and options"],
            ar: ["التشخيص قبل التصوير المقطعي","قبل اختراع التصوير المقطعي، كان تشخيص أورام الدماغ صعباً للغاية. اعتمد الأطباء على الفحوصات الجسدية والأعراض مثل الصداع والنوبات. كانت خيارات التصوير محدودة.","التشخيص الحديث – التصوير المقطعي والرنين المغناطيسي","أحدث التصوير المقطعي والرنين المغناطيسي ثورة في التشخيص. تسمح هذه التقنيات برؤية صور مفصلة للدماغ.","طرق العلاج الشائعة","الجراحة:","العلاج الأساسي لمعظم أورام الدماغ.","العلاج الإشعاعي:","يستخدم أشعة عالية الطاقة لتدمير الخلايا السرطانية.","العلاج الكيميائي:","أدوية تقتل الخلايا سريعة الانقسام.","العلاج الموجه:","يركز على تشوهات محددة في الخلايا السرطانية.","العلاج المناعي:","يعزز الجهاز المناعي لمحاربة الخلايا السرطانية.","المراقبة:","للأورام بطيئة النمو، المراقبة دون علاج فوري.","دور الذكاء الاصطناعي","أحدث الذكاء الاصطناعي ثورة في الكشف عن أورام الدماغ.","تستخدم منصتنا الذكاء الاصطناعي لتحليل صور الرنين المغناطيسي.","الكشف المبكر ينقذ الأرواح","إذا كنت تعاني من صداع أو مشاكل في الرؤية، فلا تنتظر.","احصل على تحليل الذكاء الاصطناعي","معلومات وخيارات علاجية شاملة"]
        };

        let lang = 'en';

        function toggleLang() {
            lang = lang === 'en' ? 'ar' : 'en';
            const t = trans[lang];
            
            document.getElementById('hero-subtitle').textContent = t[23];
            for (let i = 1; i <= 22; i++) {
                const el = document.getElementById('txt' + i);
                if (el) el.textContent = t[i-1];
            }
            const el23b = document.getElementById('txt23b');
            if (el23b) el23b.textContent = t[22];
            
            document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
            document.getElementById('translateBtn').textContent = lang === 'ar' ? 'EN / English' : 'AR / العربية';
        }

        // تفعيل زر الترجمة
        window.addEventListener('load', function() {
            const btn = document.getElementById('translateBtn');
            if (btn) {
                // إزالة أي event listener قديم
                const newBtn = btn.cloneNode(true);
                btn.parentNode.replaceChild(newBtn, btn);
                // إضافة event listener جديد
                newBtn.addEventListener('click', toggleLang);
            }
        });
    </script>
@endsection
