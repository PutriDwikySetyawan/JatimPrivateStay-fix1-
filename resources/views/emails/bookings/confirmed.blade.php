<!doctype html>
<html lang="id">
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #1f2937;">
    <h2>Booking Di-approve</h2>
    <p>Halo {{ $booking->user->name }}, booking Anda telah di-approve oleh admin.</p>
    <p><strong>Properti:</strong> {{ $booking->property->name }}</p>
    <p><strong>Tanggal:</strong> {{ $booking->check_in->format('d M Y') }} - {{ $booking->check_out->format('d M Y') }}</p>
    <p><strong>Total Bayar:</strong> Rp {{ number_format((float) $booking->total_payment_amount, 0, ',', '.') }}</p>
    <p><strong>Status:</strong> Approved</p>
    <p>Selamat menikmati pengalaman menginap Anda.</p>
</body>
</html>
