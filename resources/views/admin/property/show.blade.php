@extends('layouts.admin')

@section('title', 'Admin - Detail Properti | JatimPrivateStay')

@push('styles')
<style>
    .admin-property-detail-page {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 0 32px;
    }

    .admin-property-detail-hero {
        padding: 24px;
        border-radius: 24px;
        border: 1px solid #dcecdf;
        background:
            radial-gradient(circle at top right, rgba(142, 215, 168, 0.22), transparent 32%),
            linear-gradient(145deg, #ffffff 0%, #f8fcf9 54%, #eef8f1 100%);
        box-shadow: 0 18px 42px rgba(23, 66, 47, 0.08);
    }

    .admin-property-detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: flex-end;
    }

    .admin-property-detail-gallery img {
        height: 180px;
        object-fit: cover;
    }

    .admin-property-detail-card {
        border-radius: 20px;
    }

    @media (max-width: 767.98px) {
        .admin-property-detail-page {
            padding-bottom: 20px;
        }

        .admin-property-detail-hero {
            padding: 18px 16px;
            border-radius: 18px;
        }

        .admin-property-detail-actions,
        .admin-property-detail-actions form,
        .admin-property-detail-actions .btn {
            width: 100%;
        }

        .admin-property-detail-gallery img {
            height: 150px;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-property-detail-page">
    <div class="admin-property-detail-hero d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3 mb-4">
        <div>
            <a href="{{ route('admin.property') }}" class="btn btn-outline-secondary btn-sm mb-3">Kembali</a>
            <h1 class="h3 mb-1">{{ $property->name }}</h1>
            <p class="text-muted mb-0">{{ $property->city }}, {{ $property->province }}</p>
            @if ($property->status === 'pending')
                <p class="text-warning small mb-0 mt-2">Properti ini masih dalam tahap pengajuan dan menunggu keputusan admin.</p>
            @endif
        </div>
        <div class="admin-property-detail-actions">
            <span class="badge fs-6 {{
                $property->status === 'active'
                    ? 'text-bg-success'
                    : ($property->status === 'pending' ? 'text-bg-warning' : 'text-bg-danger')
            }}">
                {{ ucfirst($property->status) }}
            </span>
            @if ($property->status === 'pending')
                <form method="POST" action="{{ route('admin.property.status', $property) }}">
                    @csrf
                    <input type="hidden" name="status" value="active">
                    <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                </form>
                <form method="POST" action="{{ route('admin.property.status', $property) }}">
                    @csrf
                    <input type="hidden" name="status" value="inactive">
                    <button type="submit" class="btn btn-danger btn-sm">Nonaktifkan</button>
                </form>
            @elseif ($property->status === 'active')
                <form method="POST" action="{{ route('admin.property.status', $property) }}">
                    @csrf
                    <input type="hidden" name="status" value="inactive">
                    <button type="submit" class="btn btn-danger btn-sm">Nonaktifkan</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.property.status', $property) }}">
                    @csrf
                    <input type="hidden" name="status" value="active">
                    <button type="submit" class="btn btn-success btn-sm">Aktifkan</button>
                </form>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4 admin-property-detail-card">
                <div class="card-body">
                    <h2 class="h5 mb-3">Galeri</h2>
                    <div class="row g-3 admin-property-detail-gallery">
                        @forelse ($property->images as $image)
                            <div class="col-sm-6 col-md-4">
                                <div class="border rounded overflow-hidden h-100">
                                    <img src="{{ storage_asset($image->path) }}" alt="Foto properti" class="img-fluid w-100">
                                    @if ($image->is_cover)
                                        <div class="px-3 py-2 small fw-semibold text-success">Cover</div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-muted">Belum ada foto properti.</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm admin-property-detail-card">
                <div class="card-body">
                    <h2 class="h5">Deskripsi</h2>
                    <p class="text-muted">{{ $property->description ?: '-' }}</p>

                    <h2 class="h5 mt-4">Fasilitas</h2>
                    <div class="d-flex flex-wrap gap-2">
                        @forelse ($property->facilities ?? [] as $facility)
                            <span class="badge text-bg-light border">{{ $facility }}</span>
                        @empty
                            <span class="text-muted">Tidak ada fasilitas.</span>
                        @endforelse
                    </div>

                    <h2 class="h5 mt-4">Aturan</h2>
                    <p class="text-muted mb-0">{{ $property->rules ?: '-' }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4 admin-property-detail-card">
                <div class="card-body">
                    <h2 class="h5">Informasi Properti</h2>
                    <dl class="row mb-0">
                        <dt class="col-5">Tipe</dt>
                        <dd class="col-7">{{ $property->property_type }}</dd>
                        <dt class="col-5">Alamat</dt>
                        <dd class="col-7">{{ $property->address }}</dd>
                        <dt class="col-5">Harga</dt>
                        <dd class="col-7">Rp {{ number_format($property->price_per_night ?? 0, 0, ',', '.') }}</dd>
                        <dt class="col-5">Kapasitas</dt>
                        <dd class="col-7">{{ $property->guest_capacity }}</dd>
                        <dt class="col-5">Kamar</dt>
                        <dd class="col-7">{{ $property->room_count }}</dd>
                        <dt class="col-5">Bed</dt>
                        <dd class="col-7">{{ $property->bed_count }}</dd>
                        <dt class="col-5">Bath</dt>
                        <dd class="col-7">{{ $property->bath_count }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card border-0 shadow-sm admin-property-detail-card">
                <div class="card-body">
                    <h2 class="h5">Owner</h2>
                    <p class="mb-1 fw-semibold">{{ $property->owner?->name ?? '-' }}</p>
                    <p class="text-muted mb-2">{{ $property->owner?->email ?? '-' }}</p>
                    @if ($property->owner)
                        <a href="{{ route('admin.owner.show', $property->owner) }}" class="btn btn-outline-secondary btn-sm">Lihat Owner</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
