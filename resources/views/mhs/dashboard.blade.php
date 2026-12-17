<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard RUKA UDINUS</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body>
<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                    <path d="M9 3v18M15 3v18M3 9h18M3 15h18"/>
                </svg>
            </div>
            <div>
                <h2>RUKA</h2>
                <p>Ruang FTC UDINUS</p>
            </div>
        </div>

        <div class="sidebar-description">
            Sistem Informasi Peminjaman Ruang
            Gedung Fakultas Teknologi Cerdas UDINUS
        </div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="menu-item active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                    <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                    <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                    <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('rooms.index') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5"/>
                    <path d="M9 9h.01M15 9h.01M9 12h.01M15 12h.01"/>
                </svg>
                <span>Daftar Ruangan</span>
            </a>

            <a href="{{ route('schedule.index') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18m6 5-2 2-4-4"/>
                </svg>
                <span>Jadwal & Ketersediaan</span>
            </a>

            <a href="{{ route('booking.create') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 5v14M5 12h14"/>
                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                </svg>
                <span>Ajukan Peminjaman</span>
            </a>

            <a href="{{ route('booking.mine') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M8 3h8l4 4v14H4V3h4z"/>
                    <path d="M14 3v5h6M8 13h8M8 17h8"/>
                </svg>
                <span>Pengajuan Saya</span>
            </a>

            <a href="{{ route('booking.history') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 12a9 9 0 1 0 2.64-6.36L3 8M3 3v5h5"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
                <span>Riwayat Peminjaman</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="footer-heading">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m12 3 9 5-9 5-9-5 9-5z"/>
                    <path d="M3 12l9 5 9-5M3 16l9 5 9-5"/>
                </svg>
                <strong>FTC UDINUS</strong>
            </div>
            <p>
                Gedung H Lt. 1, Jl. Imam Bonjol No. 207<br>
                Semarang
            </p>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m16 16 4 4"/>
                </svg>
                <input
                    type="text"
                    id="dashboardSearch"
                    placeholder="Cari ruangan, lokasi, atau kegiatan..."
                    autocomplete="off"
                >
                <button type="button" id="clearSearch" class="clear-search" aria-label="Hapus pencarian">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m18 6-12 12M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="topbar-right">

                <!-- NOTIFICATION -->
                @include('components.notification-dropdown')

                <!-- PROFILE -->
                <div class="dropdown-wrapper profile-wrapper">
                    <button type="button" class="profile"
                            id="profileButton" aria-expanded="false">
                        <div class="profile-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21a7 7 0 0 1 14 0"/>
                            </svg>
                        </div>

                        <div class="profile-info">
                            <strong>{{ Auth::user()->name }}</strong>
                            <small>{{ Auth::user()->role }}</small>
                        </div>

                        <svg class="profile-chevron" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </button>

                    <div class="dropdown-panel profile-panel" id="profilePanel">
                        <div class="profile-dropdown-header">
                            <div class="profile-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 21a7 7 0 0 1 14 0"/>
                                </svg>
                            </div>
                            <div>
                                <strong>{{ Auth::user()->name }}</strong>
                                <small>{{ Auth::user()->email }}</small>
                            </div>
                        </div>

                        <button type="button" class="profile-menu-item" id="openAccountSettings">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="3"/>
                                <path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.8 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.8-1l-1.7.7-1.4-2.4 1.4-1.1a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.8-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.8 1l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1 0 2z"/>
                            </svg>
                            Pengaturan Akun
                        </button>

                        <div class="profile-divider"></div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="profile-menu-item logout-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M10 17l5-5-5-5M15 12H3M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- DASHBOARD BODY -->
        <section class="dashboard-body">

            @if (session('success'))
                <div class="success-alert">{{ session('success') }}</div>
            @endif

            <!-- WELCOME BANNER -->
            <section class="welcome-banner">
                <div class="welcome-content">
                    <div class="welcome-label">
                         ⚙ Sistem Informasi Peminjaman Ruang FTC UDINUS
                    </div>

                    <h1>
                        Halo,
                        <span>{{ Auth::user()->name }}!</span>
                    </h1>

                    <h2>Selamat datang di RUKA</h2>

                    <p>
                        Sistem Informasi Peminjaman Ruang Gedung Fakultas
                        Teknologi Cerdas UDINUS. Ajukan, kelola, dan pantau
                        peminjaman ruang dengan mudah dan transparan.
                    </p>

                    <div class="welcome-actions">
                        <a href="{{ route('booking.create') }}" class="btn-primary">
                            Ajukan Ruangan <span>→</span>
                        </a>
                        <a href="#Jadwalruang" class="btn-secondary">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path d="M16 3v4M8 3v4M3 10h18"/>
                                <path d="m9 15 2 2 4-4"/>
                            </svg>
                            Jadwal Hari Ini
                        </a>
                    </div>
                </div>

                <div class="building-card">
                    <img src="{{ asset('images/gedung-udinus.jpeg') }}"
                         alt="Gedung H FTC UDINUS">
                    <div class="building-caption">
                        <strong class="building-title">Gedung H FTC UDINUS</strong>
                        <span>Aktif</span>
                    </div>
                </div>
            </section>

            <!-- STATISTICS -->
            <section class="statistics">

                <div class="stat-card">
                    <div class="stat-icon blue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6M8 13h8M8 17h8"/>
                        </svg>
                    </div>
                    <div class="stat-arrow">→</div>
                    <h2>{{ $totalPengajuan ?? 0 }}</h2>
                    <p>Pengajuan Saya</p>
                    <small class="blue-text">● {{ $pengajuanAktif ?? 0 }} pengajuan aktif</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 2.5 2.5L16 9"/>
                        </svg>
                    </div>
                    <div class="stat-arrow green-text">→</div>
                    <h2>{{ $disetujui ?? 0 }}</h2>
                    <p>Disetujui</p>
                    <small class="green-text">● Pengajuan disetujui</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m9 9 6 6M15 9l-6 6"/>
                        </svg>
                    </div>
                    <div class="stat-arrow red-text">→</div>
                    <h2>{{ $ditolak ?? 0 }}</h2>
                    <p>Ditolak</p>
                    <small class="red-text">● Pengajuan ditolak</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/>
                            <path d="M3 3v5h5"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                    <div class="stat-arrow orange-text">→</div>
                    <h2>{{ $riwayatPeminjaman ?? 0 }}</h2>
                    <p>Riwayat Peminjaman</p>
                    <small class="muted-text">● Peminjaman selesai</small>
                </div>

            </section>

            <!-- BOTTOM CONTENT -->
            <section class="bottom-grid" id="Jadwalruang">

                <!-- JADWAL RUANG -->
                <div class="schedule-card">
                    <div class="section-heading">
                        <div class="schedule-title">
                            <div class="schedule-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                    <path d="M16 3v4M8 3v4M3 10h18M8 14h3M8 17h3"/>
                                </svg>
                            </div>
                            <div>
                                <h3>Jadwal Ruang Hari Ini</h3>
                                <small>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</small>
                            </div>
                        </div>

                        <a href="{{ route('schedule.index') }}">Lihat Jadwal Lengkap →</a>
                    </div>

                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Ruangan</th>
                                    <th>Nama Kegiatan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($jadwalHariIni ?? [] as $booking)
                                    <tr>
                                        <td>
                                            {{ \Carbon\Carbon::parse($booking->start_time)->format('H.i') }}
                                            –
                                            {{ \Carbon\Carbon::parse($booking->end_time)->format('H.i') }}
                                        </td>
                                        <td>
                                            <strong>{{ $booking->room->name ?? 'Ruangan tidak tersedia' }}</strong>
                                        </td>
                                        <td>{{ $booking->title }}</td>
                                        <td>
                                            @if(now()->format('H:i:s') >= $booking->start_time &&
                                                now()->format('H:i:s') < $booking->end_time)
                                                <span class="status ongoing">Sedang Digunakan</span>
                                            @else
                                                <span class="status available">Disetujui</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="text-align:center; padding:30px;">
                                            Belum ada jadwal ruangan yang disetujui untuk hari ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="schedule-note">
                        <span>ⓘ</span>
                        <p>
                            Jadwal menampilkan peminjaman yang telah disetujui
                            oleh admin berdasarkan data database.
                        </p>
                    </div>
                </div>

                <!-- PANEL KANAN -->
                <div class="side-actions">

                    <div class="action-card apply-card">
                        <div class="action-icon blue-action">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                                <path d="M13 2v7h7M12 13v6M9 16h6"/>
                            </svg>
                        </div>
                        <h3>Ajukan Peminjaman Ruang</h3>
                        <p>
                            Ajukan peminjaman ruang untuk kegiatan seminar,
                            workshop, rapat kerja, dan kegiatan lainnya.
                        </p>
                        <a href="{{ route('booking.create') }}" class="action-button blue-button">
                            Buat Pengajuan Baru →
                        </a>
                    </div>

                    <div class="action-card availability-card">
                        <div class="action-icon green-action">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path d="M16 3v4M8 3v4M3 10h18m6 5-2 2-4-4"/>
                            </svg>
                        </div>
                        <h3>Cek Ketersediaan Ruang</h3>
                        <p>
                            Lihat jadwal dan status ketersediaan semua ruangan
                            sebelum mengajukan peminjaman.
                        </p>
                        <a href="{{ route('schedule.index') }}" class="action-button blue-button">
                            Lihat Jadwal Lengkap →
                        </a>
                    </div>

                </div>
            </section>

            <!-- DAFTAR RUANGAN FAVORIT -->
            <section class="content-card favorite-section">

                <div class="content-section-heading">
                    <div class="content-heading-left">
                        <div class="content-heading-icon favorite-heading-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3z"/>
                            </svg>
                        </div>
                        <div>
                            <h3>Daftar Ruangan Favorit</h3>
                            <p>Ruangan dengan jumlah peminjaman disetujui terbanyak</p>
                        </div>
                    </div>

                    <a href="{{ route('rooms.index') }}" class="menu-item">
                        Lihat Semua Ruangan →
                    </a>
                </div>

                <div class="favorite-room-grid">
                    @forelse($ruanganFavorit ?? [] as $room)
                        <article class="room-card">
                            <div class="room-image">
                                @if($room->image)
                                    <img
                                        src="{{ asset('images/' . $room->image) }}"
                                        alt="{{ $room->name }}"
                                        onerror="this.onerror=null;this.src='{{ asset('images/default-room.jpg') }}';"
                                    >
                                @else
                                    <img
                                        src="{{ asset('images/default-room.jpg') }}"
                                        alt="{{ $room->name }}"
                                    >
                                @endif

                                <span class="room-category">
                                    {{ $room->category ?? 'Umum' }}
                                </span>
                            </div>

                            <div class="room-card-body">
                                <h4>{{ $room->name }}</h4>

                                <div class="room-info">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>
                                    <span>Kapasitas: {{ $room->capacity }} orang</span>
                                </div>

                                <div class="room-info">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/>
                                        <circle cx="12" cy="10" r="2.5"/>
                                    </svg>
                                    <span>
                                        Gedung {{ $room->building }},
                                        Lantai {{ $room->floor }}
                                    </span>
                                </div>

                                <div class="room-info">
                                    <span>
                                        {{ $room->total_peminjaman ?? 0 }} kali digunakan
                                    </span>
                                </div>
                                <a href="#"
                                    class="room-detail-button open-favorite-detail"
                                    data-id="{{ $room->id }}"
                                    data-name="{{ $room->name }}"
                                    data-building="{{ $room->building }}"
                                    data-floor="{{ $room->floor }}"
                                    data-capacity="{{ $room->capacity }}"
                                    data-category="{{ $room->category ?? '-' }}"
                                    data-image="{{ $room->image ? asset('images/' . $room->image) : asset('images/placeholder-room.png') }}"
                                    data-facilities="{{ json_encode($room->facilities ?? []) }}">

                                        Lihat Detail

                                        <svg viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 12h14M13 6l6 6-6 6"/>
                                        </svg>

                                </a>
                            </div>
                        </article>
                    @empty
                        <div style="grid-column:1/-1; text-align:center; padding:35px 20px;">
                            <h4>Belum ada data ruangan</h4>
                            <p>Data ruangan akan ditampilkan setelah tersedia.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- PENGAJUAN TERBARU -->
            <section class="content-card recent-section">

                <div class="content-section-heading">
                    <div class="content-heading-left">
                        <div class="content-heading-icon application-heading-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="5" y="4" width="14" height="17" rx="2"/>
                                <path d="M9 4V2h6v2M9 10h6M9 14h6M9 18h4"/>
                            </svg>
                        </div>
                        <div>
                            <h3>Pengajuan Terbaru</h3>
                            <p>Daftar pengajuan peminjaman yang kamu ajukan</p>
                        </div>
                    </div>

                    <a href="{{ route('booking.mine') }}" class="section-more-link">
                        Lihat Semua Pengajuan →
                    </a>
                </div>

                <div class="recent-table-wrapper">
                    <table class="recent-table">
                        <thead>
                            <tr>
                                <th>Nama Kegiatan</th>
                                <th>Ruangan</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($pengajuanTerbaru ?? [] as $booking)
                                <tr>
                                    <td>
                                        <strong>{{ $booking->title }}</strong>
                                    </td>
                                    <td>{{ $booking->room->name ?? '-' }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($booking->start_time)->format('H.i') }}
                                        –
                                        {{ \Carbon\Carbon::parse($booking->end_time)->format('H.i') }}
                                    </td>
                                    <td>
                                        @if($booking->status === 'approved')
                                            <span class="application-status approved">
                                                <span></span> Disetujui
                                            </span>
                                        @elseif($booking->status === 'rejected')
                                            <span class="application-status rejected">
                                                <span></span> Ditolak
                                            </span>
                                        @elseif($booking->status === 'pending')
                                            <span class="application-status waiting">
                                                <span></span> Menunggu
                                            </span>
                                        @else
                                            <span class="application-status">
                                                <span></span>
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('booking.mine') }}" class="application-detail">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align:center; padding:30px;">
                                        Kamu belum memiliki pengajuan peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="recent-footer">
                    <div class="recent-footer-update">
                        Diperbarui {{ now()->format('d M Y, H:i') }}
                    </div>
                </div>

            </section>

        </section>
    </main>
