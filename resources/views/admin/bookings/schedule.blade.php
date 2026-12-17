<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Jadwal Ruangan | RUKA FTC UDINUS</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-booking.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-schedule.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
    
</head>

<body>

@php
    /*
    |--------------------------------------------------------------------------
    | DEFAULT DATA
    |--------------------------------------------------------------------------
    | Mencegah error Undefined variable jika data belum dikirim controller.
    */

    $counts = $counts ?? [
        'all' => 0,
        'pending' => 0,
        'today' => 0,
        'approved' => 0,
        'rejected' => 0,
    ];

    $activityTypes = $activityTypes ?? collect();

    $notifikasiBelumDibaca = $notifikasiBelumDibaca ?? 0;

    $notifikasiTerbaru = $notifikasiTerbaru ?? collect();

    $rooms = $rooms ?? collect();
    $bookings = $bookings ?? collect();
    $selectedRoom = $selectedRoom ?? null;
    $selectedDate = $selectedDate ?? now('Asia/Jakarta')->toDateString();
    $monthValue = $monthValue ?? now('Asia/Jakarta')->format('Y-m');
    $weekDays = $weekDays ?? collect();
    $currentUser = auth()->user();
@endphp

<div class="app-layout">

    <!-- =====================================================
         SIDEBAR ADMIN
    ====================================================== -->

    <aside class="sidebar admin-sidebar">

        <!-- BRAND -->
        <div class="brand">

            <div class="brand-icon">
                <svg viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                    <path d="M9 3v18"/>
                    <path d="M15 3v18"/>
                    <path d="M3 9h18"/>
                    <path d="M3 15h18"/>

                </svg>
            </div>

            <div>
                <h2>RUKA</h2>
                <p>Sistem Peminjaman Ruang<br>FTC UDINUS</p>
            </div>

        </div>


        <!-- MENU UTAMA -->
        <div class="admin-menu-label">
            MENU UTAMA
        </div>

        <nav class="menu admin-menu">

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard') }}" class="menu-item">

                <svg viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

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
            <a href="{{ route('admin.schedule.index') }}" class="menu-item active">

                <svg viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4"/>
                    <path d="M8 2v4"/>
                    <path d="M3 10h18"/>
                    <path d="M8 14h.01"/>
                    <path d="M12 14h.01"/>
                    <path d="M16 14h.01"/>

                </svg>

                <span>Jadwal Ruangan</span>

            </a>


            <!-- DATA RUANGAN -->
            <a href="{{ route('rooms.index') }}" class="menu-item">

                <svg viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M3 21h18"/>
                    <path d="M5 21V5l7-2v18"/>
                    <path d="M19 21V9l-7-2"/>
                    <path d="M9 8h.01"/>
                    <path d="M9 12h.01"/>
                    <path d="M9 16h.01"/>
                    <path d="M15 12h.01"/>
                    <path d="M15 16h.01"/>

                </svg>

                <span>Data Ruangan</span>

            </a>


            <!-- LAPORAN -->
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

            <div class="admin-footer-mark">
                FTC
            </div>

            <div>
                <strong>RUKA Gedung FTC</strong>
                <small>Universitas Dian Nuswantoro</small>
            </div>

        </div>

    </aside>


    <!-- =====================================================
         MAIN CONTENT
    ====================================================== -->

    <main class="main-content admin-main">


        <!-- TOPBAR -->
        <header class="topbar admin-topbar">


            <!-- GLOBAL SEARCH -->
            <div class="search-box admin-global-search">

                <svg viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <circle cx="11" cy="11" r="7"/>
                    <path d="m16 16 4 4"/>

                </svg>

                <input type="search"
                    id="adminGlobalSearch"
                    placeholder="Cari pengajuan, ruangan, atau pengguna...">

            </div>


            <div class="topbar-right">


                <!-- NOTIFICATION -->
                <div class="dropdown-wrapper">

                    <button type="button"
                        class="notification"
                        id="adminNotificationButton"
                        aria-label="Notifikasi">

                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>

                        </svg>

                        @if($notifikasiBelumDibaca > 0)
                            <span class="notification-count"
                                id="adminNotificationCount">

                                {{ $notifikasiBelumDibaca > 99 ? '99+' : $notifikasiBelumDibaca }}

                            </span>
                        @endif

                    </button>


                    <!-- NOTIFICATION PANEL -->
                    <div class="dropdown-panel admin-notification-panel"
                        id="adminNotificationPanel">

                        <div class="admin-dropdown-heading">

                            <div>
                                <h3>Notifikasi</h3>
                                <small>
                                    {{ $notifikasiBelumDibaca }} belum dibaca
                                </small>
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

                                    <strong>
                                        {{ $notificationTitle }}
                                    </strong>

                                    <small>
                                        {{ $notification->created_at?->diffForHumans() }}
                                    </small>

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

                    <button type="button"
                        class="profile admin-profile"
                        id="adminProfileButton">

                        <span class="admin-avatar">
                            {{ strtoupper(substr($currentUser->name ?? 'A', 0, 1)) }}
                        </span>

                        <span class="profile-info">
                            <strong>
                                {{ $currentUser->name ?? 'Administrator' }}
                            </strong>
                            <small>Petugas TU FTC</small>
                        </span>

                        <svg class="profile-chevron"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="m7 10 5 5 5-5"/>

                        </svg>

                    </button>


                    <!-- PROFILE PANEL -->
                    <div class="dropdown-panel profile-panel"
                        id="adminProfilePanel">

                        <div class="admin-profile-summary">

                            <strong>
                                {{ $currentUser->name ?? 'Administrator' }}
                            </strong>

                            <small>
                                {{ $currentUser->email ?? '-' }}
                            </small>

                        </div>


                        <button type="button"
                            class="profile-menu-item"
                            id="openAccountSettingsDropdown">

                            Pengaturan Akun

                        </button>


                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                class="profile-menu-item logout-item">

                                Keluar

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </header>


        <!-- =================================================
             PAGE CONTENT
        ================================================== -->

        <section class="dashboard-body admin-dashboard-body admin-schedule-page">
    @if(session('success'))
        <div class="admin-alert admin-alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="admin-alert admin-alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="schedule-page-header">
        <div>
            <div class="booking-heading">
                    <div>
                        <div class="breadcrumb">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                            <span>›</span>
                            <span>Jadwal Ruangan</span>
                        </div>
                        <h1>Jadwal Ruangan</h1>
                        <p>Pantau penggunaan ruangan dan kelola jadwal kegiatan di lingkungan FTC UDINUS.</p>
                    </div>
                </div>
        </div>
        <button type="button" class="schedule-primary-button" id="openScheduleModal">
            <span>＋</span> Tambah Jadwal
        </button>
    </div>

    @php
        $startDate = \Carbon\Carbon::parse($selectedDate);
        $endDate = $startDate->copy()->addDays($viewMode === 'day' ? 0 : 6);
        $previousDate = $startDate->copy()->subDays($viewMode === 'day' ? 1 : 7);
        $nextDate = $startDate->copy()->addDays($viewMode === 'day' ? 1 : 7);
        $dateRangeLabel = $viewMode === 'day'
            ? $startDate->translatedFormat('d F Y')
            : $startDate->translatedFormat('d M Y') . ' – ' . $endDate->translatedFormat('d M Y');
        $calendarHours = range(7, 18);
    @endphp

    <div class="gc-toolbar">
        <div class="gc-toolbar-left">
            <span class="gc-range-pill">{{ $dateRangeLabel }}</span>
            <div class="gc-view-switch" role="group" aria-label="Tampilan kalender">
                <a class="{{ $viewMode === 'week' ? 'active' : '' }}" href="{{ route('admin.schedule.index', ['room'=>request('room'),'date'=>$selectedDate,'view'=>'week']) }}">Mingguan</a>
                <a class="{{ $viewMode === 'day' ? 'active' : '' }}" href="{{ route('admin.schedule.index', ['room'=>request('room'),'date'=>$selectedDate,'view'=>'day']) }}">Harian</a>
            </div>
        </div>
        <div class="gc-toolbar-right">
            <a class="gc-nav" href="{{ route('admin.schedule.index', ['room'=>request('room'),'date'=>$previousDate->toDateString(),'view'=>$viewMode]) }}" aria-label="Tanggal sebelumnya">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            </a>
            <form class="gc-date-form" method="GET" action="{{ route('admin.schedule.index') }}">
                @if(request('room'))<input type="hidden" name="room" value="{{ request('room') }}">@endif
                <input type="hidden" name="view" value="{{ $viewMode }}">
                <input type="date" name="date" value="{{ $selectedDate }}" aria-label="Pilih tanggal" onchange="this.form.submit()">
            </form>
            <a class="gc-nav" href="{{ route('admin.schedule.index', ['room'=>request('room'),'date'=>$nextDate->toDateString(),'view'=>$viewMode]) }}" aria-label="Tanggal berikutnya">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            </a>
            <a class="gc-today" href="{{ route('admin.schedule.index', ['room'=>request('room'),'date'=>now('Asia/Jakarta')->toDateString(),'view'=>$viewMode]) }}">Hari ini</a>
        </div>
    </div>

    <div class="gc-secondary-toolbar">
        <form method="GET" action="{{ route('admin.schedule.index') }}" class="gc-room-filter">
            <input type="hidden" name="date" value="{{ $selectedDate }}">
            <input type="hidden" name="view" value="{{ $viewMode }}">
            <label for="scheduleRoomFilter">Ruangan</label>
            <select name="room" id="scheduleRoomFilter" onchange="this.form.submit()">
                <option value="">Semua Ruangan</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" @selected((string)request('room') === (string)$room->id)>{{ $room->name }}</option>
                @endforeach
            </select>
        </form>
        <div class="gc-legend">
            <span><i class="approved"></i><svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg> Disetujui</span>
            <span><i class="pending"></i><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 7v5l3 2"/></svg> Menunggu</span>
            <span><i class="rejected"></i><svg viewBox="0 0 24 24"><path d="m7 7 10 10M17 7 7 17"/></svg> Ditolak</span>
        </div>
    </div>

    <div class="gc-calendar-card">
        <div class="gc-calendar-grid {{ $viewMode === 'day' ? 'is-day-view' : '' }}">
            <div class="gc-time-head">Waktu</div>
            @foreach($weekDays as $day)
                <a class="gc-day-head {{ $day->toDateString() === $selectedDate ? 'selected' : '' }} {{ $day->isToday() ? 'today' : '' }}" href="{{ route('admin.schedule.index',['room'=>request('room'),'date'=>$day->toDateString(),'view'=>'day']) }}">
                    <span>{{ $day->translatedFormat('D') }}</span><strong>{{ $day->format('d') }}</strong><small>{{ $day->translatedFormat('M') }}</small>
                </a>
            @endforeach
            @foreach($calendarHours as $hour)
                <div class="gc-time-label">{{ sprintf('%02d:00', $hour) }}</div>
                @foreach($weekDays as $day)
                    @php
                        $slotBookings = $bookings->filter(function($booking) use ($day, $hour) {
                            return \Carbon\Carbon::parse($booking->booking_date)->isSameDay($day)
                                && (int)substr((string)$booking->start_time, 0, 2) === $hour;
                        });
                    @endphp
                    <div class="gc-time-slot" data-date="{{ $day->toDateString() }}" data-hour="{{ $hour }}">
                        @foreach($slotBookings as $booking)
                            <button type="button" class="gc-event status-{{ $booking->status }}"
                                data-id="{{ $booking->id }}" data-title="{{ $booking->title }}" data-room-id="{{ $booking->room_id }}"
                                data-organization="{{ $booking->organization }}" data-date="{{ \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d') }}"
                                data-start="{{ substr((string)$booking->start_time,0,5) }}" data-end="{{ substr((string)$booking->end_time,0,5) }}" data-status="{{ $booking->status }}">
                                <strong>{{ $booking->title }}</strong><small>{{ substr((string)$booking->start_time,0,5) }}–{{ substr((string)$booking->end_time,0,5) }} · {{ $booking->room->name ?? 'Ruangan' }}</small>
                                <span class="gc-event-status">
                                    @if($booking->status === 'approved')<svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg> Disetujui
                                    @elseif($booking->status === 'rejected')<svg viewBox="0 0 24 24"><path d="m7 7 10 10M17 7 7 17"/></svg> Ditolak
                                    @else<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 7v5l3 2"/></svg> Menunggu @endif
                                </span>
                            </button>
                        @endforeach
                        <button type="button" class="gc-add-slot" data-date="{{ $day->toDateString() }}" data-hour="{{ $hour }}" aria-label="Tambah jadwal">+</button>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>

    <div class="gc-day-agenda">
        <div class="gc-agenda-heading"><div><h2>Agenda {{ $startDate->translatedFormat('l, d F Y') }}</h2><p>Detail kegiatan pada tanggal yang dipilih</p></div><button type="button" id="addSelectedDate">+ Tambah jadwal</button></div>
        @forelse($dailyBookings->sortBy('start_time') as $booking)
            <button type="button" class="gc-agenda-item schedule-event-trigger" data-id="{{ $booking->id }}" data-title="{{ $booking->title }}" data-room-id="{{ $booking->room_id }}" data-organization="{{ $booking->organization }}" data-date="{{ \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d') }}" data-start="{{ substr((string)$booking->start_time,0,5) }}" data-end="{{ substr((string)$booking->end_time,0,5) }}" data-status="{{ $booking->status }}">
                <span>{{ substr((string)$booking->start_time,0,5) }}–{{ substr((string)$booking->end_time,0,5) }}</span><strong>{{ $booking->title }}</strong><small>{{ $booking->room->name ?? 'Ruangan' }} · {{ $booking->organization ?? 'Umum' }}</small><em class="status-{{ $booking->status }}">{{ $booking->status === 'approved' ? 'Disetujui' : ($booking->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}</em>
            </button>
        @empty
            <div class="gc-empty"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg><strong>Belum ada jadwal</strong><p>Belum ada kegiatan pada tanggal ini.</p></div>
        @endforelse
    </div>
</section>

<style>
.admin-schedule-page{padding-top:28px}
.schedule-page-header,.schedule-toolbar,.schedule-calendar-heading,.schedule-day-panel-heading{display:flex;align-items:center;justify-content:space-between;gap:18px}
.schedule-page-header{margin-bottom:22px}.schedule-page-header h1{font-size:25px;margin:10px 0 5px;color:#182230}.schedule-page-header p,.schedule-calendar-heading p,.schedule-day-panel-heading p{margin:0;color:#667085;font-size:13px}.admin-breadcrumb{display:flex;gap:9px;color:#98a2b3;font-size:12px}.admin-breadcrumb a{color:#667085;text-decoration:none}
.schedule-primary-button{border:0;border-radius:9px;background:#1557bd;color:#fff;padding:12px 17px;font-weight:600;cursor:pointer;box-shadow:0 3px 8px #1557bd22}.schedule-summary-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:20px}.schedule-summary-card{display:flex;align-items:center;gap:13px;background:#fff;border:1px solid #e8edf4;border-radius:12px;padding:17px;min-height:105px}.schedule-summary-icon{width:39px;height:39px;display:grid;place-items:center;border-radius:10px;font-size:20px}.schedule-summary-icon.blue{background:#edf4ff;color:#2563eb}.schedule-summary-icon.green{background:#eaf8f0;color:#159455}.schedule-summary-icon.orange{background:#fff5e8;color:#d97706}.schedule-summary-icon.purple{background:#f4efff;color:#805ad5}.schedule-summary-card div{display:grid;gap:3px}.schedule-summary-card small{font-size:12px;color:#667085}.schedule-summary-card strong{font-size:23px;color:#182230}.schedule-summary-card span:last-child{font-size:11px;color:#98a2b3}
.schedule-toolbar{padding:15px 18px;background:#fff;border:1px solid #e8edf4;border-radius:12px;margin-bottom:16px}.schedule-filter-form{display:flex;align-items:center;gap:12px}.schedule-filter-form label{font-size:12px;color:#667085;font-weight:600}.schedule-filter-form select{min-width:190px;padding:9px 12px;border:1px solid #d0d5dd;border-radius:8px;background:#fff;color:#344054}.schedule-month-navigation{display:flex;align-items:center;gap:13px}.schedule-month-navigation>a:not(.schedule-today-link){width:30px;height:30px;display:grid;place-items:center;border:1px solid #e4e7ec;border-radius:7px;text-decoration:none;color:#475467;font-size:20px}.schedule-month-navigation strong{min-width:120px;text-align:center;color:#344054}.schedule-today-link,.schedule-text-button{color:#1557bd;text-decoration:none;font-weight:600;font-size:12px}
.schedule-calendar-panel,.schedule-day-panel{background:#fff;border:1px solid #e8edf4;border-radius:12px;margin-bottom:17px;overflow:hidden}.schedule-calendar-heading,.schedule-day-panel-heading{padding:18px 20px;border-bottom:1px solid #edf0f4}.schedule-calendar-heading h2,.schedule-day-panel-heading h2{font-size:15px;color:#182230;margin:0 0 5px}.schedule-legend{display:flex;gap:14px;flex-wrap:wrap}.schedule-legend span{font-size:11px;color:#667085;display:flex;align-items:center;gap:6px}.schedule-legend i{width:8px;height:8px;border-radius:50%;display:inline-block}.schedule-legend i.approved{background:#16a36a}.schedule-legend i.pending{background:#e9a23b}.schedule-legend i.rejected{background:#e05252}
.schedule-calendar-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr))}.schedule-weekday{text-align:center;padding:12px 5px;background:#f8fafc;color:#667085;font-size:11px;font-weight:700;border-bottom:1px solid #edf0f4}.schedule-calendar-day{min-height:122px;padding:9px;border-right:1px solid #edf0f4;border-bottom:1px solid #edf0f4;position:relative;min-width:0}.schedule-calendar-day:nth-child(7n){border-right:0}.schedule-calendar-day.is-outside{background:#fafbfc}.schedule-calendar-day.is-outside .schedule-day-number{color:#b8c0cc}.schedule-calendar-day.is-selected{background:#f5f8ff;box-shadow:inset 0 0 0 1px #9bbcf4}.schedule-day-number{display:inline-grid;place-items:center;width:25px;height:25px;text-decoration:none;color:#344054;font-size:12px;border-radius:50%}.schedule-calendar-day.is-today .schedule-day-number{background:#1557bd;color:#fff}.schedule-day-events{display:grid;gap:4px;margin-top:5px}.schedule-event{width:100%;border:0;border-left:3px solid #16a36a;border-radius:4px;background:#eaf8f0;color:#176b48;padding:5px 6px;text-align:left;font-size:10px;line-height:1.35;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;cursor:pointer}.schedule-event.status-pending{border-left-color:#e9a23b;background:#fff5e8;color:#995c0a}.schedule-event.status-rejected{border-left-color:#e05252;background:#fff0f0;color:#a83232}.schedule-more-events{font-size:10px;color:#667085}.schedule-add-day{position:absolute;right:7px;top:10px;border:0;background:transparent;color:#98a2b3;cursor:pointer;opacity:0}.schedule-calendar-day:hover .schedule-add-day{opacity:1}.schedule-calendar-empty{grid-column:1/-1;padding:35px;text-align:center;color:#667085}
.schedule-text-button{border:0;background:transparent;cursor:pointer}.schedule-list-item{width:100%;display:flex;align-items:center;gap:16px;padding:14px 20px;border:0;border-bottom:1px solid #edf0f4;background:#fff;text-align:left;cursor:pointer}.schedule-list-item:hover{background:#fafcff}.schedule-list-time{width:105px;color:#475467;font-size:12px;font-weight:600}.schedule-list-main{flex:1;display:grid;gap:4px}.schedule-list-main strong{font-size:13px;color:#344054}.schedule-list-main small{font-size:11px;color:#667085}.schedule-status{font-size:10px;padding:5px 9px;border-radius:20px;background:#eaf8f0;color:#16794f}.schedule-status.status-pending{background:#fff5e8;color:#a5670c}.schedule-status.status-rejected{background:#fff0f0;color:#b33a3a}.schedule-list-arrow{font-size:20px;color:#98a2b3}.schedule-empty-state{padding:35px;text-align:center;display:grid;justify-items:center;gap:7px;color:#667085}.schedule-empty-state>span{font-size:27px;color:#98a2b3}.schedule-empty-state strong{font-size:13px;color:#344054}.schedule-empty-state p{font-size:12px;margin:0}
.schedule-modal{position:fixed;inset:0;background:#10182880;display:none;align-items:center;justify-content:center;padding:20px;z-index:1000}.schedule-modal.show{display:flex}.schedule-modal-card{width:min(100%,520px);background:#fff;border-radius:14px;padding:23px;box-shadow:0 20px 50px #10182830}.schedule-modal-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}.schedule-modal-header h2{font-size:18px;margin:0;color:#182230}.schedule-modal-close{border:0;background:transparent;font-size:25px;color:#667085;cursor:pointer}.schedule-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:13px}.schedule-form-field{display:grid;gap:6px}.schedule-form-field.full{grid-column:1/-1}.schedule-form-field label{font-size:12px;font-weight:600;color:#475467}.schedule-form-field input,.schedule-form-field select{width:100%;padding:10px 11px;border:1px solid #d0d5dd;border-radius:8px;font:inherit;font-size:13px}.schedule-modal-actions{display:flex;justify-content:flex-end;gap:9px;margin-top:20px}.schedule-cancel-button{padding:10px 15px;border:1px solid #d0d5dd;background:#fff;color:#475467;border-radius:8px;cursor:pointer}.schedule-save-button{padding:10px 16px;border:0;background:#1557bd;color:#fff;border-radius:8px;font-weight:600;cursor:pointer}
@media(max-width:900px){.schedule-summary-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.schedule-calendar-day{min-height:100px;padding:6px}.schedule-event{font-size:9px}}
@media(max-width:600px){.schedule-page-header,.schedule-toolbar,.schedule-calendar-heading,.schedule-day-panel-heading{align-items:flex-start;flex-direction:column}.schedule-summary-grid{grid-template-columns:1fr 1fr;gap:8px}.schedule-summary-card{padding:11px;gap:8px}.schedule-summary-card strong{font-size:19px}.schedule-filter-form{width:100%;align-items:flex-start;flex-direction:column}.schedule-filter-form select{width:100%}.schedule-month-navigation{width:100%;justify-content:space-between}.schedule-calendar-day{min-height:78px;padding:4px}.schedule-day-events{gap:2px}.schedule-event{padding:3px;font-size:8px}.schedule-add-day{display:none}.schedule-list-item{padding:12px;gap:8px}.schedule-list-time{width:78px;font-size:10px}.schedule-status{display:none}.schedule-form-grid{grid-template-columns:1fr}.schedule-form-field.full{grid-column:auto}}
</style>

<div class="schedule-modal" id="scheduleModal" aria-hidden="true">
    <div class="schedule-modal-card" role="dialog" aria-modal="true" aria-labelledby="scheduleModalTitle">
        <div class="schedule-modal-header">
            <h2 id="scheduleModalTitle">Tambah Jadwal</h2>
            <button type="button" class="schedule-modal-close" id="closeScheduleModal" aria-label="Tutup">×</button>
        </div>
        <form id="scheduleForm" method="POST" action="{{ route('admin.schedule.store') }}">
            @csrf
            <input type="hidden" name="_method" id="scheduleMethod" value="POST">
            <div class="schedule-form-grid">
                <div class="schedule-form-field full">
                    <label for="scheduleTitle">Nama Kegiatan</label>
                    <input type="text" name="title" id="scheduleTitle" maxlength="255" required placeholder="Masukkan nama kegiatan">
                </div>
                <div class="schedule-form-field">
                    <label for="scheduleRoom">Ruangan</label>
                    <select name="room_id" id="scheduleRoom" required>
                        <option value="">Pilih ruangan</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="schedule-form-field">
                    <label for="scheduleOrganization">Penyelenggara</label>
                    <input type="text" name="organization" id="scheduleOrganization" maxlength="255" placeholder="Nama penyelenggara">
                </div>
                <div class="schedule-form-field">
                    <label for="scheduleDate">Tanggal</label>
                    <input type="date" name="booking_date" id="scheduleDate" required>
                </div>
                <div class="schedule-form-field">
                    <label for="scheduleStatus">Status</label>
                    <select name="status" id="scheduleStatus">
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>
                <div class="schedule-form-field">
                    <label for="scheduleStart">Waktu Mulai</label>
                    <input type="time" name="start_time" id="scheduleStart" required>
                </div>
                <div class="schedule-form-field">
                    <label for="scheduleEnd">Waktu Selesai</label>
                    <input type="time" name="end_time" id="scheduleEnd" required>
                </div>
            </div>
            <div class="schedule-modal-actions">
                <button type="button" class="schedule-cancel-button" id="cancelScheduleModal">Batal</button>
                <button type="submit" class="schedule-save-button">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>


    </main>
</div>

<!-- ================= ACCOUNT MODAL ================= -->
<div class="admin-modal-overlay" id="adminAccountModal">
    <div class="admin-account-modal">
        <button type="button" class="admin-modal-x" id="closeAdminAccountModal">×</button>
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

<!-- ADMIN JAVASCRIPT -->
<script src="{{ asset('js/admin-schedule.js') }}" defer></script>
</body>
</html>
