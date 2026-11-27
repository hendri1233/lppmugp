<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $judul }}</title></head>
<body style="margin:0;padding:0;background:#F5F8FD;font-family:Arial,Helvetica,sans-serif;color:#1F2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F8FD;padding:24px 12px;">
        <tr><td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#FFFFFF;border:1px solid #E5E7EB;border-radius:12px;overflow:hidden;">
                <tr><td style="background:#0B2A5B;padding:18px 24px;color:#FFFFFF;">
                    <strong style="font-size:18px;">LPPM UGP</strong><br>
                    <span style="font-size:13px;color:#C7D7F4;">Universitas Gajah Putih Takengon</span>
                </td></tr>
                <tr><td style="height:4px;background:#C9A227;font-size:0;line-height:0;">&nbsp;</td></tr>
                <tr><td style="padding:28px 24px;">
                    <p style="margin:0 0 12px;font-size:16px;">Yth. {{ $nama }},</p>
                    <h1 style="margin:0 0 12px;font-size:20px;color:#0B2A5B;">{{ $judul }}</h1>
                    <p style="margin:0 0 20px;font-size:16px;line-height:1.6;">{{ $pesan }}</p>
                    @if ($tautan)
                        <a href="{{ $tautan }}" style="display:inline-block;background:#123F8A;color:#FFFFFF;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:8px;font-size:15px;">{{ $teksTombol }}</a>
                        <p style="margin:20px 0 0;font-size:13px;color:#4B5563;">Jika tombol tidak berfungsi, salin tautan berikut ke peramban Anda:<br><a href="{{ $tautan }}" style="color:#123F8A;word-break:break-all;">{{ $tautan }}</a></p>
                    @endif
                </td></tr>
                <tr><td style="padding:16px 24px;border-top:1px solid #E5E7EB;font-size:12px;color:#4B5563;">
                    Email ini dikirim otomatis oleh Sistem Surat Tugas LPPM UGP. Mohon tidak membalas email ini.<br>
                    © {{ date('Y') }} LPPM Universitas Gajah Putih Takengon
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
