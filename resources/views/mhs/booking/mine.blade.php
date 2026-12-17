
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengajuan Saya | RUKA UDINUS</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking-mine.css') }}">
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


        {{-- CONTENT --}}
        <section class="dashboard-body">

            <div class="my-bookings-page">

                {{-- PAGE HEADING --}}
                <div class="my-bookings-heading">

                    <div class="heading-information">

                        <div class="my-breadcrumb">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                            <span>›</span>
                            <span>Pengajuan Saya</span>
                        </div>

                        <div class="my-title-row">
                            <h1>Pengajuan Saya</h1>

                            <span class="semester-badge">
                                Semester {{ $bookings->first()?->semester ?? 'Semua' }}
                                {{ $bookings->first()?->academic_year ?? '' }}
                            </span>
                        </div>

                        <p>
                            Daftar seluruh pengajuan peminjaman ruang yang pernah
                            Anda ajukan di lingkungan FTC UDINUS.
                        </p>
                    </div>

                    <a href="{{ route('booking.create') }}"
                        class="new-booking-button">

                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="9"
                                stroke="currentColor" stroke-width="1.8"/>
                            <path d="M12 8v8M8 12h8"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round"/>
                        </svg>

                        Ajukan Peminjaman Baru
                    </a>

                </div>


                {{-- STATISTICS --}}
                <div class="my-statistics">

                    {{-- TOTAL --}}
                    <div class="my-stat-card stat-total">

                        <div class="stat-card-top">
                            <div class="stat-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M7 3h7l5 5v13H5V3h2z"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linejoin="round"/>
                                    <path d="M14 3v5h5M8 13h8M8 17h6"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"/>
                                </svg>
                            </div>

                            <svg class="stat-corner-icon"
                                viewBox="0 0 24 24" fill="none">
                                <path d="M7 17 17 7M8 7h9v9"
                                    stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <strong class="stat-number">
                            {{ $totalPengajuan }}
                        </strong>

                        <span class="stat-label">Total Pengajuan</span>
                        <small>Semua Periode Aktif</small>
                    </div>


                    {{-- PENDING --}}
                    <div class="my-stat-card stat-pending">

                        <div class="stat-card-top">
                            <div class="stat-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="9"
                                        stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M12 7v5l3 2"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"/>
                                </svg>
                            </div>

                            <svg class="stat-corner-icon"
                                viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="8"
                                    stroke="currentColor" stroke-width="1.8"/>
                                <path d="M12 7v5l3 2"
                                    stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round"/>
                            </svg>
                        </div>

                        <strong class="stat-number">{{ $menunggu }}</strong>
                        <span class="stat-label">Menunggu Persetujuan</span>
                        <small>Dalam Verifikasi Tata Usaha</small>
                    </div>


                    {{-- APPROVED --}}
                    <div class="my-stat-card stat-approved">

                        <div class="stat-card-top">
                            <div class="stat-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="9"
                                        stroke="currentColor" stroke-width="1.8"/>
                                    <path d="m8 12 2.5 2.5L16 9"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"/>
                                </svg>
                            </div>

                            <svg class="stat-corner-icon"
                                viewBox="0 0 24 24" fill="none">
                                <path d="M12 3 14 5.2 17 5l.8 2.8L20 10l-1.2 2.7L20 15l-2.2 2.1L17 20l-3-.2L12 22l-2-2.2-3 .2-.8-2.9L4 15l1.2-2.3L4 10l2.2-2.2L7 5l3 .2L12 3z"
                                    stroke="currentColor" stroke-width="1.5"
                                    stroke-linejoin="round"/>
                                <path d="m9 12 2 2 4-4"
                                    stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round"/>
                            </svg>
                        </div>

                        <strong class="stat-number">{{ $disetujui }}</strong>
                        <span class="stat-label">Disetujui</span>
                        <small>Izin Terbit & Ruang Terjadwal</small>
                    </div>


                    {{-- REJECTED --}}
                    <div class="my-stat-card stat-rejected">

                        <div class="stat-card-top">
                            <div class="stat-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="9"
                                        stroke="currentColor" stroke-width="1.8"/>
                                    <path d="m9 9 6 6m0-6-6 6"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"/>
                                </svg>
                            </div>

                            <svg class="stat-corner-icon"
                                viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="9"
                                    stroke="currentColor" stroke-width="1.8"/>
                                <path d="M12 7v6m0 4v.01"
                                    stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round"/>
                            </svg>
                        </div>

                        <strong class="stat-number">{{ $ditolak }}</strong>
                        <span class="stat-label">Ditolak</span>
                        <small>Konflik Jadwal / Tidak Memenuhi</small>
                    </div>

                </div>


                {{-- FILTER --}}
                <form action="{{ route('booking.mine') }}"
                    method="GET"
                    class="my-booking-filter">

                    <div class="my-filter-group search-filter">
                        <label for="searchBooking">Cari Pengajuan</label>

                        <div class="my-input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none">
                                <circle cx="11" cy="11" r="7"
                                    stroke="currentColor" stroke-width="1.8"/>
                                <path d="m16 16 4 4"
                                    stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round"/>
                            </svg>

                            <input type="text"
                                id="searchBooking"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Nama kegiatan, ruangan...">
                        </div>
                    </div>


                    <div class="my-filter-group">
                        <label for="statusFilter">Status</label>

                        <div class="my-select-wrapper">
                            <select name="status" id="statusFilter">
                                <option value="">Semua Status</option>

                                <option value="pending"
                                    @selected(request('status') === 'pending')>
                                    Menunggu
                                </option>

                                <option value="approved"
                                    @selected(request('status') === 'approved')>
                                    Disetujui
                                </option>

                                <option value="rejected"
                                    @selected(request('status') === 'rejected')>
                                    Ditolak
                                </option>
                            </select>
                        </div>
                    </div>


                    <div class="my-filter-group">
                        <label for="activityFilter">Jenis Kegiatan</label>

                        <div class="my-select-wrapper">
                            <select name="activity_type" id="activityFilter">
                                <option value="">Semua Jenis</option>

                                @foreach (
                                    \App\Models\Booking::where('user_id', Auth::id())
                                        ->whereNotNull('activity_type')
                                        ->distinct()
                                        ->orderBy('activity_type')
                                        ->pluck('activity_type') as $type
                                )
                                    <option value="{{ $type }}"
                                        @selected(request('activity_type') === $type)>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="my-filter-group date-filter">
                        <label>Rentang Tanggal</label>

                        <div class="date-range-inputs">
                            <input type="date"
                                name="start_date"
                                value="{{ request('start_date') }}"
                                aria-label="Tanggal mulai">

                            <span>–</span>

                            <input type="date"
                                name="end_date"
                                value="{{ request('end_date') }}"
                                aria-label="Tanggal akhir">
                        </div>
                    </div>


                    <button type="submit"
                        class="filter-submit"
                        title="Terapkan filter"
                        aria-label="Terapkan filter">

                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M20 11a8 8 0 0 0-14.8-4L4 9"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>
                            <path d="M4 4v5h5M4 13a8 8 0 0 0 14.8 4L20 15"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>
                        </svg>
                    </button>

                </form>


                {{-- TABLE --}}
                <div class="my-booking-table-card">

                    <div class="my-table-scroll">

                        <table class="my-booking-table">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Kegiatan</th>
                                    <th>Ruangan</th>
                                    <th>Tanggal</th>
                                    <th>Waktu</th>
                                    <th>Jenis Kegiatan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($bookings as $index => $booking)

                                    <tr>

                                        <td class="number-cell">
                                            {{ $bookings->firstItem() + $index }}
                                        </td>


                                        <td class="activity-cell">
                                            <strong>{{ $booking->title }}</strong>

                                            <small>
                                                Ref: FTC-REQ-{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}
                                            </small>
                                        </td>


                                        <td class="room-cell">
                                            <svg viewBox="0 0 24 24" fill="none">
                                                <path d="M4 21V4h12v17M4 21h16M16 10h4v11"
                                                    stroke="currentColor"
                                                    stroke-width="1.7"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"/>
                                            </svg>

                                            <span>
                                                {{ $booking->room_name ?? 'Ruangan tidak tersedia' }}
                                            </span>
                                        </td>


                                        <td class="date-cell">
                                            {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}
                                        </td>


                                        <td class="time-cell">
                                            {{ substr($booking->start_time, 0, 5) }}–<br>
                                            {{ substr($booking->end_time, 0, 5) }}
                                        </td>


                                        <td>
                                            <span class="activity-type-badge">
                                                {{ $booking->activity_type ?: 'Umum' }}
                                            </span>
                                        </td>


                                        <td>
                                            @if ($booking->status === 'pending')

                                                <a href="{{ route('booking.show', $booking) }}" class="booking-status status-pending" aria-label="Lihat detail status pengajuan">
                                                    <i></i>
                                                    Menunggu
                                                </a>

                                            @elseif ($booking->status === 'approved')

                                                <a href="{{ route('booking.show', $booking) }}" class="booking-status status-approved" aria-label="Lihat detail status pengajuan">
                                                    <i></i>
                                                    Disetujui
                                                </a>

                                            @elseif ($booking->status === 'rejected')

                                                <a href="{{ route('booking.show', $booking) }}" class="booking-status status-rejected" aria-label="Lihat detail status pengajuan">
                                                    <i></i>
                                                    Ditolak
                                                </a>

                                            @else

                                                <a href="{{ route('booking.show', $booking) }}" class="booking-status status-other" aria-label="Lihat detail status pengajuan">
                                                    <i></i>
                                                    {{ ucfirst($booking->status) }}
                                                </a>

                                            @endif
                                        </td>
                                                                         
                                        <td class="action-cell">

                                            @php
                                                $today = now()->toDateString();

                                                $bookingDate = $booking->booking_date->toDateString();

                                                $beforeBookingDay = $bookingDate > $today;

                                                $bookingEndAt = \Carbon\Carbon::parse(
                                                    $bookingDate . ' ' . $booking->end_time
                                                );

                                                $returnEligible = $booking->status === 'approved'
                                                    && now()->greaterThanOrEqualTo($bookingEndAt);
                                            @endphp

                                            @if (
                                                in_array($booking->status, ['pending', 'approved'])
                                                && $beforeBookingDay
                                            )

                                                <form
                                                    action="{{ route('booking.cancel', $booking->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin membatalkan peminjaman ini?')"
                                                >
                                                    @csrf

                                                    <button type="submit" class="view-booking-detail">
                                                        Batalkan<br>Peminjaman
                                                    </button>
                                                </form>

                                            @elseif ($returnEligible)

                                                <a
                                                    href="{{ route('booking.return', $booking->id) }}"
                                                    class="view-booking-detail booking-return-link"
                                                >
                                                    @if ($booking->bookingReturn)
                                                        Lihat<br>Konfirmasi
                                                    @else
                                                        Konfirmasi<br>Pengembalian
                                                    @endif
                                                </a>

                                            @else

                                                <a
                                                    href="{{ route('booking.show', $booking->id) }}"
                                                    class="view-booking-detail booking-return-link"
                                                >
                                                    Lihat<br>Detail
                                                </a>

                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="my-empty-state">

                                            <div class="empty-booking-content">

                                                <div class="empty-booking-icon">
                                                    <svg viewBox="0 0 24 24" fill="none">
                                                        <path d="M7 3h10l4 4v14H3V3h4z"
                                                            stroke="currentColor"
                                                            stroke-width="1.7"
                                                            stroke-linejoin="round"/>
                                                        <path d="M14 3v5h7M8 13h8M8 17h5"
                                                            stroke="currentColor"
                                                            stroke-width="1.7"
                                                            stroke-linecap="round"/>
                                                    </svg>
                                                </div>

                                                <strong>Belum Ada Pengajuan</strong>

                                                <span>
                                                    Pengajuan peminjaman yang kamu buat
                                                    akan ditampilkan di halaman ini.
                                                </span>

                                                <a href="{{ route('booking.create') }}">
                                                    Buat Pengajuan Baru
                                                </a>

                                            </div>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>

                    </div>


                    {{-- PAGINATION --}}
                    @if ($bookings->hasPages())
                        <div class="my-booking-pagination">
                            {{ $bookings->links() }}
                        </div>
                    @endif

                </div>

            </div>

        </section>

    </main>
