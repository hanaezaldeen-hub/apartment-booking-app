<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
  // ...
public function handle(Request $request, Closure $next)
{
    // يتم هنا التحقق مرتين: مسجل دخول AND لديه صلاحية أدمن
    if (Auth::check() && Auth::user()->role == 'Admin') {
        return $next($request);
    }

    // ⬅️ في حال عدم تحقق الشرطين (أو أحدهما)، يتم توجيه المستخدم لصفحة الدخول.
    // يفضل توجيهه لصفحة الدخول فقط لضمان عدم ظهور رسالة خطأ طويلة.
    return redirect()->route('admin.login');
}
}