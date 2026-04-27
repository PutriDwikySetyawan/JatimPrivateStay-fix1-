<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner - Tambah Properti | JatimPrivateStay</title>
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
                    <p class="owner-form-kicker">Tambah Properti Baru</p>
                    <h1>Mulai Terima Booking</h1>
                    <p class="owner-form-subtitle">Tambahkan villa atau homestay kamu dan lengkapi detailnya di bawah.</p>
                </div>
                <a href="{{ route('owner.properties') }}" class="owner-form-back"><i class="bi bi-arrow-left"></i>Kembali</a>
            </header>

            <form class="owner-form-grid" enctype="multipart/form-data" id="propertyForm" method="POST" action="{{ route('owner.properties.store') }}">
                @csrf
                @if ($errors->any())
                    <div class="owner-alert owner-alert-error">
                        <strong>Gagal submit:</strong>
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
                            <p>Data utama yang akan tampil di halaman listing.</p>
                        </div>
                        <span class="owner-form-pill"><i class="bi bi-house-check"></i>Profil</span>
                    </div>
                    <div class="owner-form-fields">
                        <div class="owner-form-field full">
                            <label for="property-name">Nama Properti</label>
                            <input id="property-name" name="name" type="text" placeholder="Villa Batu Indah" required>
                        </div>
                        <div class="owner-form-field full">
                            <label for="property-desc">Deskripsi Properti</label>
                            <textarea id="property-desc" name="description" rows="3" placeholder="Villa nyaman dengan pemandangan alam..."></textarea>
                        </div>
                        <div class="owner-form-field full">
                            <label>Tipe Properti</label>
                            <div class="owner-form-options">
                                <label class="owner-form-option">
                                    <input type="radio" name="property_type" value="Villa" required>
                                    <span>Villa</span>
                                </label>
                                <label class="owner-form-option">
                                    <input type="radio" name="property_type" value="Homestay" required>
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
                            <p>Pastikan alamat lengkap agar mudah ditemukan.</p>
                        </div>
                        <span class="owner-form-pill"><i class="bi bi-geo-alt"></i>Lokasi</span>
                    </div>
                    <div class="owner-form-fields">
                        <div class="owner-form-field full">
                            <label for="property-address">Alamat Lengkap</label>
                            <input id="property-address" name="address" type="text" placeholder="Jl. Raya Oro-Oro Ombo No.12" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-city">Kota</label>
                            <input id="property-city" name="city" type="text" placeholder="Batu" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-province">Provinsi</label>
                            <input id="property-province" name="province" type="text" placeholder="Jawa Timur" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-zip">Kode Pos</label>
                            <input id="property-zip" name="postal_code" type="text" placeholder="65316">
                        </div>
                        <div class="owner-form-field">
                            <label for="property-maps">Link Google Maps</label>
                            <input id="property-maps" name="maps_link" type="text" placeholder="https://maps.google.com/...">
                            <p class="owner-form-help">Lokasi akan tampil di halaman detail properti.</p>
                        </div>
                    </div>
                </section>

                <section class="owner-form-card">
                    <div class="owner-form-head">
                        <div>
                            <h2>Harga & Kapasitas</h2>
                            <p>Sesuaikan tarif dan kapasitas tamu.</p>
                        </div>
                        <span class="owner-form-pill"><i class="bi bi-cash-stack"></i>Harga</span>
                    </div>
                    <div class="owner-form-fields">
                        <div class="owner-form-field">
                            <label for="property-price">Harga per Malam</label>
                            <input id="property-price" name="price_per_night" type="text" placeholder="500000" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-guest">Kapasitas Tamu</label>
                            <input id="property-guest" name="guest_capacity" type="text" placeholder="4 orang" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-room">Jumlah Kamar</label>
                            <input id="property-room" name="room_count" type="text" placeholder="2" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-bed">Jumlah Tempat Tidur</label>
                            <input id="property-bed" name="bed_count" type="text" placeholder="3" required>
                        </div>
                        <div class="owner-form-field">
                            <label for="property-bath">Jumlah Kamar Mandi</label>
                            <input id="property-bath" name="bath_count" type="text" placeholder="2" required>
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
                    @php
                        $selectedFacilities = old('facilities', []);
                    @endphp
                    <div class="owner-form-checks js-facility-list" id="facilityListCreate">
                        @foreach (($facilityOptions ?? []) as $facilityOption)
                            <label>
                                <input type="checkbox" name="facilities[]" value="{{ $facilityOption }}" {{ in_array($facilityOption, $selectedFacilities, true) ? 'checked' : '' }}>
                                {{ $facilityOption }}
                            </label>
                        @endforeach
                    </div>
                    <div style="margin-top: 10px;">
                        <button type="button" class="owner-add-photo" id="facilityToggleCreate" style="padding: 8px 12px;">
                            <i class="bi bi-chevron-down"></i> Lihat Semua Fasilitas
                        </button>
                    </div>
                    <div class="owner-form-fields" style="margin-top: 14px;">
                        <div class="owner-form-field full">
                            <label for="custom-facilities">Fasilitas Tambahan</label>
                            <input id="custom-facilities" name="custom_facilities" type="text" value="{{ old('custom_facilities') }}" placeholder="Contoh: Mini Bar, Fire Pit, EV Charger">
                            <p class="owner-form-help">Pisahkan dengan koma jika lebih dari satu fasilitas.</p>
                        </div>
                    </div>
                </section>

                <section class="owner-form-card">
                    <div class="owner-form-head">
                        <div>
                            <h2>Foto Properti</h2>
                            <p>Upload minimal 3 foto, maksimal 10 foto.</p>
                        </div>
                        <span class="owner-form-pill"><i class="bi bi-images"></i>Foto</span>
                    </div>
                    <input type="hidden" name="cover_index" id="coverIndex" value="">
                    <div class="owner-form-uploads" id="photoUploads">
                        <label class="owner-upload-tile" data-index="0">
                            <input type="file" name="property_photos[]" accept="image/*" class="owner-upload-input">
                            <span class="owner-upload-placeholder"><i class="bi bi-cloud-upload"></i>Upload Foto</span>
                            <img class="owner-upload-preview" alt="Preview foto">
                            <span class="owner-upload-cover">Cover</span>
                            <button type="button" class="owner-upload-remove" aria-label="Hapus foto"><i class="bi bi-x"></i></button>
                        </label>
                        <label class="owner-upload-tile" data-index="1">
                            <input type="file" name="property_photos[]" accept="image/*" class="owner-upload-input">
                            <span class="owner-upload-placeholder"><i class="bi bi-cloud-upload"></i>Upload Foto</span>
                            <img class="owner-upload-preview" alt="Preview foto">
                            <span class="owner-upload-cover">Cover</span>
                            <button type="button" class="owner-upload-remove" aria-label="Hapus foto"><i class="bi bi-x"></i></button>
                        </label>
                        <label class="owner-upload-tile" data-index="2">
                            <input type="file" name="property_photos[]" accept="image/*" class="owner-upload-input">
                            <span class="owner-upload-placeholder"><i class="bi bi-cloud-upload"></i>Upload Foto</span>
                            <img class="owner-upload-preview" alt="Preview foto">
                            <span class="owner-upload-cover">Cover</span>
                            <button type="button" class="owner-upload-remove" aria-label="Hapus foto"><i class="bi bi-x"></i></button>
                        </label>
                    </div>
                    <button type="button" class="owner-add-photo" id="addPhotoBtn"><i class="bi bi-plus-circle"></i>Tambah Foto</button>
                    <p class="owner-form-help" id="photoHelp">Klik salah satu foto untuk dijadikan cover.</p>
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
                            <textarea id="property-rules" name="rules" rows="3" placeholder="Tidak boleh merokok, tidak membawa hewan"></textarea>
                        </div>
                    </div>
                </section>

                <div class="owner-form-actions">
                    <button type="submit" class="owner-primary-btn">Submit Properti</button>
                </div>
                <p class="owner-form-note">Properti akan dipreview oleh admin sebelum ditampilkan.</p>
            </form>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const uploadsWrap = document.getElementById('photoUploads');
            const addBtn = document.getElementById('addPhotoBtn');
            const helpText = document.getElementById('photoHelp');
            const form = document.getElementById('propertyForm');
            const coverInput = document.getElementById('coverIndex');
            const minPhotos = 3;
            const maxPhotos = 10;

            const updateHelp = () => {
                const selected = uploadsWrap.querySelectorAll('.owner-upload-input')
                    .length
                    && Array.from(uploadsWrap.querySelectorAll('.owner-upload-input'))
                        .filter((input) => input.files && input.files.length > 0).length;

                const remaining = Math.max(minPhotos - selected, 0);
                if (remaining > 0) {
                    helpText.textContent = `Minimal ${minPhotos} foto. Tambah ${remaining} foto lagi.`;
                } else {
                    helpText.textContent = 'Klik salah satu foto untuk dijadikan cover.';
                }

                addBtn.disabled = uploadsWrap.querySelectorAll('.owner-upload-tile').length >= maxPhotos;
            };

            const setCover = (tile) => {
                if (!tile.classList.contains('is-filled')) return;
                uploadsWrap.querySelectorAll('.owner-upload-tile').forEach((item) => {
                    item.classList.remove('is-cover');
                });
                tile.classList.add('is-cover');
                coverInput.value = tile.dataset.index ?? '';
            };

            const ensureCover = () => {
                const currentCover = uploadsWrap.querySelector('.owner-upload-tile.is-cover');
                if (currentCover && currentCover.classList.contains('is-filled')) return;
                const firstFilled = uploadsWrap.querySelector('.owner-upload-tile.is-filled');
                if (firstFilled) {
                    setCover(firstFilled);
                } else {
                    coverInput.value = '';
                }
            };

            const attachTileHandlers = (tile) => {
                const input = tile.querySelector('.owner-upload-input');
                const preview = tile.querySelector('.owner-upload-preview');
                const placeholder = tile.querySelector('.owner-upload-placeholder');
                const removeBtn = tile.querySelector('.owner-upload-remove');
                let previewUrl = '';

                const applyFile = (file) => {
                    if (!file || !file.type.startsWith('image/')) {
                        return;
                    }
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    input.files = dataTransfer.files;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                };

                tile.addEventListener('click', (event) => {
                    if (event.target.closest('.owner-upload-remove')) return;
                    if (tile.classList.contains('is-filled')) {
                        event.preventDefault();
                        setCover(tile);
                    }
                });

                tile.addEventListener('dragover', (event) => {
                    event.preventDefault();
                    tile.classList.add('is-dragover');
                });

                tile.addEventListener('dragleave', () => {
                    tile.classList.remove('is-dragover');
                });

                tile.addEventListener('drop', (event) => {
                    event.preventDefault();
                    tile.classList.remove('is-dragover');
                    if (!event.dataTransfer || !event.dataTransfer.files.length) return;
                    applyFile(event.dataTransfer.files[0]);
                });

                input.addEventListener('change', () => {
                    if (!input.files || !input.files[0]) {
                        tile.classList.remove('is-filled');
                        preview.removeAttribute('src');
                        if (previewUrl) URL.revokeObjectURL(previewUrl);
                        previewUrl = '';
                        updateHelp();
                        ensureCover();
                        return;
                    }

                    const file = input.files[0];
                    if (!file.type.startsWith('image/')) {
                        input.value = '';
                        return;
                    }

                    if (previewUrl) URL.revokeObjectURL(previewUrl);
                    previewUrl = URL.createObjectURL(file);
                    preview.src = previewUrl;
                    tile.classList.add('is-filled');
                    placeholder.style.display = 'none';
                    updateHelp();
                    ensureCover();
                });

                removeBtn.addEventListener('click', (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    input.value = '';
                    tile.classList.remove('is-filled');
                    preview.removeAttribute('src');
                    if (previewUrl) URL.revokeObjectURL(previewUrl);
                    previewUrl = '';
                    placeholder.style.display = '';
                    updateHelp();
                    ensureCover();
                });
            };

            const createTile = (index) => {
                const tile = document.createElement('label');
                tile.className = 'owner-upload-tile';
                tile.dataset.index = index;
                tile.innerHTML = `
                    <input type="file" name="property_photos[]" accept="image/*" class="owner-upload-input">
                    <span class="owner-upload-placeholder"><i class="bi bi-cloud-upload"></i>Upload Foto</span>
                    <img class="owner-upload-preview" alt="Preview foto">
                    <span class="owner-upload-cover">Cover</span>
                    <button type="button" class="owner-upload-remove" aria-label="Hapus foto"><i class="bi bi-x"></i></button>
                `;
                attachTileHandlers(tile);
                return tile;
            };

            Array.from(uploadsWrap.querySelectorAll('.owner-upload-tile')).forEach(attachTileHandlers);

            addBtn.addEventListener('click', () => {
                const totalTiles = uploadsWrap.querySelectorAll('.owner-upload-tile').length;
                if (totalTiles >= maxPhotos) return;
                const newTile = createTile(totalTiles);
                uploadsWrap.appendChild(newTile);
                updateHelp();
            });

            form.addEventListener('submit', (event) => {
                const selectedCount = Array.from(uploadsWrap.querySelectorAll('.owner-upload-input'))
                    .filter((input) => input.files && input.files.length > 0).length;

                if (selectedCount < minPhotos || selectedCount > maxPhotos) {
                    event.preventDefault();
                    updateHelp();
                }
            });

            updateHelp();
            ensureCover();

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

            setupFacilityToggle('facilityListCreate', 'facilityToggleCreate');
        });
    </script>
</body>
</html>
