<?php

namespace App\Http\Controllers;

use App\Models\Prediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BrainTumorController extends Controller
{
    /**
     * عرض الصفحة الرئيسية (Welcome)
     */
    public function welcome()
    {
        return view('brain-tumor.welcome');
    }

    /**
     * عرض صفحة التحليل (رفع الصورة)
     */
    public function index()
    {
        // إحصائيات سريعة
        $stats = [
            'total_scans' => Prediction::count(),
            'today_scans' => Prediction::whereDate('created_at', today())->count(),
            'accuracy' => 93.44, // دقة الموديل
        ];

        return view('brain-tumor.index', compact('stats'));
    }

    /**
     * تحليل الصورة والتنبؤ
     */
    public function predict(Request $request)
    {
        // التحقق من البيانات
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:10240', // 10MB max
        ], [
            'image.required' => 'Please upload an image file.',
            'image.image' => 'The file must be a valid image.',
            'image.mimes' => 'Only JPG, JPEG, and PNG formats are supported.',
            'image.max' => 'The image size must not exceed 10MB.',
        ]);

        try {
            // حفظ الصورة
            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('uploads', $imageName, 'public');
            $fullPath = storage_path('app/public/' . $imagePath);

            // إنشاء سجل في قاعدة البيانات
            $prediction = Prediction::create([
                'image_path' => $imagePath,
                'image_name' => $image->getClientOriginalName(),
                'original_size' => $image->getSize(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'pending',
                'predicted_class' => '',
                'confidence' => 0,
                'probabilities' => [],
            ]);

            // مسارات Python والموديل
            $pythonExe = $this->getPythonExecutable();
            $scriptPath = base_path('ml_models/predict.py');
            $modelPath = base_path('ml_models/brain_tumor_cnn_99_final.h5');

            // التحقق من وجود الملفات
            if (!file_exists($scriptPath)) {
                throw new \Exception('Python script not found at: ' . $scriptPath);
            }

            if (!file_exists($modelPath)) {
                throw new \Exception('Model file not found at: ' . $modelPath);
            }

            // تنفيذ Python Script
            $command = sprintf(
                '%s %s %s %s 2>&1',
                escapeshellarg($pythonExe),
                escapeshellarg($scriptPath),
                escapeshellarg($fullPath),
                escapeshellarg($modelPath)
            );

            Log::info('Executing Python command: ' . $command);

            $output = shell_exec($command);

            Log::info('Python output: ' . $output);

            // تحليل النتيجة
            $result = json_decode($output, true);

            if (!$result || !isset($result['success'])) {
                throw new \Exception('Invalid response from prediction script. Output: ' . $output);
            }

            if (!$result['success']) {
                throw new \Exception($result['error'] ?? 'Prediction failed');
            }

            // تحديث السجل بالنتائج
            $prediction->update([
                'predicted_class' => $result['predicted_class'],
                'confidence' => $result['confidence'],
                'probabilities' => $result['probabilities'],
                'analysis_details' => json_encode($result),
                'status' => 'completed',
            ]);

            // إرجاع النتيجة كـ JSON
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $prediction->id,
                    'predicted_class' => $result['predicted_class'],
                    'predicted_class_label' => $prediction->class_label,
                    'predicted_class_label_ar' => $prediction->class_label_ar,
                    'confidence' => $result['confidence'],
                    'confidence_level' => $prediction->confidence_level,
                    'confidence_color' => $prediction->confidence_color,
                    'probabilities' => $result['probabilities'],
                    'image_url' => $prediction->image_url,
                    'diagnosis_en' => $prediction->getDiagnosisDescription('en'),
                    'diagnosis_ar' => $prediction->getDiagnosisDescription('ar'),
                    'treatment_en' => $prediction->getTreatmentRecommendations('en'),
                    'treatment_ar' => $prediction->getTreatmentRecommendations('ar'),
                    'created_at' => $prediction->formatted_date,
                ]
            ]);

        } catch (\Exception $e) {
            // تسجيل الخطأ
            Log::error('Prediction error: ' . $e->getMessage());

            // حذف الصورة إذا فشل التحليل
            if (isset($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            // تحديث السجل بالخطأ
            if (isset($prediction)) {
                $prediction->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to analyze image: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * عرض سجل التنبؤات
     */
    public function history()
    {
        $predictions = Prediction::completed()
            ->recent()
            ->paginate(20);

        // إحصائيات
        $stats = [
            'total' => Prediction::completed()->count(),
            'glioma' => Prediction::completed()->byClass('glioma')->count(),
            'meningioma' => Prediction::completed()->byClass('meningioma')->count(),
            'notumor' => Prediction::completed()->byClass('notumor')->count(),
            'pituitary' => Prediction::completed()->byClass('pituitary')->count(),
        ];

        return view('brain-tumor.history', compact('predictions', 'stats'));
    }

    /**
     * حذف تنبؤ معين
     */
    public function destroy($id)
    {
        try {
            $prediction = Prediction::findOrFail($id);

            // حذف الصورة
            Storage::disk('public')->delete($prediction->image_path);

            // حذف السجل
            $prediction->delete();

            return response()->json([
                'success' => true,
                'message' => 'Prediction deleted successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete prediction: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * الحصول على مسار Python Executable
     */
    private function getPythonExecutable()
    {
        // في Windows
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // جرب المسارات الشائعة
            $possiblePaths = [
                'python',
                'C:\Python312\python.exe',
                'C:\Python311\python.exe',
                'C:\Python310\python.exe',
                'C:\Users\\' . get_current_user() . '\AppData\Local\Programs\Python\Python312\python.exe',
                'C:\Users\\' . get_current_user() . '\AppData\Local\Programs\Python\Python311\python.exe',
            ];

            foreach ($possiblePaths as $path) {
                $testCommand = $path . ' --version 2>&1';
                $output = shell_exec($testCommand);
                if ($output && strpos($output, 'Python') !== false) {
                    return $path;
                }
            }

            return 'python'; // افتراضي
        }

        // في Linux/Mac
        return 'python3';
    }
}