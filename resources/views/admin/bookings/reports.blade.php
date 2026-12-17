<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Laporan Monitoring | RUKA FTC UDINUS</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-reports.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="app-layout">
  
    <!-- SIDEBAR ADMIN -->
    <aside class="sidebar admin-sidebar">

        <!-- BRAND -->
        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                    <path d="M9 3v18M15 3v18M3 9h18M3 15h18"/>
                </svg>
            </div>

            <div>
                <h2>RUKA</h2>
                <p>Sistem Peminjaman Ruang<br>FTC UDINUS</p>
            </div>
        </div>


        <!-- MENU UTAMA -->
        <div class="admin-menu-label">MENU UTAMA</div>

        <nav class="menu admin-menu">

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard') }}"
                class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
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

                @if($menunggu > 0)
                    <span class="admin-menu-count">
                        {{ $menunggu > 99 ? '99+' : $menunggu }}
                    </span>
                @endif
            </a>


            <!-- JADWAL RUANGAN -->
            <a href="{{ route('admin.schedule.index') }}"
                class="menu-item {{ request()->routeIs('admin.schedule.*') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                    <path d="M8 14h.01M12 14h.01M16 14h.01M8 17h.01"/>
                </svg>

                <span>Jadwal Ruangan</span>
            </a>


            <!-- DATA RUANGAN -->
            <a href="{{ route('rooms.index') }}"
                class="menu-item {{ request()->routeIs('rooms.*') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18"/>
                    <path d="M5 21V5l7-2v18"/>
                    <path d="M19 21V9l-7-2"/>
                    <path d="M9 8h.01M9 12h.01M9 16h.01"/>
                </svg>

                <span>Data Ruangan</span>
            </a>


            <!-- LAPORAN -->
            <a href="{{ route('admin.bookings.reports') }}"
                class="menu-item {{ request()->routeIs('admin.bookings.reports*') ? 'active' : '' }}">

                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3v18h18"/>
                    <path d="m7 14 4-4 3 3 6-8"/>
                </svg>

                <span>Laporan</span>
            </a>

        </nav>


        <!-- ADMINISTRASI -->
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

            <!-- PENGATURAN -->
            <button type="button"
                class="menu-item admin-menu-button"
                id="openAccountSettings">

                <svg viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <circle cx="12" cy="12" r="3"/>
                    <path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 0 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 0 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 0 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9z"/>

                </svg>

                <span>Pengaturan</span>

            </button>

        </nav>


        <!-- SIDEBAR FOOTER -->
        <div class="admin-sidebar-footer">

            <div class="admin-footer-mark">FTC</div>

            <div>
                <strong>RUKA Gedung FTC</strong>
                <small>Universitas Dian Nuswantoro</small>
            </div>

        </div>

    </aside>



    <!-- MAIN CONTENT -->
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


        <!-- REPORT CONTENT -->
        <section class="dashboard-body admin-dashboard-body report-content">

        
            <!-- PAGE HEADER LAPORAN -->
            <div class="report-page-header">

                <div class="report-heading-content">

                    <!-- BREADCRUMBS -->
                    <div class="report-breadcrumb">
                        <a href="{{ route('dashboard') }}">
                            Dashboard
                        </a>

                        <span>›</span>

                        <span class="current">
                            Laporan
                        </span>
                    </div>

                    <!-- TITLE -->
                    <h1>Laporan Monitoring</h1>

                    <!-- DESCRIPTION -->
                    <p>
                        Rekapitulasi data laporan peminjaman ruang yang digunakan untuk memantau aktivitas dan tingkat persetujuan peminjaman
                        di Fakultas Teknologi Cerdas UDINUS.
                    </p>

                </div>
                    

                <div class="report-access">
                    <div class="report-access-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            <path d="M12 14v3"/>
                        </svg>
                    </div>

                    <div>
                        <strong>Akses Monitoring / Read Only</strong>
                        <span>Eksekutif</span>
                        <p>
                            Halaman ini menyajikan data statistik dan
                            laporan peminjaman ruang.
                        </p>
                    </div>
                </div>
            </div>

            <!-- STATISTIK UTAMA -->
            <div class="report-stats-grid">

                <div class="report-stat-card">
                    <div class="report-stat-top">
                        <span>Total Pengajuan</span>
                        <div class="report-stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h6"/></svg></div>
                    </div>

                    <h2>{{ number_format($totalPengajuan, 0, ',', '.') }}</h2>
                    <small>Seluruh pengajuan sesuai filter</small>
                </div>

                <div class="report-stat-card">
                    <div class="report-stat-top">
                        <span>Disetujui</span>
                        <div class="report-stat-icon green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg></div>
                    </div>

                    <h2>{{ number_format($disetujui, 0, ',', '.') }}</h2>
                    <small>{{ $persetujuan }}% tingkat persetujuan</small>
                </div>

                <div class="report-stat-card">
                    <div class="report-stat-top">
                        <span>Ditolak</span>
                        <div class="report-stat-icon red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/></svg></div>
                    </div>

                    <h2>{{ number_format($ditolak, 0, ',', '.') }}</h2>
                    <small>Pengajuan tidak disetujui</small>
                </div>

                {{-- DIKEMBALIKAN --}}
                <div class="report-stat-card">
                    <div class="report-stat-top">
                        <span>Dikembalikan</span>

                        <div class="report-stat-icon green">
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
                        </div>
                    </div>

                    <h2>{{ number_format($dikembalikan, 0, ',', '.') }}</h2>
                    <small>Pengembalian telah diverifikasi TU</small>
                </div>

                <div class="report-stat-card">
                    <div class="report-stat-top">
                        <span>Tingkat Pemakaian</span>
                        <div class="report-stat-icon purple"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg></div>
                    </div>

                    <h2>{{ $tingkatPemakaian }}%</h2>
                    <small>Rasio pengajuan yang disetujui</small>
                </div>

            </div>


            <!-- FILTER -->
            <section class="report-filter-card">

                <div class="report-section-heading">
                    <div>
                        <h3>
                            <span class="report-inline-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M7 12h10m-7 5h4"/><circle cx="8" cy="7" r="1.5" fill="currentColor" stroke="none"/><circle cx="15" cy="12" r="1.5" fill="currentColor" stroke="none"/><circle cx="12" cy="17" r="1.5" fill="currentColor" stroke="none"/></svg></span>
                            Filter Laporan & Pemantauan
                        </h3>
                    </div>

                    <div class="report-filter-information">
                        <span class="report-inline-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg></span>
                        Data berdasarkan aktivitas peminjaman ruangan FTC UDINUS.
                    </div>
                </div>

                <form action="{{ route('admin.bookings.reports') }}"
                    method="GET"
                    class="report-filter-form">

                    <div class="report-filter-field">
                        <label>TAHUN AKADEMIK</label>

                        <select name="academic_year">
                            <option value="">Semua Tahun Akademik</option>

                            @foreach($academicYears as $year)
                                <option value="{{ $year }}"
                                    @selected($academicYear == $year)>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="report-filter-field">
                        <label>FAKULTAS / UNIT</label>

                        <input type="text"
                            value="Fakultas Teknologi Cerdas"
                            disabled>
                    </div>

                    <div class="report-filter-field">
                        <label>JENIS KEGIATAN</label>

                        <select name="activity_type">
                            <option value="">Semua Jenis Kegiatan</option>

                            @foreach($activityTypes as $type)
                                <option value="{{ $type }}"
                                    @selected($activityType == $type)>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="report-filter-field">
                        <label>STATUS PERMOHONAN</label>

                        <select name="status">
                            <option value="">Semua Status</option>
                            <option value="approved" @selected($status == 'approved')>
                                Disetujui
                            </option>
                            <option value="pending" @selected($status == 'pending')>
                                Menunggu
                            </option>
                            <option value="rejected" @selected($status == 'rejected')>
                                Ditolak
                            </option>
                            <option value="cancelled" @selected($status == 'cancelled')>
                                Dibatalkan
                            </option>
                            <option value="returned" @selected($status === 'returned')>
                                Dikembalikan
                            </option>
                        </select>
                    </div>

                    <div class="report-filter-field">
                        <label>DARI TANGGAL</label>
                        <input type="date"
                            name="date_from"
                            value="{{ $dateFrom }}">
                    </div>

                    <div class="report-filter-field">
                        <label>SAMPAI TANGGAL</label>
                        <input type="date"
                            name="date_to"
                            value="{{ $dateTo }}">
                    </div>

                    <div class="report-filter-actions">
                        <button type="submit">
                            Terapkan Filter
                        </button>

                        <a href="{{ route('admin.bookings.reports') }}">
                            Reset Filter
                        </a>
                    </div>

                </form>
            </section>


            <!-- GRAFIK -->
            <div class="report-chart-grid">

                <!-- STATISTIK BULANAN -->
                <section class="report-panel">

                    <div class="report-panel-heading">
                        <div>
                            <h3>Statistik Pengajuan per Bulan</h3>
                            <p>
                                Distribusi permohonan berdasarkan status
                                sepanjang {{ now()->year }}
                            </p>
                        </div>

                        <div class="report-chart-legend">
                            <span class="approved-legend">Disetujui</span>
                            <span class="pending-legend">Menunggu</span>
                            <span class="rejected-legend">Ditolak</span>
                        </div>
                    </div>

                    <div class="report-monthly-chart">
                        <canvas id="monthlyReportChart"></canvas>
                    </div>

                    <div class="report-chart-note">
                        <span class="report-inline-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg></span>
                        Statistik berdasarkan tanggal peminjaman.
                        <strong>12 Bulan</strong>
                    </div>

                </section>


                <!-- KOMPOSISI STATUS -->
                <section class="report-panel">

                    <div class="report-panel-heading">
                        <div>
                            <h3>Komposisi Status</h3>
                            <p>Proporsi verifikasi peminjaman</p>
                        </div>

                        <span class="report-total-badge">
                            {{ $totalPengajuan }} Total
                        </span>
                    </div>

                    <div class="report-donut-wrapper">
                        <canvas id="statusReportChart"></canvas>

                        <div class="report-donut-center">
                            <strong>
                                {{ number_format($totalPengajuan, 0, ',', '.') }}
                            </strong>
                            <small>TOTAL BERKAS</small>
                        </div>
                    </div>

                    <div class="report-status-legend">

                        <div>
                            <span class="status-dot approved"></span>
                            <strong>Disetujui</strong>
                            <b>{{ $disetujui }}</b>
                            <small>
                                {{ $totalPengajuan ? round($disetujui / $totalPengajuan * 100, 1) : 0 }}%
                            </small>
                        </div>

                        <div>
                            <span class="status-dot pending"></span>
                            <strong>Menunggu Verifikasi</strong>
                            <b>{{ $menunggu }}</b>
                            <small>
                                {{ $totalPengajuan ? round($menunggu / $totalPengajuan * 100, 1) : 0 }}%
                            </small>
                        </div>

                        <div>
                            <span class="status-dot rejected"></span>
                            <strong>Ditolak</strong>
                            <b>{{ $ditolak }}</b>
                            <small>
                                {{ $totalPengajuan ? round($ditolak / $totalPengajuan * 100, 1) : 0 }}%
                            </small>
                        </div>

                        <div>
                            <span class="status-dot cancelled"></span>
                            <strong>Dibatalkan</strong>
                            <b>{{ $dibatalkan }}</b>
                            <small>
                                {{ $totalPengajuan ? round($dibatalkan / $totalPengajuan * 100, 1) : 0 }}%
                            </small>
                        </div>

                    </div>
                </section>

            </div>


            <!-- RANKING DAN AKTIVITAS -->
            <div class="report-middle-grid">

                <!-- RUANGAN TERATAS -->
                <section class="report-panel report-ranking-panel">

                    <div class="report-panel-heading">
                        <div>
                            <h3>Ruangan Paling Sering Digunakan</h3>
                            <p>
                                Peringkat penggunaan ruangan di Gedung H
                                dan D FTC
                            </p>
                        </div>

                        <span class="report-panel-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V5l7-2v18M19 21V9l-7-2"/><path d="M9 8h.01M9 12h.01M9 16h.01M15 12h.01M15 16h.01"/></svg></span>
                    </div>

                    <div class="report-ranking-list">

                        @forelse($roomStats as $index => $room)

                            <div class="report-ranking-item">

                                <div class="report-ranking-number">
                                    {{ $index + 1 }}
                                </div>

                                <div class="report-ranking-content">

                                    <div class="report-ranking-info">
                                        <strong>{{ $room->name }}</strong>

                                        <span>
                                            (Gedung {{ $room->building }},
                                            Lt. {{ $room->floor }})
                                        </span>

                                        <b>
                                            {{ $room->total_bookings }}
                                            peminjaman
                                        </b>
                                    </div>

                                    <div class="report-ranking-progress">
                                        <span style="width: {{ $roomStats->max('total_bookings') > 0 ? ($room->total_bookings / $roomStats->max('total_bookings')) * 100 : 0 }}%"></span>
                                    </div>

                                </div>

                            </div>

                        @empty

                            <div class="report-empty">
                                Belum terdapat data peminjaman ruangan.
                            </div>

                        @endforelse

                    </div>

                    <div class="report-ranking-footer">
                        <span>
                            Kapasitas dan jumlah penggunaan berdasarkan
                            data peminjaman.
                        </span>
                        <strong>Data Terverifikasi</strong>
                    </div>

                </section>


                <!-- AKTIVITAS DAN EKSPOR -->
                <div class="report-side-column">

                    <section class="report-panel report-activity-panel">

                        <div class="report-panel-heading">
                            <h3><span class="report-heading-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><circle cx="16.5" cy="15.5" r="2.5"/><path d="M16.5 14v1.5l1 .6"/></svg></span>Aktivitas Terbaru</h3>
                            <span>AUDIT LOG</span>
                        </div>

                        <div class="report-activity-list">

                            @forelse($activities as $activity)

                                <div class="report-activity-item">

                                    <span class="report-activity-dot
                                        {{ $activity->status === 'approved'
                                            ? 'dot-approved'
                                            : ($activity->status === 'rejected'
                                                ? 'dot-rejected'
                                                : ($activity->status === 'cancelled'
                                                    ? 'dot-cancelled'
                                                    : 'dot-pending')) }}">
                                    </span>

                                    <div>
                                        <strong>
                                            @if($activity->status === 'approved')
                                                Pengajuan disetujui
                                            @elseif($activity->status === 'rejected')
                                                Pengajuan ditolak
                                            @elseif($activity->status === 'cancelled')
                                                Pengajuan dibatalkan
                                            @else
                                                Pengajuan menunggu verifikasi
                                            @endif
                                        </strong>

                                        <p>
                                            {{ $activity->title }}
                                            · {{ $activity->room?->name ?? '-' }}
                                        </p>

                                        <small>
                                            {{ $activity->updated_at?->diffForHumans() }}
                                        </small>
                                    </div>

                                </div>

                            @empty

                                <div class="report-empty">
                                    Belum ada aktivitas.
                                </div>

                            @endforelse

                        </div>

                    </section>


                    <section class="report-panel report-export-panel">

                        <h3>Ekspor Laporan Eksekutif</h3>

                        <p>
                            Unduh rekapitulasi data monitoring
                            berdasarkan filter yang dipilih.
                        </p>

                        <div class="report-export-buttons">

                            <button type="button"
                                onclick="window.print()"
                                class="report-export-pdf">
                                <span class="report-export-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 15h2a1.5 1.5 0 0 0 0-3H8v6m5-6v6h1a3 3 0 0 0 0-6h-1m5 0h-2v6m0-3h2"/></svg></span>
                                Ekspor PDF
                            </button>

                            <a href="{{ route('admin.bookings.reports.export', request()->query()) }}"
                                class="report-export-excel">
                                <span class="report-export-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 3v18M8 8h13M8 13h13M8 18h13"/></svg></span>
                                Ekspor Excel
                            </a>

                        </div>

                        <div class="report-export-note">
                            <span class="report-inline-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg></span>
                            <span>Dokumen ekspor menyesuaikan filter laporan yang aktif.</span>
                        </div>

                    </section>

                </div>

            </div>


            <!-- TABEL RINGKASAN -->
            <section class="report-panel report-table-panel">

                <div class="report-panel-heading">
                    <div>
                        <h3>Ringkasan Laporan Peminjaman Ruang</h3>
                        <p>
                            Rekapitulasi data agregat per ruangan
                            di Fakultas Teknologi Cerdas.
                        </p>
                    </div>

                    <span class="report-total-badge">
                        {{ $roomStats->count() }} Ruangan Teratas
                    </span>
                </div>

                <div class="report-table-wrapper">

                    <table class="report-table">

                        <thead>
                            <tr>
                                <th>RUANGAN & LOKASI</th>
                                <th>TOTAL PENGAJUAN</th>
                                <th>DISETUJUI</th>
                                <th>DITOLAK</th>
                                <th>MENUNGGU</th>
                                <th>TINGKAT PEMAKAIAN</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($roomStats as $room)

                                <tr>
                                    <td>
                                        <div class="report-table-room">
                                            <div class="report-table-room-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V5l7-2v18M19 21V9l-7-2"/><path d="M9 8h.01M9 12h.01M9 16h.01M15 12h.01M15 16h.01"/></svg>
                                            </div>

                                            <div>
                                                <strong>{{ $room->name }}</strong>
                                                <small>
                                                    Gedung {{ $room->building }}
                                                    · Lantai {{ $room->floor }}
                                                    · Kapasitas {{ $room->capacity }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $room->total_bookings }}</td>

                                    <td>
                                        <span class="report-table-status approved">
                                            {{ $room->approved_bookings }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="report-table-status rejected">
                                            {{ $room->rejected_bookings }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="report-table-status pending">
                                            {{ $room->pending_bookings }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="report-table-usage">
                                            <div class="report-usage-track">
                                                <span style="width: {{ $room->usage_rate }}%"></span>
                                            </div>

                                            <strong>{{ $room->usage_rate }}%</strong>
                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="report-table-empty">
                                        Belum ada data laporan peminjaman.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="report-table-footer">
                    <span>
                        Data diperbarui berdasarkan database RUKA UDINUS.
                    </span>

                    <strong>
                        Sinkronisasi: {{ now()->format('d M Y, H:i') }} WIB
                    </strong>
                </div>

            </section>

        </section>

    </main>

</div>


<!-- MODAL PENGATURAN AKUN -->
<div class="admin-modal-overlay" id="adminAccountModal">

    <div class="admin-account-modal">

        <button type="button"
            class="admin-modal-x"
            id="closeAdminAccountModal" aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>

        <h2>Pengaturan Akun</h2>
        <p>Perbarui informasi akun Petugas TU.</p>

        <form action="{{ route('account.update') }}" method="POST">

            @csrf
            @method('PUT')

            <label>
                Nama Lengkap
                <input type="text"
                    name="name"
                    value="{{ old('name', Auth::user()->name) }}"
                    required>
            </label>

            <label>
                Email
                <input type="email"
                    name="email"
                    value="{{ old('email', Auth::user()->email) }}"
                    required>
            </label>

            <label>
                Password Baru
                <input type="password"
                    name="password"
                    placeholder="Kosongkan jika tidak diubah">
            </label>

            <label>
                Konfirmasi Password
                <input type="password" name="password_confirmation">
            </label>

            <div class="admin-modal-actions">

                <button type="button"
                    class="admin-secondary-button"
                    id="cancelAdminAccountModal">
                    Batal
                </button>

                <button type="submit"
                    class="admin-primary-button">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>



<!-- =====================================================
     JAVASCRIPT LAPORAN ADMIN RUKA
====================================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /* =====================================================
       1. GLOBAL SEARCH
    ===================================================== */

    const globalSearch = document.getElementById('adminGlobalSearch');

    const reportRows = document.querySelectorAll(
        '.report-table tbody tr'
    );

    if (globalSearch) {
        globalSearch.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();

            reportRows.forEach(row => {
                const rowText = row.textContent.toLowerCase();

                row.style.display = rowText.includes(keyword)
                    ? ''
                    : 'none';
            });
        });
    }


    /* =====================================================
       2. DROPDOWN NOTIFICATION DAN PROFILE
    ===================================================== */

    const notificationButton = document.getElementById(
        'adminNotificationButton'
    );

    const notificationPanel = document.getElementById(
        'adminNotificationPanel'
    );

    const profileButton = document.getElementById(
        'adminProfileButton'
    );

    const profilePanel = document.getElementById(
        'adminProfilePanel'
    );


    function closeDropdowns() {
        notificationPanel?.classList.remove('show');
        profilePanel?.classList.remove('show');

        notificationButton?.setAttribute(
            'aria-expanded',
            'false'
        );

        profileButton?.setAttribute(
            'aria-expanded',
            'false'
        );
    }


    function toggleDropdown(button, panel, otherPanel, otherButton) {
        if (!button || !panel) return;

        const shouldOpen = !panel.classList.contains('show');

        closeDropdowns();

        if (shouldOpen) {
            panel.classList.add('show');

            button.setAttribute(
                'aria-expanded',
                'true'
            );
        }
    }


    notificationButton?.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

        toggleDropdown(
            notificationButton,
            notificationPanel,
            profilePanel,
            profileButton
        );
    });


    profileButton?.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

        toggleDropdown(
            profileButton,
            profilePanel,
            notificationPanel,
            notificationButton
        );
    });


    notificationPanel?.addEventListener('click', function (event) {
        event.stopPropagation();
    });


    profilePanel?.addEventListener('click', function (event) {
        event.stopPropagation();
    });


    document.addEventListener('click', function (event) {
        if (!event.target.closest('.dropdown-wrapper')) {
            closeDropdowns();
        }
    });


    /* =====================================================
       3. MODAL PENGATURAN AKUN
    ===================================================== */

    const accountModal = document.getElementById(
        'adminAccountModal'
    );


    const openAccountButtons = [
        document.getElementById('openAccountSettings'),
        document.getElementById('openAccountSettingsDropdown')
    ];


    const closeAccountButtons = [
        document.getElementById('closeAdminAccountModal'),
        document.getElementById('cancelAdminAccountModal')
    ];


    function openAccountModal(event) {
        event?.preventDefault();
        event?.stopPropagation();

        if (!accountModal) {
            console.error(
                'RUKA: Modal pengaturan akun tidak ditemukan.'
            );
            return;
        }

        closeDropdowns();

        accountModal.classList.add('show');

        accountModal.setAttribute(
            'aria-hidden',
            'false'
        );

        document.body.style.overflow = 'hidden';
    }


    function closeAccountModal() {
        if (!accountModal) return;

        accountModal.classList.remove('show');

        accountModal.setAttribute(
            'aria-hidden',
            'true'
        );

        document.body.style.overflow = '';
    }


    openAccountButtons.forEach(button => {
        button?.addEventListener(
            'click',
            openAccountModal
        );
    });


    closeAccountButtons.forEach(button => {
        button?.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            closeAccountModal();
        });
    });


    accountModal?.addEventListener('click', function (event) {
        if (event.target === accountModal) {
            closeAccountModal();
        }
    });


    /* =====================================================
       4. KEYBOARD ESCAPE
    ===================================================== */

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDropdowns();
            closeAccountModal();
        }
    });


    /* =====================================================
       5. CHART.JS
    ===================================================== */

    const monthlyData = @json($monthlyStats);

    const monthlyCanvas = document.getElementById(
        'monthlyReportChart'
    );

    const statusCanvas = document.getElementById(
        'statusReportChart'
    );


    if (typeof Chart !== 'undefined') {

        // GRAFIK STATISTIK BULANAN

        if (monthlyCanvas) {

            new Chart(monthlyCanvas, {
                type: 'bar',

                data: {
                    labels: [
                        'Jan', 'Feb', 'Mar', 'Apr',
                        'Mei', 'Jun', 'Jul', 'Agu',
                        'Sep', 'Okt', 'Nov', 'Des'
                    ],

                    datasets: [
                        {
                            label: 'Disetujui',

                            data: monthlyData.map(
                                item => item.approved
                            ),

                            backgroundColor: '#0759c7',
                            borderRadius: 3,
                            barPercentage: 0.72
                        },

                        {
                            label: 'Menunggu',

                            data: monthlyData.map(
                                item => item.pending
                            ),

                            backgroundColor: '#ffad0a',
                            borderRadius: 3,
                            barPercentage: 0.72
                        },

                        {
                            label: 'Ditolak',

                            data: monthlyData.map(
                                item => item.rejected
                            ),

                            backgroundColor: '#fa536e',
                            borderRadius: 3,
                            barPercentage: 0.72
                        }
                    ]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        }
                    },

                    scales: {
                        x: {
                            grid: {
                                display: false
                            },

                            ticks: {
                                color: '#475467',

                                font: {
                                    size: 10
                                }
                            }
                        },

                        y: {
                            beginAtZero: true,

                            ticks: {
                                precision: 0,
                                color: '#667085'
                            },

                            grid: {
                                color: '#edf0f8',
                                borderDash: [3, 3]
                            }
                        }
                    }
                }
            });

        }


        // GRAFIK DONUT STATUS

        if (statusCanvas) {

            new Chart(statusCanvas, {
                type: 'doughnut',

                data: {
                    labels: [
                        'Disetujui',
                        'Menunggu',
                        'Ditolak',
                        'Dibatalkan'
                    ],

                    datasets: [{
                        data: [
                            {{ $disetujui }},
                            {{ $menunggu }},
                            {{ $ditolak }},
                            {{ $dibatalkan }}
                        ],

                        backgroundColor: [
                            '#0759c7',
                            '#ffad0a',
                            '#fa536e',
                            '#aab3c5'
                        ],

                        borderWidth: 0,
                        hoverOffset: 5
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    cutout: '75%',

                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

        }

    } else {

        console.warn(
            'RUKA: Chart.js tidak berhasil dimuat.'
        );

    }

});
</script>
</body>
</html>
