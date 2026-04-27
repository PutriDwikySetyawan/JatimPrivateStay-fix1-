@extends('owner.layouts.app')

@section('title', 'Owner - Properti Saya | JatimPrivateStay')
@section('main_class', 'owner-prop-page')

@push('styles')
<style>
    .owner-prop-page {
        background: radial-gradient(900px 420px at 5% -10%, #e2f6e9 0%, transparent 65%),
                    radial-gradient(900px 520px at 110% 0%, #dff4ea 0%, transparent 55%),
                    #f4faf6;
        min-height: 100vh;
    }

    .owner-prop-page .owner-page-shell {
        padding: 16px 28px 80px;
        position: relative;
        z-index: 2;
    }

    .owner-prop-hero {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
    }

    .owner-prop-hero h1 {
        margin: 0 0 8px;
        font-size: 32px;
        font-weight: 800;
        color: #132947;
    }

    .owner-prop-hero p {
        margin: 0;
        color: #4b5f77;
        max-width: 640px;
    }

    .owner-prop-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .owner-prop-actions a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #d6e1ef;
        background: #fff;
        color: #23364d;
    }

    .owner-prop-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    .owner-prop-stat {
        background: #ffffff;
        border: 1px solid #dde6f2;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 18px 45px rgba(29, 60, 99, 0.10);
    }

    .owner-prop-stat span {
        display: block;
        color: #6f819a;
        font-size: 12px;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
    }

    .owner-prop-stat strong {
        font-size: 26px;
        color: #1c2b3b;
        font-weight: 800;
    }

    .owner-prop-card {
        background: #ffffff;
        border: 1px solid #dde6f2;
        border-radius: 18px;
        box-shadow: 0 18px 45px rgba(29, 60, 99, 0.10);
        overflow: hidden;
    }

    .owner-prop-table {
        width: 100%;
        border-collapse: collapse;
    }

    .owner-prop-table thead th {
        text-align: left;
        font-size: 12px;
        color: #3b4b63;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 16px 18px;
        background: #eef3f9;
        border-bottom: 1px solid #dde6f2;
    }

    .owner-prop-table tbody td {
        padding: 18px;
        border-bottom: 1px solid #dde6f2;
        font-size: 14px;
        color: #1b2a3a;
        vertical-align: middle;
    }

    .owner-prop-table tbody tr:last-child td {
        border-bottom: none;
    }

    .owner-prop-thumb {
        width: 64px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #d6f2e1 0%, #bde7ce 100%);
        border: 1px solid #dfeee5;
        display: grid;
        place-items: center;
        font-weight: 700;
        color: #3c9b6f;
        font-size: 12px;
    }

    .owner-prop-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: #d7f3e0;
        color: #3c9b6f;
    }

    .owner-prop-badge.pending {
        background: #fff2d9;
        color: #a46a1f;
    }

    .owner-prop-badge.nonaktif {
        background: #f3e4e4;
        color: #944444;
    }

    .owner-prop-actions-cell {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .owner-prop-btn {
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #d6e1ef;
        background: #fff;
        font-size: 12px;
        font-weight: 700;
        color: #1c2b3b;
        text-decoration: none;
    }

    .owner-prop-btn.primary {
        background: #e8f4ff;
        color: #1c5e9b;
        border-color: #c9def6;
    }

    @media (max-width: 900px) {
        .owner-prop-hero {
            flex-direction: column;
            align-items: flex-start;
        }

        .owner-prop-card {
            overflow-x: auto;
        }

        .owner-prop-table {
            min-width: 920px;
        }
    }
</style>
@endpush

@section('content')
<div class="owner-page-shell">
    <div class="owner-prop-hero">
        <div>
            <h1>Properti Saya</h1>
            <p>Kelola daftar properti, cek status verifikasi, dan atur detail properti Homestay Anda.</p>
        </div>
        <div class="owner-prop-actions">
            <a href="{{ route('owner.properties.create') }}"><i class="bi bi-plus-lg"></i>Tambah Properti</a>
            <a href="{{ route('owner.booking.masuk') }}"><i class="bi bi-journal-text"></i>Lihat Booking</a>
        </div>
    </div>

    @if (session('success'))
        <div class="owner-alert owner-alert-success" style="margin-bottom: 18px;">
            {{ session('success') }}
        </div>
    @endif

    <section class="owner-prop-stats">
        <div class="owner-prop-stat">
            <span>Total Properti</span>
            <strong>{{ $stats['total'] ?? 0 }}</strong>
        </div>
        <div class="owner-prop-stat">
            <span>Properti Aktif</span>
            <strong>{{ $stats['active'] ?? 0 }}</strong>
        </div>
        <div class="owner-prop-stat">
            <span>Properti Pending</span>
            <strong>{{ $stats['pending'] ?? 0 }}</strong>
        </div>
        <div class="owner-prop-stat">
            <span>Properti Nonaktif</span>
            <strong>{{ $stats['inactive'] ?? 0 }}</strong>
        </div>
    </section>

    <section class="owner-prop-card">
        <table class="owner-prop-table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Properti</th>
                    <th>Kota</th>
                    <th>Tipe</th>
                    <th>Harga / Malam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($properties as $property)
                    @php
                        $coverImage = $property->images->firstWhere('is_cover', true) ?? $property->images->first();
                        $coverUrl = $coverImage ? storage_asset($coverImage->path) : '';
                        $statusLabel = $property->status === 'pending' ? 'Pending' : ($property->status === 'active' ? 'Aktif' : 'Nonaktif');
                        $statusClass = $property->status === 'pending' ? 'pending' : ($property->status === 'active' ? '' : 'nonaktif');
                    @endphp
                    <tr>
                        <td>
                            <div class="owner-prop-thumb" style="{{ $coverUrl ? "background-image: url('{$coverUrl}'); background-size: cover; background-position: center;" : '' }}">
                                {{ $coverUrl ? '' : 'Foto' }}
                            </div>
                        </td>
                        <td>{{ $property->name }}</td>
                        <td>{{ $property->city }}</td>
                        <td>{{ $property->property_type }}</td>
                        <td>Rp {{ number_format($property->price_per_night ?? 0, 0, ',', '.') }}</td>
                        <td><span class="owner-prop-badge {{ $statusClass }}">{{ $statusLabel }}</span></td>
                        <td>
                            <div class="owner-prop-actions-cell">
                                <a href="{{ route('owner.properties.show', $property) }}" class="owner-prop-btn">Detail</a>
                                <a href="{{ route('owner.properties.edit', $property) }}" class="owner-prop-btn primary">Edit</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color: #6f819a; padding: 28px;">
                            Belum ada properti. Klik "Tambah Properti" untuk mulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
