<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $ownerId = (int) $request->user()->id;

        Booking::syncCompletedBookings(ownerId: $ownerId);

        $bookings = $this->getOwnerBookings($ownerId);

        return view('owner.booking.booking_masuk', [
            'bookings' => $bookings,
        ]);
    }

    public function exportPdf(Request $request): Response
    {
        $ownerId = (int) $request->user()->id;

        Booking::syncCompletedBookings(ownerId: $ownerId);

        $bookings = $this->getOwnerBookings($ownerId);
        $pdfContent = $this->buildBookingsPdf($bookings, $request->user()->name ?? 'Owner');
        $filename = 'booking-masuk-owner-' . now('Asia/Jakarta')->format('Ymd-His') . '.pdf';

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => (string) strlen($pdfContent),
        ]);
    }

    private function getOwnerBookings(int $ownerId): Collection
    {
        return Booking::query()
            ->whereHas('property', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->with([
                'user:id,name,email',
                'property:id,name,owner_id',
            ])
            ->latest()
            ->get()
            ->map(function (Booking $booking) {
                $paymentMethodLabel = match ((string) $booking->payment_method) {
                    'ewallet_ovo' => 'E-Wallet OVO',
                    'ewallet_gopay' => 'E-Wallet GoPay',
                    'ewallet_dana' => 'E-Wallet DANA',
                    'bank_bca' => 'Transfer Bank BCA',
                    'bank_mandiri' => 'Transfer Bank Mandiri',
                    'bank_bni' => 'Transfer Bank BNI',
                    'bank_bri' => 'Transfer Bank BRI',
                    default => '-',
                };

                return [
                    'id' => $booking->id,
                    'code' => 'BK-' . str_pad((string) $booking->id, 5, '0', STR_PAD_LEFT),
                    'guest_name' => $booking->user?->name ?? 'Tamu',
                    'guest_email' => $booking->user?->email ?? '-',
                    'property_name' => $booking->property?->name ?? '-',
                    'check_in' => $booking->checkin_datetime?->timezone('Asia/Jakarta')->toDateString(),
                    'check_out' => $booking->checkout_datetime?->timezone('Asia/Jakarta')->toDateString(),
                    'check_in_label' => $booking->checkin_date_label . ' ' . $booking->checkin_time_label . ' WIB',
                    'check_out_label' => $booking->checkout_date_label . ' ' . $booking->checkout_time_label . ' WIB',
                    'nights' => (int) ($booking->night_count ?? 0),
                    'total' => (float) $booking->total_payment_amount,
                    'total_formatted' => number_format((float) $booking->total_payment_amount, 0, ',', '.'),
                    'service_fee' => (float) $booking->service_fee_amount,
                    'service_fee_formatted' => number_format((float) $booking->service_fee_amount, 0, ',', '.'),
                    'owner_income' => (float) $booking->subtotal_amount,
                    'owner_income_formatted' => number_format((float) $booking->subtotal_amount, 0, ',', '.'),
                    'payment_method' => (string) $booking->payment_method,
                    'payment_method_label' => $paymentMethodLabel,
                    'payment_proof_url' => $booking->payment_proof ? storage_asset($booking->payment_proof) : null,
                    'booked_at_label' => $booking->created_at
                        ? $booking->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') . ' WIB'
                        : '-',
                    'status' => (string) $booking->status,
                ];
            })
            ->values();
    }

    private function buildBookingsPdf(Collection $bookings, string $ownerName): string
    {
        $pages = [];
        $pageWidth = 595;
        $pageHeight = 842;
        $left = 40;
        $top = 802;
        $lineHeight = 16;

        $lines = [
            ['text' => 'Laporan Booking Masuk Owner', 'size' => 18],
            ['text' => 'Owner: ' . $ownerName, 'size' => 11],
            ['text' => 'Diunduh: ' . now('Asia/Jakarta')->translatedFormat('d M Y H:i') . ' WIB', 'size' => 11],
            ['text' => 'Total Booking: ' . $bookings->count(), 'size' => 11],
            ['text' => str_repeat('-', 80), 'size' => 10],
        ];

        foreach ($bookings as $index => $booking) {
            $status = match ((string) data_get($booking, 'status', 'pending')) {
                'pending' => 'Pending',
                'approved', 'confirmed' => 'Approved',
                'completed' => 'Selesai',
                'cancelled' => 'Batal',
                default => ucfirst((string) data_get($booking, 'status', 'pending')),
            };

            $entryLines = [
                sprintf(
                    '%d. %s | %s | Rp %s',
                    $index + 1,
                    (string) data_get($booking, 'code', '-'),
                    $status,
                    number_format((float) data_get($booking, 'total', 0), 0, ',', '.')
                ),
                '   Tamu: ' . $this->truncatePdfText((string) data_get($booking, 'guest_name', '-'), 72),
                '   Properti: ' . $this->truncatePdfText((string) data_get($booking, 'property_name', '-'), 68),
                '   Jadwal: ' . $this->truncatePdfText(
                    (string) data_get($booking, 'check_in_label', '-') . ' - ' . (string) data_get($booking, 'check_out_label', '-'),
                    62
                ),
                ['text' => '', 'size' => 10],
            ];

            foreach ($entryLines as $entryLine) {
                if (is_array($entryLine)) {
                    $lines[] = $entryLine;
                    continue;
                }

                $lines[] = ['text' => $entryLine, 'size' => 10];
            }
        }

        $cursorY = $top;
        $currentPage = [];

        foreach ($lines as $line) {
            $size = (int) ($line['size'] ?? 10);
            $text = (string) ($line['text'] ?? '');
            $requiredHeight = $text === '' ? 10 : $lineHeight + ($size >= 18 ? 8 : 0);

            if ($cursorY - $requiredHeight < 45) {
                $pages[] = $currentPage;
                $currentPage = [];
                $cursorY = $top;
            }

            if ($text !== '') {
                $currentPage[] = [
                    'x' => $left,
                    'y' => $cursorY,
                    'text' => $text,
                    'size' => $size,
                ];
            }

            $cursorY -= $requiredHeight;
        }

        if ($currentPage !== []) {
            $pages[] = $currentPage;
        }

        return $this->buildRawPdfDocument($pages, $pageWidth, $pageHeight);
    }

    private function buildRawPdfDocument(array $pages, int $pageWidth, int $pageHeight): string
    {
        $objects = [];
        $objects[] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[] = '<< /Type /Pages /Count ' . count($pages) . ' /Kids [' . $this->buildPageReferences($pages) . '] >>';

        $fontObjectNumber = 3 + (count($pages) * 2);

        foreach ($pages as $pageIndex => $pageLines) {
            $pageObjectNumber = 3 + ($pageIndex * 2);
            $contentObjectNumber = $pageObjectNumber + 1;

            $stream = $this->buildPdfTextStream($pageLines);

            $objects[] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' . $pageWidth . ' ' . $pageHeight . '] /Resources << /Font << /F1 ' . $fontObjectNumber . ' 0 R >> >> /Contents ' . $contentObjectNumber . ' 0 R >>';
            $objects[] = '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream";
        }

        $objects[] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1) . " 0 obj\n" . $object . "\nendobj\n";
        }

        $xrefPosition = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf('%010d 00000 n ', $offsets[$i]) . "\n";
        }

        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xrefPosition . "\n%%EOF";

        return $pdf;
    }

    private function buildPageReferences(array $pages): string
    {
        $references = [];

        foreach (array_keys($pages) as $pageIndex) {
            $references[] = (3 + ($pageIndex * 2)) . ' 0 R';
        }

        return implode(' ', $references);
    }

    private function buildPdfTextStream(array $pageLines): string
    {
        $commands = ['BT'];

        foreach ($pageLines as $line) {
            $size = (int) ($line['size'] ?? 10);
            $x = (int) ($line['x'] ?? 40);
            $y = (int) ($line['y'] ?? 800);
            $text = $this->escapePdfText((string) ($line['text'] ?? ''));

            $commands[] = sprintf('/F1 %d Tf 1 0 0 1 %d %d Tm (%s) Tj', $size, $x, $y, $text);
        }

        $commands[] = 'ET';

        return implode("\n", $commands);
    }

    private function escapePdfText(string $text): string
    {
        $converted = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);

        if ($converted === false) {
            $converted = preg_replace('/[^\x20-\x7E]/', '', $text) ?? '';
        }

        return str_replace(
            ['\\', '(', ')'],
            ['\\\\', '\\(', '\\)'],
            $converted
        );
    }

    private function truncatePdfText(string $text, int $limit): string
    {
        $trimmed = trim($text);

        if (mb_strwidth($trimmed, 'UTF-8') <= $limit) {
            return $trimmed;
        }

        return rtrim(mb_strimwidth($trimmed, 0, $limit - 3, '', 'UTF-8')) . '...';
    }
}
