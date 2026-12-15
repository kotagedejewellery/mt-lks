<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Atur ulang password MT LKS</title>
</head>
<body style="margin:0;padding:0;background-color:#f5f7fb;color:#1f2a55;font-family:'Public Sans',Arial,Helvetica,sans-serif;">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;">Tautan untuk membuat password baru akun LKS Anda, berlaku {{ $expireMinutes }} menit.</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f5f7fb;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:520px;">
                    <tr>
                        <td style="padding:0 4px 16px;">
                            <strong style="display:block;font-size:18px;line-height:24px;color:#1f2a55;">MT LKS</strong>
                            <span style="display:block;font-size:13px;line-height:18px;color:#4f5a7a;">Mentoring Spiritual</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#ffffff;border:1px solid #dce1ec;border-radius:12px;padding:32px 28px;">
                            <h1 style="margin:0 0 16px;font-size:22px;line-height:28px;font-weight:700;color:#1f2a55;">Atur ulang password</h1>
                            <p style="margin:0 0 12px;font-size:15px;line-height:24px;color:#1f2a55;">Assalamu'alaikum, {{ $name }}.</p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:24px;color:#1f2a55;">Kami menerima permintaan untuk mengatur ulang password akun LKS Anda. Pilih tombol di bawah untuk membuat password baru.</p>
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="border-radius:8px;background-color:#2b3a75;">
                                        <a href="{{ $url }}" style="display:inline-block;padding:12px 24px;font-size:15px;line-height:20px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:8px;">Buat password baru</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:24px 0 0;font-size:14px;line-height:22px;color:#4f5a7a;">Tautan ini berlaku {{ $expireMinutes }} menit dan hanya dapat dipakai sekali.</p>
                            <p style="margin:12px 0 0;font-size:14px;line-height:22px;color:#4f5a7a;">Jika Anda tidak meminta reset password, abaikan email ini. Password Anda tidak berubah.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 4px 0;font-size:12px;line-height:18px;color:#5d6886;">
                            Jika tombol tidak berfungsi, salin tautan ini ke browser:<br>
                            <a href="{{ $url }}" style="color:#2b3a75;word-break:break-all;">{{ $url }}</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
