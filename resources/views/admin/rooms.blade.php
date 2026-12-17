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
    <link rel="stylesheet" href="{{ asset('css/rooms.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-rooms.css') }}">
    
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
            <a href="{{ route('admin.schedule.index') }}" class="menu-item">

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
            <a href="{{ route('rooms.index') }}" class="menu-item active">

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

<section class="dashboard-body admin-dashboard-body admin-rooms-page">
    @if(session('success')) <div class="admin-alert admin-alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="admin-alert admin-alert-error">{{ session('error') }}</div> @endif
    @if($errors->any()) <div class="admin-alert admin-alert-error">{{ $errors->first() }}</div> @endif

    <div class="schedule-page-header admin-room-page-header">
            <div class="booking-heading">
                    <div>
                        <div class="breadcrumb">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                            <span>›</span>
                            <span>Data Ruangan</span>
                        </div>
                        <h1>Data Ruangan</h1>
                        <p>Kelola informasi, fasilitas, dan kapasitas ruangan Fakultas Teknologi Cerdas UDINUS.</p>
                    </div>
            </div>
    </div>

    <div class="admin-room-stats">
        <article class="admin-room-stat"><span>Total Ruangan</span><strong>{{ $totalRooms }}</strong><small>Ruangan terdaftar</small></article>
        <article class="admin-room-stat"><span>Total Gedung</span><strong>{{ $totalBuildings }}</strong><small>Gedung memiliki ruangan</small></article>
        <article class="admin-room-stat"><span>Kapasitas Terbesar</span><strong>{{ $largestCapacity }} <small>orang</small></strong><small>Kapasitas maksimum</small></article>
    </div>

    <section class="admin-room-panel">
        <div class="admin-room-panel-heading">
            <div><h2>Daftar Ruangan</h2><p>Informasi ruangan yang tersimpan di database RUKA.</p></div>
            <label class="admin-room-search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16 16 4 4"/></svg>
                <input type="search" id="roomSearch" placeholder="Cari nama ruangan...">
            </label>
        </div>

        <div class="admin-room-filters" aria-label="Filter daftar ruangan">
            <label> <span>Kategori</span>
                <select id="filterRoomCategory"><option value="">Semua Kategori</option></select>
            </label>
            <label> <span>Gedung</span>
                <select id="filterRoomBuilding"><option value="">Semua Gedung</option></select>
            </label>
            <label> <span>Lantai</span>
                <select id="filterRoomFloor"><option value="">Semua Lantai</option></select>
            </label>
            <button type="button" id="resetRoomFilters" class="admin-room-reset-filter">Reset Filter</button>
            <button type="button" class="schedule-primary-button admin-room-add-button" id="openCreateRoom">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Ruangan
            </button>
        </div>

        <div class="admin-room-result-count" id="roomResultCount" aria-live="polite"></div>
        <div class="admin-room-grid" id="roomList">
            @forelse($rooms as $room)
                <article class="admin-room-card"
                    data-search="{{ strtolower($room->name.' '.$room->building.' '.$room->category) }}"
                    data-category="{{ $room->category ?: 'Umum' }}"
                    data-building="{{ $room->building }}"
                    data-floor="{{ $room->floor }}">
                    <div class="admin-room-image">
                        @if($room->image)
                            <img src="{{ asset('images/'.$room->image) }}" alt="{{ $room->name }}" onerror="this.style.display='none';this.nextElementSibling.hidden=false;">
                        @endif
                        <div class="admin-room-image-placeholder" @if($room->image) hidden @endif>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5"/></svg>
                            <span>Foto ruangan belum tersedia</span>
                        </div>
                        <span class="admin-room-category">{{ $room->category ?: 'Umum' }}</span>
                    </div>
                    <div class="admin-room-card-body">
                        <div class="admin-room-title-row">
                            <h3>{{ $room->name }}</h3>
                            <span class="admin-room-capacity">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="7" r="4"/><path d="M2 21v-2a7 7 0 0 1 14 0v2M19 8v6M16 11h6"/></svg>
                                {{ $room->capacity }} orang
                            </span>
                        </div>
                        <p class="admin-room-location">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18M5 21V5l7-2v18M19 21V9l-7-2"/></svg>
                            {{ $room->building }} · Lantai {{ $room->floor }}
                        </p>
                        <div class="admin-room-facilities">
                            <span class="facility-heading">Fasilitas</span>
                            @forelse(($room->facilities ?? []) as $facility)
                                <span class="facility-chip">{{ $facility }}</span>
                            @empty
                                <span class="facility-muted">Belum ada fasilitas</span>
                            @endforelse
                        </div>
                        <div class="admin-room-card-actions">
                            <button type="button" class="room-detail-button" data-room-detail
                                data-name="{{ $room->name }}" data-category="{{ $room->category }}"
                                data-building="{{ $room->building }}" data-floor="{{ $room->floor }}"
                                data-capacity="{{ $room->capacity }}"
                                data-image="{{ $room->image ? asset('images/'.$room->image) : '' }}"
                                data-facilities="{{ json_encode($room->facilities ?? [], JSON_HEX_APOS | JSON_HEX_QUOT) }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                Lihat Detail
                            </button>
                            <button type="button" class="room-edit-button" data-edit-room
                                data-id="{{ $room->id }}" data-name="{{ $room->name }}"
                                data-building="{{ $room->building }}" data-floor="{{ $room->floor }}"
                                data-capacity="{{ $room->capacity }}" data-category="{{ $room->category }}"
                                data-facilities="{{ json_encode($room->facilities ?? [], JSON_HEX_APOS | JSON_HEX_QUOT) }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5 4 4M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2 4 20Z"/></svg>
                                Edit
                            </button>
                            <form action="{{ route('rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus {{ addslashes($room->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="room-delete-button">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M5 7l1 14h12l1-14M9 7V4h6v3"/></svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="admin-room-empty">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/></svg>
                    <strong>Belum ada data ruangan</strong>
                    <span>Tambahkan data ruangan untuk mulai mengelola fasilitas RUKA.</span>
                </div>
            @endforelse
        </div>
        <div class="admin-room-empty" id="roomSearchEmpty" hidden>
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16 16 4 4M8 11h6"/></svg>
            <strong>Ruangan tidak ditemukan</strong>
            <span>Ubah kata kunci atau filter untuk melihat ruangan lainnya.</span>
        </div>
    </section>
