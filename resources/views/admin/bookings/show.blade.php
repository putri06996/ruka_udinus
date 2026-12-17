<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Pengajuan | RUKA FTC UDINUS</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-booking-show.css') }}">
</head>
<body>
<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar admin-sidebar">
        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                    <path d="M9 3v18M15 3v18M3 9h18M3 15h18"/>
                </svg>
            </div>
            <div>
                <h2>RUKA</h2>
                <p>Sistem Peminjaman Ruang<br>FTC UDINUS</p>
            </div>
        </div>

        <div class="admin-menu-label">MENU UTAMA</div>
        <nav class="menu admin-menu">
            <a href="{{ route('dashboard') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- PENGAJUAN MASUK -->
            <a href="{{ route('admin.bookings.index') }}"
                class="menu-item {{ request()->routeIs('admin.bookings.index', 'admin.bookings.show') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6"/>
                    <path d="M8 13h8M8 17h5"/>
                </svg>

                <span>Pengajuan Masuk</span>

                @if(($menunggu ?? 0) > 0)
                    <span class="admin-menu-count">
                        {{ ($menunggu ?? 0) > 99 ? '99+' : ($menunggu ?? 0) }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.schedule.index') }}"
               class="menu-item {{ request()->routeIs('admin.schedule.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                    <path d="M8 14h.01M12 14h.01M16 14h.01"/>
                </svg>
                <span>Jadwal Ruangan</span>
            </a>

            <a href="{{ route('rooms.index') }}"
               class="menu-item {{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 21h18M5 21V5l7-2v18M19 21V9l-7-2"/>
                    <path d="M9 8h.01M9 12h.01M9 16h.01"/>
                </svg>
                <span>Data Ruangan</span>
            </a>

            <a href="{{ route('admin.bookings.reports') }}"
               class="menu-item {{ request()->routeIs('admin.bookings.reports*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 3v18h18M7 14l4-4 3 3 6-8"/>
                </svg>
                <span>Laporan</span>
            </a>
        </nav>

        <div class="admin-menu-label admin-menu-label-spaced">ADMINISTRASI</div>
        <nav class="menu admin-menu">
            <a href="{{ route('admin.users.index') }}"
               class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M3 21v-2a6 6 0 0 1 12 0v2M16 3.5a4 4 0 0 1 0 7.5M18 15a5 5 0 0 1 3 4.5V21"/>
                </svg>
                <span>Pengguna</span>
            </a>

            <button type="button" class="menu-item admin-menu-button"
                    id="openAccountSettings">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 0 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 0 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 0 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9z"/>
                </svg>
                <span>Pengaturan</span>
            </button>
        </nav>

        <div class="admin-sidebar-footer">
            <div class="admin-footer-mark">FTC</div>
            <div>
                <strong>RUKA Gedung FTC</strong>
                <small>Universitas Dian Nuswantoro</small>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main-content admin-main">

        <!-- TOPBAR -->
        <header class="topbar admin-topbar">
            <div class="search-box admin-global-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m16 16 4 4"/>
                </svg>
                <input type="search" id="adminGlobalSearch"
                       placeholder="Cari pengajuan, ruangan, atau pengguna...">
            </div>

            <div class="topbar-right">
                <div class="dropdown-wrapper">
                    <button type="button" class="notification"
                            id="adminNotificationButton" aria-label="Notifikasi">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>
                        @if(($notifikasiBelumDibaca ?? 0) > 0)
                            <span class="notification-count">
                                {{ $notifikasiBelumDibaca > 99 ? '99+' : $notifikasiBelumDibaca }}
                            </span>
                        @endif
                    </button>

                    <div class="dropdown-panel admin-notification-panel"
                         id="adminNotificationPanel">
                        <div class="admin-dropdown-heading">
                            <div>
                                <h3>Notifikasi</h3>
                                <small>{{ $notifikasiBelumDibaca ?? 0 }} belum dibaca</small>
                            </div>
                        </div>

                        <div class="admin-notification-list">
                            @forelse(($notifikasiTerbaru ?? collect()) as $notification)
                                @php
                                    $notificationData = $notification->data ?? [];
                                    $notificationTitle = $notificationData['title']
                                        ?? $notificationData['message']
                                        ?? 'Pemberitahuan RUKA';
                                @endphp
                                <div class="admin-notification-item {{ $notification->read_at ? '' : 'is-unread' }}">
                                    <strong>{{ $notificationTitle }}</strong>
                                    <small>{{ $notification->created_at?->diffForHumans() }}</small>
                                </div>
                            @empty
                                <div class="admin-notification-empty">Belum ada notifikasi.</div>
                            @endforelse
                        </div>

                        @if(($notifikasiBelumDibaca ?? 0) > 0)
                            <form action="{{ route('admin.notifications.read-all') }}"
                                  method="POST" class="admin-notification-footer">
                                @csrf
                                <button type="submit">Tandai semua dibaca</button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="dropdown-wrapper admin-profile-wrapper">
                    <button type="button" class="profile admin-profile"
                            id="adminProfileButton">
                        <span class="admin-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <span class="profile-info">
                            <strong>{{ Auth::user()->name }}</strong>
                            <small>Petugas TU FTC</small>
                        </span>
                        <svg class="profile-chevron" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </button>

                    <div class="dropdown-panel profile-panel" id="adminProfilePanel">
                        <div class="admin-profile-summary">
                            <strong>{{ Auth::user()->name }}</strong>
                            <small>{{ Auth::user()->email }}</small>
                        </div>
                        <button type="button" class="profile-menu-item"
                                id="openAccountSettingsDropdown">
                            Pengaturan Akun
                        </button>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="profile-menu-item logout-item">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <section class="dashboard-body admin-dashboard-body booking-detail-content">

            <!-- PAGE HEADER -->
            <div class="booking-detail-header">
                <div>
                    <div class="booking-breadcrumb">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                        <a href="{{ route('admin.bookings.index') }}">Pengajuan Masuk</a>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                        <span>Detail Pengajuan</span>
                    </div>

                    <h1>Periksa Pengajuan</h1>
                    <p>Periksa informasi kegiatan, jadwal, penanggung jawab, dan dokumen pendukung.</p>
                </div>

                <a href="{{ route('admin.bookings.index') }}" class="booking-back-button">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m15 18-6-6 6-6M9 12h12"/>
                    </svg>
                    Kembali
                </a>
            </div>

            @if(session('success'))
                <div class="booking-alert booking-alert-success">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="booking-alert booking-alert-error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v5M12 16h.01"/>
                    </svg>
                    {{ $errors->first() }}
                </div>
            @endif

            @php
                $statusLabel = [
                    'pending' => 'Menunggu Verifikasi',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    'cancelled' => 'Dibatalkan',
                ][$booking->status] ?? ucfirst($booking->status);

                $bookingReference = 'FTC-REQ-' . str_pad($booking->id, 6, '0', STR_PAD_LEFT);
            @endphp

            <div class="booking-detail-layout">

                <!-- DETAIL UTAMA -->
                <div class="booking-detail-main">

                    <!-- INFORMASI PENGAJUAN -->
                    <section class="booking-card">
                        <div class="booking-card-heading">
                            <div class="booking-card-heading-left">
                                <div class="booking-heading-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <path d="M14 2v6h6M8 13h8M8 17h8"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2>Informasi Pengajuan</h2>
                                    <p>Referensi {{ $bookingReference }}</p>
                                </div>
                            </div>
                            <span class="booking-status status-{{ $booking->status }}">
                                <span></span>{{ $statusLabel }}
                            </span>
                        </div>

                        <div class="booking-section-label">INFORMASI KEGIATAN</div>
                        <div class="booking-info-grid">
                            <div class="booking-info-item booking-info-full">
                                <span>Nama Kegiatan</span>
                                <strong>{{ $booking->title }}</strong>
                            </div>
                            <div class="booking-info-item">
                                <span>Organisasi / Penyelenggara</span>
                                <strong>{{ $booking->organization ?? '-' }}</strong>
                            </div>
                            <div class="booking-info-item">
                                <span>Jenis Kegiatan</span>
                                <strong>{{ $booking->activity_type ?? '-' }}</strong>
                            </div>
                            <div class="booking-info-item">
                                <span>Jumlah Peserta</span>
                                <strong>{{ $booking->participant_count ?? '-' }} orang</strong>
                            </div>
                            <div class="booking-info-item">
                                <span>Tahun Akademik</span>
                                <strong>{{ $booking->academic_year ?? '-' }}</strong>
                            </div>
                            <div class="booking-info-item">
                                <span>Semester</span>
                                <strong>{{ $booking->semester ?? '-' }}</strong>
                            </div>
                        </div>

                        <div class="booking-section-label">INFORMASI PEMOHON</div>
                        <div class="booking-info-grid">
                            <div class="booking-info-item">
                                <span>Nama Pemohon</span>
                                <strong>{{ $booking->user->name ?? '-' }}</strong>
                            </div>
                            <div class="booking-info-item">
                                <span>NIM / Email</span>
                                <strong>{{ $booking->user->nim ?? $booking->user->email ?? '-' }}</strong>
                            </div>
                            <div class="booking-info-item">
                                <span>Penanggung Jawab</span>
                                <strong>{{ $booking->contact_name ?? '-' }}</strong>
                            </div>
                            <div class="booking-info-item">
                                <span>Nomor Kontak</span>
                                <strong>{{ $booking->contact_phone ?? '-' }}</strong>
                            </div>
                        </div>

                        <div class="booking-section-label">JADWAL DAN RUANGAN</div>
                        <div class="booking-schedule-box">
                            <div class="booking-schedule-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                                    <path d="M16 2v4M8 2v4M3 10h18"/>
                                    <path d="M8 14h.01M12 14h.01M16 14h.01"/>
                                </svg>
                            </div>
                            <div class="booking-schedule-details">
                                <div>
                                    <span>Ruangan</span>
                                    <strong>{{ $booking->room->name ?? '-' }}</strong>
                                </div>
                                <div>
                                    <span>Lokasi</span>
                                    <strong>{{ $booking->room->building ?? '-' }} · Lantai {{ $booking->room->floor ?? '-' }}</strong>
                                </div>
                                <div>
                                    <span>Tanggal</span>
                                    <strong>{{ $booking->booking_date?->translatedFormat('d F Y') ?? '-' }}</strong>
                                </div>
                                <div>
                                    <span>Waktu</span>
                                    <strong>{{ $booking->start_time ? substr($booking->start_time, 0, 5) : '-' }} – {{ $booking->end_time ? substr($booking->end_time, 0, 5) : '-' }} WIB</strong>
                                </div>
                            </div>
                        </div>

                        <div class="booking-section-label">DESKRIPSI KEGIATAN</div>
                        <div class="booking-description">
                            {{ $booking->description ?: 'Tidak ada deskripsi tambahan.' }}
                        </div>
                    </section>

                    <!-- DOKUMEN -->
                    <section class="booking-card">
                        <div class="booking-card-heading">
                            <div class="booking-card-heading-left">
                                <div class="booking-heading-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <path d="M14 2v6h6M8 13h8M8 17h5"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2>Dokumen Pendukung</h2>
                                    <p>Dokumen yang dilampirkan oleh pemohon.</p>
                                </div>
                            </div>
                            <span class="booking-document-count">
                                {{ $booking->documents->count() }} File
                            </span>
                        </div>

                        <div class="booking-document-list">
                            @forelse($booking->documents as $document)
                                <div class="booking-document-item">
                                    <div class="booking-file-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                            <path d="M14 2v6h6"/>
                                            <path d="M8 13h8M8 17h5"/>
                                        </svg>
                                    </div>
                                    <div class="booking-document-info">
                                        <strong>{{ $document->original_name }}</strong>
                                        <span>
                                            {{ str_replace('_', ' ', ucfirst($document->document_type)) }}
                                            · {{ number_format(($document->file_size ?? 0) / 1024, 0) }} KB
                                        </span>
                                    </div>
                                    <a href="{{ asset('storage/' . $document->file_path) }}"
                                       target="_blank" rel="noopener"
                                       class="booking-document-open">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M14 3h7v7M10 14 21 3"/>
                                            <path d="M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6"/>
                                        </svg>
                                        Buka
                                    </a>
                                </div>
                            @empty
                                <div class="booking-document-empty">
                                    <div>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                            <path d="M14 2v6h6M9 13h6M9 17h6"/>
                                        </svg>
                                    </div>
                                    <strong>Belum ada dokumen</strong>
                                    <p>Pemohon tidak mengunggah dokumen pendukung.</p>
                                </div>
                            @endforelse
                        </div>
                    </section>

                    @if($booking->status === 'rejected' && $booking->rejection_reason)
                        <section class="booking-rejection-note">
                            <div class="booking-rejection-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 8v5M12 16h.01"/>
                                </svg>
                            </div>
                            <div>
                                <strong>Alasan Penolakan</strong>
                                <p>{{ $booking->rejection_reason }}</p>
                            </div>
                        </section>
                    @endif

                    @if($booking->reviewer)
                        <div class="booking-review-meta">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21a8 8 0 0 1 16 0"/>
                            </svg>
                            Diproses oleh <strong>{{ $booking->reviewer->name }}</strong>
                            · {{ $booking->reviewed_at?->translatedFormat('d F Y, H:i') }}
                        </div>
                    @endif
                </div>

                <!-- KOLOM KANAN: KEPUTUSAN TU DAN PENGEMBALIAN -->
                <div class="booking-detail-right">

                    <!-- CARD KEPUTUSAN PETUGAS TU -->
                    <aside class="booking-decision-card">
                    <div class="booking-decision-heading">
                        <div class="booking-decision-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 3 20 6v5c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-3Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>
                        <div>
                            <h2>Keputusan Petugas TU</h2>
                            <p>Verifikasi pengajuan peminjaman ruang.</p>
                        </div>
                    </div>

                    @if($booking->status === 'pending')
                        <div class="booking-decision-reminder">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v5M12 16h.01"/>
                            </svg>
                            <p>Pastikan seluruh informasi, jadwal, dan dokumen telah diperiksa sebelum memberikan keputusan.</p>
                        </div>

                        <form method="POST"
                              action="{{ route('admin.bookings.approve', $booking) }}"
                              onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pengajuan ini?')">
                            @csrf
                            <button type="submit" class="booking-approve-button">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>
                                Setujui Pengajuan
                            </button>
                        </form>

                        <div class="booking-decision-separator">
                            <span></span>
                            <small>ATAU</small>
                            <span></span>
                        </div>

                        <form method="POST"
                              action="{{ route('admin.bookings.reject', $booking) }}"
                              class="booking-reject-form"
                              id="rejectBookingForm">
                            @csrf

                            <label for="rejection_reason">
                                Alasan Penolakan
                                <span>Wajib diisi</span>
                            </label>
                            <textarea name="rejection_reason"
                                      id="rejection_reason"
                                      rows="5"
                                      minlength="5"
                                      maxlength="1000"
                                      required
                                      placeholder="Jelaskan alasan penolakan agar pemohon dapat memahami keputusan...">{{ old('rejection_reason') }}</textarea>
                            <small class="booking-input-hint">
                                Minimal 5 karakter, maksimal 1.000 karakter.
                            </small>

                            <button type="submit" class="booking-reject-button">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="m9 9 6 6m0-6-6 6"/>
                                </svg>
                                Tolak Pengajuan
                            </button>
                        </form>
                    @else
                        <div class="booking-decision-result {{ $booking->status === 'approved' ? 'result-approved' : ($booking->status === 'rejected' ? 'result-rejected' : 'result-neutral') }}">
                            <div class="booking-result-icon">
                                @if($booking->status === 'approved')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="m5 12 4 4L19 6"/>
                                    </svg>
                                @elseif($booking->status === 'rejected')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="m9 9 6 6m0-6-6 6"/>
                                    </svg>
                                @else
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 8v5M12 16h.01"/>
                                    </svg>
                                @endif
                            </div>
                            <strong>
                                @if($booking->status === 'approved')
                                    Pengajuan Disetujui
                                @elseif($booking->status === 'rejected')
                                    Pengajuan Ditolak
                                @else
                                    Pengajuan {{ $statusLabel }}
                                @endif
                            </strong>
                            <p>
                                @if($booking->status === 'approved')
                                    Pengajuan ini telah disetujui oleh Petugas TU.
                                @elseif($booking->status === 'rejected')
                                    Pengajuan ini telah ditolak. Alasan penolakan dapat dilihat pada informasi pengajuan.
                                @else
                                    Pengajuan ini telah diproses dan tidak dapat diubah melalui halaman ini.
                                @endif
                            </p>
                        </div>
                    @endif

                    <div class="booking-decision-footer">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                        </svg>
                        Keputusan akan tercatat dalam riwayat sistem RUKA.
                    </div>
                </aside>

                @if($booking->status === 'approved')

                        @php
                            $return = $booking->bookingReturn;

                            $returnReference = 'FTC-REQ-' .
                                str_pad($booking->id, 6, '0', STR_PAD_LEFT);

                            $conditionLabels = [
                                'good' => 'Baik',
                                'damaged' => 'Rusak',
                                'needs_repair' => 'Memerlukan Perbaikan',
                            ];

                            $returnCondition = $return
                                ? ($conditionLabels[$return->condition] ?? ucfirst($return->condition ?? '-'))
                                : '-';
                        @endphp

                        <section class="booking-return-card">

                            {{-- HEADER --}}
                            <div class="booking-return-header">
                                <div class="booking-return-title">
                                    <div class="booking-return-icon">
                                        <svg viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 7v5h-5"/>
                                            <path d="M4 17v-5h5"/>
                                            <path d="M5.6 9a7 7 0 0 1 11.8-2L20 12"/>
                                            <path d="M4 12l2.6 5a7 7 0 0 0 11.8-2"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <h2>Konfirmasi Pengembalian Ruangan</h2>
                                        <p>
                                            Detail pengembalian yang dikirimkan oleh Mahasiswa/Ormawa.
                                        </p>
                                    </div>
                                </div>

                                @if(!$return)
                                    <span class="return-badge return-not-yet">
                                        Belum dikembalikan
                                    </span>
                                @elseif($return->status === 'submitted')
                                    <span class="return-badge return-waiting">
                                        Menunggu verifikasi
                                    </span>
                                @elseif($return->status === 'verified')
                                    <span class="return-badge return-complete">
                                        Pengembalian selesai
                                    </span>
                                @elseif($return->status === 'needs_followup')
                                    <span class="return-badge return-followup">
                                        Perlu tindak lanjut
                                    </span>
                                @endif
                            </div>

                            @if(!$return)

                                <div class="booking-return-empty">
                                    <div class="booking-return-empty-icon">
                                        <svg viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.7">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path d="M12 8v5M12 16h.01"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <strong>Belum ada konfirmasi pengembalian</strong>
                                        <p>
                                            Mahasiswa/Ormawa belum mengirimkan informasi
                                            dan bukti pengembalian ruangan.
                                        </p>
                                    </div>
                                </div>

                            @else

                                {{-- INFORMASI PENGEMBALIAN --}}
                                <div class="booking-return-information">

                                    <div class="booking-return-info-item">
                                        <span>Nama Pengembali</span>
                                        <strong>{{ $return->user?->name ?? '-' }}</strong>
                                    </div>

                                    <div class="booking-return-info-item">
                                        <span>Kondisi Ruangan</span>
                                        <strong>{{ $returnCondition }}</strong>
                                    </div>

                                    <div class="booking-return-info-item">
                                        <span>Waktu Pengiriman</span>
                                        <strong>
                                            {{ $return->submitted_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H.i') ?? '-' }}
                                            WIB
                                        </strong>
                                    </div>

                                    <div class="booking-return-info-item">
                                        <span>Waktu Verifikasi</span>

                                        <strong>
                                            @if($return->status === 'verified')
                                                {{ $return->updated_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H.i') ?? '-' }}
                                                WIB
                                            @else
                                                Belum diverifikasi
                                            @endif
                                        </strong>
                                    </div>

                                </div>

                                {{-- FOTO DOKUMENTASI --}}
                                
                                <div class="booking-return-documentation">
                                    <h3>Foto Dokumentasi</h3>

                                    @if($return && $return->photo_path)
                                        @if(Storage::disk('public')->exists($return->photo_path))
                                            <a href="{{ asset('storage/' . $return->photo_path) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="booking-return-file">

                                                <i class="fas fa-file-image"></i>

                                                <span>
                                                    {{ basename($return->photo_path) }}
                                                </span>

                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        @else
                                            <div class="booking-return-no-photo">
                                                File foto tidak ditemukan.
                                            </div>
                                        @endif
                                    @else
                                        <div class="booking-return-no-photo">
                                            Tidak ada foto dokumentasi yang dilampirkan.
                                        </div>
                                    @endif
                                </div>

                                {{-- CATATAN TAMBAHAN --}}
                                <div class="booking-return-note">
                                    <h3>Catatan Tambahan</h3>

                                    <div class="booking-return-note-content">
                                        {{ $return->notes ?: 'Tidak ada catatan tambahan.' }}
                                    </div>
                                </div>

                                {{-- CATATAN ADMIN TU --}}
                                <div class="booking-return-note">
                                    <h3>Catatan Admin TU</h3>

                                    <div class="booking-return-note-content">
                                        {{ $return->admin_note ?: 'Belum ada catatan dari Admin TU.' }}
                                    </div>
                                </div>

                                {{-- FORM VERIFIKASI --}}
                                @if($return->status === 'submitted')

                                    <form
                                        action="{{ route('admin.bookings.return.verify', $booking) }}"
                                        method="POST"
                                        class="booking-return-verification-form">

                                        @csrf

                                        <div>
                                            <label for="admin_note">
                                                Catatan Verifikasi Admin TU
                                            </label>

                                            <textarea
                                                name="admin_note"
                                                id="admin_note"
                                                rows="3"
                                                maxlength="1000"
                                                placeholder="Tambahkan catatan hasil pemeriksaan jika diperlukan...">{{ old('admin_note') }}</textarea>

                                            @error('admin_note')
                                                <small class="booking-return-error">
                                                    {{ $message }}
                                                </small>
                                            @enderror
                                        </div>

                                        <button
                                            type="submit"
                                            onclick="return confirm('Apakah kamu yakin kondisi ruangan sudah diperiksa dan pengembalian dapat diselesaikan?')">

                                            <svg viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path d="m5 12 4 4L19 6"/>
                                            </svg>

                                            Konfirmasi Pengembalian Selesai
                                        </button>

                                    </form>

                                @elseif($return->status === 'needs_followup')

                                    <div class="booking-return-followup">
                                        Pengembalian memerlukan pemeriksaan atau tindak lanjut lebih lanjut.
                                    </div>

                                @endif

                            @endif

                        </section>

                    @endif

                </div> {{-- END .booking-detail-right --}}

            </div> {{-- END .booking-detail-layout --}}
    </main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const notificationButton = document.getElementById('adminNotificationButton');
    const notificationPanel = document.getElementById('adminNotificationPanel');
    const profileButton = document.getElementById('adminProfileButton');
    const profilePanel = document.getElementById('adminProfilePanel');

    notificationButton?.addEventListener('click', function (event) {
        event.stopPropagation();
        notificationPanel?.classList.toggle('show');
        profilePanel?.classList.remove('show');
    });

    profileButton?.addEventListener('click', function (event) {
        event.stopPropagation();
        profilePanel?.classList.toggle('show');
        notificationPanel?.classList.remove('show');
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.dropdown-wrapper')) {
            notificationPanel?.classList.remove('show');
            profilePanel?.classList.remove('show');
        }
    });

    const search = document.getElementById('adminGlobalSearch');
    search?.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && this.value.trim()) {
            const target = new URL(
                "{{ route('admin.bookings.index') }}",
                window.location.origin
            );
            target.searchParams.set('search', this.value.trim());
            window.location.href = target.toString();
        }
    });

    // Pengaturan akun menggunakan modal yang sama seperti halaman admin lain.
    const accountModal = document.getElementById('adminAccountModal');
    const openSettings = document.getElementById('openAccountSettings');
    const openSettingsDropdown = document.getElementById('openAccountSettingsDropdown');

    function showAccountModal() {
        accountModal?.classList.add('show');
    }

    openSettings?.addEventListener('click', showAccountModal);
    openSettingsDropdown?.addEventListener('click', showAccountModal);

    // Konfirmasi penolakan.
    const rejectForm = document.getElementById('rejectBookingForm');
    rejectForm?.addEventListener('submit', function (event) {
        const reason = document.getElementById('rejection_reason');

        if (!reason.value.trim() || reason.value.trim().length < 5) {
            event.preventDefault();
            reason.setCustomValidity('Alasan penolakan minimal 5 karakter.');
            reason.reportValidity();
            reason.addEventListener('input', () => reason.setCustomValidity(''), { once: true });
            return;
        }

        if (!confirm('Apakah kamu yakin ingin menolak pengajuan ini?')) {
            event.preventDefault();
        }
    });
});
</script>
</body>
</html>
