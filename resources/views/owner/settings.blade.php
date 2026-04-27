@extends('owner.layouts.app')

@section('title', 'Owner - Pengaturan | JatimPrivateStay')

@section('content')
<div class="owner-page-shell owner-settings-page">
    <header class="customer-settings-hero owner-settings-hero">
        <div>
            <h1>Pengaturan</h1>
            <p class="customer-settings-subtitle">Kelola profil, keamanan akun, dan informasi rekening Anda.</p>
        </div>
        <div class="customer-settings-status">
            <span class="customer-settings-chip"><i class="bi bi-shield-check"></i>Akun Terverifikasi</span>
            <span class="customer-settings-note">Kelola properti Anda dengan aman.</span>
        </div>
    </header>

    @if (session('success_profile'))
        <div class="alert alert-success">{{ session('success_profile') }}</div>
    @endif
    @if (session('success_password'))
        <div class="alert alert-success">{{ session('success_password') }}</div>
    @endif
    @if (session('success_bank'))
        <div class="alert alert-success">{{ session('success_bank') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="customer-settings-grid">
        <article class="customer-settings-card">
            <div class="customer-settings-head">
                <div>
                    <h2>Profile Information</h2>
                    <p>Perbarui data utama yang tampil pada akun Anda.</p>
                </div>
                <span class="customer-settings-pill"><i class="bi bi-person-check"></i>Profil</span>
            </div>

            <div class="customer-settings-profile">
                @php
                    $profilePhoto = Auth::user()->profile_photo;
                    $profilePhotoUrl = $profilePhoto ? storage_asset($profilePhoto) : '';
                @endphp
                <div class="customer-settings-avatar {{ $profilePhoto ? 'has-image' : '' }}" id="customerAvatar" role="button" tabindex="0" aria-label="Pilih foto profil">
                    <span>{{ strtoupper(substr(Auth::user()->name ?? 'User', 0, 1)) }}</span>
                    <img id="customerAvatarImg" alt="Foto profil" src="{{ $profilePhotoUrl }}" class="{{ $profilePhoto ? 'is-visible' : '' }}">
                </div>
                <div>
                    <div class="customer-settings-label">Photo Profile</div>
                    <input type="file" id="customerPhotoInput" accept="image/*" class="visually-hidden">
                    <button type="button" class="customer-settings-upload-btn" id="customerUploadBtn">Upload</button>
                    <p class="customer-settings-help">Format .jpg atau .png, maksimal 2MB.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="customer-settings-form">
                @csrf
                <div class="customer-settings-fields">
                    <div class="customer-settings-field">
                        <label for="ownerName">Nama Lengkap</label>
                        <input id="ownerName" type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                    </div>
                    <div class="customer-settings-field">
                        <label for="ownerEmail">Email</label>
                        <input id="ownerEmail" type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                    </div>
                    <div class="customer-settings-field">
                        <label for="ownerPhone">Nomor HP</label>
                        <input id="ownerPhone" type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}" placeholder="08xxxx">
                    </div>
                </div>
                <button type="submit" class="customer-settings-submit">Simpan Profil</button>
            </form>
        </article>

        <article class="customer-settings-card">
            <div class="customer-settings-head">
                <div>
                    <h2>Ubah Password</h2>
                    <p>Pastikan gunakan kata sandi yang kuat.</p>
                </div>
                <span class="customer-settings-pill"><i class="bi bi-lock"></i>Keamanan</span>
            </div>
            <form method="POST" action="{{ route('profile.password') }}" class="customer-settings-form">
                @csrf
                <div class="customer-settings-fields">
                    <div class="customer-settings-field">
                        <label for="currentPassword">Password Saat Ini</label>
                        <input id="currentPassword" type="password" name="current_password" required>
                    </div>
                    <div class="customer-settings-field">
                        <label for="newPassword">Password Baru</label>
                        <input id="newPassword" type="password" name="password" required>
                    </div>
                    <div class="customer-settings-field">
                        <label for="newPasswordConfirm">Konfirmasi Password Baru</label>
                        <input id="newPasswordConfirm" type="password" name="password_confirmation" required>
                    </div>
                </div>
                <button type="submit" class="customer-settings-submit">Simpan Password</button>
            </form>
        </article>

        <article class="customer-settings-card">
            <div class="customer-settings-head">
                <div>
                    <h2>Informasi Rekening</h2>
                    <p>Masukkan rekening untuk pencairan dana.</p>
                </div>
                <span class="customer-settings-pill"><i class="bi bi-credit-card"></i>Bank</span>
            </div>
            <form method="POST" action="{{ route('profile.bank') }}" class="customer-settings-form">
                @csrf
                <div class="customer-settings-fields">
                    <div class="customer-settings-field">
                        <label for="bankName">Nama Bank</label>
                        <input id="bankName" type="text" name="bank_name" value="{{ old('bank_name', Auth::user()->bank_name) }}" placeholder="BCA / Mandiri">
                    </div>
                    <div class="customer-settings-field">
                        <label for="bankAccountName">Nama Pemilik Rekening</label>
                        <input id="bankAccountName" type="text" name="bank_account_name" value="{{ old('bank_account_name', Auth::user()->bank_account_name) }}">
                    </div>
                    <div class="customer-settings-field">
                        <label for="bankAccountNumber">Nomor Rekening</label>
                        <input id="bankAccountNumber" type="text" name="bank_account_number" value="{{ old('bank_account_number', Auth::user()->bank_account_number) }}">
                    </div>
                </div>
                <button type="submit" class="customer-settings-submit">Simpan Rekening</button>
            </form>
        </article>
    </section>
</div>
@endsection

@push('scripts')
<script>
    const customerUploadBtn = document.getElementById('customerUploadBtn');
    const customerFileInput = document.getElementById('customerPhotoInput');
    const customerAvatar = document.getElementById('customerAvatar');
    const customerAvatarImg = document.getElementById('customerAvatarImg');

    const openCustomerPicker = () => customerFileInput.click();

    customerUploadBtn.addEventListener('click', openCustomerPicker);
    customerAvatar.addEventListener('click', openCustomerPicker);
    customerAvatar.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            openCustomerPicker();
        }
    });

    customerFileInput.addEventListener('change', (event) => {
        const file = event.target.files && event.target.files[0];
        if (!file) return;

        if (customerAvatar.dataset.objectUrl) {
            URL.revokeObjectURL(customerAvatar.dataset.objectUrl);
        }

        const objectUrl = URL.createObjectURL(file);
        customerAvatar.dataset.objectUrl = objectUrl;
        customerAvatarImg.src = objectUrl;
        customerAvatarImg.classList.add('is-visible');
        customerAvatar.classList.add('has-image');

        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const formData = new FormData();
        formData.append('photo', file);

        customerUploadBtn.disabled = true;
        fetch("{{ route('profile.photo') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            },
            body: formData,
        })
            .then((response) => response.json())
            .then((data) => {
                if (data && data.url) {
                    customerAvatarImg.src = data.url;
                }
            })
            .catch(() => {
                alert('Gagal mengunggah foto.');
            })
            .finally(() => {
                customerUploadBtn.disabled = false;
            });
    });
</script>
@endpush
