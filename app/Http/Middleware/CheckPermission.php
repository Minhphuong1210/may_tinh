<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Kiểm tra user có quyền cụ thể trước khi thực hiện hành động.
 *
 * Cách dùng trong routes:
 *   ->middleware('permission:products.create')
 *   ->middleware('permission:orders.view')
 *
 * Admin (role name = 'admin') luôn được bypass toàn bộ quyền.
 */
class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = auth()->user();

        if (!$user) {
            abort(401);
        }

        // Admin bypass tất cả
        if ($user->hasRole('admin')) {
            return $next($request);
        }

        // Kiểm tra quyền cụ thể
        if (!$user->hasPermission($permission)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Bạn không có quyền thực hiện thao tác này.'], 403);
            }

            abort(403, 'Bạn không có quyền thực hiện thao tác này.');
        }

        return $next($request);
    }
}
