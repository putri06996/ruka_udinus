@php
    use Carbon\Carbon;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal & Ketersediaan RUKA UDINUS</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/schedule.css') }}">
</head>

<body>

<div class="app-layout">

    
    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- BRAND -->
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

        <!-- DESCRIPTION -->
        <div class="sidebar-description">
            Sistem Informasi Peminjaman Ruang
            Gedung Fakultas Teknologi Cerdas UDINUS
        </div>

        <!-- NAVIGATION -->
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

            <a href="{{ route('schedule.index') }}" class="menu-item active">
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

            <a href="{{ route('booking.mine') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 3h8l4 4v14H4V3h4z"/>
                    <path d="M14 3v5h6"/>
                    <path d="M8 13h8M8 17h8"/>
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

        <!-- FOOTER -->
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

    <!-- MAIN CONTENT -->
    <main class="main-content">

        
        <!-- TOPBAR -->
        <header class="topbar">

            <!-- SEARCH -->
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

                <!-- NOTIFICATION -->
                @include('components.notification-dropdown')

                <!-- PROFILE -->
                <div class="dropdown-wrapper profile-wrapper">

                    <button type="button" class="profile"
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

                        <svg class="profile-chevron" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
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

                        <button type="button" class="profile-menu-item"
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
                            <button type="submit" class="profile-menu-item logout-item">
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

        <!-- DASHBOARD BODY -->
        <section class="dashboard-body">
                <div class="schedule-page">

                    <div class="schedule-heading">
                        <div>
                            <div class="breadcrumb">
                                <a href="{{ route('dashboard') }}">Dashboard</a>
                                <span>›</span>
                                <span>Jadwal & Ketersediaan</span>
                            </div>

                            <h1>Kalender & Ketersediaan Ruang</h1>
                            <p>
                                Lihat jadwal dan ketersediaan ruangan sebelum
                                mengajukan peminjaman.
                            </p>
                        </div>

                        <div class="update-info">
                            <span class="update-dot"></span>
                            <span>Update Terkini:</span>
                            <strong id="updateTime">Memuat waktu...</strong>
                        </div>
                    </div>

                    <div class="schedule-filter">

                    <div class="filter-top">

                        {{-- Pilih Ruangan --}}
                        <div class="filter-group room-filter">
                            <label for="roomSelect">Pilih Ruangan</label>

                            <div class="select-wrapper">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M5 21V4H16V21M5 21H19M16 9H19V21"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9 8V8.01M9 12V12.01"
                                        stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round"/>
                                </svg>

                                <select id="roomSelect" name="room">
                                    <option value="all">
                                        Semua Ruangan
                                    </option>

                                    @foreach ($rooms as $room)
                                        <option
                                            value="{{ $room->id }}"
                                            data-floor="{{ $room->floor }}"
                                            {{ (string) request('room') === (string) $room->id ? 'selected' : '' }}
                                        >
                                            {{ $room->name }}
                                            ({{ $room->building }}, Lt. {{ $room->floor }})
                                        </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>

                        {{-- Pilih Bulan --}}
                        <div class="filter-group month-filter">
                            <label for="monthSelect">Pilih Bulan</label>

                            <div class="select-wrapper">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect x="3.5" y="5" width="17" height="16" rx="2"
                                        stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M7.5 3V7M16.5 3V7M3.5 10H20.5"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"/>
                                </svg>
                                <input
                                    type="month"
                                    id="monthSelect"
                                    name="month"
                                    value="{{ $selectedDate->format('Y-m') }}"
                                ></input>
                            </div>
                        </div>

                        {{-- Tombol --}}
                        <div class="filter-actions">

                            <button type="button" id="todayButton" class="today-button">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect x="3.5" y="5" width="17" height="16" rx="2"
                                        stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M7.5 3V7M16.5 3V7M3.5 10H20.5"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"/>
                                </svg>
                                <span id="todayLabel">Hari Ini</span>
                            </button>

                            <button type="button" id="refreshButton"
                                class="refresh-button" title="Perbarui">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M20 11A8 8 0 0 0 5.4 6.4L4 8"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4 4V8H8"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4 13A8 8 0 0 0 18.6 17.6L20 16"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M20 20V16H16"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>

                        </div>
                    </div>

                    {{-- Filter Lantai --}}
                    @php
                        $floors = $rooms->pluck('floor')->filter()->unique()->sort();
                        $activeFloor = request('floor', 'all');
                    @endphp

                    <div class="floor-filter">
                        <label>Lantai</label>

                        <div class="floor-options">

                            <button
                                type="button"
                                class="floor-button {{ $activeFloor === 'all' ? 'active' : '' }}"
                                data-floor="all">
                                Semua
                            </button>

                            @foreach ($floors as $floor)
                                <button
                                    type="button"
                                    class="floor-button {{ (string) $activeFloor === (string) $floor ? 'active' : '' }}"
                                    data-floor="{{ $floor }}">
                                    Lt. {{ $floor }}
                                </button>
                            @endforeach

                        </div>

                        <p class="floor-description" id="floorDescription">
                            {{ $activeFloor === 'all'
                                ? 'Menampilkan ruangan dari semua lantai.'
                                : 'Menampilkan seluruh ruangan di lantai ' . $activeFloor . '.' }}
                        </p>
                    </div>

                </div>
            </div>
                    <div class="schedule-layout">
                    <div class="schedule-left-column">
                        {{-- Kalender Mingguan --}}
                        <section class="weekly-calendar">
                            <div class="calendar-topbar">

                                <!-- KIRI: JUDUL -->
                                <div class="calendar-title">
                                    <h2>Jadwal Ruangan</h2>

                                    <p class="calendar-date-range">
                                        {{ $startOfWeek->format('d M Y') }}
                                        – {{ $endOfWeek->format('d M Y') }}
                                    </p>
                                </div>

                                <!-- KANAN: VIEW DAN NAVIGASI -->
                                <div class="calendar-toolbar">

                                    <div class="calendar-view-buttons">
                                        <button type="button" id="weeklyView" class="active">
                                            Mingguan
                                        </button>

                                        <button type="button" id="dailyView">
                                            Harian
                                        </button>
                                    </div>

                                    <div class="calendar-navigation">

                                        <button type="button" id="previousPeriod" aria-label="Periode sebelumnya">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M15 18L9 12L15 6"
                                            stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>

                                <button type="button" id="calendarToday">
                                    Hari Ini
                                </button>

                                <input
                                    type="date"
                                    id="calendarDatePicker"
                                    value="{{ $selectedDate->toDateString() }}"
                                    aria-label="Pilih tanggal kalender"
                                >
                                <button type="button" id="nextPeriod" aria-label="Periode berikutnya">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M9 18L15 12L9 6"
                                            stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>

                                    </div>

                                </div>

                            </div>

                            <div class="calendar-scroll">
                                <div class="weekly-grid" id="weeklyGrid"
                                     style="--day-count: {{ $weekDays->count() }};">

                                    <div class="calendar-corner">WAKTU</div>

                                    @foreach ($weekDays as $day)
                                        <div class="calendar-day
                                            {{ $day->isToday() ? 'is-today' : '' }}
                                            {{ $day->toDateString() === $selectedDate->toDateString() ? 'selected-day' : '' }}"
                                            data-date="{{ $day->toDateString() }}">
                                            <span>{{ $day->translatedFormat('l') }}</span>
                                            <strong>{{ $day->format('d') }}</strong>
                                            <small>{{ $day->translatedFormat('M') }}</small>
                                        </div>
                                    @endforeach

                                    @foreach ($hours as $hour)
                                        <div class="time-label">
                                            {{ sprintf('%02d:00–%02d:00', $hour, $hour + 1) }}
                                        </div>

                                        @foreach ($weekDays as $day)
                                            <div class="calendar-cell"
                                                 data-date="{{ $day->toDateString() }}"
                                                 data-hour="{{ $hour }}"
                                                 title="{{ $day->translatedFormat('d F Y') }} · {{ sprintf('%02d:00', $hour) }}">
                                            </div>
                                        @endforeach
                                    @endforeach

                                    {{-- Hanya booking approved dari database yang ditampilkan --}}
                                    @foreach ($bookings as $booking)
                                        @php
                                            $bookingDate = $booking->booking_date instanceof \Carbon\Carbon
                                                ? $booking->booking_date->toDateString()
                                                : Carbon::parse($booking->booking_date)->toDateString();

                                            $dayIndex = Carbon::parse($startOfWeek->toDateString())
                                                ->diffInDays(Carbon::parse($bookingDate), false);

                                            $startMinutes = ((int) substr($booking->start_time, 0, 2) * 60)
                                                + (int) substr($booking->start_time, 3, 2);
                                            $endMinutes = ((int) substr($booking->end_time, 0, 2) * 60)
                                                + (int) substr($booking->end_time, 3, 2);

                                            $calendarStart = 8 * 60;
                                            $calendarEnd = 17 * 60;
                                            $visibleStart = max($startMinutes, $calendarStart);
                                            $visibleEnd = min($endMinutes, $calendarEnd);
                                            $duration = max(0, $visibleEnd - $visibleStart);

                                            $startHour = intdiv($visibleStart, 60);
                                            $startMinute = $visibleStart % 60;
                                            $startRow = ($startHour - 8) + 2;
                                            $rowSpan = max(1, (int) ceil($duration / 60));
                                            $column = $dayIndex + 2;
                                        @endphp

                                        @if ($booking->status === 'approved' && $dayIndex >= 0 && $dayIndex < 7 && $duration > 0)
                                            <button type="button"
                                                class="booking-card approved detail-booking"
                                                data-column="{{ $column }}"
                                                data-title="{{ $booking->title }}"
                                                data-organization="{{ $booking->organization ?? '-' }}"
                                                data-date="{{ Carbon::parse($bookingDate)->translatedFormat('d F Y') }}"
                                                data-time="{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}"
                                                data-status="Disetujui"
                                                style="grid-column: {{ $column }}; grid-row: {{ $startRow }} / span {{ $rowSpan }}; margin-top: {{ ($startMinute / 60) * 44 }}px; height: {{ max(34, (($duration / 60) * 44) - 6) }}px;"
                                                title="{{ $booking->title }} · {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}">
                                                <strong>{{ $booking->title }}</strong>
                                                <span>{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</span>
                                                <small>{{ $booking->organization ?? 'Penyelenggara tidak dicantumkan' }}</small>
                                            </button>
                                        @endif
                                    @endforeach

                                </div>
                            </div>

                            <div class="calendar-legend">
                                <span><i class="legend-approved"></i> Jadwal Disetujui</span>
                                <span><i class="legend-empty"></i> Slot Tersedia</span>
                            </div>

                        </section>
                        
                        {{-- CARD JADWAL HARI INI --}}
                        <section class="daily-schedule-card">

                            <div class="daily-heading">
                                <div class="daily-title">
                                    <div class="daily-icon">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <rect x="4" y="4" width="16" height="17" rx="2"
                                                stroke="currentColor" stroke-width="1.8"/>
                                            <path d="M8 2V6M16 2V6M4 9H20"
                                                stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <h3>
                                            {{ $selectedDate->isToday() ? 'Jadwal Hari Ini' : 'Jadwal Harian' }}
                                        </h3>

                                        <p>
                                            {{ $selectedDate->translatedFormat('l, d F Y') }}
                                            @if ($selectedRoom)
                                                • {{ $selectedRoom->name }}
                                            @endif
                                        </p>
                                    </div>

                                </div>

                                @if ($dailyBookings->isNotEmpty())
                                    <span class="available-count">
                                        <i></i>
                                        {{ collect($timeSlots)->filter(function ($slot) use ($dailyBookings) {
                                            return !$dailyBookings->contains(function ($booking) use ($slot) {
                                                $start = substr($booking->start_time, 0, 5);
                                                $end = substr($booking->end_time, 0, 5);

                                                return $start < $slot['end'] && $end > $slot['start'];
                                            });
                                        })->count() }} Sesi Kosong Tersedia
                                    </span>
                                @else
                                    <span class="available-count">
                                        <i></i>
                                        Belum Ada Peminjaman
                                    </span>
                                @endif

                            </div>

                            <div class="daily-table-wrapper">
                                <table class="daily-table">
                                    <thead>
                                        <tr>
                                            <th>Waktu</th>
                                            <th>Kegiatan / Agenda</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @if ($dailyBookings->isEmpty())

                                            <tr>
                                                <td colspan="4" class="empty-schedule">
                                                    <div class="empty-schedule-content">

                                                        <div class="empty-schedule-icon">
                                                            <svg viewBox="0 0 24 24" fill="none">
                                                                <rect x="3" y="4" width="18" height="17" rx="2"
                                                                    stroke="currentColor" stroke-width="1.7"/>
                                                                <path d="M8 2V6M16 2V6M3 9H21"
                                                                    stroke="currentColor" stroke-width="1.7"
                                                                    stroke-linecap="round"/>
                                                                <path d="M8 14H16M8 17H13"
                                                                    stroke="currentColor" stroke-width="1.7"
                                                                    stroke-linecap="round"/>
                                                            </svg>
                                                        </div>

                                                        <strong>
                                                            {{ $selectedDate->isToday()
                                                                ? 'Hari ini masih kosong'
                                                                : 'Belum ada sesi pada tanggal ini' }}
                                                        </strong>

                                                        <span>
                                                            Belum terdapat jadwal peminjaman untuk ruangan ini.
                                                            Kamu dapat memilih slot waktu yang tersedia.
                                                        </span>

                                                    </div>
                                                </td>
                                            </tr>

                                        @else

                                            @foreach ($dailyBookings as $booking)

                                                <tr>
                                                    <td class="daily-time">
                                                        {{ substr($booking->start_time, 0, 5) }}–<br>
                                                        {{ substr($booking->end_time, 0, 5) }}
                                                    </td>

                                                    <td class="daily-agenda">
                                                        <strong>{{ $booking->title }}</strong>
                                                        <small>
                                                            Penyelenggara:
                                                            {{ $booking->organization ?? '-' }}
                                                        </small>
                                                    </td>

                                                    <td>
                                                        <span class="daily-status occupied">
                                                            <i></i>
                                                            Terisi
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <button type="button"
                                                            class="daily-action detail-booking"
                                                            data-title="{{ $booking->title }}"
                                                            data-organization="{{ $booking->organization }}"
                                                            data-date="{{ $selectedDate->translatedFormat('d F Y') }}"
                                                            data-time="{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}"
                                                            data-status="{{ ucfirst($booking->status) }}">

                                                            Detail
                                                        </button>
                                                    </td>
                                                </tr>

                                            @endforeach

                                        @endif

                                    </tbody>
                                </table>
                            </div>

                        </section>
                    </div>

                    <div class="schedule-right-column">
                        {{-- Detail Ruangan --}}
                        <aside class="room-information">

                            <div class="room-info-heading">
                                <h2>Status Ruangan</h2>
                                <span class="room-status">
                                    <span></span> Tersedia
                                </span>
                            </div>

                            @if ($selectedRoom)
                                @php
                                    $roomImage = $roomImages[$selectedRoom->name] ?? null;
                                @endphp

                                <div class="room-image">
                                    @if ($selectedRoom?->image)
                                        <img
                                            src="{{ asset('images/' . $selectedRoom->image) }}"
                                            alt="{{ $selectedRoom->name }}"
                                            onerror="this.style.display='none';"
                                        >
                                    @endif

                                    <div class="room-image-caption">
                                        <strong>{{ $selectedRoom->name }}</strong>
                                        <span>
                                            {{ $selectedRoom->building }},
                                            Lantai {{ $selectedRoom->floor }}
                                        </span>
                                    </div>
                                </div>

                                <div class="room-statistics">
                                    <div class="room-stat">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M16 21V19C16 17.3 14.7 16 13 16H5C3.3 16 2 17.3 2 19V21"
                                                stroke="currentColor" stroke-width="1.8"/>
                                            <circle cx="9" cy="7" r="4"
                                                stroke="currentColor" stroke-width="1.8"/>
                                            <path d="M22 21V19C22 17.5 21 16.3 19.5 16"
                                                stroke="currentColor" stroke-width="1.8"/>
                                            <path d="M16 3.2C18 3.7 19 5 19 7C19 9 18 10.3 16 10.8"
                                                stroke="currentColor" stroke-width="1.8"/>
                                        </svg>
                                        <span>Kapasitas</span>
                                        <strong>{{ $selectedRoom->capacity }} Org</strong>
                                    </div>

                                    <div class="room-stat">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M20 10C20 15 12 22 12 22S4 15 4 10A8 8 0 1 1 20 10Z"
                                                stroke="currentColor" stroke-width="1.8"/>
                                            <circle cx="12" cy="10" r="2.5"
                                                stroke="currentColor" stroke-width="1.8"/>
                                        </svg>
                                        <span>Lokasi</span>
                                        <strong>{{ $selectedRoom->building }} Lt. {{ $selectedRoom->floor }}</strong>
                                    </div>

                                    <div class="room-stat">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M4 8L8 3H16L20 8L16 13H8L4 8Z"
                                                stroke="currentColor" stroke-width="1.8"/>
                                            <path d="M8 13V21M16 13V21M8 21H16"
                                                stroke="currentColor" stroke-width="1.8"/>
                                        </svg>
                                        <span>Kategori</span>
                                        <strong>{{ $selectedRoom->category ?? '-' }}</strong>
                                    </div>
                                </div>

                                <div class="room-facilities">
                                    <h4>Fasilitas Tersedia</h4>
                                    <div class="facility-list">
                                        @forelse ($selectedRoom->facilities ?? [] as $facility)
                                            <span class="facility-item">
                                                <svg viewBox="0 0 24 24" fill="none">
                                                    <path d="M5 5H19V19H5V5Z"
                                                        stroke="currentColor" stroke-width="1.7"/>
                                                    <path d="M9 9H15M9 13H15"
                                                        stroke="currentColor" stroke-width="1.7"
                                                        stroke-linecap="round"/>
                                                </svg>
                                                {{ $facility }}
                                            </span>
                                        @empty
                                            <span>Belum ada informasi fasilitas.</span>
                                        @endforelse
                                    </div>
                                </div>

                                <div class="room-note">
                                    <em>
                                        Status ketersediaan akan mengikuti jadwal peminjaman
                                        pada tanggal yang dipilih.
                                    </em>
                                </div>

                            @else

                                
                                <div class="all-room-images">

                                    @foreach ($rooms as $room)

                                        <div class="all-room-image-item">

                                            <div class="all-room-image">

                                                @if ($room->image)
                                                    <img
                                                        src="{{ asset('images/' . $room->image) }}"
                                                        alt="{{ $room->name }}"
                                                        onerror="
                                                            this.style.display='none';
                                                            this.nextElementSibling.style.display='flex';
                                                        "
                                                    >

                                                    <div class="room-image-fallback" style="display:none;">
                                                        <svg viewBox="0 0 24 24" fill="none">
                                                            <path
                                                                d="M3 21V5L12 2L21 5V21H3Z"
                                                                stroke="currentColor"
                                                                stroke-width="1.6"
                                                            />
                                                            <path
                                                                d="M8 21V13H16V21"
                                                                stroke="currentColor"
                                                                stroke-width="1.6"
                                                            />
                                                        </svg>
                                                    </div>

                                                @else
                                                    <div class="room-image-fallback">
                                                        <svg viewBox="0 0 24 24" fill="none">
                                                            <path
                                                                d="M3 21V5L12 2L21 5V21H3Z"
                                                                stroke="currentColor"
                                                                stroke-width="1.6"
                                                            />
                                                            <path
                                                                d="M8 21V13H16V21"
                                                                stroke="currentColor"
                                                                stroke-width="1.6"
                                                            />
                                                        </svg>
                                                    </div>
                                                @endif

                                            </div>

                                            <div class="all-room-caption">
                                                <strong>{{ $room->name }}</strong>

                                                <span>
                                                    {{ $room->building }},
                                                    Lantai {{ $room->floor }}
                                                </span>

                                                <span>
                                                    Kapasitas {{ $room->capacity }} orang
                                                </span>
                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            @endif
                        </aside>
                    
                        {{-- KETERANGAN WARNA DAN TOMBOL --}}
                        <div class="room-extra">

                            <section class="color-legend-card">

                                <h3>
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <circle cx="12" cy="12" r="9"
                                            stroke="currentColor" stroke-width="1.8"/>
                                        <path d="M12 11V16M12 8V8.01"
                                            stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round"/>
                                    </svg>
                                    Keterangan Warna
                                </h3>

                                <div class="legend-item">
                                    <span class="legend-color green"></span>
                                    <div>
                                        <strong>Tersedia</strong>
                                        <p>Slot waktu masih kosong dan dapat dipesan</p>
                                    </div>
                                </div>

                                <div class="legend-item">
                                    <span class="legend-color blue"></span>
                                    <div>
                                        <strong>Terisi</strong>
                                        <p>Sudah ada kegiatan terjadwal resmi</p>
                                    </div>
                                </div>

                                <div class="legend-item">
                                    <span class="legend-color red"></span>
                                    <div>
                                        <strong>Bentrok</strong>
                                        <p>Slot waktu tidak dapat dipilih karena bertabrakan dengan jadwal yang sudah disetujui</p>
                                    </div>
                                </div>

                            </section>
                                              
                            <a
                                href="{{ route('booking.create', [
                                    'room_id' => $selectedRoom?->id,
                                    'booking_date' => $selectedDate->format('Y-m-d')
                                ]) }}"
                                class="main-booking-button"
                            >
                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect x="4" y="5" width="16" height="16" rx="2"
                                        stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M8 3V7M16 3V7M4 10H20"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"/>
                                </svg>

                                Ajukan Peminjaman

                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M5 12H19M13 6L19 12L13 18"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"/>
                                </svg>
                            </a>

                            <button type="button" class="room-detail-button" id="openRoomDetail">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z"
                                        stroke="currentColor" stroke-width="1.8"/>
                                    <circle cx="12" cy="12" r="3"
                                        stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                                Lihat Detail Ruang
                            </button>

                        </div>
                    </div>

                </div>

            </div>

        </section>
    </main>
