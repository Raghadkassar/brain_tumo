<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Diagnosis;

class PageController extends Controller
{
    /**
     * صفحة Personal Experiences
     */
    public function personalExperiences()
    {
        // يمكن إضافة تجارب من قاعدة البيانات لاحقاً
        $experiences = [
            [
                'name' => 'أحمد محمد',
                'age' => 45,
                'story' => 'بعد استخدام النظام، تم اكتشاف الورم مبكراً وبدأ العلاج بنجاح.',
                'image' => 'avatar1.jpg',
                'date' => '2024-01-15'
            ],
            [
                'name' => 'فاطمة علي',
                'age' => 38,
                'story' => 'النظام ساعدني في الحصول على تشخيص سريع ودقيق.',
                'image' => 'avatar2.jpg',
                'date' => '2024-02-20'
            ],
            [
                'name' => 'محمد خالد',
                'age' => 52,
                'story' => 'بفضل التشخيص المبكر، تمكنت من البدء بالعلاج في الوقت المناسب.',
                'image' => 'avatar3.jpg',
                'date' => '2024-03-10'
            ]
        ];

        return view('pages.personal-experiences', compact('experiences'));
    }

    /**
     * صفحة Treatment
     */
    public function treatment()
    {
        $treatments = [
            [
                'type' => 'glioma',
                'name' => 'جليوما',
                'description' => 'ورم ينشأ من الخلايا الدبقية في الدماغ',
                'treatments' => [
                    'الجراحة لإزالة الورم',
                    'العلاج الإشعاعي',
                    'العلاج الكيميائي',
                    'العلاج الموجه'
                ],
                'prognosis' => 'يعتمد على نوع ودرجة الجليوما'
            ],
            [
                'type' => 'meningioma',
                'name' => 'ورم سحائي',
                'description' => 'ورم ينشأ من السحايا المحيطة بالدماغ والحبل الشوكي',
                'treatments' => [
                    'المراقبة والمتابعة',
                    'الجراحة',
                    'العلاج الإشعاعي',
                    'العلاج الدوائي'
                ],
                'prognosis' => 'عادة حميد مع نسبة شفاء عالية'
            ],
            [
                'type' => 'pituitary',
                'name' => 'ورم الغدة النخامية',
                'description' => 'ورم في الغدة النخامية الموجودة في قاعدة الدماغ',
                'treatments' => [
                    'الأدوية الهرمونية',
                    'الجراحة عبر الأنف',
                    'العلاج الإشعاعي',
                    'المتابعة الطبية المنتظمة'
                ],
                'prognosis' => 'غالباً حميد مع نتائج علاج جيدة'
            ]
        ];

        return view('pages.treatment', compact('treatments'));
    }

    /**
     * لوحة التحكم
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // إحصائيات المستخدم
        $stats = [
            'total_diagnoses' => $user->diagnoses()->count(),
            'pending_diagnoses' => $user->diagnoses()->where('status', 'pending')->count(),
            'reviewed_diagnoses' => $user->diagnoses()->where('status', 'reviewed')->count(),
            'recent_diagnosis' => $user->diagnoses()->latest()->first()
        ];

        // آخر 5 تشخيصات
        $recent_diagnoses = $user->diagnoses()
            ->latest('diagnosis_date')
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recent_diagnoses'));
    }

    /**
     * الملف الشخصي
     */
    public function profile()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    /**
     * تحديث الملف الشخصي
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        return redirect()->route('profile')
            ->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }

    /**
     * صفحة حول
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * صفحة الاتصال
     */
    public function contact()
    {
        return view('pages.contact');
    }
}
