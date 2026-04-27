<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner - Detail Properti | JatimPrivateStay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="admin-page">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-brand-wrap">
                <img class="admin-brand-logo" src="{{ asset('images/logo-jatimprivatestay.png') }}" alt="JatimPrivateStay logo">
                <div>
                    <div class="admin-brand-title">JatimPrivateStay</div>
                    <div class="admin-brand-sub">Owner Panel</div>
                </div>
            </div>

            <nav class="admin-menu">
                <a href="{{ route('owner.dashboard') }}" class="admin-menu-item {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}"><i class="bi bi-house-door"></i>Dashboard</a>
                <a href="{{ route('owner.properties') }}" class="admin-menu-item {{ request()->routeIs('owner.properties') ? 'active' : '' }}"><i class="bi bi-buildings"></i>Properti Saya</a>
                <a href="{{ route('owner.booking.masuk') }}" class="admin-menu-item {{ request()->routeIs('owner.booking.masuk') ? 'active' : '' }}"><i class="bi bi-journal-text"></i>Booking Masuk</a>
                <a href="{{ route('owner.statistik') }}" class="admin-menu-item {{ request()->routeIs('owner.statistik') ? 'active' : '' }}"><i class="bi bi-bar-chart-line"></i>Statistik</a>
                <a href="{{ route('owner.settings') }}" class="admin-menu-item {{ request()->routeIs('owner.settings') ? 'active' : '' }}"><i class="bi bi-gear"></i>Pengaturan</a>
            </nav>

            <div class="admin-profile">
                @php
                $sidebarPhoto = Auth::user()->profile_photo;
                $sidebarPhotoUrl = $sidebarPhoto ? storage_asset($sidebarPhoto) : '';
            @endphp
            <div class="admin-profile-avatar {{ $sidebarPhoto ? 'has-image' : '' }}" id="sidebarAvatar">
                <span>{{ strtoupper(substr(Auth::user()->name ?? 'User', 0, 1)) }}</span>
                <img src="{{ $sidebarPhotoUrl }}" alt="Foto profil" class="{{ $sidebarPhoto ? 'is-visible' : '' }}" id="sidebarAvatarImg">
            </div>
                <div>
                    <p class="admin-profile-name">{{ Auth::user()->name ?? 'Owner' }}</p>
                    <span class="admin-profile-role">{{ Auth::user()->role ?? 'owner' }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="admin-logout-wrap sidebar-logout-inline">
                @csrf
                <button type="submit" class="admin-logout-btn"><i class="bi bi-box-arrow-left"></i>Logout</button>
            </form>
        </aside>

        <main class="admin-content">
            <header class="owner-form-hero">
                <div>
                    <p class="owner-form-kicker">Detail Properti</p>
                    <h1>{{ $property->name }}</h1>
                    <p class="owner-form-subtitle">{{ $property->city }}, {{ $property->province }}</p>
                </div>
                <div class="owner-form-hero-actions">
                    <a href="{{ route('owner.properties') }}" class="owner-form-back"><i class="bi bi-arrow-left"></i>Kembali</a>
                    <a href="{{ route('owner.properties.edit', $property) }}" class="owner-primary-btn"><i class="bi bi-pencil"></i>Edit</a>
                </div>
            </header>

            @if (session('success'))
                <div class="owner-alert owner-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <section class="owner-detail-grid">
                <div class="owner-detail-gallery">
                    @forelse ($property->images as $image)
                        <div class="owner-detail-photo {{ $image->is_cover ? 'is-cover' : '' }}" style="background-image: url('{{ storage_asset($image->path) }}');">
                            @if ($image->is_cover)
                                <span>Cover</span>
                            @endif
                        </div>
                    @empty
                        <div class="owner-empty">Belum ada foto.</div>
                    @endforelse
                </div>

                <div class="owner-detail-card">
                    <h2>Informasi Properti</h2>
                    <p><strong>Tipe:</strong> {{ $property->property_type }}</p>
                    <p><strong>Alamat:</strong> {{ $property->address }}</p>
                    <p><strong>Kota:</strong> {{ $property->city }}</p>
                    <p><strong>Provinsi:</strong> {{ $property->province }}</p>
                    <p><strong>Harga/Malam:</strong> {{ number_format($property->price_per_night ?? 0, 0, ',', '.') }}</p>
                    <p><strong>Kapasitas:</strong> {{ $property->guest_capacity }}</p>
                    <p><strong>Kamar:</strong> {{ $property->room_count }} | <strong>Tempat Tidur:</strong> {{ $property->bed_count }} | <strong>Kamar Mandi:</strong> {{ $property->bath_count }}</p>
                    @if ($property->maps_link)
                        <p><strong>Maps:</strong> <a href="{{ $property->maps_link }}" target="_blank" rel="noreferrer">Lihat lokasi</a></p>
                    @endif
                    <p><strong>Status:</strong> {{ $property->status === 'pending' ? 'Pending Review' : ($property->status === 'active' ? 'Aktif' : 'Nonaktif') }}</p>
                </div>

                <div class="owner-detail-card">
                    <h2>Deskripsi</h2>
                    <p>{{ $property->description ?: '-' }}</p>

                    <h2>Fasilitas</h2>
                    <div class="owner-detail-tags">
                        @forelse ($property->facilities ?? [] as $facility)
                            <span>{{ $facility }}</span>
                        @empty
                            <span>Tidak ada fasilitas.</span>
                        @endforelse
                    </div>

                    <h2>Aturan</h2>
                    @php
                        $rulesText = trim($property->rules ?? '');
                        $ruleItems = [];
                        if ($rulesText !== '') {
                            $parts = preg_split('/\\s*\\d+\\.\\s*/', $rulesText, -1, PREG_SPLIT_NO_EMPTY);
                            if ($parts && count($parts) > 1) {
                                $ruleItems = $parts;
                            } else {
                                $ruleItems = preg_split('/\\r\\n|\\r|\\n/', $rulesText);
                            }
                            $ruleItems = array_values(array_filter(array_map('trim', $ruleItems)));
                        }
                    @endphp
                    @if (count($ruleItems))
                        <ol class="owner-detail-rules">
                            @foreach ($ruleItems as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ol>
                    @else
                        <p>-</p>
                    @endif
                </div>
            </section>
        </main>
    </div>
</body>
</html>