</div>


<!-- MODAL PENGATURAN AKUN -->
<div class="modal-overlay" id="accountModal">
    <div class="account-modal">

        <div class="modal-header">
            <div>
                <h2>Pengaturan Akun</h2>
                <p>Perbarui informasi akun Administrator RUKA.</p>
            </div>

            <button type="button" class="modal-close"
                    id="closeAccountModal">×</button>
        </div>

        <form action="{{ route('account.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-body">

                <div class="account-avatar">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 21a7 7 0 0 1 14 0"/>
                    </svg>
                </div>

                <div class="form-group">
                    <label for="accountName">Nama Lengkap</label>
                    <input type="text" id="accountName" name="name"
                           value="{{ old('name', Auth::user()->name) }}"
                           required maxlength="150">
                    @error('name')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="accountEmail">Email</label>
                    <input type="email" id="accountEmail" name="email"
                           value="{{ old('email', Auth::user()->email) }}"
                           required>
                    @error('email')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="accountPassword">Password Baru</label>
                    <input type="password" id="accountPassword"
                           name="password"
                           placeholder="Kosongkan jika tidak ingin mengubah password">
                    @error('password')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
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
                    <small>Role hanya dapat diubah melalui pengelolaan administrator.</small>
                </div>

            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-button"
                        id="cancelAccountModal">Batal</button>
                <button type="submit" class="save-button">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>