</div>


<!-- MODAL DETAIL RUANGAN FAVORIT -->
<div class="favorite-detail-overlay" id="favoriteDetailModal">

    <div class="favorite-detail-modal">

        <!-- HEADER -->
        <div class="favorite-detail-header">

            <div>
                <span>INFORMASI RUANGAN</span>
                <h2 id="detailRoomName">Nama Ruangan</h2>
            </div>

            <button type="button"
                    class="favorite-detail-close"
                    id="closeFavoriteDetail">
                &times;
            </button>

        </div>

        <!-- CONTENT -->
        <div class="favorite-detail-content">

            <!-- FOTO -->
            <div class="favorite-detail-image">
                <img id="detailRoomImage"
                     src=""
                     alt="Foto Ruangan">
            </div>

            <!-- INFORMASI -->
            <div class="favorite-detail-info-grid">

                <div class="favorite-detail-info">
                    <span>Gedung</span>
                    <strong id="detailRoomBuilding">-</strong>
                </div>

                <div class="favorite-detail-info">
                    <span>Lantai</span>
                    <strong id="detailRoomFloor">-</strong>
                </div>

                <div class="favorite-detail-info">
                    <span>Kapasitas</span>
                    <strong id="detailRoomCapacity">-</strong>
                </div>

                <div class="favorite-detail-info">
                    <span>Kategori</span>
                    <strong id="detailRoomCategory">-</strong>
                </div>
            </div>

            <!-- FASILITAS -->
            <div class="favorite-detail-facilities">
                <h3>Fasilitas Ruangan</h3>
                <div id="detailRoomFacilities"
                     class="favorite-detail-facility-list">
                </div>
            </div>

            <!-- JADWAL -->
            <div class="favorite-detail-schedule">
                <div class="favorite-detail-schedule-heading">
                    <h3>Jadwal Penggunaan Ruangan</h3>
                    <span id="detailScheduleCount">0 Jadwal</span>
                </div>
                <div id="detailRoomSchedules"
                     class="favorite-detail-schedule-list">

                    <p class="favorite-no-schedule">
                        Belum ada jadwal penggunaan ruangan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- MODAL PENGATURAN AKUN -->
