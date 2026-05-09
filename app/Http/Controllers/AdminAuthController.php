<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{


    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone_number' => ['required', 'string'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            //  هنا يبدأ الفحص الحاسم لتحديد صلاحية الأدمن
            if (Auth::user()->role == 'Admin') {
                // المستخدم أدمن، يتم توجيهه بنجاح
                return redirect()->intended(route('admin.dashboard'));
            }

            //  إذا وصل التنفيذ إلى هنا: هذا يعني أن الباسوورد ورقم الهاتف صحيحان، لكن المستخدم ليس أدمن (is_admin ليس 1)

            // 1. تسجيل خروج الحساب الذي قام بتسجيل الدخول للتو لمنعه من الوصول لأي صفحة محمية.
            Auth::logout();

            // 2. إرجاع رسالة الخطأ المخصصة لعدم الصلاحية.
            return back()->withErrors([
                'phone_number' => 'ليس لديك الصلاحية للدخول كمسؤول.',
            ]);
        }

        // هذا الخطأ يظهر فقط إذا فشل تسجيل الدخول بالكامل (رقم هاتف أو كلمة مرور خاطئة)
        return back()->withErrors([
            'phone_number' => 'رقم الهاتف أو كلمة المرور غير صحيحة.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }


}
