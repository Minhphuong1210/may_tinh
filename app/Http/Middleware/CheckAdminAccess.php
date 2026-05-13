<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Kiểm tra user đã đăng nhập và có quyền truy cập admin panel.
 * User cần có ít nhất 1 role bất kỳ (admin, quản lý kho, đơn hàng,...)
 * để vào được /admin.
 */
class CheckAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập!');
        }

        $user = auth()->user();

        // Kiểm tra user có ít nhất 1 role (nghĩa là là staff)
        if ($user->roles()->count() === 0) {
            abort(403, 'Bạn không có quyền truy cập trang quản trị.');
        }

        // Kiểm tra status active
        if ($user->status != 1) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Tài khoản đã bị khoá!');
        }

        return $next($request);
    }
}
