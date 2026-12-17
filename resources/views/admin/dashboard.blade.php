
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard Admin | RUKA FTC UDINUS</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>

<body>
<div class="app-layout">

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar admin-sidebar">

        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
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

            <a href="{{ route('dashboard') }}" class="menu-item active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.bookings.index')}}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6M8 13h8M8 17h6"/>
                </svg>
                <span>Pengajuan Masuk</span>

                @if($menungguPersetujuan > 0)
                    <b class="admin-menu-count">
                        {{ $menungguPersetujuan }}
                    </b>
                @endif
            </a>

            <a href="{{ route('admin.schedule.index') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                    <path d="M8 14h.01M12 14h.01M16 14h.01"/>
                </svg>
                <span>Jadwal Ruangan</span>
            </a>

            <a href="{{ route('rooms.index') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18M5 21V5l7-2v18M19 21V9l-7-2"/>
                    <path d="M9 8h.01M9 12h.01M9 16h.01M15 12h.01M15 16h.01"/>
                </svg>
                <span>Data Ruangan</span>
            </a>

            <a href="{{ route('admin.bookings.reports') }}"
            class="menu-item {{ request()->routeIs('admin.bookings.reports') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3v18h18"/>
                    <path d="m7 14 4-4 3 3 6-8"/>
                </svg>

                <span>Laporan</span>
            </a>

        </nav>

        <div class="admin-menu-label admin-menu-label-spaced">
            ADMINISTRASI
        </div>

        <nav class="menu admin-menu">

            <!-- PENGGUNA -->
            <a href="{{ route('admin.users.index') }}"
                class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <circle cx="9" cy="7" r="4"/>
                    <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                    <path d="M16 3.5a4 4 0 0 1 0 7.5"/>
                    <path d="M18 15a5 5 0 0 1 3 4.5V21"/>

                </svg>

                <span>Pengguna</span>
            </a>

            <button type="button" class="menu-item admin-menu-button"
                id="openAccountSettings">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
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


    <!-- ================= MAIN CONTENT ================= -->
    <main class="main-content admin-main">

        <!-- TOPBAR -->
        <header class="topbar admin-topbar">

            <div class="search-box admin-global-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m16 16 4 4"/>
                </svg>

                <input type="search" id="adminGlobalSearch"
                    placeholder="Cari pengajuan, ruangan, atau pengguna...">
            </div>

            <div class="topbar-right">

                <!-- NOTIFICATION -->
                <div class="dropdown-wrapper">

                    <button type="button" class="notification"
                        id="adminNotificationButton" aria-label="Notifikasi">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>

                        @if($notifikasiBelumDibaca > 0)
                            <span class="notification-count" id="adminNotificationCount">
                                {{ $notifikasiBelumDibaca > 99 ? '99+' : $notifikasiBelumDibaca }}
                            </span>
                        @endif

                    </button>

                    <div class="dropdown-panel admin-notification-panel"
                        id="adminNotificationPanel">

                        <div class="admin-dropdown-heading">
                            <div>
                                <h3>Notifikasi</h3>
                                <small>{{ $notifikasiBelumDibaca }} belum dibaca</small>
                            </div>
                        </div>

                        <div class="admin-notification-list">

                            @forelse($notifikasiTerbaru as $notification)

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

                                <div class="admin-notification-empty">
                                    Belum ada notifikasi.
                                </div>

                            @endforelse

                        </div>

                        @if($notifikasiBelumDibaca > 0)
                            <form action="{{ route('admin.notifications.read-all') }}"
                                method="POST" class="admin-notification-footer">
                                @csrf
                                <button type="submit" id="adminMarkAllRead">
                                    Tandai semua dibaca
                                </button>
                            </form>
                        @endif

                    </div>

                </div>


                <!-- PROFILE -->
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

                        <svg class="profile-chevron" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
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
                            <button type="submit" class="profile-menu-item logout-item">
                                Keluar
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        </header>


        <!-- ================= DASHBOARD BODY ================= -->
        <section class="dashboard-body admin-dashboard-body">

            @if(session('success'))
                <div class="admin-alert admin-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="admin-alert admin-alert-error">
                    {{ $errors->first() }}
                </div>
            @endif


            <!-- WELCOME -->
            <div class="admin-welcome-row">

                <div>
                    <h1>Selamat Datang, Petugas TU!</h1>
                    <p>Kelola pengajuan peminjaman ruang dengan mudah dan terstruktur.</p>
                </div>

                <div class="admin-date-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </div>

            </div>


            <!-- STATISTICS CARDS -->
            <div class="admin-stat-grid">

                <a href="{{ route('admin.bookings.index') }}" class="admin-stat-card">

                    <div class="admin-stat-top">
                        <span>Total Pengajuan</span>

                        <i class="stat-icon stat-blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <path d="M14 2v6h6M8 13h8M8 17h5"/>
                            </svg>
                        </i>
                    </div>

                    <strong>{{ $totalPengajuan }}</strong>
                    <small>Semua pengajuan</small>

                </a>


                <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}"
                    class="admin-stat-card">

                    <div class="admin-stat-top">
                        <span>Menunggu Persetujuan</span>

                        <i class="stat-icon stat-orange">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>
                            </svg>
                        </i>
                    </div>

                    <strong>{{ $menungguPersetujuan }}</strong>
                    <small class="stat-note-blue">Perlu segera diperiksa</small>

                </a>


                <a href="{{ route('admin.bookings.index', ['status' => 'approved']) }}"
                    class="admin-stat-card">

                    <div class="admin-stat-top">
                        <span>Disetujui</span>

                        <i class="stat-icon stat-green">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="m8 12 2.5 2.5L16 9"/>
                            </svg>
                        </i>
                    </div>

                    <strong>{{ $disetujui }}</strong>
                    <small>Seluruh periode</small>

                </a>


                <a href="{{ route('admin.bookings.index', ['status' => 'rejected']) }}"
                    class="admin-stat-card">

                    <div class="admin-stat-top">
                        <span>Ditolak</span>

                        <i class="stat-icon stat-red">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="m9 9 6 6m0-6-6 6"/>
                            </svg>
                        </i>
                    </div>

                    <strong>{{ $ditolak }}</strong>
                    <small>Seluruh periode</small>

                </a>


                {{-- CARD PENGEMBALIAN --}}
                <a href="{{ route('admin.bookings.index', ['return_status' => 'submitted']) }}"
                class="admin-stat-card admin-return-stat-card">

                    <div class="admin-stat-top">
                        <span>Pengembalian Ruangan</span>

                        <i class="stat-icon stat-purple">
                            <svg viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M20 7v5h-5"/>
                                <path d="M4 17v-5h5"/>
                                <path d="M5.6 9a7 7 0 0 1 11.8-2L20 12"/>
                                <path d="M4 12l2.6 5a7 7 0 0 0 11.8-2"/>
                            </svg>
                        </i>
                    </div>

                    <strong>{{ $totalPengembalian }}</strong>

                    <div class="admin-return-stat-details">
                        <span>
                            <i class="return-dot return-dot-waiting"></i>
                            {{ $pengembalianMenunggu }} Menunggu
                        </span>

                        <span>
                            <i class="return-dot return-dot-complete"></i>
                            {{ $pengembalianSelesai }} Selesai
                        </span>
                    </div>

                    <div class="admin-return-progress">
                        <div class="admin-return-progress-track">
                            <span style="width: {{ $persentasePengembalian }}%"></span>
                        </div>

                        <small>{{ $persentasePengembalian }}% pengembalian selesai</small>
                    </div>

                </a>

            </div>


            <!-- MAIN DASHBOARD GRID -->
            <div class="admin-dashboard-grid">

                <!-- LEFT COLUMN -->
                <div class="admin-dashboard-left">


                    <!-- RECENT BOOKINGS -->
                    <section class="admin-panel admin-recent-panel">

                            <div class="admin-panel-heading">
                                <div class="admin-panel-title">
                                    <span class="admin-panel-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="5" y="4" width="14" height="17" rx="2"/>
                                            <path d="M9 4V2h6v2M9 10h6M9 14h6M9 18h3"/>
                                        </svg>
                                    </span>

                                    <div>
                                        <h2>Aktivitas Terbaru</h2>
                                        <p>Daftar pengajuan dan pengembalian ruang terbaru</p>
                                    </div>
                                </div>

                                <a href="{{ route('admin.bookings.index') }}" class="admin-view-all">
                                    Lihat Semua
                                    <span>→</span>
                                </a>
                            </div>

                            <div class="admin-table-wrap">
                                <table class="admin-recent-table" id="adminRecentTable">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Kegiatan</th>
                                            <th>Pemohon</th>
                                            <th>Ruangan</th>
                                            <th>Aktivitas</th>
                                            <th>Waktu</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($daftarAktivitasTerbaru as $i => $item)

                                            @php
                                                $booking = $item['booking'];
                                                $isReturn = $item['type'] === 'return';

                                                if ($isReturn) {
                                                    $returnStatus = $booking->bookingReturn->status;

                                                    $statusLabel = match ($returnStatus) {
                                                        'verified' => 'Pengembalian Selesai',
                                                        'needs_followup' => 'Perlu Tindak Lanjut',
                                                        default => 'Menunggu Verifikasi',
                                                    };

                                                    $statusClass = match ($returnStatus) {
                                                        'verified' => 'status-approved',
                                                        'needs_followup' => 'status-rejected',
                                                        default => 'status-pending',
                                                    };
                                                } else {
                                                    $statusLabel = match ($booking->status) {
                                                        'pending' => 'Menunggu',
                                                        'approved' => 'Disetujui',
                                                        'rejected' => 'Ditolak',
                                                        'cancelled' => 'Dibatalkan',
                                                        default => ucfirst($booking->status),
                                                    };

                                                    $statusClass = match ($booking->status) {
                                                        'approved' => 'status-approved',
                                                        'rejected', 'cancelled' => 'status-rejected',
                                                        default => 'status-pending',
                                                    };
                                                }
                                            @endphp

                                            <tr>
                                                <td>{{ $i + 1 }}</td>

                                                <td>
                                                    <strong>{{ $booking->title ?? '-' }}</strong>
                                                </td>

                                                <td>
                                                    {{ $booking->user->name
                                                        ?? $booking->organization
                                                        ?? '-' }}
                                                </td>

                                                <td>{{ $booking->room->name ?? '-' }}</td>

                                                <td>
                                                    @if($isReturn)
                                                        <span class="admin-status-pill status-pending">
                                                            Pengembalian
                                                        </span>
                                                    @else
                                                        <span class="admin-status-pill status-approved">
                                                            Pengajuan
                                                        </span>
                                                    @endif
                                                </td>

                                                <td>
                                                    {{ $item['time']
                                                        ? $item['time']->timezone(config('app.timezone'))->format('d/m/Y H:i')
                                                        : '-' }}
                                                </td>

                                                <td>
                                                    <span class="admin-status-pill {{ $statusClass }}">
                                                        {{ $statusLabel }}
                                                    </span>
                                                </td>
                                            </tr>

                                        @empty
                                            <tr>
                                                <td colspan="7" class="admin-empty-state">
                                                    Belum ada aktivitas pengajuan atau pengembalian.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </section>


                    <!-- CHART GRID -->
                    <div class="admin-chart-grid">


                        <!-- ACTIVITY CHART -->
                        <section class="admin-panel admin-chart-panel">

                            <div class="admin-panel-heading">

                                <div class="admin-panel-title">

                                    <span class="admin-panel-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 3v18h18"/>
                                            <rect x="7" y="11" width="3" height="7" rx="1"/>
                                            <rect x="13" y="7" width="3" height="11" rx="1"/>
                                            <rect x="19" y="4" width="2" height="14" rx="1"/>
                                        </svg>
                                    </span>

                                    <div>
                                        <h2>Statistik Pengajuan</h2>
                                        <p>Frekuensi berdasarkan jenis kegiatan</p>
                                    </div>

                                </div>

                                <span class="admin-month-label">Bulan Ini</span>

                            </div>

                            <div class="admin-chart-area">

                                @if($statistikJenisKegiatan->isNotEmpty())

                                    <canvas id="adminActivityChart"
                                        data-labels='@json($statistikJenisKegiatan->pluck("label")->values())'
                                        data-values='@json($statistikJenisKegiatan->pluck("total")->values())'>
                                    </canvas>

                                @else

                                    <div class="admin-chart-empty">
                                        Belum ada data pengajuan pada bulan ini.
                                    </div>

                                @endif

                            </div>

                        </section>


                        <!-- STATUS PENGAJUAN DAN PENGEMBALIAN -->
                        <section class="admin-panel admin-chart-panel">

                            <div class="admin-panel-heading">
                                <div class="admin-panel-title">
                                    <span class="admin-panel-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 3a9 9 0 1 0 9 9"/>
                                            <path d="M12 3v9h9"/>
                                            <path d="M16 3v4h4"/>
                                        </svg>
                                    </span>

                                    <div>
                                        <h2>Status Pengajuan & Pengembalian</h2>
                                        <p>Total {{ $totalAktivitasBulanIni }} aktivitas bulan ini</p>
                                    </div>
                                </div>
                            </div>

                            <div class="admin-donut-wrap">

                                @if($totalAktivitasBulanIni > 0)

                                    <div class="admin-donut-chart">

                                        <canvas
                                            id="adminStatusChart"

                                            data-pending="{{ $statusPengajuan['pending'] }}"
                                            data-approved="{{ $statusPengajuan['approved'] }}"
                                            data-rejected="{{ $statusPengajuan['rejected'] }}"
                                            data-cancelled="{{ $statusPengajuan['cancelled'] }}"
                                            data-return-submitted="{{ $statusPengembalian['submitted'] ?? 0 }}"
                                            data-return-verified="{{ $statusPengembalian['verified'] ?? 0 }}"
                                            data-return-followup="{{ $statusPengembalian['needs_followup'] ?? 0 }}"
                                        ></canvas>

                                        <div class="admin-donut-center">
                                            <strong>{{ $totalAktivitasBulanIni }}</strong>
                                            <small>AKTIVITAS</small>
                                        </div>

                                    </div>

                                @else

                                    <div class="admin-chart-empty">
                                        Belum ada pengajuan atau pengembalian bulan ini.
                                    </div>

                                @endif

                            </div>

                            <div class="admin-donut-legend">

                                <span>
                                    <i class="legend-pending"></i>
                                    {{ $statusPengajuan['pending'] }} Menunggu
                                </span>

                                <span>
                                    <i class="legend-approved"></i>
                                    {{ $statusPengajuan['approved'] }} Disetujui
                                </span>

                                <span>
                                    <i class="legend-rejected"></i>
                                    {{ $statusPengajuan['rejected'] }} Ditolak
                                </span>

                                <span>
                                    <i class="legend-cancelled"></i>
                                    {{ $statusPengajuan['cancelled'] }} Dibatalkan
                                </span>

                                <span>
                                    <i class="legend-return-submitted"></i>
                                    {{ $statusPengembalian['submitted'] }} Menunggu Verifikasi
                                </span>

                                <span>
                                    <i class="legend-return-verified"></i>
                                    {{ $statusPengembalian['verified'] }} Pengembalian Selesai
                                </span>

                                <span>
                                    <i class="legend-return-followup"></i>
                                    {{ $statusPengembalian['needs_followup'] }} Perlu Tindak Lanjut
                                </span>

                            </div>

                        </section>
                    </div>

                </div>


                <!-- RIGHT COLUMN -->
                <aside class="admin-dashboard-right">


                    <!-- TODAY SCHEDULE -->
                    <section class="admin-panel admin-today-panel">

                        <div class="admin-panel-heading">

                            <div class="admin-panel-title">

                                <span class="admin-panel-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                                        <path d="M16 2v4M8 2v4M3 10h18"/>
                                    </svg>
                                </span>

                                <div>
                                    <h2>Jadwal Hari Ini</h2>
                                    <p>{{ now()->locale('id')->translatedFormat('d M Y') }}</p>
                                </div>

                            </div>

                            <a href="{{ route('schedule.index', ['date' => now()->toDateString()]) }}"
                                class="admin-calendar-link">
                                Lihat Kalender
                            </a>

                        </div>


                        <div class="admin-today-list">

                            @forelse($jadwalHariIni as $booking)

                                @php
                                    $currentTime = now()->format('H:i:s');

                                    $isRunning = $booking->status === 'approved'
                                        && $booking->start_time <= $currentTime
                                        && $booking->end_time > $currentTime;

                                    $timeStatus = $isRunning
                                        ? 'Berlangsung'
                                        : ($booking->status === 'pending' ? 'Menunggu' : 'Terjadwal');
                                @endphp

                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                    class="admin-today-item">

                                    <div class="admin-today-meta">

                                        <span>
                                            {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} WIB
                                        </span>

                                        <b class="today-status today-{{ $isRunning ? 'running' : ($booking->status === 'pending' ? 'pending' : 'scheduled') }}">
                                            {{ $timeStatus }}
                                        </b>

                                    </div>

                                    <strong>{{ $booking->title }}</strong>

                                    <small>
                                        {{ $booking->room->name ?? 'Ruangan tidak tersedia' }}
                                    </small>

                                </a>

                            @empty

                                <div class="admin-today-empty">

                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                                        <path d="M16 2v4M8 2v4M3 10h18"/>
                                    </svg>

                                    <strong>Belum ada jadwal</strong>
                                    <span>Belum terdapat kegiatan yang dijadwalkan hari ini.</span>

                                </div>

                            @endforelse

                        </div>

                        <a href="{{ route('schedule.index') }}" class="admin-all-schedule">
                            Lihat Semua Jadwal
                            <span>→</span>
                        </a>

                    </section>


                    <!-- RECENT ACTIVITY -->
                    <section class="admin-panel admin-activity-panel">

                        <div class="admin-panel-heading">

                            <div class="admin-panel-title">

                                <span class="admin-panel-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 12a9 9 0 1 0 2.6-6.4L3 8"/>
                                        <path d="M3 3v5h5M12 7v5l3 2"/>
                                    </svg>
                                </span>

                                <div>
                                    <h2>Aktivitas Terbaru</h2>
                                </div>

                            </div>

                            <span class="admin-activity-label">Terbaru</span>

                        </div>


                        <div class="admin-activity-list">

                            @forelse($aktivitasTerbaru as $activity)

                                <div class="admin-activity-item">

                                    <span class="activity-icon activity-{{ $activity['type'] }}">

                                        @if($activity['type'] === 'approved')

                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="9"/>
                                                <path d="m8 12 2.5 2.5L16 9"/>
                                            </svg>

                                        @elseif($activity['type'] === 'rejected')

                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="9"/>
                                                <path d="m9 9 6 6m0-6-6 6"/>
                                            </svg>
                                        
                                        @elseif($activity['type'] === 'return')
                                            <svg viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 12a9 9 0 1 0 3-6.7"/>
                                                <path d="M3 4v5h5"/>
                                                <path d="M12 7v5l3 2"/>
                                            </svg>

                                        @else

                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                <path d="M14 2v6h6M12 11v6M9 14h6"/>
                                            </svg>

                                        @endif

                                    </span>

                                    <div class="admin-activity-content">

                                        <strong>{{ $activity['title'] }}</strong>

                                        <p>{{ $activity['description'] }}</p>

                                        <small>
                                            {{ $activity['time']->diffForHumans() }}
                                        </small>

                                    </div>

                                </div>

                            @empty

                                <div class="admin-activity-empty">
                                    Belum ada aktivitas yang tercatat.
                                </div>

                            @endforelse

                        </div>

                    </section>

                </aside>

            </div>

        </section>

    </main>

