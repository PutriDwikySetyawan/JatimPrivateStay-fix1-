<!doctype html>
<html lang="id">
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #1f2937;">
    <h2>Booking Berhasil Dibuat</h2>
    <p>Halo {{ $booking->user->name }}, booking Anda sudah kami terima dan sedang menunggu verifikasi admin.</p>
    <p><strong>Properti:</strong> {{ $booking->property->name }}</p>
    <p><strong>Check-in:</strong> {{ $booking->checkin_date_label }} {{ $booking->checkin_time_label }} WIB</p>
    <p><strong>Checkout:</strong> {{ $booking->checkout_date_label }} {{ $booking->checkout_time_label }} WIB</p>
    <p><strong>Durasi:</strong> {{ $booking->night_count }} malam</p>
    <p><strong>Total Bayar:</strong> Rp {{ number_format((float) $booking->total_payment_amount, 0, ',', '.') }}</p>
    <p><strong>Status:</strong> Pending</p>
    <p>Terima kasih telah menggunakan JatimPrivateStay.</p>
</body>
</html>
