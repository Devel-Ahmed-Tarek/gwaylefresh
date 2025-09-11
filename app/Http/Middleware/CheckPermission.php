<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        // التحقق من تسجيل دخول الأدمن
        if (! auth('admin')->check()) {
            return redirect()->route('admin.login');
        }

        $admin = auth('admin')->user();

        // التحقق من وجود الصلاحية
        if (! $admin->can($permission)) {
            // إذا كان الطلب AJAX، أرسل استجابة JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ليس لديك صلاحية للوصول إلى هذا المورد',
                ], 403);
            }

            // إذا كان طلب عادي، أرسل رسالة خطأ
            return redirect()->back()->with('error', 'ليس لديك صلاحية للوصول إلى هذا المورد');
        }

        return $next($request);
    }
}
