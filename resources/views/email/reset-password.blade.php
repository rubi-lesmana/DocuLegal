<!DOCTYPE html>
<html lang="id">

<body style="margin:0; padding:24px; background:#f4f4f5; font-family:Arial, sans-serif;">
    <div style="max-width:560px; margin:auto; padding:32px; background:#ffffff; border-radius:8px; text-align:center;">
        <h2>Halo, {{ $user->name }}!</h2>
        <p>Kami menerima permintaan reset password untuk akun Anda.</p>
        <p style="margin:32px 0;">
            <a href="{{ $url }}"
                style="background:#2563eb; color:#ffffff; padding:12px 24px; border-radius:6px; text-decoration:none;">
                Reset Password
            </a>
        </p>
        <p>Link berlaku {{ config('auth.passwords.' . config('fortify.passwords') . '.expire') }} menit.
            Abaikan email ini jika Anda tidak memintanya.</p>
        <p style="font-size:12px; color:#71717a; word-break:break-all;">{{ $url }}</p>
    </div>
</body>

</html>
