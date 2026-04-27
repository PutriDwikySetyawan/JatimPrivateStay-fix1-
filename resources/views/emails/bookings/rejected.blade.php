<!doctype html>
<html lang="id">
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #1f2937;">
    <h2>Booking Ditolak</h2>
    <p>Halo {{ $booking->user->name }}, mohon maaf booking Anda belum dapat kami konfirmasi.</p>
    <p><strong>Properti:</strong> {{ $booking->property->name }}</p>
    <p><strong>Tanggal:</strong> {{ $booking->check_in->format('d M Y') }} - {{ $booking->check_out->format('d M Y') }}</p>
    <p><strong>Status:</strong> Rejected</p>
    <p>Silakan lakukan booking ulang atau hubungi support bila diperlukan.</p>
</body>
</html>
