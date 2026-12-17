@php
    // Siapkan variabel yang dipakai di seluruh halaman sebelum HTML dirender.
    // ID database tetap angka, sedangkan kode yang ditampilkan memakai prefix FTC.
    $referenceCode = 'FTC-REQ-' . str_pad((string) $booking->id, 6, '0', STR_PAD_LEFT);

    $bookingEndAt = null;
    if ($booking->booking_date && $booking->end_time) {
        $bookingDateValue = $booking->booking_date instanceof \Carbon\CarbonInterface
            ? $booking->booking_date->format('Y-m-d')
            : \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d');

        $bookingEndAt = \Carbon\Carbon::parse(
            $bookingDateValue . ' ' . $booking->end_time
        );
    }

    $isCompleted = $booking->status === 'approved'
        && $bookingEndAt !== null
        && now()->greaterThanOrEqualTo($bookingEndAt);

    $statusLabels = [
        'pending' => 'Menunggu Persetujuan',
        'approved' => $isCompleted ? 'Peminjaman Selesai' : 'Disetujui',
        'rejected' => 'Pengajuan Ditolak',
        'cancelled' => 'Dibatalkan',
    ];

    $statusLabel = $statusLabels[$booking->status] ?? ucfirst($booking->status);
@endphp


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pengajuan | RUKA UDINUS</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking-mine.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking-show.css') }}">
</head>

<body>

