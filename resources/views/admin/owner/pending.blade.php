@extends('layouts.admin')

@section('title', 'Owner Pending - JatimPrivateStay')
@section('main_class', 'owner-pending-page')

@push('styles')
<style>
    .proof-thumb-btn {
        border: 0;
        background: transparent;
        padding: 0;
        cursor: pointer;
    }

    .proof-slider-modal {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        left: 260px;
        background: rgba(7, 12, 18, 0.9);
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .proof-slider-modal.is-open {
        display: flex;
    }

    .proof-slider-card {
        position: relative;
        width: min(1040px, calc(100vw - 320px));
        max-width: 100%;
        max-height: 92vh;
        background: transparent;
    }

    .proof-slider-close {
        position: absolute;
        top: -2px;
        right: -2px;
        border: 0;
        background: rgba(255, 255, 255, 0.16);
        width: 40px;
        height: 40px;
        border-radius: 999px;
        color: #ffffff;
        font-size: 24px;
        line-height: 1;
        z-index: 4;
    }

    .proof-slider-view {
        position: relative;
        width: 100%;
        height: min(78vh, 720px);
        min-width: 320px;
        min-height: 220px;
        border-radius: 14px;
        background: #0b1118;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .proof-slider-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .proof-slider-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        width: 42px;
        height: 42px;
        border-radius: 999px;
        background: rgba(9, 17, 27, 0.72);
        color: #fff;
        font-size: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        z-index: 3;
    }

    .proof-slider-nav.prev { left: 10px; }
    .proof-slider-nav.next { right: 10px; }

    .proof-slider-meta {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 10px;
        color: #c7d5e6;
        font-size: 13px;
    }

    @media (max-width: 991.98px) {
        .proof-slider-modal {
            left: 0;
        }

        .proof-slider-card {
            width: min(100%, 92vw);
        }

        .proof-slider-view {
            height: min(70vh, 560px);
        }
    }
</style>
@endpush

@section('content')
    <div class="owner-pending-shell">
        <div class="owner-pending-hero">
            <div class="owner-pending-hero-content">
                <div class="owner-pending-hero-title">
                    <span class="owner-pending-kicker">Administrasi</span>
                    <h1>Owner Pending</h1>
                    <p>Daftar pengajuan owner yang menunggu persetujuan.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="btn owner-pending-back">
                    <i class="bi bi-arrow-left-circle"></i>
                    Kembali ke Dashboard
                </a>
            </div>
            <div class="owner-pending-hero-card">
                <div class="owner-pending-card-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="owner-pending-card-label">Total Pending</div>
                    <div class="owner-pending-card-value">{{ $owners->count() }}</div>
                    <div class="owner-pending-card-note">Menunggu review admin</div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success owner-pending-alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger owner-pending-alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger owner-pending-alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="owner-pending-table-card">
            <div class="owner-pending-table-header">
                <div>
                    <h2>Daftar Pengajuan</h2>
                    <p>Pastikan data sesuai sebelum menyetujui atau menolak.</p>
                </div>
                <span class="owner-pending-badge">
                    <i class="bi bi-clock-history"></i>
                    {{ $owners->count() }} pending
                </span>
            </div>
            <div class="table-responsive owner-pending-table-wrap">
                <table class="table owner-pending-table table-fixed w-full align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Jenis</th>
                            <th>Area</th>
                            <th>Bukti Foto</th>
                            <th>Diajukan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($owners as $owner)
                            <tr id="owner-{{ $owner->id }}">
                                <td>
                                    <div class="owner-pending-name flex items-center gap-2">
                                        <div class="owner-pending-avatar">
                                            {{ strtoupper(substr($owner->name, 0, 1)) }}
                                        </div>
                                        <div class="owner-pending-name-copy">
                                            <div class="owner-pending-name-text truncate whitespace-nowrap" title="{{ $owner->name }}">{{ $owner->name }}</div>
                                            <div class="owner-pending-name-meta">Owner baru</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="owner-email truncate" title="{{ $owner->email }}">{{ $owner->email }}</span></td>
                                <td>
                                    <span class="owner-phone whitespace-nowrap" title="{{ $owner->phone ?? '-' }}">{{ $owner->phone ?? '-' }}</span>
                                </td>
                                <td><span class="badge text-bg-success-subtle text-success">{{ $owner->property_type }}</span></td>
                                <td><span class="badge text-bg-light text-dark owner-area truncate" title="{{ $owner->area }}">{{ $owner->area }}</span></td>
                                <td>
                                    <div class="owner-pending-proof flex items-center gap-2">
                                        @if ($owner->proof_photo_1)
                                            <button
                                                type="button"
                                                class="proof-thumb-btn proof-slider-trigger"
                                                data-owner="{{ $owner->name }}"
                                                data-images='@json(array_values(array_filter([asset("storage/" . $owner->proof_photo_1), $owner->proof_photo_2 ? asset("storage/" . $owner->proof_photo_2) : null])))'
                                                data-start="0"
                                            >
                                                <img src="{{ storage_asset($owner->proof_photo_1) }}" alt="Bukti foto 1">
                                            </button>
                                        @endif
                                        @if ($owner->proof_photo_2)
                                            <button
                                                type="button"
                                                class="proof-thumb-btn proof-slider-trigger"
                                                data-owner="{{ $owner->name }}"
                                                data-images='@json(array_values(array_filter([$owner->proof_photo_1 ? asset("storage/" . $owner->proof_photo_1) : null, asset("storage/" . $owner->proof_photo_2)])))'
                                                data-start="1"
                                            >
                                                <img src="{{ storage_asset($owner->proof_photo_2) }}" alt="Bukti foto 2">
                                            </button>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="owner-submitted">
                                        <span class="owner-submitted-date">{{ $owner->created_at->format('d M Y') }}</span>
                                        <span class="owner-submitted-time">{{ $owner->created_at->format('H:i') }}</span>
                                    </span>
                                </td>
                                <td>
                                    <span class="owner-pending-status">
                                        <i class="bi bi-hourglass-top"></i>
                                        Pending
                                    </span>
                                </td>
                                <td class="owner-pending-action-col">
                                    <div class="owner-pending-actions flex gap-2">
                                        <form method="POST" action="{{ route('admin.owner.approve', $owner) }}">
                                            @csrf
                                            <input type="hidden" name="admin_note" value="Disetujui oleh admin">
                                            <button type="submit" class="btn btn-success btn-sm owner-pending-action whitespace-nowrap">
                                                Setujui
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.owner.reject', $owner) }}">
                                            @csrf
                                            <input type="hidden" name="admin_note" value="Ditolak oleh admin">
                                            <button type="submit" class="btn btn-outline-danger btn-sm owner-pending-action whitespace-nowrap">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="owner-pending-empty">
                                        <div class="owner-pending-empty-icon">
                                            <i class="bi bi-check2-circle"></i>
                                        </div>
                                        <div class="owner-pending-empty-text">
                                            Tidak ada pengajuan pending saat ini.
                                            <span>Semua pengajuan sudah ditangani.</span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="proof-slider-modal" id="proofSliderModal" aria-hidden="true" role="dialog" aria-modal="true">
        <div class="proof-slider-card">
            <button type="button" class="proof-slider-close" id="proofSliderClose" aria-label="Tutup">&times;</button>
            <div class="proof-slider-view">
                <button type="button" class="proof-slider-nav prev" id="proofPrev" aria-label="Sebelumnya">&#8249;</button>
                <img src="" alt="Preview bukti foto" class="proof-slider-image" id="proofSliderImage">
                <button type="button" class="proof-slider-nav next" id="proofNext" aria-label="Berikutnya">&#8250;</button>
            </div>
            <div class="proof-slider-meta">
                <span id="proofSliderLabel">Bukti Foto</span>
                <span id="proofSliderCounter"></span>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('proofSliderModal');
        const imageEl = document.getElementById('proofSliderImage');
        const labelEl = document.getElementById('proofSliderLabel');
        const counterEl = document.getElementById('proofSliderCounter');
        const prevBtn = document.getElementById('proofPrev');
        const nextBtn = document.getElementById('proofNext');
        const closeBtn = document.getElementById('proofSliderClose');
        const triggers = document.querySelectorAll('.proof-slider-trigger');

        let images = [];
        let currentIndex = 0;

        function render() {
            if (!images.length) return;
            imageEl.src = images[currentIndex];
            counterEl.textContent = `${currentIndex + 1}/${images.length}`;
            prevBtn.style.display = images.length > 1 ? 'inline-flex' : 'none';
            nextBtn.style.display = images.length > 1 ? 'inline-flex' : 'none';
        }

        function openSlider(ownerName, list, startIndex) {
            images = Array.isArray(list) ? list : [];
            currentIndex = Number.isInteger(startIndex) ? startIndex : 0;
            if (!images.length) return;
            labelEl.textContent = `Bukti Foto - ${ownerName || 'Owner'}`;
            render();
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeSlider() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            imageEl.src = '';
            document.body.style.overflow = '';
        }

        function goNext() {
            if (images.length < 2) return;
            currentIndex = (currentIndex + 1) % images.length;
            render();
        }

        function goPrev() {
            if (images.length < 2) return;
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            render();
        }

        triggers.forEach((trigger) => {
            trigger.addEventListener('click', function () {
                const owner = this.dataset.owner || 'Owner';
                const list = JSON.parse(this.dataset.images || '[]');
                const start = parseInt(this.dataset.start || '0', 10);
                openSlider(owner, list, Number.isNaN(start) ? 0 : start);
            });
        });

        nextBtn.addEventListener('click', goNext);
        prevBtn.addEventListener('click', goPrev);
        closeBtn.addEventListener('click', closeSlider);

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeSlider();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (!modal.classList.contains('is-open')) return;
            if (event.key === 'Escape') closeSlider();
            if (event.key === 'ArrowRight') goNext();
            if (event.key === 'ArrowLeft') goPrev();
        });
    })();
</script>
@endpush
