<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Owner Disetujui</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937;">
    <h2>Pendaftaran Owner Disetujui</h2>
    <p>Halo {{ $owner->name }},</p>
    <p>Pengajuan Anda sebagai owner di JatimPrivateStay telah disetujui.</p>
    <p>Silakan login untuk mulai mengelola properti Anda.</p>
    <p>
        <a href="{{ url('/login') }}">Login ke JatimPrivateStay</a>
    </p>
    <p>Terima kasih.</p>
</body>
</html>