<div class="app-layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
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

            <a href="{{ route('dashboard') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                    <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                    <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                    <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('rooms.index') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18"/>
                    <path d="M5 21V7l7-4 7 4v14"/>
                    <path d="M9 21v-5h6v5"/>
                    <path d="M9 9h.01M15 9h.01M9 12h.01M15 12h.01"/>
                </svg>
                <span>Daftar Ruangan</span>
            </a>

            <a href="{{ route('schedule.index') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                    <path d="m9 15 2 2 4-4"/>
                </svg>
                <span>Jadwal & Ketersediaan</span>
            </a>

            <a href="{{ route('booking.create') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14M5 12h14"/>
                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                </svg>
                <span>Ajukan Peminjaman</span>
            </a>

            <a href="{{ route('booking.mine') }}" class="menu-item active">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 3h8l4 4v14H4V3h4z"/>
                    <path d="M14 3v5h6M8 13h8M8 17h8"/>
                </svg>
                <span>Pengajuan Saya</span>
            </a>

            <a href="{{ route('booking.history') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/>
                    <path d="M3 3v5h5"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
                <span>Riwayat Peminjaman</span>
            </a>

        </nav>

        <div class="sidebar-footer">
            <div class="footer-heading">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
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


    {{-- MAIN CONTENT --}}
    <main class="main-content">

        {{-- TOPBAR: MENGIKUTI HALAMAN JADWAL --}}
        <header class="topbar">

            <div class="search-box">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m16 16 4 4"/>
                </svg>

                <input
                    type="text"
                    id="dashboardSearch"
                    placeholder="Cari ruangan, lokasi, atau kegiatan..."
                    autocomplete="off"
                >

                <button type="button"
                    id="clearSearch"
                    class="clear-search"
                    aria-label="Hapus pencarian">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m18 6-12 12M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="topbar-right">

                
            {{-- NOTIFICATION --}}
            @include('components.notification-dropdown')

                {{-- PROFILE --}}
                <div class="dropdown-wrapper profile-wrapper">

                    <button type="button"
                        class="profile"
                        id="profileButton"
                        aria-expanded="false">

                        <div class="profile-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21a7 7 0 0 1 14 0"/>
                            </svg>
                        </div>

                        <div class="profile-info">
                            <strong>{{ Auth::user()->name }}</strong>
                            <small>{{ Auth::user()->role }}</small>
                        </div>

                        <svg class="profile-chevron"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </button>

                    <div class="dropdown-panel profile-panel" id="profilePanel">

                        <div class="profile-dropdown-header">
                            <div class="profile-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 21a7 7 0 0 1 14 0"/>
                                </svg>
                            </div>

                            <div>
                                <strong>{{ Auth::user()->name }}</strong>
                                <small>{{ Auth::user()->email }}</small>
                            </div>
                        </div>

                        <button type="button"
                            class="profile-menu-item"
                            id="openAccountSettings">

                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="3"/>
                                <path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.8 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.8-1l-1.7.7-1.4-2.4 1.4-1.1a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.8-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.8 1l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1 0 2z"/>
                            </svg>

                            Pengaturan Akun
                        </button>

                        <div class="profile-divider"></div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                class="profile-menu-item logout-item">

                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 17l5-5-5-5"/>
                                    <path d="M15 12H3"/>
                                    <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                                </svg>

                                Keluar
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </header>

        <section class="dashboard-body">
            <div class="booking-show-page">
                <div class="detail-breadcrumb">
                    <div>
                        <a href="{{ route('booking.mine') }}">Pengajuan Saya</a>
                        <span>›</span>
                        <strong>Detail Pengajuan</strong>
                    </div>
                    <a class="back-to-list" href="{{ route('booking.mine') }}">
                        <svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6M9 12h12"/></svg> Kembali ke Daftar
                    </a>
                </div>

                <header class="detail-hero">
                    <div class="hero-icon" aria-hidden="true"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h7l5 5v13H5V3h2z"/><path d="M14 3v5h5M8 13h8M8 17h8"/></svg></div>
                    <div class="hero-copy">
                        <span class="reference-chip">Ref: {{ $referenceCode }}</span>
                        <h1>Detail Pengajuan Peminjaman Ruang</h1>
                        <p>Informasi lengkap mengenai permohonan reservasi ruang perkuliahan dan laboratorium yang diajukan.</p>
                    </div>
                    <div class="hero-actions">
                        <button type="button" class="detail-button button-light" id="downloadBookingReceipt"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M7 14h10v7H7zM17 11h.01"/></svg> Cetak Bukti</button>
                        <button type="button" class="detail-button button-primary" id="shareBooking"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.7 10.7 6.6-4.4M8.7 13.3l6.6 4.4"/></svg> <span>Bagikan Tautan</span></button>
                    </div>
                </header>

                <div class="detail-layout">
                    <div class="detail-main-column">
                        <section class="detail-card">
                            <div class="card-heading">
                                <div class="section-icon"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h7l5 5v13H5V3h2z"/><path d="M14 3v5h5M8 13h8M8 17h8"/></svg></div>
                                <div><h2>Informasi Kegiatan</h2><p>Rincian identitas agenda peminjaman ruang</p></div>
                                <span class="readonly-tag">Read-Only</span>
                            </div>
                            <div class="activity-grid">
                                <div class="info-tile"><span>Nama Kegiatan</span><strong>{{ $booking->title }}</strong></div>
                                <div class="info-tile"><span>Jenis Kegiatan</span><strong>{{ $booking->activity_type ?: 'Umum' }}</strong></div>
                                <div class="info-tile"><span>Penyelenggara</span><strong>{{ $booking->organization ?: '-' }}</strong></div>
                                <div class="info-tile"><span>Estimasi Peserta</span><strong><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg> {{ number_format($booking->participant_count ?? 0) }} Orang</strong></div>
                                <div class="info-tile info-tile-wide"><span>Deskripsi Kegiatan</span><p>{{ $booking->description ?: 'Tidak ada deskripsi kegiatan.' }}</p></div>
                            </div>
                            <div class="contact-block">
                                <div class="card-heading compact-heading"><div class="section-icon"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></div><div><h3>Narahubung / Penanggung Jawab</h3><p>Kontak yang dapat dihubungi terkait pengajuan</p></div></div>
                                <div class="contact-grid">
                                    <div><span class="contact-icon"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span><p><strong>{{ $booking->contact_name ?: '-' }}</strong><small>Penanggung Jawab</small></p></div>
                                    <div><span class="contact-icon"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 2.8a2 2 0 0 1-.6 1.9L7.7 9.7a16 16 0 0 0 6.6 6.6l1.3-1.3a2 2 0 0 1 1.9-.6l2.8.5a2 2 0 0 1 1.7 2z"/></svg></span><p><strong>{{ $booking->contact_phone ?: '-' }}</strong><small>Nomor Telepon</small></p></div>
                                    <div><span class="contact-icon"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><p><strong>{{ $booking->user->email ?? '-' }}</strong><small>Email Pemohon</small></p></div>
                                </div>
                            </div>
                        </section>

                        <section class="detail-card room-detail-card">
                            <div class="card-heading"><div class="section-icon"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01"/></svg></div><div><h2>Detail Peminjaman</h2><p>Alokasi ruangan, waktu pemakaian, dan ketersediaan fasilitas</p></div></div>
                            <div class="room-detail-grid">
                                <div class="room-photo-wrap">
                                    @if($booking->room?->image)
                                        <img src="{{ asset('images/' . $booking->room->image) }}" alt="{{ $booking->room->name }}">
                                    @else
                                        <div class="room-photo-placeholder"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01"/></svg><span>Foto ruangan belum tersedia</span></div>
                                    @endif
                                    <span class="room-photo-label">{{ $booking->room?->name ?? 'Ruangan tidak tersedia' }}</span>
                                </div>
                                <div class="room-data">
                                    <div class="room-data-row"><span>Nama Ruangan</span><strong>{{ $booking->room?->name ?? '-' }}</strong></div>
                                    <div class="room-data-row"><span>Lokasi Gedung</span><strong>{{ $booking->room?->building ?? '-' }}, Lt. {{ $booking->room?->floor ?? '-' }}, Kampus UDINUS</strong></div>
                                    <div class="room-data-row"><span>Kapasitas Kursi</span><strong>{{ $booking->room?->capacity ?? '-' }} Kursi</strong></div>
                                    <div class="room-data-row room-data-highlight"><span><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M8 14h.01M12 14h.01M16 14h.01"/></svg> Tanggal Peminjaman</span><strong>{{ $booking->booking_date?->translatedFormat('d F Y') ?? '-' }}</strong></div>
                                    <div class="room-data-row room-data-highlight"><span><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg> Waktu Peminjaman</span><strong>{{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }} WIB</strong></div>
                                    <div class="facilities-wrap"><span>Fasilitas Tersedia</span><div class="facility-list">
                                        @forelse(($booking->room?->facilities ?? []) as $facility)<span><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg> {{ $facility }}</span>@empty<span>Informasi fasilitas belum tersedia</span>@endforelse
                                    </div></div>
                                </div>
                            </div>
                            <div class="academic-meta"><span>Tahun Akademik: <strong>{{ $booking->academic_year ?: '-' }}</strong></span><span>Semester: <strong>{{ $booking->semester ?: '-' }}</strong></span></div>
                        </section>

                        <section class="detail-card documents-card">
                            <div class="card-heading"><div class="section-icon"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h7l5 5v13H5V3h2z"/><path d="M14 3v5h5M8 13h8M8 17h6"/></svg></div><div><h2>Dokumen Pendukung</h2><p>Berkas resmi yang telah diunggah untuk verifikasi</p></div><span class="document-count">{{ $booking->documents->count() }} Berkas Terlampir</span></div>
                            <div class="document-list">
                                @forelse($booking->documents as $document)
                                    <div class="document-item"><div class="pdf-icon">PDF</div><div class="document-info"><strong>{{ $document->original_name }}</strong><small>{{ number_format(($document->file_size ?? 0) / 1024, 1) }} KB · {{ $document->created_at?->translatedFormat('d M Y, H.i') }}</small><small class="upload-state"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg> Berkas tersimpan</small></div><div class="document-actions"><a href="{{ asset('storage/' . $document->file_path) }}" target="_blank" rel="noopener"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg> Pratinjau</a><a class="download-link" href="{{ asset('storage/' . $document->file_path) }}" download><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg> Unduh Berkas</a></div></div>
                                @empty
                                    <div class="empty-documents">Belum ada dokumen pendukung yang diunggah.</div>
                                @endforelse
                            </div>
                        </section>
                    </div>

                    <aside class="detail-side-column">
                        <section class="detail-card status-card">
                            <div class="side-card-heading"><h2><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg> Status Pengajuan</h2><span class="status-dot status-dot-{{ $booking->status }}"></span></div>
                            <div class="current-status status-bg-{{ $booking->status }}"><span>@if($booking->status === 'approved')<svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>@elseif($booking->status === 'rejected')<svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>@else<svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>@endif</span>{{ $statusLabel }}</div>
                            <div class="status-explanation">
                                @if($booking->status === 'pending') Pengajuan Anda sedang diperiksa oleh pihak Tata Usaha FTC UDINUS. Mohon menunggu informasi lebih lanjut melalui notifikasi atau email civitas.
                                @elseif($booking->status === 'approved') Pengajuan Anda telah disetujui oleh Tata Usaha. Silakan gunakan ruangan sesuai jadwal yang telah ditetapkan.
                                @elseif($booking->status === 'rejected') Pengajuan belum dapat disetujui. Periksa alasan penolakan pada catatan di bawah ini atau hubungi Tata Usaha.
                                @else Pengajuan ini telah dibatalkan.
                                @endif
                                @if($booking->status === 'pending')<small><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg> Estimasi respons: 1×24 jam kerja (Senin–Jumat)</small>@endif
                            </div>
                        </section>

                        <section class="detail-card timeline-card">
                            <div class="side-card-heading"><div><h2><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M8 14h.01M12 14h.01M16 14h.01"/></svg> Timeline Pengajuan</h2><p>Alur tahapan verifikasi peminjaman</p></div></div>
                            <ol class="booking-timeline">
                                <li class="timeline-done"><span class="timeline-marker"><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg></span><div><strong>Pengajuan Dikirim</strong><small>{{ $booking->created_at?->translatedFormat('d F Y, H.i') }} WIB</small><p>Pengajuan peminjaman berhasil dikirim dengan dokumen pendukung.</p></div></li>
                                <li class="{{ $booking->status === 'pending' ? 'timeline-active' : ($booking->reviewed_at ? 'timeline-done' : 'timeline-upcoming') }}"><span class="timeline-marker">@if($booking->status === 'pending')<svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>@elseif($booking->reviewed_at)<svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>@else<span class="timeline-pending-dot"></span>@endif</span><div><strong>Menunggu Pemeriksaan TU</strong><small>{{ $booking->reviewed_at ? $booking->reviewed_at->translatedFormat('d F Y, H.i') . ' WIB' : 'Sedang diproses' }}</small><p>{{ $booking->status === 'pending' ? 'Berkas sedang dalam antrean verifikasi staf Tata Usaha.' : 'Tahap pemeriksaan administrasi telah selesai.' }}</p></div></li>
                                <li class="{{ in_array($booking->status, ['approved', 'rejected'], true) ? 'timeline-done' : 'timeline-upcoming' }}"><span class="timeline-marker">@if($booking->status === 'approved')<svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>@elseif($booking->status === 'rejected')<svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>@else<span class="timeline-pending-dot"></span>@endif</span><div><strong>{{ $booking->status === 'rejected' ? 'Pengajuan Ditolak' : 'Keputusan Pengajuan' }}</strong><small>{{ $booking->reviewed_at?->translatedFormat('d F Y, H.i') ?? 'Menunggu keputusan' }}</small><p>{{ $booking->status === 'approved' ? 'Surat izin dan keputusan peminjaman telah diterbitkan.' : ($booking->status === 'rejected' ? 'Pengajuan tidak dapat disetujui oleh Tata Usaha.' : 'Keputusan peminjaman akan ditampilkan setelah verifikasi selesai.') }}</p></div></li>
                                <li class="{{ $isCompleted ? 'timeline-done' : 'timeline-upcoming' }}"><span class="timeline-marker">@if($isCompleted)<svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>@else<span class="timeline-pending-dot"></span>@endif</span><div><strong>Peminjaman Selesai</strong><small>{{ $isCompleted ? 'Selesai dilaksanakan' : 'Menunggu pelaksanaan' }}</small><p>Pelaksanaan agenda dan pengembalian kunci ruangan sesuai prosedur fakultas.</p></div></li>
                            </ol>
                            @if ($booking->bookingReturn)
                                <div class="return-detail-action">
                                    <div class="return-detail-info">
                                        <strong>Konfirmasi Pengembalian Terkirim</strong>
                                        <span>
                                            Dokumentasi pengembalian ruangan sudah dikirim.
                                            Lihat detail dan status verifikasi dari Admin TU.
                                        </span>
                                    </div>

                                    <a
                                        href="{{ route('booking.return', $booking->id) }}"
                                        class="return-detail-button"
                                    >
                                        <svg
                                            width="18"
                                            height="18"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M14 3h7v7"/>
                                            <path d="M10 14 21 3"/>
                                            <path d="M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/>
                                        </svg>
                                        Lihat Detail Pengembalian
                                    </a>
                                </div>
                            @endif
                        </section>

                        <section class="detail-card admin-note-card">
                            <div class="side-card-heading"><h2><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16v13H8l-4 4V4z"/><path d="M8 9h8M8 13h5"/></svg> Catatan dari Admin TU</h2></div>
                            @if($booking->status === 'rejected' && $booking->rejection_reason)
                                <div class="admin-note"><strong>Alasan Penolakan</strong><p>{{ $booking->rejection_reason }}</p>@if($booking->reviewer)<small>Disampaikan oleh {{ $booking->reviewer->name }}</small>@endif</div>
                            @else
                                <div class="admin-note-empty"><span><svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16v13H8l-4 4V4z"/><path d="M8 9h8M8 13h5"/></svg></span><strong>Belum ada catatan dari Admin TU</strong><p>Catatan khusus, syarat tambahan, atau instruksi serah terima kunci akan ditampilkan di sini setelah permohonan diverifikasi.</p></div>
                            @endif
                        </section>
                    </aside>
                </div>
            </div>
        </section>
    </main>