</section>

    </main>
</div>

<!-- MODAL TAMBAH / EDIT RUANGAN -->
<div class="admin-modal-overlay" id="roomCrudModal" aria-hidden="true">
    <div class="admin-room-modal" role="dialog" aria-modal="true" aria-labelledby="roomModalTitle">
        <div class="admin-room-modal-header">
            <div><h2 id="roomModalTitle">Tambah Ruangan</h2><p>Lengkapi informasi ruangan FTC UDINUS.</p></div>
            <button type="button" class="admin-modal-x" id="closeRoomModal" aria-label="Tutup">×</button>
        </div>
        <form id="roomCrudForm" action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="roomFormMethod" value="POST">
            <div class="admin-room-form-grid">
                <label>Nama Ruangan<input type="text" name="name" id="roomName" required maxlength="255"></label>
                <label>Kategori<input type="text" name="category" id="roomCategory" placeholder="Kelas, Laboratorium, Aula"></label>
                <label>Gedung<input type="text" name="building" id="roomBuilding" required maxlength="255"></label>
                <label>Lantai<input type="number" name="floor" id="roomFloor" min="0" required></label>
                <label>Kapasitas (orang)<input type="number" name="capacity" id="roomCapacity" min="1" required></label>
                <label class="room-image-field">Foto Ruangan<input type="file" name="image" accept="image/png,image/jpeg,image/webp"><small>JPG, PNG, WEBP. Maksimal 2 MB.</small></label>
                <div class="room-facility-fields">
                    <span>Fasilitas Ruangan</span>
                    @for($i=0;$i<5;$i++)
                        <input name="facilities[]" class="room-facility-input" placeholder="Fasilitas {{ $i+1 }}">
                    @endfor
                </div>
            </div>
            <div class="admin-room-modal-actions">
                <button type="button" class="admin-secondary-button" id="cancelRoomModal">Batal</button>
                <button type="submit" class="admin-primary-button" id="saveRoomButton">Simpan Ruangan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL DETAIL RUANGAN -->