</div>


<!-- ================= ACCOUNT MODAL ================= -->
<div class="admin-modal-overlay" id="adminAccountModal">

    <div class="admin-account-modal">

        <button type="button" class="admin-modal-x"
            id="closeAdminAccountModal">×</button>

        <h2>Pengaturan Akun</h2>
        <p>Perbarui informasi akun Petugas TU.</p>

        <form action="{{ route('account.update') }}" method="POST">

            @csrf
            @method('PUT')

            <label>
                Nama Lengkap
                <input type="text" name="name"
                    value="{{ old('name', Auth::user()->name) }}" required>
            </label>

            <label>
                Email
                <input type="email" name="email"
                    value="{{ old('email', Auth::user()->email) }}" required>
            </label>

            <label>
                Password Baru
                <input type="password" name="password"
                    placeholder="Kosongkan jika tidak diubah">
            </label>

            <label>
                Konfirmasi Password
                <input type="password" name="password_confirmation">
            </label>

            <div class="admin-modal-actions">

                <button type="button" class="admin-secondary-button"
                    id="cancelAdminAccountModal">
                    Batal
                </button>

                <button type="submit" class="admin-primary-button">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>


<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- ADMIN JAVASCRIPT -->
<script src="{{ asset('js/admin-dashboard.js') }}" defer></script>

</body>
</html>