{{-- MODAL DETAIL KEGIATAN --}}
<div class="schedule-modal" id="detailModal">
    <div class="schedule-modal-content">

        <button type="button" class="modal-close" data-close="detailModal">
            &times;
        </button>

        <h3>Detail Kegiatan</h3>

        <div class="modal-detail-list">
            <p><strong>Kegiatan:</strong> <span id="detailTitle"></span></p>
            <p><strong>Penyelenggara:</strong> <span id="detailOrganization"></span></p>
            <p><strong>Tanggal:</strong> <span id="detailDate"></span></p>
            <p><strong>Waktu:</strong> <span id="detailTime"></span></p>
            <p><strong>Status:</strong> <span id="detailStatus"></span></p>
        </div>

    </div>
</div>

{{-- MODAL DETAIL RUANGAN --}}
<div class="schedule-modal" id="roomDetailModal">
    <div class="schedule-modal-content room-detail-modal-content">

        <button type="button" class="modal-close"
            data-close="roomDetailModal">&times;</button>

        @if ($selectedRoom)

            <div class="detail-modal-heading">
                <span>INFORMASI RUANGAN</span>
                <h3>{{ $selectedRoom->name }}</h3>
                <p>
                    {{ $selectedRoom->building }},
                    Lantai {{ $selectedRoom->floor }}
                </p>
            </div>

            @if ($selectedRoom->image)
                <img
                    src="{{ asset('images/' . $selectedRoom->image) }}"
                    alt="{{ $selectedRoom->name }}"
                    class="detail-modal-image"
                >
            @endif

            <div class="detail-modal-stats">

                <div>
                    <span>Kapasitas</span>
                    <strong>{{ $selectedRoom->capacity }} Orang</strong>
                </div>

                <div>
                    <span>Gedung dan Lantai</span>
                    <strong>
                        {{ $selectedRoom->building }} Lt. {{ $selectedRoom->floor }}
                    </strong>
                </div>

                <div>
                    <span>Kategori</span>
                    <strong>{{ $selectedRoom->category ?? 'Umum' }}</strong>
                </div>

            </div>

            <div class="detail-modal-facilities">
                <h4>Fasilitas Tersedia</h4>

                <div>
                    @forelse ($selectedRoom->facilities ?? [] as $facility)
                        <span>{{ $facility }}</span>
                    @empty
                        <span>Belum ada informasi fasilitas.</span>
                    @endforelse
                </div>
            </div>

            
            <div class="detail-modal-bookings">
                <h4>Jadwal Penggunaan</h4>
                <p>{{ $selectedDate->translatedFormat('d F Y') }}</p>

                @php
                    $approvedDailyBookings = collect($dailyBookings ?? [])
                        ->where('status', 'approved');
                @endphp

                @forelse ($approvedDailyBookings as $booking)
                    <div class="detail-modal-booking-item">
                        <div>
                            <strong>{{ $booking->title }}</strong>
                            <span>{{ $booking->organization ?? '-' }}</span>
                        </div>

                        <b>
                            {{ substr($booking->start_time, 0, 5) }}
                            –
                            {{ substr($booking->end_time, 0, 5) }}
                        </b>
                    </div>
                @empty
                    <div class="detail-modal-empty">
                        Belum ada jadwal yang disetujui pada tanggal ini.
                    </div>
                @endforelse
            </div>

        @else
            <div class="detail-modal-empty">
                Pilih salah satu ruangan terlebih dahulu untuk melihat detail.
            </div>
        @endif

    </div>
</div>


<script src="{{ asset('js/dashboard.js') }}" defer></script>
<script src="{{ asset('js/schedule.js') }}" defer></script>

@if ($errors->has('name') || $errors->has('email') || $errors->has('password'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('accountModal')?.classList.add('show');
        document.body.style.overflow = 'hidden';
    });
</script>
@endif

@if ($errors->has('booking') || old('title') || old('organization'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('bookingModal')?.classList.add('show');
    });
</script>
@endif
</body>
</html>