</div>

@php
    // Siapkan seluruh data di PHP agar Blade tidak mem-parsing ekspresi kompleks di dalam @json.
    $bookingUrl = route('booking.show', ['booking' => $booking->id]);
    $referenceCode = 'FTC-REQ-' . str_pad((string) $booking->id, 6, '0', STR_PAD_LEFT);

    $receiptData = [
        'reference' => $referenceCode,
        'applicant' => $booking->user->name ?? '-',
        'email' => $booking->user->email ?? '-',
        'activity' => $booking->title ?? '-',
        'activityType' => $booking->activity_type ?: 'Umum',
        'organizer' => $booking->organization ?: '-',
        'participants' => number_format($booking->participant_count ?? 0) . ' orang',
        'contact' => $booking->contact_name ?: '-',
        'phone' => $booking->contact_phone ?: '-',
        'room' => $booking->room?->name ?? '-',
        'building' => ($booking->room?->building ?? '-') . ', Lantai ' . ($booking->room?->floor ?? '-'),
        'capacity' => ($booking->room?->capacity ?? '-') . ' kursi',
        'date' => $booking->booking_date?->translatedFormat('d F Y') ?? '-',
        'time' => substr((string) ($booking->start_time ?? ''), 0, 5)
            . ' - ' . substr((string) ($booking->end_time ?? ''), 0, 5) . ' WIB',
        'status' => $statusLabel,
        'description' => $booking->description ?: 'Tidak ada deskripsi kegiatan.',
        'createdAt' => $booking->created_at?->translatedFormat('d F Y, H.i') . ' WIB',
    ];
