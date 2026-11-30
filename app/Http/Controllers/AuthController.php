<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * عرض صفحة تسجيل الدخول
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * عرض صفحة التسجيل
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    /**
     * تسجيل الدخول
     */
    public function login(Request $request)
    {
        // التحقق من البيانات
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        // محاولة تسجيل الدخول
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // التحقق من أن الحساب نشط
            if (!$user->is_active) {
                Auth::logout();
                return response()->json([
                    'success' => false,
                    'message' => 'حسابك غير نشط. يرجى التواصل مع الإدارة'
                ], 403);
            }

            // تحديث وقت آخر تسجيل دخول
          //  $user->updateLastLogin();//

            // تسجيل النشاط
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'login',
                'description' => 'تسجيل دخول ناجح',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // إعادة توليد الجلسة لمنع session fixation
            $request->session()->regenerate();

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الدخول بنجاح',
                'redirect' => route('dashboard'),
                'user' => [
                    'name' => $user->full_name,
                    'email' => $user->email
                ]
            ]);
        }

        // تسجيل محاولة فاشلة
        DB::table('failed_login_attempts')->insert([
            'email' => $request->email,
            'ip_address' => $request->ip(),
            'attempted_at' => now()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'
        ], 401);
    }

    /**
     * التسجيل
     */
    public function register(Request $request)
    {
        // التحقق من البيانات
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',      // حرف صغير
                'regex:/[A-Z]/',      // حرف كبير
                'regex:/[0-9]/',      // رقم
                'regex:/[@$!%*#?&]/', // رمز خاص
            ],
            'password_confirmation' => 'required|same:password',
            'agree_terms' => 'required|accepted',
        ], [
            'full_name.required' => 'الاسم الكامل مطلوب',
            'full_name.min' => 'الاسم يجب أن يكون 3 أحرف على الأقل',
            'full_name.regex' => 'الاسم يجب أن يحتوي على حروف فقط',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'password.regex' => 'كلمة المرور يجب أن تحتوي على حرف كبير وصغير ورقم ورمز خاص',
            'password_confirmation.required' => 'تأكيد كلمة المرور مطلوب',
            'password_confirmation.same' => 'كلمة المرور غير متطابقة',
            'agree_terms.accepted' => 'يجب الموافقة على الشروط والأحكام',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // إنشاء المستخدم
            $user = User::create([
                'full_name' => $request->full_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),

            ]);

            // تسجيل النشاط
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'register',
                'description' => 'تسجيل حساب جديد',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // تسجيل دخول تلقائي
            Auth::login($user);
            $request->session()->regenerate();

            return response()->json([
                'success' => true,
                'message' => 'تم إنشاء الحساب بنجاح! مرحباً ' . $user->full_name,
                'redirect' => route('dashboard'),
                'user' => [
                    'name' => $user->full_name,
                    'email' => $user->email
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        // تسجيل النشاط
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'logout',
                'description' => 'تسجيل خروج',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

     return redirect()->route('brain-tumor.welcome');
    }

    /**
     * التحقق من حالة المصادقة
     */
    public function checkAuth()
    {
        if (Auth::check()) {
            return response()->json([
                'authenticated' => true,
                'user' => [
                    'name' => Auth::user()->full_name,
                    'email' => Auth::user()->email
                ]
            ]);
        }

        return response()->json([
            'authenticated' => false
        ], 401);
    }
}
