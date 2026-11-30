<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
</head>

<body style="margin:0; padding:24px; background:#f4f4f5; font-family:Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="max-width:560px; margin:auto; background:#ffffff; border-radius:8px;">
        <tr>
            <td style="padding:32px; color:#27272a;">
                <h2 style="margin-top:0;">Halo, {{ $user->name }}!</h2>
                <p>Klik tombol di bawah untuk memverifikasi email Anda.</p>

                <p style="text-align:center; margin:32px 0;">
                    <a href="{{ $url }}"
                        style="background:#2563eb; color:#ffffff; padding:12px 24px; border-radius:6px; text-decoration:none;">
                        Verifikasi Email
                    </a>
                </p>

                <p style="font-size:12px; color:#71717a; word-break:break-all;">
                    Jika tombol tidak berfungsi, salin link ini ke browser:<br>
                    {{ $url }}
                </p>
            </td>
        </tr>
    </table>
</body>

</html>
