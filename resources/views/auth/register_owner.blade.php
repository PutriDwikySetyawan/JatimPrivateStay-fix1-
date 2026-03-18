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
<body class="owner-register-page">
    <div class="container-fluid min-vh-100 px-0">
        <div class="row g-0 min-vh-100">
            <div class="col-lg-6 d-none d-lg-flex owner-register-hero">
                <div class="owner-register-overlay"></div>
                <div class="owner-register-hero-content px-4">
                    <div class="owner-register-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div class="owner-register-hero-title">Daftar Sebagai Owner</div>
                    <p class="owner-register-hero-subtitle mb-0">Kelola properti Anda dan raih penghasilan lebih.</p>
                    <a href="{{ route('customer.dashboard') }}" class="owner-register-back mt-3">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="col-lg-6 owner-register-panel">
                <div class="card owner-register-card">
                    <div class="card-body">
                        <div class="owner-register-title">Daftar Akun Owner Properti</div>
                        <div class="owner-register-subtitle">Daftarkan properti Anda dan mulai mendapatkan penyewa</div>

                        <form>
                            <div class="mb-3">
                                <label class="owner-register-label mb-2">Nama Lengkap Pemilik Properti</label>
                                <div class="input-group owner-register-input">
                                    <span class="input-group-text border-end-0"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control border-start-0" placeholder="Nama lengkap pemilik properti">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="owner-register-label mb-2">Email</label>
                                <div class="input-group owner-register-input">
                                    <span class="input-group-text border-end-0"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control border-start-0" placeholder="email@properti.com">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="owner-register-label mb-2">No. Telepon / WhatsApp</label>
                                <div class="input-group owner-register-input">
                                    <span class="input-group-text border-end-0"><i class="bi bi-telephone"></i></span>
                                    <input type="text" class="form-control border-start-0" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="owner-register-label mb-2">Alamat</label>
                                <div class="input-group owner-register-input">
                                    <span class="input-group-text border-end-0"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" class="form-control border-start-0" placeholder="Alamat lengkap properti">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="owner-register-label mb-2">NIK / No. Identitas</label>
                                <div class="input-group owner-register-input">
                                    <span class="input-group-text border-end-0"><i class="bi bi-card-text"></i></span>
                                    <input type="text" class="form-control border-start-0" placeholder="Nomor KTP / identitas">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="owner-register-label mb-2">Jenis Properti yang Akan Didaftarkan</label>
                                <div class="owner-register-input">
                                    <select class="form-select">
                                        <option selected>Pilih jenis properti</option>
                                        <option>Villa</option>
                                        <option>Homestay</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="owner-register-label mb-2">Area/Kota Lokasi Properti</label>
                                <div class="owner-register-input">
                                    <select class="form-select">
                                        <option selected>Pilih area lokasi</option>
                                        <option>Batu</option>
                                        <option>Malang</option>
                                        <option>Bromo (Probolinggo/Pasuruan)</option>
                                        <option>Trawas</option>
                                        <option>Tretes (Prigen)</option>
                                        <option>Banyuwangi</option>
                                        <option>Lumajang</option>
                                        <option>Pacitan</option>
                                        <option>Situbondo</option>
                                        <option>Bondowoso (Ijen area)</option>
                                        <option>Kediri</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="owner-register-label mb-2">Password</label>
                                <div class="input-group owner-register-input">
                                    <span class="input-group-text border-end-0"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control border-start-0" placeholder="Minimal 8 karakter">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="owner-register-label mb-2">Konfirmasi Password</label>
                                <div class="input-group owner-register-input">
                                    <span class="input-group-text border-end-0"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control border-start-0" placeholder="Ulangi password">
                                </div>
                            </div>

                            <div class="form-check mb-3 owner-register-check">
                                <input class="form-check-input" type="checkbox" id="ownerTerms">
                                <label class="form-check-label" for="ownerTerms">
                                    Saya setuju dengan <a href="#">Syarat &amp; Ketentuan Owner</a> dan <a href="#">Kebijakan Privasi</a>
                                </label>
                            </div>

                            <button type="button" class="btn w-100 owner-register-submit">Daftar Sebagai Owner</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
