<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Properti Disetujui</title>
</head>
<body style="margin:0; padding:0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f4faf6; color:#1a2d24;">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:#f4faf6; padding:24px;">
        <tr>
            <td align="center">
                <table role="presentation" cellpadding="0" cellspacing="0" width="600" style="max-width:600px; background:#ffffff; border:1px solid #dfeee5; border-radius:18px; overflow:hidden;">
                    <tr>
                        <td style="padding:24px 28px; background:#e8f6ef;">
                            <h1 style="margin:0 0 6px; font-size:24px;">Properti Anda Disetujui</h1>
                            <p style="margin:0; color:#3f5b4f;">Selamat! Properti Anda sudah aktif di JatimPrivateStay.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 28px;">
                            <p style="margin:0 0 12px;">Halo {{ $property->owner?->name ?? 'Owner' }},</p>
                            <p style="margin:0 0 12px;">Properti berikut telah disetujui oleh admin dan kini tampil di website:</p>
                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;">
                                <tr>
                                    <td style="padding:10px 0; border-bottom:1px solid #eef4f0;">
                                        <strong>Nama Properti:</strong> {{ $property->name }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0; border-bottom:1px solid #eef4f0;">
                                        <strong>Kota:</strong> {{ $property->city }}, {{ $property->province }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0;">
                                        <strong>Status:</strong> Aktif
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:16px 0 0; color:#3f5b4f;">Terima kasih sudah mempercayakan listing Anda di JatimPrivateStay.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 28px; background:#f8fbf9; color:#6b7f74; font-size:12px;">
                            Email ini dikirim otomatis. Jika Anda memiliki pertanyaan, silakan hubungi tim kami.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
