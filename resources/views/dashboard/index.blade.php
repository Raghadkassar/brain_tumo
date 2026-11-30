@extends('layouts.app')

@section('title', 'Dashboard - Virtual Doctor')

@section('header-class', 'small-header')

@section('hero')
<div class="hero-content">
    <h1><span id="txt1">Welcome,</span> <span class="primary-text">{{ Auth::user()->full_name }}</span></h1>
    <p id="txt2">Your personal health dashboard</p>
</div>
@endsection

@section('content')
<style>
    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 50px;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #1976d2, #64b5f6);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: #0d47a1;
        margin-bottom: 10px;
    }

    .stat-label {
        color: #666;
        font-size: 1rem;
        font-weight: 500;
    }

    .section-card {
        background: white;
        border-radius: 20px;
        padding: 35px;
        margin-bottom: 35px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .section-card h2 {
        color: #0d47a1;
        font-size: 1.8rem;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .diagnosis-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .diagnosis-item {
        background: linear-gradient(135deg, #f5fbff, #e3f2fd);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }

    .diagnosis-item:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(13, 71, 161, 0.1);
    }

    .diagnosis-info h3 {
        color: #0d47a1;
        font-size: 1.2rem;
        margin-bottom: 8px;
    }

    .diagnosis-info p {
        color: #666;
        font-size: 0.95rem;
    }

    .diagnosis-badge {
        padding: 8px 18px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .badge-pending {
        background-color: #fff3e1;
        color: #f57c00;
    }

    .badge-reviewed {
        background-color: #e8f5e9;
        color: #388e3c;
    }

    .badge-confirmed {
        background-color: #e3f2fd;
        color: #1976d2;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.3;
    }

    .empty-state p {
        font-size: 1.1rem;
        margin-bottom: 30px;
    }

    .quick-actions {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 30px;
    }

    .action-btn {
        padding: 12px 25px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .action-btn-primary {
        background: linear-gradient(135deg, #1976d2, #64b5f6);
        color: white;
    }

    .action-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(25, 118, 210, 0.3);
    }

    .action-btn-secondary {
        background-color: white;
        color: #0d47a1;
        border: 2px solid #0d47a1;
    }

    .action-btn-secondary:hover {
        background-color: #0d47a1;
        color: white;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .diagnosis-item {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Stats Grid -->
    <div class="stats-grid fade-slide">
        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-number">{{ $stats['total_diagnoses'] }}</div>
            <div class="stat-label" id="txt3">Total Diagnoses</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-number">{{ $stats['pending_diagnoses'] }}</div>
            <div class="stat-label" id="txt4">Pending Review</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-number">{{ $stats['reviewed_diagnoses'] }}</div>
            <div class="stat-label" id="txt5">Reviewed</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🎯</div>
            <div class="stat-number">
                @if($stats['recent_diagnosis'])
                    {{ number_format($stats['recent_diagnosis']->confidence, 1) }}%
                @else
                    N/A
                @endif
            </div>
            <div class="stat-label" id="txt6">Latest Confidence</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="section-card fade-slide">
        <h2><i class="fas fa-bolt"></i> <span id="txt7">Quick Actions</span></h2>
        <div class="quick-actions">
            <a href="{{ route('brain-tumor.index') }}" class="action-btn action-btn-primary">
                <i class="fas fa-brain"></i>
                <span id="txt8">New AI Analysis</span>
            </a>
            <a href="{{ route('brain-tumor.history') }}" class="action-btn action-btn-secondary">
                <i class="fas fa-history"></i>
                <span id="txt9">View Full History</span>
            </a>
        </div>
    </div>

    <!-- Recent Diagnoses -->
    <div class="section-card fade-slide">
        <h2><i class="fas fa-file-medical"></i> <span id="txt10">Recent Diagnoses</span></h2>
        
        @if($recent_diagnoses->count() > 0)
            <div class="diagnosis-list">
                @foreach($recent_diagnoses as $diagnosis)
                <div class="diagnosis-item">
                    <div class="diagnosis-info">
                        <h3>{{ ucfirst($diagnosis->predicted_class) }}</h3>
                        <p>
                            <i class="far fa-calendar"></i> 
                            {{ $diagnosis->diagnosis_date->format('M d, Y - h:i A') }}
                        </p>
                        <p>
                            <i class="fas fa-percentage"></i>
                            <span class="confidence-label">Confidence:</span> {{ number_format($diagnosis->confidence, 2) }}%
                        </p>
                    </div>
                    <div>
                        <span class="diagnosis-badge badge-{{ $diagnosis->status }}">
                            {{ ucfirst($diagnosis->status) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p id="txt11">No diagnoses yet. Start by uploading your first brain scan.</p>
                <a href="{{ route('brain-tumor.index') }}" class="action-btn action-btn-primary">
                    <i class="fas fa-upload"></i>
                    <span id="txt12">Upload Your First Scan</span>
                </a>
            </div>
        @endif
    </div>

    <!-- Health Tips -->
    <div class="section-card fade-slide" style="background: linear-gradient(135deg, #e3f2fd, #f5fbff);">
        <h2><i class="fas fa-lightbulb"></i> <span id="txt13">Health Tips</span></h2>
        <ul style="line-height: 2; color: #555;">
            <li><strong id="txt14">Regular Checkups:</strong> <span id="txt15">Schedule routine brain scans if you have risk factors</span></li>
            <li><strong id="txt16">Symptom Awareness:</strong> <span id="txt17">Watch for persistent headaches, vision changes, or seizures</span></li>
            <li><strong id="txt18">Early Detection:</strong> <span id="txt19">Early diagnosis significantly improves treatment outcomes</span></li>
            <li><strong id="txt20">Healthy Lifestyle:</strong> <span id="txt21">Maintain good overall health to support treatment</span></li>
        </ul>
    </div>
</div>

<script>
    // الترجمة
    const trans = {
        en: [
            "Welcome,",
            "Your personal health dashboard",
            "Total Diagnoses",
            "Pending Review",
            "Reviewed",
            "Latest Confidence",
            "Quick Actions",
            "New AI Analysis",
            "View Full History",
            "Recent Diagnoses",
            "No diagnoses yet. Start by uploading your first brain scan.",
            "Upload Your First Scan",
            "Health Tips",
            "Regular Checkups:",
            "Schedule routine brain scans if you have risk factors",
            "Symptom Awareness:",
            "Watch for persistent headaches, vision changes, or seizures",
            "Early Detection:",
            "Early diagnosis significantly improves treatment outcomes",
            "Healthy Lifestyle:",
            "Maintain good overall health to support treatment"
        ],
        ar: [
            "مرحباً،",
            "لوحة التحكم الصحية الخاصة بك",
            "إجمالي التشخيصات",
            "قيد المراجعة",
            "تمت المراجعة",
            "آخر نسبة دقة",
            "إجراءات سريعة",
            "تحليل ذكاء اصطناعي جديد",
            "عرض السجل الكامل",
            "التشخيصات الأخيرة",
            "لا توجد تشخيصات بعد. ابدأ بتحميل أول فحص للدماغ.",
            "تحميل أول فحص",
            "نصائح صحية",
            "الفحوصات الدورية:",
            "حدد مواعيد فحوصات دماغ روتينية إذا كانت لديك عوامل خطر",
            "الوعي بالأعراض:",
            "راقب الصداع المستمر أو تغيرات الرؤية أو النوبات",
            "الكشف المبكر:",
            "التشخيص المبكر يحسن نتائج العلاج بشكل كبير",
            "نمط حياة صحي:",
            "حافظ على صحة عامة جيدة لدعم العلاج"
        ]
    };

    let lang = 'en';

    function toggleLang() {
        lang = lang === 'en' ? 'ar' : 'en';
        const t = trans[lang];
        
        // تحديث النصوص
        for (let i = 1; i <= 21; i++) {
            const el = document.getElementById('txt' + i);
            if (el) el.textContent = t[i-1];
        }
        
        // تحديث "Confidence:" labels
        const confidenceLabels = document.querySelectorAll('.confidence-label');
        confidenceLabels.forEach(label => {
            label.textContent = lang === 'ar' ? 'الدقة:' : 'Confidence:';
        });
        
        // تحديث اتجاه الصفحة
        document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
        
        // تحديث زر الترجمة
        const btn = document.getElementById('translateBtn');
        if (btn) {
            btn.textContent = lang === 'ar' ? 'EN / English' : 'AR / العربية';
        }
        
        // حفظ اللغة
        localStorage.setItem('dashboardLang', lang);
    }

    // تفعيل زر الترجمة عند تحميل الصفحة
    window.addEventListener('load', function() {
        // استرجاع اللغة المحفوظة
        const savedLang = localStorage.getItem('dashboardLang');
        if (savedLang === 'ar') {
            lang = 'ar';
            toggleLang();
        }
        
        // تفعيل زر الترجمة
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