</div>

{{-- MODAL PENGATURAN AKUN --}}
<div class="modal-overlay" id="accountModal">

    <div class="account-modal">

        <div class="modal-header">
            <div>
                <h2>Pengaturan Akun</h2>
                <p>Perbarui informasi akun RUKA.</p>
            </div>

            <button type="button"
                class="modal-close"
                id="closeAccountModal">
                <svg class="detail-svg-icon" width="18" height="18" style="width:18px;height:18px;flex-shrink:0;vertical-align:middle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <form action="{{ route('account.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-body">

                <div class="form-group">
                    <label for="accountName">Nama Lengkap</label>
                    <input type="text"
                        id="accountName"
                        name="name"
                        value="{{ old('name', Auth::user()->name) }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="accountEmail">Email</label>
                    <input type="email"
                        id="accountEmail"
                        name="email"
                        value="{{ old('email', Auth::user()->email) }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="accountPassword">Password Baru</label>
                    <input type="password"
                        id="accountPassword"
                        name="password"
                        placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>

                <div class="form-group">
                    <label for="accountPasswordConfirmation">
                        Konfirmasi Password Baru
                    </label>

                    <input type="password"
                        id="accountPasswordConfirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru">
                </div>

                <div class="account-role">
                    <span>Role akun</span>
                    <strong>{{ Auth::user()->role }}</strong>
                </div>

            </div>

            <div class="modal-actions">
                <button type="button"
                    class="cancel-button"
                    id="cancelAccountModal">
                    Batal
                </button>

                <button type="submit" class="save-button">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>


{{-- JAVASCRIPT --}}
<script src="{{ asset('js/dashboard.js') }}" defer></script>
<script src="{{ asset('js/booking-mine.js') }}" defer></script>

</body>
</html>
