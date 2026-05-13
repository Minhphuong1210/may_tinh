<x-mail::message>
# Xin chào, {{ $user->name }}!

Chúng tôi đã nhận được yêu cầu khôi phục mật khẩu của bạn. Dưới đây là mật khẩu mới để bạn đăng nhập:

**Mật khẩu mới: {{ $password }}**

Vui lòng đổi lại mật khẩu sau khi đăng nhập để đảm bảo an toàn.

<x-mail::button :url="route('login')">
Đăng nhập ngay
</x-mail::button>

Trân trọng,<br>
{{ config('app.name') }}
</x-mail::message>
