@extends('layouts.admin')

@section('title', 'Admin - Pengaturan | JatimPrivateStay')

@section('content')
<div class="admin-settings-page">
    <div class="admin-settings-header">
        <h1>Pengaturan Admin</h1>
        <p>Kelola akun, keamanan, website, pembayaran, notifikasi, dan tampilan dalam satu halaman.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="admin-settings-form">
        @csrf

        <section class="admin-settings-section">
            <h2>Informasi Akun</h2>
            <div class="admin-settings-grid">
                <div class="admin-settings-field">
                    <label for="adminName">Nama Lengkap</label>
                    <input id="adminName" name="admin_name" type="text" value="{{ old('admin_name', $adminUser->name ?? '') }}" required>
                </div>
                <div class="admin-settings-field">
                    <label for="adminEmail">Email</label>
                    <input id="adminEmail" name="admin_email" type="email" value="{{ old('admin_email', $adminUser->email ?? '') }}" required>
                </div>
                <div class="admin-settings-field">
                    <label for="adminPhone">No. Telepon</label>
                    <input id="adminPhone" name="admin_phone" type="text" value="{{ old('admin_phone', $settings['admin_phone'] ?? ($adminUser->phone ?? '')) }}">
                </div>
                <div class="admin-settings-field">
                    <label for="adminPhoto">Foto Profil</label>
                    <input id="adminPhoto" name="admin_photo" type="file" accept="image/*">
                </div>
            </div>
            <div class="admin-settings-actions">
                <button type="submit" class="admin-settings-submit">Simpan Perubahan</button>
            </div>
        </section>

        <section class="admin-settings-section">
            <h2>Keamanan Akun</h2>
            <div class="admin-settings-grid">
                <div class="admin-settings-field">
                    <label for="currentPassword">Password Lama</label>
                    <input id="currentPassword" name="current_password" type="password" autocomplete="current-password">
                </div>
                <div class="admin-settings-field">
                    <label for="newPassword">Password Baru</label>
                    <input id="newPassword" name="new_password" type="password" autocomplete="new-password">
                </div>
                <div class="admin-settings-field">
                    <label for="newPasswordConfirm">Konfirmasi Password</label>
                    <input id="newPasswordConfirm" name="new_password_confirmation" type="password" autocomplete="new-password">
                </div>
            </div>
            <div class="admin-settings-actions">
                <button type="submit" class="admin-settings-submit">Update Password</button>
            </div>
        </section>

        <!-- Pengaturan Website removed as requested -->

        <section class="admin-settings-section">
            <h2>Pengaturan Properti</h2>
            <div class="admin-settings-grid">
                <div class="admin-settings-field">
                    <label for="maxUpload">Max Upload Gambar</label>
                    <input id="maxUpload" name="max_upload" type="number" min="1" max="50" value="{{ old('max_upload', $settings['max_upload'] ?? 10) }}" required>
                </div>
                <div class="admin-settings-field">
                    <label for="maxSize">Max Ukuran (MB)</label>
                    <input id="maxSize" name="max_size" type="number" min="1" max="50" value="{{ old('max_size', $settings['max_size'] ?? 2) }}" required>
                </div>
                <div class="admin-settings-field admin-settings-field--full">
                    <label>Status Properti Baru</label>
                    <div class="admin-settings-radio">
                        <label>
                            <input type="radio" name="property_status" value="auto" {{ old('property_status', $settings['property_status'] ?? 'approval') === 'auto' ? 'checked' : '' }}>
                            Langsung Tampil
                        </label>
                        <label>
                            <input type="radio" name="property_status" value="approval" {{ old('property_status', $settings['property_status'] ?? 'approval') === 'approval' ? 'checked' : '' }}>
                            Perlu Persetujuan Admin
                        </label>
                    </div>
                </div>
            </div>
            <div class="admin-settings-actions">
                <button type="submit" class="admin-settings-submit">Simpan</button>
            </div>
        </section>

        <section class="admin-settings-section">
            <h2>Pengaturan Pembayaran</h2>
            <div class="admin-settings-grid">
                <div class="admin-settings-field admin-settings-field--full">
                    <label>Metode Aktif</label>
                    <div class="admin-settings-checkbox">
                        <label><input type="checkbox" name="payment_transfer" value="1" {{ old('payment_transfer', $settings['payment_transfer'] ?? false) ? 'checked' : '' }}> Transfer Bank</label>
                        <label><input type="checkbox" name="payment_ewallet" value="1" {{ old('payment_ewallet', $settings['payment_ewallet'] ?? false) ? 'checked' : '' }}> E-Wallet</label>
                    </div>
                </div>
                <div class="admin-settings-field admin-settings-field--full">
                    <label for="bankAccount">Rekening</label>
                    <input id="bankAccount" name="bank_account" type="text" value="{{ old('bank_account', $settings['bank_account'] ?? '') }}">
                </div>
                <div class="admin-settings-field admin-settings-field--full">
                    <label for="paymentInstruction">Instruksi</label>
                    <textarea id="paymentInstruction" name="payment_instruction" rows="3">{{ old('payment_instruction', $settings['payment_instruction'] ?? '') }}</textarea>
                </div>
            </div>
            <div class="admin-settings-actions">
                <button type="submit" class="admin-settings-submit">Simpan</button>
            </div>
        </section>

        <section class="admin-settings-section">
            <h2>Notifikasi</h2>
            <div class="admin-settings-grid">
                <div class="admin-settings-field admin-settings-field--full">
                    <label>Email Notifikasi</label>
                    <div class="admin-settings-checkbox">
                        <label><input type="checkbox" name="notify_booking" value="1" {{ old('notify_booking', $settings['notify_booking'] ?? false) ? 'checked' : '' }}> Booking Baru</label>
                        <label><input type="checkbox" name="notify_payment" value="1" {{ old('notify_payment', $settings['notify_payment'] ?? false) ? 'checked' : '' }}> Pembayaran Masuk</label>
                        <label><input type="checkbox" name="notify_user" value="1" {{ old('notify_user', $settings['notify_user'] ?? false) ? 'checked' : '' }}> User Baru</label>
                    </div>
                </div>
                <div class="admin-settings-field admin-settings-field--full">
                    <label>Notifikasi Dashboard</label>
                    <div class="admin-settings-checkbox">
                        <label><input type="checkbox" name="dashboard_notifications" value="1" {{ old('dashboard_notifications', $settings['dashboard_notifications'] ?? false) ? 'checked' : '' }}> Aktifkan</label>
                    </div>
                </div>
            </div>
            <div class="admin-settings-actions">
                <button type="submit" class="admin-settings-submit">Simpan Preferensi</button>
            </div>
        </section>

        <section class="admin-settings-section">
            <h2>Manajemen User</h2>
            <div class="admin-settings-grid">
                <div class="admin-settings-field admin-settings-field--full">
                    <label>Registrasi User</label>
                    <div class="admin-settings-checkbox">
                        <label><input type="checkbox" name="user_registration" value="1" {{ old('user_registration', $settings['user_registration'] ?? false) ? 'checked' : '' }}> Diizinkan</label>
                    </div>
                </div>
                <div class="admin-settings-field admin-settings-field--full">
                    <label>Login Google</label>
                    <div class="admin-settings-checkbox">
                        <label><input type="checkbox" name="google_login" value="1" {{ old('google_login', $settings['google_login'] ?? false) ? 'checked' : '' }}> Aktif</label>
                    </div>
                </div>
            </div>
            <div class="admin-settings-actions">
                <button type="submit" class="admin-settings-submit">Simpan</button>
            </div>
        </section>

        <!-- Tampilan & Danger Zone removed as requested -->
    </form>
</div>
@endsection
