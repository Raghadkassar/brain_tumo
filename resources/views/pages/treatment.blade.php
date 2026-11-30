@extends('layouts.app')

@section('title', 'Personal Experiences - Virtual Doctor')

@section('header-class', 'small-header')

@section('hero')
<div class="hero-content">
    <h1><span class="primary-text">Personal</span> Experiences</h1>
    <p id="hero-subtitle">Real conversations between doctors and patients</p>
</div>
@endsection

@section('content')
<style>
    body {
        background-image: url('{{ asset("images/photo_2025-10-23_17-05-22.jpg") }}');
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

    .page-header {
        text-align: center;
        color: white;
        margin-bottom: 40px;
        padding: 30px 20px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .page-header h1 { font-size: 2.5rem; margin-bottom: 10px; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3); }
    .page-header p { font-size: 1.2rem; opacity: 0.9; }

    .chat-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .message {
        max-width: 75%;
        padding: 18px 24px;
        border-radius: 20px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        line-height: 1.6;
        font-size: 1.05rem;
        position: relative;
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease-out;
        backdrop-filter: blur(10px);
    }

    .message.appear { opacity: 1; transform: translateY(0); }

    .doctor {
        background: rgba(225, 240, 255, 0.95);
        align-self: flex-start;
        border-top-left-radius: 5px;
        border-left: 4px solid #0b74de;
    }

    .patient {
        background: rgba(255, 243, 225, 0.95);
        align-self: flex-end;
        border-top-right-radius: 5px;
        border-right: 4px solid #ff9800;
    }

    .speaker {
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1.1rem;
    }

    .doctor .speaker { color: #0b74de; }
    .patient .speaker { color: #ff9800; }
    .doctor .speaker::before { content: "🩺"; font-size: 1.3rem; }
    .patient .speaker::before { content: "🗣️"; font-size: 1.3rem; }
    .message-text { color: #333; }

    .fade-slide {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.8s ease-out;
    }

    .fade-slide.appear { opacity: 1; transform: translateY(0); }

    @media screen and (max-width: 768px) {
        .page-header h1 { font-size: 1.8rem; }
        .message { max-width: 90%; padding: 15px 20px; font-size: 1rem; }
    }
</style>

<div class="container">
    <div class="page-header fade-slide">
        <h1 id="page-title">Doctor & Patient Q&A – Brain Tumor Case</h1>
        <p id="page-subtitle">Real conversations about symptoms and diagnosis</p>
    </div>

    <div class="chat-container">
        <div class="message patient">
            <div class="speaker" id="speaker1">Patient:</div>
            <div class="message-text" id="text1">Doctor, I've been having persistent headaches for the past few weeks, especially in the mornings.</div>
        </div>

        <div class="message doctor">
            <div class="speaker" id="speaker2">Doctor:</div>
            <div class="message-text" id="text2">Morning headaches can sometimes indicate increased intracranial pressure. Have you experienced nausea or vomiting?</div>
        </div>

        <div class="message patient">
            <div class="speaker" id="speaker3">Patient:</div>
            <div class="message-text" id="text3">Yes, occasionally. Sometimes I even vomit without much warning.</div>
        </div>

        <div class="message doctor">
            <div class="speaker" id="speaker4">Doctor:</div>
            <div class="message-text" id="text4">Thank you for letting me know. How about vision changes, like blurred vision or double vision?</div>
        </div>

        <div class="message patient">
            <div class="speaker" id="speaker5">Patient:</div>
            <div class="message-text" id="text5">Lately, my vision gets blurry at times, and I see double occasionally.</div>
        </div>

        <div class="message doctor">
            <div class="speaker" id="speaker6">Doctor:</div>
            <div class="message-text" id="text6">Any dizziness, balance problems, or weakness in your arms or legs?</div>
        </div>

        <div class="message patient">
            <div class="speaker" id="speaker7">Patient:</div>
            <div class="message-text" id="text7">Yes, I feel dizzy when I stand up quickly and sometimes my right arm feels weaker.</div>
        </div>

        <div class="message doctor">
            <div class="speaker" id="speaker8">Doctor:</div>
            <div class="message-text" id="text8">That combination of headaches, nausea, vision problems, and weakness could indicate a mass effect in the brain. Have you noticed any seizures?</div>
        </div>

        <div class="message patient">
            <div class="speaker" id="speaker9">Patient:</div>
            <div class="message-text" id="text9">A couple of minor seizures last month, mostly short episodes with staring spells.</div>
        </div>

        <div class="message doctor">
            <div class="speaker" id="speaker10">Doctor:</div>
            <div class="message-text" id="text10">I understand. These symptoms require careful evaluation. Do you have any recent changes in speech, memory, or personality?</div>
        </div>

        <div class="message patient">
            <div class="speaker" id="speaker11">Patient:</div>
            <div class="message-text" id="text11">Actually, I've been more forgetful lately, and I get confused sometimes.</div>
        </div>

        <div class="message doctor">
            <div class="speaker" id="speaker12">Doctor:</div>
            <div class="message-text" id="text12">Thank you for telling me. It's important to investigate these neurological changes promptly. A brain CT scan or MRI will give us detailed images to see if there is any abnormal mass.</div>
        </div>

        <div class="message patient">
            <div class="speaker" id="speaker13">Patient:</div>
            <div class="message-text" id="text13">Should I be worried that it might be a tumor?</div>
        </div>

        <div class="message doctor">
            <div class="speaker" id="speaker14">Doctor:</div>
            <div class="message-text" id="text14">We can't be certain yet. Many conditions can mimic these symptoms, but it's essential to rule out anything serious. Imaging is the safest next step.</div>
        </div>

        <div class="message patient">
            <div class="speaker" id="speaker15">Patient:</div>
            <div class="message-text" id="text15">When should I schedule the scan?</div>
        </div>

        <div class="message doctor">
            <div class="speaker" id="speaker16">Doctor:</div>
            <div class="message-text" id="text16">Ideally as soon as possible. Early detection allows better treatment options and outcomes.</div>
        </div>

        <div class="message doctor">
            <div class="speaker" id="speaker17">Doctor:</div>
            <div class="message-text" id="text17">In summary, based on your symptoms, I strongly recommend scheduling a brain CT scan or MRI to carefully examine your brain. This will help us either rule out a tumor or start early management if needed.</div>
        </div>

        <div class="message patient">
            <div class="speaker" id="speaker18">Patient:</div>
            <div class="message-text" id="text18">Thank you, Doctor. I will book the scan immediately.</div>
        </div>
    </div>
</div>

<script>
const trans = {
    en: {
        heroSubtitle: "Real conversations between doctors and patients",
        title: "Doctor & Patient Q&A – Brain Tumor Case",
        subtitle: "Real conversations about symptoms and diagnosis",
        patient: "Patient:", doctor: "Doctor:",
        texts: ["Doctor, I've been having persistent headaches for the past few weeks, especially in the mornings.","Morning headaches can sometimes indicate increased intracranial pressure. Have you experienced nausea or vomiting?","Yes, occasionally. Sometimes I even vomit without much warning.","Thank you for letting me know. How about vision changes, like blurred vision or double vision?","Lately, my vision gets blurry at times, and I see double occasionally.","Any dizziness, balance problems, or weakness in your arms or legs?","Yes, I feel dizzy when I stand up quickly and sometimes my right arm feels weaker.","That combination of headaches, nausea, vision problems, and weakness could indicate a mass effect in the brain. Have you noticed any seizures?","A couple of minor seizures last month, mostly short episodes with staring spells.","I understand. These symptoms require careful evaluation. Do you have any recent changes in speech, memory, or personality?","Actually, I've been more forgetful lately, and I get confused sometimes.","Thank you for telling me. It's important to investigate these neurological changes promptly. A brain CT scan or MRI will give us detailed images to see if there is any abnormal mass.","Should I be worried that it might be a tumor?","We can't be certain yet. Many conditions can mimic these symptoms, but it's essential to rule out anything serious. Imaging is the safest next step.","When should I schedule the scan?","Ideally as soon as possible. Early detection allows better treatment options and outcomes.","In summary, based on your symptoms, I strongly recommend scheduling a brain CT scan or MRI to carefully examine your brain. This will help us either rule out a tumor or start early management if needed.","Thank you, Doctor. I will book the scan immediately."]
    },
    ar: {
        heroSubtitle: "محادثات حقيقية بين الأطباء والمرضى",
        title: "أسئلة وأجوبة بين الطبيب والمريض – حالة ورم دماغي",
        subtitle: "محادثات حقيقية حول الأعراض والتشخيص",
        patient: "المريض:", doctor: "الطبيب:",
        texts: ["دكتور، أعاني من صداع مستمر منذ عدة أسابيع، خاصة في الصباح.","صداع الصباح يمكن أن يشير أحياناً إلى زيادة الضغط داخل الجمجمة. هل تعاني من غثيان أو قيء؟","نعم، أحياناً. في بعض الأحيان أتقيأ دون سابق إنذار.","شكراً لإخباري. ماذا عن تغيرات الرؤية، مثل تشوش الرؤية أو الرؤية المزدوجة؟","في الآونة الأخيرة، تتشوش رؤيتي في بعض الأحيان، وأرى بشكل مزدوج أحياناً.","هل تعاني من دوخة، مشاكل في التوازن، أو ضعف في ذراعيك أو ساقيك؟","نعم، أشعر بالدوار عندما أقف بسرعة وأحياناً أشعر بضعف في ذراعي اليمنى.","هذا المزيج من الصداع والغثيان ومشاكل الرؤية والضعف قد يشير إلى تأثير كتلة في الدماغ. هل لاحظت أي نوبات صرع؟","بضعة نوبات صرع بسيطة الشهر الماضي، معظمها نوبات قصيرة مع فترات من التحديق.","أفهم ذلك. هذه الأعراض تتطلب تقييماً دقيقاً. هل لديك أي تغيرات حديثة في الكلام أو الذاكرة أو الشخصية؟","في الواقع، أصبحت أكثر نسياناً مؤخراً، وأحياناً أتشوش.","شكراً لإخباري. من المهم التحقيق في هذه التغيرات العصبية بسرعة. سيقدم لنا فحص التصوير المقطعي للدماغ أو الرنين المغناطيسي صوراً مفصلة.","هل يجب أن أقلق من أن يكون ورمًا؟","لا يمكننا التأكد بعد. العديد من الحالات يمكنها محاكاة هذه الأعراض، ولكن من الضروري استبعاد أي شيء خطير.","متى يجب أن أحجز الفحص؟","من الناحية المثالية في أقرب وقت ممكن. الاكتشاف المبكر يتيح خيارات علاج أفضل.","باختصار، بناءً على أعراضك، أوصي بشدة بجدولة فحص للدماغ. سيساعدنا ذلك إما في استبعاد الورم أو بدء العلاج المبكر.","شكراً لك دكتور. سأحجز الفحص فوراً."]
    }
};

let lang = 'en';

function toggleLang() {
    lang = lang === 'en' ? 'ar' : 'en';
    const t = trans[lang];
    
    document.getElementById('hero-subtitle').textContent = t.heroSubtitle;
    document.getElementById('page-title').textContent = t.title;
    document.getElementById('page-subtitle').textContent = t.subtitle;
    
    for (let i = 1; i <= 18; i++) {
        const speaker = document.getElementById(`speaker${i}`);
        const text = document.getElementById(`text${i}`);
        if (speaker) {
            speaker.textContent = speaker.parentElement.classList.contains('patient') ? t.patient : t.doctor;
        }
        if (text) text.textContent = t.texts[i - 1];
    }
    
    document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
    const btn = document.getElementById('translateBtn');
    if (btn) btn.textContent = lang === 'ar' ? 'EN / English' : 'AR / العربية';
    localStorage.setItem('chatLang', lang);
}

window.addEventListener('load', function() {
    const saved = localStorage.getItem('chatLang');
    if (saved === 'ar') { lang = 'ar'; toggleLang(); }
    
    const btn = document.getElementById('translateBtn');
    if (btn) {
        const newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);
        newBtn.addEventListener('click', toggleLang);
    }
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('appear');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });

    document.querySelectorAll('.message, .fade-slide').forEach(el => observer.observe(el));
});
</script>
@endsection
