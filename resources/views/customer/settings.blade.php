@extends('customer.layouts.app')

@section('title', 'Customer - Pengaturan | JatimPrivateStay')

@section('content')
    <header class="customer-settings-hero">
        <div>
            <h1>Pengaturan</h1>
            <p class="customer-settings-subtitle">Kelola profil akun Anda.</p>
        </div>
        <div class="customer-settings-status">
            <span class="customer-settings-chip"><i class="bi bi-shield-check"></i>Akun Terverifikasi</span>
        </div>
    </header>

    @if (session('success_profile'))
        <div class="alert alert-success">{{ session('success_profile') }}</div>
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

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="customerProfileForm">
                @csrf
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
                        <input type="file" id="customerPhotoInput" name="photo" accept="image/*" class="visually-hidden">
                        <label for="customerPhotoInput" class="customer-settings-upload-btn" id="customerUploadBtn" role="button" tabindex="0">Upload</label>
                        <p class="customer-settings-help">Format .jpg atau .png, maksimal 2MB.</p>
                    </div>
                </div>

                <div class="customer-settings-form">
                    <div class="customer-settings-fields">
                        <div class="customer-settings-field">
                            <label for="customerName">Nama Lengkap</label>
                            <input id="customerName" type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                        </div>
                        <div class="customer-settings-field">
                            <label for="customerEmail">Email</label>
                            <input id="customerEmail" type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                        </div>
                        <div class="customer-settings-field">
                            <label for="customerPhone">Nomor HP</label>
                            <input id="customerPhone" type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}" placeholder="08xxxx">
                        </div>
                    </div>
                    <button type="submit" class="customer-settings-submit">Simpan Profil</button>
                </div>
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
            @if (session('success_password'))
                <div class="alert alert-success">{{ session('success_password') }}</div>
            @endif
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
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const customerUploadBtn = document.getElementById('customerUploadBtn');
            const customerFileInput = document.getElementById('customerPhotoInput');
            const customerAvatar = document.getElementById('customerAvatar');
            const customerAvatarImg = document.getElementById('customerAvatarImg');

            if (!customerUploadBtn || !customerFileInput || !customerAvatar || !customerAvatarImg) {
                return;
            }

            const openCustomerPicker = () => {
                if (typeof customerFileInput.showPicker === 'function') {
                    customerFileInput.showPicker();
                } else {
                    customerFileInput.click();
                }
            };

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

                const form = document.getElementById('customerProfileForm');
                if (form) {
                    form.dataset.hasPhoto = '1';
                }
            });
        });
    </script>
@endpush
