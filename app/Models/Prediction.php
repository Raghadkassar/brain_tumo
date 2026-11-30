<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Prediction extends Model
{
    /**
     * الحقول القابلة للتعبئة
     */
    protected $fillable = [
        'image_path',
        'image_name',
        'original_size',
        'predicted_class',
        'confidence',
        'probabilities',
        'analysis_details',
        'ip_address',
        'user_agent',
        'status',
        'error_message',
    ];

    /**
     * تحويل الأنواع
     */
    protected $casts = [
        'probabilities' => 'array',
        'confidence' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scopes للبحث
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeByClass($query, $class)
    {
        return $query->where('predicted_class', $class);
    }

    /**
     * Accessors - الحصول على قيم معدلة
     */
    
    // رابط الصورة الكامل
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => asset('storage/' . $this->image_path),
        );
    }

    // اسم الكلاس بشكل جميل
    protected function classLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                $labels = [
                    'glioma' => 'Glioma Tumor',
                    'meningioma' => 'Meningioma Tumor',
                    'notumor' => 'No Tumor Detected',
                    'pituitary' => 'Pituitary Tumor',
                ];
                
                return $labels[$this->predicted_class] ?? $this->predicted_class;
            }
        );
    }

    // اسم الكلاس بالعربي
    protected function classLabelAr(): Attribute
    {
        return Attribute::make(
            get: function () {
                $labels = [
                    'glioma' => 'ورم دبقي',
                    'meningioma' => 'ورم سحائي',
                    'notumor' => 'لا يوجد ورم',
                    'pituitary' => 'ورم نخامي',
                ];
                
                return $labels[$this->predicted_class] ?? $this->predicted_class;
            }
        );
    }

    // مستوى الثقة كنص
    protected function confidenceLevel(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->confidence >= 90) {
                    return 'Very High';
                } elseif ($this->confidence >= 75) {
                    return 'High';
                } elseif ($this->confidence >= 60) {
                    return 'Moderate';
                } else {
                    return 'Low';
                }
            }
        );
    }

    // لون مؤشر الثقة
    protected function confidenceColor(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->confidence >= 90) {
                    return '#4ade80'; // أخضر
                } elseif ($this->confidence >= 75) {
                    return '#60a5fa'; // أزرق
                } elseif ($this->confidence >= 60) {
                    return '#fbbf24'; // أصفر
                } else {
                    return '#f87171'; // أحمر
                }
            }
        );
    }

    // تاريخ منسق
    protected function formattedDate(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->created_at->format('Y-m-d H:i:s'),
        );
    }

    // تاريخ منسق بالعربي
    protected function formattedDateAr(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->created_at->locale('ar')->isoFormat('YYYY-MM-DD HH:mm:ss'),
        );
    }

    /**
     * وصف التشخيص
     */
    public function getDiagnosisDescription($lang = 'en')
    {
        $descriptions = [
            'en' => [
                'glioma' => 'A glioma is a type of tumor that occurs in the brain and spinal cord. Gliomas begin in the glial cells that surround nerve cells.',
                'meningioma' => 'A meningioma is a tumor that arises from the meninges — the membranes that surround the brain and spinal cord. Most meningiomas are noncancerous.',
                'notumor' => 'No abnormalities detected. The brain scan appears normal with no signs of tumors or other concerning findings.',
                'pituitary' => 'A pituitary tumor is an abnormal growth in the pituitary gland. Most pituitary tumors are noncancerous growths (adenomas).',
            ],
            'ar' => [
                'glioma' => 'الورم الدبقي هو نوع من الأورام يحدث في الدماغ والحبل الشوكي. تبدأ الأورام الدبقية في الخلايا الدبقية التي تحيط بالخلايا العصبية.',
                'meningioma' => 'الورم السحائي هو ورم ينشأ من السحايا - الأغشية التي تحيط بالدماغ والحبل الشوكي. معظم الأورام السحائية غير سرطانية.',
                'notumor' => 'لم يتم اكتشاف أي تشوهات. تبدو صورة الدماغ طبيعية دون أي علامات على وجود أورام أو نتائج مثيرة للقلق.',
                'pituitary' => 'ورم الغدة النخامية هو نمو غير طبيعي في الغدة النخامية. معظم أورام الغدة النخامية هي أورام غدية غير سرطانية.',
            ],
        ];

        return $descriptions[$lang][$this->predicted_class] ?? '';
    }

    /**
     * توصيات العلاج
     */
    public function getTreatmentRecommendations($lang = 'en')
    {
        $recommendations = [
            'en' => [
                'glioma' => 'Consult a neurosurgeon immediately. Treatment may include surgery, radiation therapy, and chemotherapy.',
                'meningioma' => 'Schedule follow-up imaging. Treatment options depend on tumor size and symptoms, ranging from observation to surgery.',
                'notumor' => 'Continue with regular check-ups. Maintain a healthy lifestyle and report any new symptoms to your doctor.',
                'pituitary' => 'Consult an endocrinologist. Treatment may include medication, surgery, or radiation therapy depending on tumor type and size.',
            ],
            'ar' => [
                'glioma' => 'استشر جراح المخ والأعصاب فوراً. قد يشمل العلاج الجراحة والعلاج الإشعاعي والعلاج الكيميائي.',
                'meningioma' => 'حدد موعداً لمتابعة التصوير. تعتمد خيارات العلاج على حجم الورم والأعراض، وتتراوح من المراقبة إلى الجراحة.',
                'notumor' => 'استمر في الفحوصات الدورية. حافظ على نمط حياة صحي وأبلغ طبيبك عن أي أعراض جديدة.',
                'pituitary' => 'استشر طبيب الغدد الصماء. قد يشمل العلاج الأدوية أو الجراحة أو العلاج الإشعاعي حسب نوع الورم وحجمه.',
            ],
        ];

        return $recommendations[$lang][$this->predicted_class] ?? '';
    }
}