<div class="modal-overlay" id="accountModal">
    <div class="account-modal">

        <div class="modal-header">
            <div>
                <h2>Pengaturan Akun</h2>
                <p>Perbarui informasi akun RUKA.</p>
            </div>
            <button type="button" class="modal-close" id="closeAccountModal">×</button>
        </div>

        <form action="{{ route('account.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-body">

                <div class="account-avatar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 21a7 7 0 0 1 14 0"/>
                    </svg>
                </div>

                <div class="form-group">
                    <label for="accountName">Nama Lengkap</label>
                    <input
                        type="text"
                        id="accountName"
                        name="name"
                        value="{{ old('name', Auth::user()->name) }}"
                        required
                        maxlength="150"
                    >
                    @error('name')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="accountEmail">Email</label>
                    <input
                        type="email"
                        id="accountEmail"
                        name="email"
                        value="{{ old('email', Auth::user()->email) }}"
                        required
                    >
                    @error('email')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="accountPassword">Password Baru</label>
                    <input
                        type="password"
                        id="accountPassword"
                        name="password"
                        placeholder="Kosongkan jika tidak ingin mengubah password"
                    >
                    @error('password')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="accountPasswordConfirmation">Konfirmasi Password Baru</label>
                    <input
                        type="password"
                        id="accountPasswordConfirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                    >
                </div>

                <div class="account-role">
                    <span>Role akun</span>
                    <strong>{{ Auth::user()->role }}</strong>
                    <small>Role hanya dapat diubah melalui pengelolaan administrator.</small>
                </div>

            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-button" id="cancelAccountModal">
                    Batal
                </button>
                <button type="submit" class="save-button">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/dashboard.js') }}"></script>

@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('accountModal')?.classList.add('show');
        document.body.style.overflow = 'hidden';
    });
</script>
@endif

</body>
</html>
