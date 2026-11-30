<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BrainTumorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Brain Tumor Analysis Routes
|--------------------------------------------------------------------------
*/

// إعادة توجيه الصفحة الرئيسية للموقع
Route::get('/', function () {
    return redirect()->route('brain-tumor.welcome');
});

// ============================================================
// مجموعة routes الخاصة بتطبيق Brain Tumor
// ============================================================
Route::prefix('brain-tumor')->name('brain-tumor.')->group(function () {
    
    // الصفحة الرئيسية (Welcome)
    Route::get('/', [BrainTumorController::class, 'welcome'])->name('welcome');
    
    // صفحة التحليل (رفع الصورة) - تتطلب تسجيل دخول
    Route::get('/analysis', [BrainTumorController::class, 'index'])
        ->name('index')
        ->middleware('auth');
    
    // تحليل الصورة (API) - تتطلب تسجيل دخول
    Route::post('/predict', [BrainTumorController::class, 'predict'])
        ->name('predict')
        ->middleware('auth');
    
    // سجل التنبؤات - تتطلب تسجيل دخول
    Route::get('/history', [BrainTumorController::class, 'history'])
        ->name('history')
        ->middleware('auth');
    
    // حذف تنبؤ - تتطلب تسجيل دخول
    Route::delete('/delete/{id}', [BrainTumorController::class, 'destroy'])
        ->name('destroy')
        ->middleware('auth');
});

// ============================================================
// مسارات المصادقة (Authentication Routes)
// ============================================================

// صفحة تسجيل الدخول
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login')
    ->middleware('guest');

// معالجة تسجيل الدخول
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

// صفحة إنشاء حساب
Route::get('/signin', [AuthController::class, 'showRegister'])
    ->name('signin')
    ->middleware('guest');

// معالجة إنشاء الحساب
Route::post('/signin', [AuthController::class, 'register'])
    ->middleware('guest');

// تسجيل الخروج
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ============================================================
// صفحات المحتوى (Content Pages)
// ============================================================

// صفحة Personal Experiences
Route::get('/personal-experiences', [PageController::class, 'personalExperiences'])
    ->name('personal-experiences');

// صفحة Treatment
Route::get('/treatment', [PageController::class, 'treatment'])
    ->name('treatment');

// ============================================================
// صفحات إضافية (اختيارية)
// ============================================================

// صفحة حول (About)
Route::get('/about', [PageController::class, 'about'])->name('about');

// صفحة الاتصال (Contact)
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// ============================================================
// لوحة التحكم (Dashboard) - تتطلب تسجيل دخول
// ============================================================

Route::middleware(['auth'])->group(function () {
    
    // لوحة التحكم الرئيسية
    Route::get('/dashboard', [PageController::class, 'dashboard'])
        ->name('dashboard');
    
    // الملف الشخصي
    Route::get('/profile', [PageController::class, 'profile'])
        ->name('profile');
    
    // تحديث الملف الشخصي
    Route::put('/profile/update', [PageController::class, 'updateProfile'])
        ->name('profile.update');
});

// ============================================================
// API Routes (اختياري - للاستخدام المستقبلي)
// ============================================================

Route::prefix('api')->name('api.')->group(function () {
    
    // التحقق من حالة المصادقة
    Route::get('/auth/check', [AuthController::class, 'checkAuth'])
        ->name('auth.check');
});
