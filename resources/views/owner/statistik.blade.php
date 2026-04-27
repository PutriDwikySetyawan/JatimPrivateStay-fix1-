@extends('owner.layouts.app')

@section('title', 'Owner - Statistik | JatimPrivateStay')
@section('main_class', 'stat-page')

@push('styles')
<style>
    .stat-page {
        background: radial-gradient(900px 420px at 5% -10%, #e2f6e9 0%, transparent 65%),
                    radial-gradient(900px 520px at 110% 0%, #dff4ea 0%, transparent 55%),
                    #f4faf6;
        min-height: 100vh;
    }

    .stat-page .owner-page-shell {
        padding: 16px 28px 80px;
        position: relative;
        z-index: 1;
    }

    .stat-hero {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
    }

    .stat-hero h1 {
        margin: 0 0 8px;
        font-size: 32px;
        font-weight: 800;
        color: #132947;
    }

    .stat-hero p {
        margin: 0;
        color: #4b5f77;
        max-width: 640px;
    }

    .stat-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .stat-actions span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #d6e1ef;
        background: #fff;
        color: #23364d;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: #ffffff;
        border: 1px solid #dde6f2;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 18px 45px rgba(29, 60, 99, 0.10);
    }

    .stat-card span {
        display: block;
        color: #6f819a;
        font-size: 12px;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
    }

    .stat-card strong {
        font-size: 26px;
        color: #1c2b3b;
        font-weight: 800;
    }

    .stat-panels {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 18px;
        margin-bottom: 18px;
    }

    .stat-panel {
        background: #ffffff;
        border: 1px solid #dde6f2;
        border-radius: 18px;
        box-shadow: 0 18px 45px rgba(29, 60, 99, 0.10);
        padding: 20px;
    }

    .stat-panel h2 {
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 10px;
        color: #132947;
    }

    .stat-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px dashed #dce6f2;
        font-size: 14px;
        color: #1b2a3a;
    }

    .stat-row:last-child {
        border-bottom: 0;
    }

    .stat-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background: #e6f3ff;
        color: #1c5e9b;
    }

    .stat-badge.green {
        background: #e0f4ea;
        color: #2b7a52;
    }

    .stat-badge.orange {
        background: #fff0d6;
        color: #a4651c;
    }

    .chart-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 18px;
    }

    .chart-card {
        background: #ffffff;
        border: 1px solid #dde6f2;
        border-radius: 18px;
        box-shadow: 0 18px 45px rgba(29, 60, 99, 0.10);
        padding: 20px;
    }

    .chart-card h2 {
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 12px;
        color: #132947;
    }

    .chart-canvas-wrap {
        position: relative;
        min-height: 290px;
    }

    .chart-empty {
        min-height: 240px;
        display: grid;
        place-items: center;
        color: #6f819a;
        font-weight: 600;
        border: 1px dashed #dce6f2;
        border-radius: 12px;
        background: #f9fcff;
    }

    @media (max-width: 900px) {
        .stat-hero {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')
<div class="owner-page-shell">
    <div class="stat-hero">
        <div>
            <h1>Statistik</h1>
            <p>Ringkasan performa properti Anda berdasarkan booking dan pendapatan.</p>
        </div>
        <div class="stat-actions">
            <span><i class="bi bi-calendar-week"></i>6 Bulan Terakhir</span>
            <span><i class="bi bi-bar-chart-line"></i>Data Real-Time</span>
        </div>
    </div>

    <section class="stat-grid">
        <div class="stat-card">
            <span>Total Pendapatan</span>
            <strong>Rp {{ number_format((float) data_get($stats, 'revenue', 0), 0, ',', '.') }}</strong>
        </div>
        <div class="stat-card">
            <span>Jumlah Booking</span>
            <strong>{{ number_format((int) data_get($stats, 'bookings', 0), 0, ',', '.') }}</strong>
        </div>
        <div class="stat-card">
            <span>Okupansi Rata-rata</span>
            <strong>{{ (int) data_get($stats, 'occupancy', 0) }}%</strong>
        </div>
        <div class="stat-card">
            <span>Rating Rata-rata</span>
            <strong>{{ number_format((float) data_get($stats, 'rating', 0), 1, ',', '.') }}</strong>
        </div>
    </section>

    <section class="stat-panels">
        <article class="stat-panel">
            <h2>Performa Bulan Ini</h2>
            <div class="stat-row">
                <span>Pendapatan Bulan Ini</span>
                <span class="stat-badge green">Rp {{ number_format((float) data_get($monthly, 'revenue', 0), 0, ',', '.') }}</span>
            </div>
            <div class="stat-row">
                <span>Booking Bulan Ini</span>
                <span class="stat-badge">{{ number_format((int) data_get($monthly, 'bookings', 0), 0, ',', '.') }}</span>
            </div>
            <div class="stat-row">
                <span>Pembatalan</span>
                <span class="stat-badge orange">{{ number_format((int) data_get($monthly, 'cancelled', 0), 0, ',', '.') }}</span>
            </div>
        </article>

        <article class="stat-panel">
            <h2>Properti Terlaris</h2>
            @forelse ($topProperties as $topProperty)
                <div class="stat-row">
                    <span>{{ data_get($topProperty, 'property_name', 'Properti') }}</span>
                    <span class="stat-badge">{{ data_get($topProperty, 'booking_count', 0) }} booking</span>
                </div>
            @empty
                <div class="stat-row">
                    <span>Belum ada data booking approved.</span>
                    <span class="stat-badge">-</span>
                </div>
            @endforelse
        </article>
    </section>

    <section class="chart-grid">
        <article class="chart-card">
            <h2>Grafik Booking (6 Bulan)</h2>
            <div class="chart-canvas-wrap">
                <canvas id="bookingChart"></canvas>
            </div>
        </article>

        <article class="chart-card">
            <h2>Grafik Pendapatan (6 Bulan)</h2>
            <div class="chart-canvas-wrap">
                <canvas id="revenueChart"></canvas>
            </div>
        </article>
    </section>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const chartLabels = @json(data_get($charts, 'labels', []));
            const bookingData = @json(data_get($charts, 'booking_counts', []));
            const revenueData = @json(data_get($charts, 'revenues', []));

            const bookingCtx = document.getElementById('bookingChart');
            const revenueCtx = document.getElementById('revenueChart');

            if (window.Chart && bookingCtx) {
                new Chart(bookingCtx, {
                    type: 'bar',
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            label: 'Jumlah Booking',
                            data: bookingData,
                            backgroundColor: 'rgba(37, 99, 235, 0.25)',
                            borderColor: 'rgba(37, 99, 235, 1)',
                            borderWidth: 2,
                            borderRadius: 8,
                            maxBarThickness: 38,
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            if (window.Chart && revenueCtx) {
                new Chart(revenueCtx, {
                    type: 'line',
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            label: 'Pendapatan (Rp)',
                            data: revenueData,
                            fill: true,
                            tension: 0.35,
                            borderColor: 'rgba(5, 150, 105, 1)',
                            backgroundColor: 'rgba(5, 150, 105, 0.15)',
                            pointBackgroundColor: 'rgba(5, 150, 105, 1)',
                            pointRadius: 4,
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: (value) => `Rp ${Number(value).toLocaleString('id-ID')}`
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: (context) => `Rp ${Number(context.parsed.y || 0).toLocaleString('id-ID')}`
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
