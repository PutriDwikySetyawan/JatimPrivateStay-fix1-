<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Owner - JatimPrivateStay</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="owner-register-page @if(session('owner_pending')) has-pending-modal @endif">
    <div class="container-fluid min-vh-100 px-0">
        <div class="row g-0 min-vh-100">
            <div class="col-lg-6 d-none d-lg-flex owner-register-hero">
                <div class="owner-register-overlay"></div>
                <div class="owner-register-hero-content px-4">
                    <div class="owner-register-icon"><img class="owner-register-logo" src="{{ asset('images/logo-jatimprivatestay.png') }}" alt="JatimPrivateStay logo"></div>
                    <div class="owner-register-hero-title">Daftar Sebagai Owner</div>
                    <p class="owner-register-hero-subtitle mb-0">Kelola properti Anda dan raih penghasilan lebih.</p>
                    <a href="{{ route('home') }}" class="owner-register-back mt-3">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="col-lg-6 owner-register-panel">
                <div class="card owner-register-card">
                    <div class="card-body">
                        <a href="{{ route('home') }}" class="owner-register-mobile-back d-lg-none">
                            <i class="bi bi-arrow-left"></i>Kembali ke Home
                        </a>
                        <div class="owner-register-title">Daftar Akun Owner Properti</div>
                        <div class="owner-register-subtitle">Daftarkan properti Anda dan mulai mendapatkan penyewa</div>

                        @if (!session('owner_pending'))
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.owner.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3 owner-register-form-grid">
                                <div class="col-12 col-lg-6">
                                    <div class="mb-3">
                                        <label class="owner-register-label mb-2">Nama Lengkap Pemilik Properti</label>
                                        <div class="input-group owner-register-input">
                                            <span class="input-group-text border-end-0"><i class="bi bi-person"></i></span>
                                            <input type="text" name="name" value="{{ old('name') }}" class="form-control border-start-0" placeholder="Nama lengkap pemilik properti" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6">
                                    <div class="mb-3">
                                        <label class="owner-register-label mb-2">Email</label>
                                        <div class="owner-register-note">Gunakan email aktif agar admin bisa menghubungi untuk verifikasi.</div>
                                        <div class="input-group owner-register-input">
                                            <span class="input-group-text border-end-0"><i class="bi bi-envelope"></i></span>
                                            <input type="email" name="email" value="{{ old('email') }}" class="form-control border-start-0" placeholder="email@properti.com" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6">
                                    <div class="mb-3">
                                        <label class="owner-register-label mb-2">No. Telepon / WhatsApp</label>
                                        <div class="input-group owner-register-input">
                                            <span class="input-group-text border-end-0"><i class="bi bi-telephone"></i></span>
                                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control border-start-0" placeholder="08xxxxxxxxxx">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6">
                                    <div class="mb-3">
                                        <label class="owner-register-label mb-2">Alamat</label>
                                        <div class="input-group owner-register-input">
                                            <span class="input-group-text border-end-0"><i class="bi bi-geo-alt"></i></span>
                                            <input type="text" name="address" value="{{ old('address') }}" class="form-control border-start-0" placeholder="Alamat lengkap properti">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6">
                                    <div class="mb-3">
                                        <label class="owner-register-label mb-2">NIK / No. Identitas</label>
                                        <div class="input-group owner-register-input">
                                            <span class="input-group-text border-end-0"><i class="bi bi-card-text"></i></span>
                                            <input type="text" name="id_number" value="{{ old('id_number') }}" class="form-control border-start-0" placeholder="Nomor KTP / identitas">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6">
                                    <div class="mb-3">
                                        <label class="owner-register-label mb-2">Jenis Properti yang Akan Didaftarkan</label>
                                        <div class="owner-register-input">
                                            <select class="form-select" name="property_type" required>
                                                <option value="" selected disabled>Pilih jenis properti</option>
                                                <option value="Villa" @selected(old('property_type') === 'Villa')>Villa</option>
                                                <option value="Homestay" @selected(old('property_type') === 'Homestay')>Homestay</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6">
                                    <div class="mb-3">
                                        <label class="owner-register-label mb-2">Area/Kota Lokasi Properti</label>
                                        <div class="owner-register-input">
                                            <select class="form-select" name="area" required>
                                                <option value="" selected disabled>Pilih area lokasi</option>
                                                <option value="Batu" @selected(old('area') === 'Batu')>Batu</option>
                                                <option value="Malang" @selected(old('area') === 'Malang')>Malang</option>
                                                <option value="Bromo (Probolinggo/Pasuruan)" @selected(old('area') === 'Bromo (Probolinggo/Pasuruan)')>Bromo (Probolinggo/Pasuruan)</option>
                                                <option value="Trawas" @selected(old('area') === 'Trawas')>Trawas</option>
                                                <option value="Tretes (Prigen)" @selected(old('area') === 'Tretes (Prigen)')>Tretes (Prigen)</option>
                                                <option value="Banyuwangi" @selected(old('area') === 'Banyuwangi')>Banyuwangi</option>
                                                <option value="Lumajang" @selected(old('area') === 'Lumajang')>Lumajang</option>
                                                <option value="Pacitan" @selected(old('area') === 'Pacitan')>Pacitan</option>
                                                <option value="Situbondo" @selected(old('area') === 'Situbondo')>Situbondo</option>
                                                <option value="Bondowoso (Ijen area)" @selected(old('area') === 'Bondowoso (Ijen area)')>Bondowoso (Ijen area)</option>
                                                <option value="Kediri" @selected(old('area') === 'Kediri')>Kediri</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="owner-register-label mb-2">Upload Bukti Foto Properti (Minimal 2 foto)</label>
                                        <div class="owner-register-note">Foto digunakan admin untuk verifikasi kelayakan properti.</div>
                                        <div class="owner-register-note">Format gambar bebas (jpg, jpeg, png, dll). Maksimal 2MB per foto.</div>
                                        <div class="owner-register-input">
                                            <input type="file" name="proof_photo_1" class="form-control mb-2" accept="image/*" required>
                                            <input type="file" name="proof_photo_2" class="form-control" accept="image/*" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6">
                                    <div class="mb-3">
                                        <label class="owner-register-label mb-2">Password</label>
                                        <div class="input-group owner-register-input">
                                            <span class="input-group-text border-end-0"><i class="bi bi-lock"></i></span>
                                            <input type="password" name="password" class="form-control border-start-0" placeholder="Minimal 8 karakter" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6">
                                    <div class="mb-3">
                                        <label class="owner-register-label mb-2">Konfirmasi Password</label>
                                        <div class="input-group owner-register-input">
                                            <span class="input-group-text border-end-0"><i class="bi bi-lock"></i></span>
                                            <input type="password" name="password_confirmation" class="form-control border-start-0" placeholder="Ulangi password" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-check mb-3 owner-register-check">
                                        <input class="form-check-input" type="checkbox" id="ownerTerms" name="terms" value="1" @checked(old('terms'))>
                                        <label class="form-check-label" for="ownerTerms">
                                            Saya setuju dengan <a href="#">Syarat &amp; Ketentuan Owner</a> dan <a href="#">Kebijakan Privasi</a>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn w-100 owner-register-submit">Daftar Sebagai Owner</button>
                                </div>
                            </div>
                        </form>

                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session('owner_pending'))
        <div class="owner-pending-overlay" role="dialog" aria-modal="true" aria-labelledby="ownerPendingTitle">
            <div class="owner-pending-card">
                <div class="owner-pending-icon">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div class="owner-pending-content">
                    <h2 id="ownerPendingTitle">Terima kasih telah mendaftar sebagai Owner.</h2>
                    <p>Permintaan Anda sedang kami review.</p>
                    <p>Notifikasi verifikasi akan dikirim melalui email.</p>
                </div>
                <a href="{{ route('home') }}" class="btn btn-success owner-pending-action">Kembali ke Home</a>
            </div>
        </div>
    @endif
</body>
</html>









