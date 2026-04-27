<!doctype html>
<html lang="id">
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #1f2937;">
    <h2>Reminder Checkout Booking Anda</h2>
    <p>Halo {{ $booking->user->name }}, booking Anda akan segera selesai.</p>
    <p><strong>Properti:</strong> {{ $booking->property->name }}</p>
    <p><strong>Waktu checkout:</strong> {{ $booking->checkout_date_label }} pukul {{ $booking->checkout_time_label }} WIB</p>
    <p>Silakan bersiap checkout tepat waktu sesuai jam booking awal Anda. Terima kasih sudah menginap bersama JatimPrivateStay.</p>
    <p style="margin-top: 18px;">
        <a href="{{ route('customer.booking.history') }}" style="display:inline-block; padding:10px 16px; background:#0d6efd; color:#fff; text-decoration:none; border-radius:8px;">
            Buka Riwayat Booking & Review
        </a>
    </p>
</body>
</html>
