<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner - Edit Properti | JatimPrivateStay</title>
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
                    <p class="owner-form-kicker">Edit Properti</p>
                    <h1>{{ $property->name }}</h1>
                    <p class="owner-form-subtitle">Perbarui informasi properti Anda.</p>
                </div>
                <a href="{{ route('owner.properties.show', $property) }}" class="owner-form-back"><i class="bi bi-arrow-left"></i>Kembali</a>
            </header>

            <form class="owner-form-grid" enctype="multipart/form-data" method="POST" action="{{ route('owner.properties.update', $property) }}">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="owner-alert owner-alert-error">
                        <strong>Gagal update:</strong>
                        <div>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <section class="owner-form-card">
                    <div class="owner-form-head">
                        <div>
                            <h2>Informasi Properti</h2>
                            <p>Perbarui data utama properti Anda.</p>
                        </div>
                        <span class="owner-form-pill"><i class="bi bi-house-check"></i>Profil</span>
                    </div>
                    <div class="owner-form-fields">
                        <div class="owner-form-field full">
                            <label for="property-name">Nama Properti</label>
                            <input id="property-name" name="name" type="text" value="{{ old('name', $property->name) }}" required>
                        </div>
                        <div class="owner-form-field full">
                            <label for="property-desc">Deskripsi Properti</label>
                            <textarea id="property-desc" name="description" rows="3">{{ old('description', $property->description) }}</textarea>
                        </div>
                        <div class="owner-form-field full">
                            <label>Tipe Properti</label>
                            <div class="owner-form-options">
                                <label class="owner-form-option">
                                    <input type="radio" name="property_type" value="Villa" {{ old('property_type', $property->property_type) === 'Villa' ? 'checked' : '' }} required>
                                    <span>Villa</span>
                                </label>
                                <label class="owner-form-option">
                                    <input type="radio" name="property_type" value="Homestay" {{ old('property_type', $property->property_type) === 'Homestay' ? 'checked' : '' }} required>
                                    <span>Homestay</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="owner-form-card">
                    <div class="owner-form-head">
                        <div>
                            <h2>Lokasi Properti</h2>
                            <p>Pastikan alamat tetap akurat.</p>
                        </div>
                        <span class="owner-form-pill"><i class="bi bi-geo-alt"></i>Lokasi</span>
                    </div>
                    <div class="owner-form-fields">
                        <div class="owner-form-field full">
                            <label for="property-address">Alamat Lengkap</label>
                            <input id="property-address" name="address" type="text" value="{{ old('address', $property->address) }}" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-city">Kota</label>
                            <input id="property-city" name="city" type="text" value="{{ old('city', $property->city) }}" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-province">Provinsi</label>
                            <input id="property-province" name="province" type="text" value="{{ old('province', $property->province) }}" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-zip">Kode Pos</label>
                            <input id="property-zip" name="postal_code" type="text" value="{{ old('postal_code', $property->postal_code) }}">
                        </div>
                        <div class="owner-form-field">
                            <label for="property-maps">Link Google Maps</label>
                            <input id="property-maps" name="maps_link" type="text" value="{{ old('maps_link', $property->maps_link) }}">
                            <p class="owner-form-help">Lokasi akan tampil di halaman detail properti.</p>
                        </div>
                    </div>
                </section>

                <section class="owner-form-card">
                    <div class="owner-form-head">
                        <div>
                            <h2>Harga & Kapasitas</h2>
                            <p>Update tarif dan kapasitas.</p>
                        </div>
                        <span class="owner-form-pill"><i class="bi bi-cash-stack"></i>Harga</span>
                    </div>
                    <div class="owner-form-fields">
                        <div class="owner-form-field">
                            <label for="property-price">Harga per Malam</label>
                            <input id="property-price" name="price_per_night" type="text" value="{{ old('price_per_night', $property->price_per_night) }}" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-guest">Kapasitas Tamu</label>
                            <input id="property-guest" name="guest_capacity" type="text" value="{{ old('guest_capacity', $property->guest_capacity) }}" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-room">Jumlah Kamar</label>
                            <input id="property-room" name="room_count" type="text" value="{{ old('room_count', $property->room_count) }}" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-bed">Jumlah Tempat Tidur</label>
                            <input id="property-bed" name="bed_count" type="text" value="{{ old('bed_count', $property->bed_count) }}" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-bath">Jumlah Kamar Mandi</label>
                            <input id="property-bath" name="bath_count" type="text" value="{{ old('bath_count', $property->bath_count) }}" required>
                        </div>
                    </div>
                </section>

                <section class="owner-form-card">
                    <div class="owner-form-head">
                        <div>
                            <h2>Fasilitas</h2>
                            <p>Pilih fasilitas yang tersedia di properti Anda atau tambahkan fasilitas lain secara manual.</p>
                        </div>
                        <span class="owner-form-pill"><i class="bi bi-stars"></i>Fasilitas</span>
                    </div>
                    <div class="owner-form-checks js-facility-list" id="facilityListEdit">
                        @php
                            $facilityOptions = $facilityOptions ?? [];
                            $selectedFacilities = old('facilities', $property->facilities ?? []);
                            $customFacilities = old(
                                'custom_facilities',
                                collect($selectedFacilities)
                                    ->reject(fn ($facility) => in_array($facility, $facilityOptions, true))
                                    ->implode(', ')
                            );
                        @endphp
                        @foreach ($facilityOptions as $facilityOption)
                            <label>
                                <input type="checkbox" name="facilities[]" value="{{ $facilityOption }}" {{ in_array($facilityOption, $selectedFacilities, true) ? 'checked' : '' }}>
                                {{ $facilityOption }}
                            </label>
                        @endforeach
                    </div>
                    <div style="margin-top: 10px;">
                        <button type="button" class="owner-add-photo" id="facilityToggleEdit" style="padding: 8px 12px;">
                            <i class="bi bi-chevron-down"></i> Lihat Semua Fasilitas
                        </button>
                    </div>
                    <div class="owner-form-fields" style="margin-top: 14px;">
                        <div class="owner-form-field full">
                            <label for="custom-facilities">Fasilitas Tambahan</label>
                            <input id="custom-facilities" name="custom_facilities" type="text" value="{{ $customFacilities }}" placeholder="Contoh: Mini Bar, Fire Pit, EV Charger">
                            <p class="owner-form-help">Pisahkan dengan koma jika lebih dari satu fasilitas.</p>
                        </div>
                    </div>
                </section>

                <section class="owner-form-card">
                    <div class="owner-form-head">
                        <div>
                            <h2>Cover Properti</h2>
                            <p>Pilih foto yang akan dijadikan cover.</p>
                        </div>
                        <span class="owner-form-pill"><i class="bi bi-images"></i>Foto</span>
                    </div>
                    <div class="owner-detail-gallery">
                        @forelse ($property->images as $image)
                            <label class="owner-detail-photo" style="background-image: url('{{ storage_asset($image->path) }}');">
                                <input type="radio" name="cover_image_id" value="{{ $image->id }}" {{ $image->is_cover ? 'checked' : '' }}>
                                <span>{{ $image->is_cover ? 'Cover' : 'Jadikan Cover' }}</span>
                            </label>
                        @empty
                            <div class="owner-empty">Belum ada foto.</div>
                        @endforelse
                    </div>
                    <p class="owner-form-help">Upload foto baru untuk menambah koleksi (total foto minimal 3 dan maksimal 10).</p>
                    <div class="owner-form-uploads">
                        <label class="owner-upload-tile">
                            <input type="file" name="property_photos[]" accept="image/*" class="owner-upload-input" multiple>
                            <span class="owner-upload-placeholder"><i class="bi bi-cloud-upload"></i>Upload Foto Baru</span>
                        </label>
                    </div>
                </section>

                <section class="owner-form-card">
                    <div class="owner-form-head">
                        <div>
                            <h2>Aturan Properti</h2>
                            <p>Tentukan aturan agar tamu memahami ketentuan.</p>
                        </div>
                        <span class="owner-form-pill"><i class="bi bi-shield-lock"></i>Aturan</span>
                    </div>
                    <div class="owner-form-fields">
                        <div class="owner-form-field full">
                            <label for="property-rules">Peraturan Properti</label>
                            <textarea id="property-rules" name="rules" rows="3">{{ old('rules', $property->rules) }}</textarea>
                        </div>
                    </div>
                </section>

                <div class="owner-form-actions">
                    <button type="submit" class="owner-primary-btn">Simpan Perubahan</button>
                </div>
            </form>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const setupFacilityToggle = (listId, toggleId, maxVisible = 9) => {
                const list = document.getElementById(listId);
                const toggleBtn = document.getElementById(toggleId);
                if (!list || !toggleBtn) return;

                const items = Array.from(list.querySelectorAll('label'));
                if (items.length <= maxVisible) {
                    toggleBtn.style.display = 'none';
                    return;
                }

                let expanded = false;
                const extraItems = items.slice(maxVisible);

                const render = () => {
                    extraItems.forEach((item) => {
                        item.style.display = expanded ? '' : 'none';
                    });
                    const iconClass = expanded ? 'bi bi-chevron-up' : 'bi bi-chevron-down';
                    const text = expanded ? 'Sembunyikan Fasilitas' : 'Lihat Semua Fasilitas';
                    toggleBtn.innerHTML = `<i class="${iconClass}"></i> ${text}`;
                };

                toggleBtn.addEventListener('click', () => {
                    expanded = !expanded;
                    render();
                });

                render();
            };

            setupFacilityToggle('facilityListEdit', 'facilityToggleEdit');
        });
    </script>
</body>
</html>
