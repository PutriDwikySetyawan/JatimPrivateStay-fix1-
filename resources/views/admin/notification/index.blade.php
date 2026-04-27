@extends('layouts.admin')

@section('title', 'Notification - JatimPrivateStay')

@push('styles')
<style>
:root {
            --notif-bg: #eef8f2;
            --notif-card: #ffffff;
            --notif-ink: #1b2d25;
            --notif-muted: #6b7f74;
            --notif-accent: #7fd3a1;
            --notif-accent-deep: #2c8a61;
            --notif-line: #dbe8e1;
        }

        .notif-page {
            max-width: 100%;
            margin: 0;
            padding: 16px 28px 80px;
            width: 100%;
        }

        .notif-hero {
            width: 100%;
            background: linear-gradient(140deg, #f3fbf7 0%, #e6f4ec 100%);
            border: 1px solid var(--notif-line);
            border-radius: 20px;
            padding: 20px 22px;
            box-shadow: 0 16px 32px rgba(36, 92, 66, 0.08);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .notif-hero h1 {
            margin: 0 0 6px;
            font-size: 28px;
            color: var(--notif-ink);
            font-weight: 700;
        }

        .notif-hero p {
            margin: 0;
            color: var(--notif-muted);
        }

        .notif-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid var(--notif-line);
            background: #ffffff;
            color: var(--notif-accent-deep);
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
        }

        .notif-back:hover {
            background: #f3fbf7;
            color: #256f4f;
        }

        .notif-hero-copy {
            min-width: 0;
        }

        @media (max-width: 768px) {
            .notif-hero {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        .notif-tabs {
            width: 100%;
            background: var(--notif-card);
            border: 1px solid var(--notif-line);
            border-radius: 18px;
            padding: 14px;
            box-shadow: 0 14px 26px rgba(36, 92, 66, 0.06);
        }

        .notif-tabs .nav-tabs {
            border-bottom: 0;
            gap: 8px;
            flex-wrap: wrap;
        }

        .notif-tabs .nav-link {
            border: 0;
            border-radius: 999px;
            padding: 8px 16px;
            color: var(--notif-muted);
            background: #f4faf6;
            font-weight: 600;
        }

        .notif-tabs .nav-link.active {
            color: #fff;
            background: linear-gradient(135deg, #7fd3a1, #2c8a61);
            box-shadow: 0 10px 20px rgba(44, 138, 97, 0.2);
        }

        .notif-list .list-group-item {
            border: 1px solid var(--notif-line);
            border-radius: 14px;
            margin-bottom: 10px;
            background: #fbfdfb;
        }

        .notif-list .list-group-item:hover {
            background: #f2faf5;
        }

        .notif-item {
            gap: 14px;
            flex-wrap: wrap;
        }

        .notif-item-copy {
            min-width: 0;
            flex: 1 1 280px;
        }

        .notif-item-action {
            flex: 0 0 auto;
        }

        @media (max-width: 767.98px) {
            .notif-page {
                padding: 8px 0 40px;
            }

            .notif-hero {
                padding: 18px 16px;
                border-radius: 18px;
            }

            .notif-hero h1 {
                font-size: 24px;
            }

            .notif-tabs {
                padding: 12px;
                border-radius: 16px;
            }

            .notif-tabs .nav-link {
                width: 100%;
                justify-content: center;
            }

            .notif-item {
                align-items: flex-start !important;
            }

            .notif-item-action,
            .notif-item-action .btn {
                width: 100%;
            }
        }
</style>
@endpush

@section('content')
<div class="notif-page">
                <div class="notif-hero">
                    <div class="notif-hero-copy">
                        <h1>Notification</h1>
                        <p>Pusat notifikasi untuk admin.</p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="notif-back">
                        <i class="bi bi-arrow-left-circle"></i>
                        Kembali ke Dashboard
                    </a>
                </div>

                <div class="notif-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="notif-all-tab" data-bs-toggle="tab" data-bs-target="#notif-all" type="button" role="tab">Notifikasi Semua</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="notif-owner-tab" data-bs-toggle="tab" data-bs-target="#notif-owner" type="button" role="tab">Owner Pending</button>
                        </li>
                    </ul>

                    <div class="tab-content mt-3 notif-list">
                        <div class="tab-pane fade show active" id="notif-all" role="tabpanel">
                            @if ($allNotifications->isEmpty())
                                <div class="text-center text-muted">Belum ada notifikasi.</div>
                            @else
                                <div class="list-group">
                                    @foreach ($allNotifications as $notif)
                                        <div class="list-group-item d-flex justify-content-between align-items-center notif-item">
                                            <div class="notif-item-copy">
                                                <div class="fw-semibold">{{ $notif['title'] }}</div>
                                                <div class="text-muted small">{{ $notif['body'] }}</div>
                                                @if (!empty($notif['time']))
                                                    <div class="text-muted small mt-1">{{ $notif['time']->format('d M Y H:i') }}</div>
                                                @endif
                                            </div>
                                            @if (!empty($notif['link']))
                                                <div class="notif-item-action">
                                                    <a href="{{ $notif['link'] }}" class="btn btn-sm btn-outline-success">Lihat</a>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="tab-pane fade" id="notif-owner" role="tabpanel">
                            @if ($pendingOwners->isEmpty())
                                <div class="text-center text-muted">Tidak ada owner pending.</div>
                            @else
                                <div class="list-group">
                                    @foreach ($pendingOwners as $owner)
                                        <div class="list-group-item d-flex justify-content-between align-items-center notif-item">
                                            <div class="notif-item-copy">
                                                <div class="fw-semibold">Owner Pending: {{ $owner->name }}</div>
                                                <div class="text-muted small">{{ $owner->email }} - {{ $owner->phone ?? '-' }}</div>
                                                <div class="text-muted small mt-1">{{ $owner->created_at->format('d M Y H:i') }}</div>
                                            </div>
                                            <div class="notif-item-action">
                                                <a href="{{ route('admin.owner.pending') }}" class="btn btn-sm btn-outline-success">Review</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
@endsection






