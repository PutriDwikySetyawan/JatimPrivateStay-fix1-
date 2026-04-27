<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Owner Ditolak</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6;">
    <h2>Pendaftaran Owner Ditolak</h2>
    <p>Halo {{ $owner->name }},</p>
    <p>Pengajuan Anda sebagai owner di JatimPrivateStay belum dapat kami setujui saat ini.</p>

    @if($owner->admin_note)
        <p><strong>Catatan admin:</strong> {{ $owner->admin_note }}</p>
    @endif

    <p>Silakan perbaiki data yang diperlukan lalu ajukan kembali.</p>
    <p>Terima kasih.</p>
</body>
</html>