@endphp

<script src="{{ asset('js/dashboard.js') }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const bookingId = @json($booking->id);
    const bookingUrl = @json($bookingUrl);
    const reference = @json($referenceCode);
    const receipt = @json($receiptData);
    receipt.generatedAt = new Date().toLocaleString('id-ID', {
        dateStyle: 'long',
        timeStyle: 'short'
    });

    const shareButton = document.getElementById('shareBooking');
    if (shareButton) {
        shareButton.addEventListener('click', async () => {
            const shareData = {
                title: `Detail Pengajuan ${reference}`,
                text: `Lihat detail pengajuan peminjaman ruang dengan nomor ${reference}.`,
                url: bookingUrl
            };
            try {
                if (navigator.share) {
                    await navigator.share(shareData);
                } else if (navigator.clipboard?.writeText) {
                    await navigator.clipboard.writeText(bookingUrl);
                    showShareFeedback(shareButton);
                } else {
                    window.prompt('Salin tautan detail pengajuan:', bookingUrl);
                }
            } catch (error) {
                if (error.name !== 'AbortError') {
                    window.prompt('Salin tautan detail pengajuan:', bookingUrl);
                }
            }
        });
    }

    function showShareFeedback(button) {
        const original = button.innerHTML;
        button.innerHTML = '<svg class="detail-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg> <span>Tautan Disalin</span>';
        window.setTimeout(() => button.innerHTML = original, 2200);
    }

    const downloadButton = document.getElementById('downloadBookingReceipt');
    if (downloadButton) {
        downloadButton.addEventListener('click', () => downloadReceiptPng(receipt));
    }

    function downloadReceiptPng(data) {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        const width = 1200;
        const padding = 76;
        const contentWidth = width - padding * 2;
        const lineHeight = 34;
        const font = 'Arial, Helvetica, sans-serif';
        const colors = {
            navy: '#14264f', blue: '#2563a6', pale: '#eef3ff', text: '#25324b',
            muted: '#68758d', border: '#dce4f2', green: '#16794b', greenBg: '#e8f7ef',
            amber: '#a65b08', amberBg: '#fff4df', red: '#b42318', redBg: '#fff0ef'
        };

        let y = 0;
        const sections = [];
        const wrap = (text, maxWidth, fontSize = 25, weight = '400') => {
            ctx.font = `${weight} ${fontSize}px ${font}`;
            const words = String(text ?? '-').split(/\s+/);
            const lines = [];
            let line = '';
            words.forEach(word => {
                const test = line ? `${line} ${word}` : word;
                if (ctx.measureText(test).width > maxWidth && line) {
                    lines.push(line);
                    line = word;
                } else line = test;
            });
            if (line) lines.push(line);
            return lines;
        };

        const addField = (label, value, wide = false) => {
            const max = wide ? contentWidth - 44 : (contentWidth - 68) / 2 - 30;
            const lines = wrap(value, max, 25, '600');
            sections.push({ type: 'field', label, lines, wide, height: 40 + lines.length * lineHeight + 24 });
        };
        const addSection = (title, fields) => {
            sections.push({ type: 'section', title, height: 68 });
            fields.forEach(field => addField(field[0], field[1], field[2] || false));
        };

        addSection('IDENTITAS PENGAJUAN', [
            ['Nomor Referensi', data.reference], ['Status Pengajuan', data.status],
            ['Tanggal Pengajuan', data.createdAt, true]
        ]);
        addSection('INFORMASI PEMOHON & KEGIATAN', [
            ['Nama Pemohon', data.applicant], ['Email Pemohon', data.email],
            ['Nama Kegiatan', data.activity, true], ['Jenis Kegiatan', data.activityType],
            ['Penyelenggara', data.organizer], ['Estimasi Peserta', data.participants],
            ['Penanggung Jawab', data.contact], ['Nomor Kontak', data.phone],
            ['Deskripsi Kegiatan', data.description, true]
        ]);
        addSection('DETAIL PEMINJAMAN RUANG', [
            ['Nama Ruangan', data.room], ['Lokasi', data.building],
            ['Kapasitas Ruangan', data.capacity], ['Tanggal Peminjaman', data.date],
            ['Waktu Peminjaman', data.time, true]
        ]);

        let totalHeight = 760 + sections.reduce((sum, item) => sum + item.height, 0);
        canvas.width = width;
        canvas.height = totalHeight;
        ctx.fillStyle = '#f4f7fc';
        ctx.fillRect(0, 0, width, totalHeight);

        // Header dokumen
        ctx.fillStyle = colors.navy;
        ctx.fillRect(0, 0, width, 260);
        ctx.fillStyle = '#ffffff';
        ctx.font = `700 38px ${font}`;
        ctx.fillText('RUKA  |  UDINUS', padding, 82);
        ctx.font = `400 22px ${font}`;
        ctx.fillStyle = '#dce8ff';
        ctx.fillText('SISTEM RESERVASI RUANG', padding, 122);
        ctx.font = `700 34px ${font}`;
        ctx.fillStyle = '#ffffff';
        ctx.fillText('BUKTI PENGAJUAN PEMINJAMAN RUANG', padding, 190);
        ctx.font = `400 21px ${font}`;
        ctx.fillStyle = '#dce8ff';
        ctx.fillText('Dokumen informasi pengajuan untuk pemeriksaan dan konfirmasi data.', padding, 226);

        y = 300;
        // Kartu status
        const statusColor = data.status.toLowerCase().includes('ditolak') ? colors.red :
            (data.status.toLowerCase().includes('disetujui') || data.status.toLowerCase().includes('selesai')) ? colors.green : colors.amber;
        const statusBg = statusColor === colors.red ? colors.redBg : statusColor === colors.green ? colors.greenBg : colors.amberBg;
        ctx.fillStyle = '#ffffff';
        roundedRect(ctx, padding, y, contentWidth, 132, 20);
        ctx.fill();
        ctx.fillStyle = colors.muted;
        ctx.font = `600 20px ${font}`;
        ctx.fillText('NOMOR REFERENSI', padding + 30, y + 42);
        ctx.fillStyle = colors.navy;
        ctx.font = `700 31px ${font}`;
        ctx.fillText(data.reference, padding + 30, y + 86);
        ctx.fillStyle = statusBg;
        roundedRect(ctx, width - padding - 330, y + 34, 300, 62, 16);
        ctx.fill();
        ctx.fillStyle = statusColor;
        ctx.font = `700 22px ${font}`;
        ctx.textAlign = 'center';
        ctx.fillText(data.status, width - padding - 180, y + 73, 270);
        ctx.textAlign = 'left';
        y += 166;

        // Bagian data
        let pendingHalf = null;
        sections.forEach(item => {
            if (item.type === 'section') {
                if (pendingHalf) { y += pendingHalf.height + 14; pendingHalf = null; }
                ctx.fillStyle = colors.navy;
                ctx.font = `700 24px ${font}`;
                ctx.fillText(item.title, padding, y + 30);
                ctx.strokeStyle = colors.border;
                ctx.lineWidth = 2;
                ctx.beginPath(); ctx.moveTo(padding, y + 48); ctx.lineTo(width - padding, y + 48); ctx.stroke();
                y += item.height;
                return;
            }
            const cardWidth = item.wide ? contentWidth : (contentWidth - 18) / 2;
            const x = item.wide ? padding : (pendingHalf ? padding + cardWidth + 18 : padding);
            const top = item.wide ? y : (pendingHalf ? pendingHalf.y : y);
            const height = item.height;
            ctx.fillStyle = '#ffffff';
            roundedRect(ctx, x, top, cardWidth, height, 14);
            ctx.fill();
            ctx.fillStyle = colors.muted;
            ctx.font = `600 18px ${font}`;
            ctx.fillText(item.label.toUpperCase(), x + 22, top + 34);
            ctx.fillStyle = colors.text;
            ctx.font = `600 25px ${font}`;
            item.lines.forEach((line, index) => ctx.fillText(line, x + 22, top + 74 + index * lineHeight, cardWidth - 44));
            if (item.wide) {
                if (pendingHalf) { y = Math.max(y, pendingHalf.y + pendingHalf.height); pendingHalf = null; }
                y = top + height + 14;
            } else if (!pendingHalf) {
                pendingHalf = { y: top, height };
            } else {
                y = Math.max(y, top + height) + 14;
                pendingHalf = null;
            }
        });
        if (pendingHalf) y = Math.max(y, pendingHalf.y + pendingHalf.height) + 14;

        // Footer dan petunjuk verifikasi
        y += 20;
        ctx.fillStyle = colors.navy;
        roundedRect(ctx, padding, y, contentWidth, 112, 16);
        ctx.fill();
        ctx.fillStyle = '#ffffff';
        ctx.font = `600 20px ${font}`;
        ctx.fillText('KONFIRMASI DATA PENGAJUAN', padding + 26, y + 38);
        ctx.font = `400 18px ${font}`;
        ctx.fillStyle = '#e2eaff';
        ctx.fillText('Cocokkan nomor referensi di atas dengan detail pengajuan pada sistem RUKA.', padding + 26, y + 73, contentWidth - 52);
        y += 146;
        ctx.fillStyle = colors.muted;
        ctx.font = `400 17px ${font}`;
        ctx.fillText(`Tautan verifikasi: ${bookingUrl}`, padding, y, contentWidth);
        ctx.fillText(`Dibuat pada: ${data.generatedAt}`, padding, y + 32);
        ctx.fillText('Bukti digital ini memuat data pengajuan saat gambar dibuat. Status dapat berubah mengikuti verifikasi Admin TU.', padding, y + 66, contentWidth);

        canvas.toBlob(blob => {
            if (!blob) {
                alert('Bukti PNG gagal dibuat. Silakan coba kembali.');
                return;
            }
            const downloadUrl = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = downloadUrl;
            link.download = `Bukti-Peminjaman-${data.reference}.png`;
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(downloadUrl);
        }, 'image/png');

        function roundedRect(context, x, y, w, h, radius) {
            context.beginPath();
            context.roundRect(x, y, w, h, radius);
        }
    }
});
</script>
</body>
</html>