<div class="admin-modal-overlay" id="roomDetailModal" aria-hidden="true">
    <div class="admin-room-detail-modal" role="dialog" aria-modal="true" aria-labelledby="detailRoomName">
        <button type="button" class="admin-modal-x detail-close" data-close-detail aria-label="Tutup">×</button>
        <div class="admin-room-detail-image" id="detailRoomImageWrap"><img id="detailRoomImage" src="" alt=""></div>
        <div class="admin-room-detail-content">
            <span class="admin-room-category" id="detailRoomCategory">Umum</span>
            <h2 id="detailRoomName"></h2>
            <div class="admin-room-detail-meta"><span id="detailRoomBuilding"></span><span id="detailRoomCapacity"></span></div>
            <h3>Fasilitas</h3>
            <div class="admin-room-detail-facilities" id="detailRoomFacilities"></div>
            <button type="button" class="admin-primary-button" data-close-detail>Tutup</button>
        </div>
    </div>
</div>

<!-- MODAL PENGATURAN AKUN -->
<div class="admin-modal-overlay" id="adminAccountModal" aria-hidden="true">
    <div class="admin-account-modal">
        <button type="button" class="admin-modal-x" id="closeAdminAccountModal">×</button>
        <h2>Pengaturan Akun</h2><p>Perbarui informasi akun Petugas TU.</p>
        <form action="{{ route('account.update') }}" method="POST">
            @csrf @method('PUT')
            <label>Nama Lengkap<input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required></label>
            <label>Email<input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required></label>
            <label>Password Baru<input type="password" name="password" placeholder="Kosongkan jika tidak diubah"></label>
            <label>Konfirmasi Password<input type="password" name="password_confirmation"></label>
            <div class="admin-modal-actions">
                <button type="button" class="admin-secondary-button" id="cancelAdminAccountModal">Batal</button>
                <button type="submit" class="admin-primary-button">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const crudModal = document.getElementById('roomCrudModal');
    const crudForm = document.getElementById('roomCrudForm');
    const detailModal = document.getElementById('roomDetailModal');
    const closeModal = modal => { modal?.classList.remove('show'); modal?.setAttribute('aria-hidden','true'); document.body.style.overflow=''; };
    const openModal = modal => { modal?.classList.add('show'); modal?.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden'; };
    const facilityInputs = [...document.querySelectorAll('.room-facility-input')];

    function resetRoomForm() {
        crudForm.reset();
        crudForm.action = @json(route('rooms.store'));
        document.getElementById('roomFormMethod').value = 'POST';
        document.getElementById('roomModalTitle').textContent = 'Tambah Ruangan';
    }
    document.getElementById('openCreateRoom')?.addEventListener('click', () => { resetRoomForm(); openModal(crudModal); });
    document.getElementById('closeRoomModal')?.addEventListener('click', () => closeModal(crudModal));
    document.getElementById('cancelRoomModal')?.addEventListener('click', () => closeModal(crudModal));
    crudModal?.addEventListener('click', e => { if(e.target === crudModal) closeModal(crudModal); });

    document.querySelectorAll('[data-edit-room]').forEach(button => button.addEventListener('click', () => {
        resetRoomForm();
        document.getElementById('roomModalTitle').textContent = 'Edit Ruangan';
        crudForm.action = @json(url('/ruangan')) + '/' + encodeURIComponent(button.dataset.id);
        document.getElementById('roomFormMethod').value = 'PUT';
        ['name','building','floor','capacity','category'].forEach(field => {
            const input = document.getElementById('room' + field.charAt(0).toUpperCase() + field.slice(1));
            if(input) input.value = button.dataset[field] || '';
        });
        let facilities=[]; try { facilities=JSON.parse(button.dataset.facilities || '[]'); } catch(error) {}
        facilityInputs.forEach((input,index) => input.value=facilities[index] || '');
        openModal(crudModal);
    }));

    document.querySelectorAll('[data-room-detail]').forEach(button => button.addEventListener('click', () => {
        document.getElementById('detailRoomName').textContent=button.dataset.name || '';
        document.getElementById('detailRoomCategory').textContent=button.dataset.category || 'Umum';
        document.getElementById('detailRoomBuilding').textContent=(button.dataset.building || '') + ' · Lantai ' + (button.dataset.floor || '-');
        document.getElementById('detailRoomCapacity').textContent='Kapasitas ' + (button.dataset.capacity || '0') + ' orang';
        const image=button.dataset.image || '';
        const imageWrap=document.getElementById('detailRoomImageWrap');
        imageWrap.hidden=!image;
        if(image) document.getElementById('detailRoomImage').src=image;
        let facilities=[]; try { facilities=JSON.parse(button.dataset.facilities || '[]'); } catch(error) {}
        const list=document.getElementById('detailRoomFacilities');
        list.replaceChildren();
        if(facilities.length) facilities.forEach(item => { const chip=document.createElement('span'); chip.textContent=item; list.appendChild(chip); });
        else list.textContent='Belum ada informasi fasilitas.';
        openModal(detailModal);
    }));
    detailModal?.querySelectorAll('[data-close-detail]').forEach(button => button.addEventListener('click', () => closeModal(detailModal)));
    detailModal?.addEventListener('click', e => { if(e.target===detailModal) closeModal(detailModal); });

    const roomCards = [...document.querySelectorAll('.admin-room-card')];
    const searchInput = document.getElementById('roomSearch');
    const categoryFilter = document.getElementById('filterRoomCategory');
    const buildingFilter = document.getElementById('filterRoomBuilding');
    const floorFilter = document.getElementById('filterRoomFloor');
    const emptySearchState = document.getElementById('roomSearchEmpty');
    const resultCount = document.getElementById('roomResultCount');

    function populateFilter(select, values) {
        [...new Set(values.filter(value => value !== undefined && value !== null && String(value).trim() !== ''))]
            .sort((a, b) => String(a).localeCompare(String(b), 'id', { numeric: true }))
            .forEach(value => {
                const option = document.createElement('option');
                option.value = String(value);
                option.textContent = String(value);
                select.appendChild(option);
            });
    }

    if (categoryFilter && buildingFilter && floorFilter) {
        populateFilter(categoryFilter, roomCards.map(card => card.dataset.category));
        populateFilter(buildingFilter, roomCards.map(card => card.dataset.building));
        populateFilter(floorFilter, roomCards.map(card => card.dataset.floor).map(floor => `Lantai ${floor}`));
    }

    function applyRoomFilters() {
        const term = (searchInput?.value || '').toLocaleLowerCase('id').trim();
        const selectedCategory = categoryFilter?.value || '';
        const selectedBuilding = buildingFilter?.value || '';
        const selectedFloor = floorFilter?.value || '';
        let visible = 0;

        roomCards.forEach(card => {
            const matchesSearch = (card.dataset.search || '').toLocaleLowerCase('id').includes(term);
            const matchesCategory = !selectedCategory || card.dataset.category === selectedCategory;
            const matchesBuilding = !selectedBuilding || card.dataset.building === selectedBuilding;
            const matchesFloor = !selectedFloor || `Lantai ${card.dataset.floor}` === selectedFloor;
            const show = matchesSearch && matchesCategory && matchesBuilding && matchesFloor;
            card.hidden = !show;
            if (show) visible++;
        });

        const hasActiveFilter = Boolean(term || selectedCategory || selectedBuilding || selectedFloor);
        if (emptySearchState) emptySearchState.hidden = !(roomCards.length > 0 && hasActiveFilter && visible === 0);
        if (resultCount) {
            resultCount.textContent = roomCards.length === 0
                ? ''
                : `Menampilkan ${visible} dari ${roomCards.length} ruangan`;
        }
    }

    searchInput?.addEventListener('input', applyRoomFilters);
    categoryFilter?.addEventListener('change', applyRoomFilters);
    buildingFilter?.addEventListener('change', applyRoomFilters);
    floorFilter?.addEventListener('change', applyRoomFilters);
    document.getElementById('resetRoomFilters')?.addEventListener('click', () => {
        if (searchInput) searchInput.value = '';
        if (categoryFilter) categoryFilter.value = '';
        if (buildingFilter) buildingFilter.value = '';
        if (floorFilter) floorFilter.value = '';
        applyRoomFilters();
    });
    applyRoomFilters();
    document.addEventListener('keydown', e => { if(e.key==='Escape') { closeModal(crudModal); closeModal(detailModal); } });
});
</script>
<script src="{{ asset('js/admin-schedule.js') }}" defer></script>
</body>
</html>
