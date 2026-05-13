<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email'], [
            'exists' => 'Email này không tồn tại trong hệ thống.'
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();
        
        // Tạo mật khẩu ngẫu nhiên
        $newPassword = \Illuminate\Support\Str::random(8);
        
        // Cập nhật vào DB
        $user->password = \Illuminate\Support\Facades\Hash::make($newPassword);
        $user->save();

        // Gửi mail qua Queue
        \App\Jobs\SendPasswordJob::dispatch($user, $newPassword);

        return back()->with('success', 'Mật khẩu mới đã được gửi đến email của bạn.');
    }
}
