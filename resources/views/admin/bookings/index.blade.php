<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pengajuan Masuk | RUKA FTC UDINUS</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-booking.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">

    <style>
        /* Footer tabel pengajuan, mengikuti referensi desain */
        .booking-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 54px;
            padding: 10px 12px;
            border-top: 1px solid #e7edf5;
            background: #fff;
        }
        .booking-table-summary {
            color: #667085;
            font-size: 12px;
            line-height: 1.5;
        }
        .booking-table-summary strong {
            color: #344054;
            font-weight: 600;
        }
        .booking-pagination {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
        }
        .booking-page-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border: 1px solid #dbe4f0;
            border-radius: 7px;
            background: #fff;
            color: #475467;
            font-size: 11px;
            line-height: 1;
            text-decoration: none;
            transition: background .15s ease, border-color .15s ease, color .15s ease;
        }
        .booking-page-button:hover:not(.is-disabled):not(.is-active) {
            border-color: #1557bd;
            color: #1557bd;
            background: #f5f8ff;
        }
        .booking-page-button.is-active {
            border-color: #1557bd;
            background: #1557bd;
            color: #fff;
        }
        .booking-page-button.is-disabled {
            color: #aab3c0;
            cursor: not-allowed;
            pointer-events: none;
            background: #fff;
        }
        .booking-page-button svg {
            width: 13px;
            height: 13px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        @media (max-width: 600px) {
            .booking-table-footer {
                align-items: flex-start;
                flex-direction: column;
            }
            .booking-pagination { align-self: flex-end; }
        }

        .booking-heading p {
            white-space: nowrap;
            max-width: none;
        }

    /* =========================================
    SPACING FIX - HALAMAN PENGAJUAN MASUK
    ========================================= */

    /* Memberi jarak dari sidebar dan tepi layar */
    .main-content.admin-main {
        min-width: 0;
    }

    .dashboard-body.admin-dashboard-body.booking-page {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        padding: 24px 28px 40px !important;
    }

    /* Header halaman */
    .booking-page-header {
        gap: 24px;
        margin-bottom: 24px !important;
    }

    /* Jarak antarkartu statistik */
    .booking-summary-grid {
        gap: 16px !important;
        margin-bottom: 18px !important;
    }

    .booking-summary-card {
        min-width: 0;
    }

    /* Panel filter */
    .booking-filter-panel {
        box-sizing: border-box;
        gap: 12px !important;
        padding: 16px !important;
        margin-bottom: 18px !important;
    }

    /* Tabel */
    .booking-table-panel {
        margin-top: 0 !important;
        overflow: hidden;
    }

    .booking-table-heading {
        padding: 16px 18px !important;
    }

    .booking-table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    /* Tablet */
    @media (max-width: 1100px) {
        .dashboard-body.admin-dashboard-body.booking-page {
            padding: 20px 20px 32px !important;
        }

        .booking-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .booking-filter-panel {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    /* Mobile */
    @media (max-width: 640px) {
        .dashboard-body.admin-dashboard-body.booking-page {
            padding: 16px 12px 28px !important;
        }

        .booking-summary-grid,
        .booking-filter-panel {
            grid-template-columns: minmax(0, 1fr);
        }

        .booking-page-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    .booking-data-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: auto;
    }

    .booking-status-column {
        min-width: 145px;
        vertical-align: middle;
    }

    .booking-status-stack {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 7px;
    }

    .booking-status-link {
        display: inline-flex;
        text-decoration: none;
    }

    .booking-status-badge,
    .return-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: fit-content;
        max-width: 100%;
        box-sizing: border-box;
        white-space: nowrap;
    }

    .booking-status-badge svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
    }

    .return-badge {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.3;
    }

    .return-not-yet {
        background: #fff5df;
        color: #b7791f;
    }

    .return-waiting {
        background: #fff5df;
        color: #b7791f;
    }

    .return-complete {
        background: #e8f8f0;
        color: #16845b;
    }

    .return-followup {
        background: #fff0ed;
        color: #d14d41;
    }

    /* DOKUMEN */

    .booking-document-column {
        min-width: 160px;
        max-width: 220px;
        vertical-align: middle;
    }

    .booking-document-link {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        max-width: 210px;
        min-width: 0;
        box-sizing: border-box;
        padding: 8px 10px;
        margin-bottom: 6px;
        border: 1px solid #e5ebf3;
        border-radius: 8px;
        background: #f8faff;
        color: #2563a8;
        text-decoration: none;
        transition: background .2s ease, border-color .2s ease;
    }

    .booking-document-link:last-child {
        margin-bottom: 0;
    }

    .booking-document-link:hover {
        background: #edf4ff;
        border-color: #b9d2f2;
    }

    .booking-document-link > svg:first-child {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .booking-document-link span {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #344054;
        font-size: 11px;
        font-weight: 600;
    }

    .booking-document-link .document-open-icon {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        color: #98a2b3;
    }

    .booking-document-empty {
        color: #98a2b3;
        font-size: 11px;
    }

    /* AKSI */

    .booking-action-column {
        min-width: 125px;
        text-align: center;
        vertical-align: middle;
    }

    .booking-action-cell {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
    }

    .booking-detail-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-width: 105px;
        min-height: 35px;
        padding: 8px 11px;
        box-sizing: border-box;
        white-space: nowrap;
        border-radius: 8px;
    }

    </style>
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
                class="menu-item active">

                <svg viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6"/>
                    <path d="M8 13h8"/>
                    <path d="M8 17h6"/>

                </svg>

                <span>Pengajuan Masuk</span>

                @if(($counts['pending'] ?? 0) > 0)
                    <b class="admin-menu-count">
                        {{ $counts['pending'] > 99 ? '99+' : $counts['pending'] }}
                    </b>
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

        <section class="dashboard-body admin-dashboard-body booking-page">


            <!-- ALERT SUCCESS -->
            @if(session('success'))

                <div class="admin-alert admin-alert-success">
                    {{ session('success') }}
                </div>

            @endif


            <!-- ALERT ERROR -->
            @if($errors->any())

                <div class="admin-alert admin-alert-error">
                    {{ $errors->first() }}
                </div>

            @endif


            <!-- PAGE HEADER -->
            <div class="booking-page-header">
                
                <div class="booking-heading">
                    <div>
                        <div class="breadcrumb">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                            <span>›</span>
                            <span>Pengajuan Masuk</span>
                        </div>
                        <h1>Pengajuan Masuk</h1>
                        <p>Daftar pengajuan peminjaman ruang yang perlu diperiksa dan diverifikasi.</p>
                    </div>
                </div>
                
                <!-- EXPORT BUTTON -->
                <button type="button"
                    class="booking-export-button"
                    id="exportBookingsButton">

                    <svg viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <path d="M12 3v12m0 0 4-4m-4 4-4-4"/>
                        <path d="M5 17v3h14v-3"/>

                    </svg>

                    Ekspor Data

                    <svg class="export-chevron"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path d="m7 10 5 5 5-5"/>

                    </svg>

                </button>

            </div>


            <!-- =================================================
                 SUMMARY CARDS
            ================================================== -->

            <div class="booking-summary-grid">


                <!-- MENUNGGU -->
                <div class="booking-summary-card summary-orange">

                    <div class="summary-card-content">

                        <span>Menunggu Persetujuan</span>

                        <strong>
                            {{ $counts['pending'] }}
                        </strong>

                        <small>
                            <i></i>
                            Perlu segera diperiksa
                        </small>

                    </div>


                    <div class="summary-icon">

                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>

                        </svg>

                    </div>

                </div>


                <!-- PENGAJUAN HARI INI -->
                <div class="booking-summary-card summary-blue">

                    <div class="summary-card-content">

                        <span>Pengajuan Hari Ini</span>

                        <strong>
                            {{ $counts['today'] }}
                        </strong>

                        <small>
                            Pengajuan baru hari ini
                        </small>

                    </div>


                    <div class="summary-icon">

                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6"/>
                            <path d="M8 13h8"/>
                            <path d="M8 17h5"/>

                        </svg>

                    </div>

                </div>


                <!-- DISETUJUI -->
                <div class="booking-summary-card summary-green">

                    <div class="summary-card-content">

                        <span>Disetujui Bulan Ini</span>

                        <strong>
                            {{ $counts['approved'] }}
                        </strong>

                        <small>
                            Pengajuan telah disetujui
                        </small>

                    </div>


                    <div class="summary-icon">

                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 2.5 2.5L16 9"/>

                        </svg>

                    </div>

                </div>


                <!-- DITOLAK -->
                <div class="booking-summary-card summary-red">

                    <div class="summary-card-content">

                        <span>Ditolak Bulan Ini</span>

                        <strong>
                            {{ $counts['rejected'] }}
                        </strong>

                        <small>
                            Pengajuan tidak disetujui
                        </small>

                    </div>


                    <div class="summary-icon">

                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <circle cx="12" cy="12" r="9"/>
                            <path d="m9 9 6 6m0-6-6 6"/>

                        </svg>

                    </div>

                </div>


            <a href="{{ route('admin.bookings.index', ['return_status' => 'verified']) }}"
            class="booking-summary-card summary-green">

                <div class="summary-card-content">
                    <span>Dikembalikan</span>

                    <strong>{{ $counts['returned'] ?? 0 }}</strong>

                    <small>
                        Pengembalian sudah dikonfirmasi TU
                    </small>
                </div>

                <div class="summary-icon">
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

            </a>


            </div>
            
            <!-- =================================================
                 FILTER PANEL
            ================================================== -->

            <form method="GET"
                action="{{ route('admin.bookings.index') }}"
                class="booking-filter-panel">


                <!-- SEARCH -->
                <div class="booking-filter-field booking-search-field">

                    <label for="bookingSearch">
                        Cari Pengajuan
                    </label>

                    <div class="booking-input-wrap">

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
                            id="bookingSearch"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Nama kegiatan, pemohon, atau ruangan...">

                    </div>

                </div>

                {{-- STATUS --}}
                <div class="booking-filter-field">
                    <label for="bookingStatus">
                        Status
                    </label>

                    <select name="status" id="bookingStatus">
                        <option value="">Semua Status</option>

                        <option value="pending"
                            @selected(request('status') === 'pending')>
                            Menunggu Persetujuan
                        </option>

                        <option value="approved"
                            @selected(request('status') === 'approved')>
                            Disetujui
                        </option>

                        <option value="rejected"
                            @selected(request('status') === 'rejected')>
                            Ditolak
                        </option>

                        <option value="cancelled"
                            @selected(request('status') === 'cancelled')>
                            Dibatalkan
                        </option>

                        <option value="returned"
                            @selected(request('return_status') === 'verified')>
                            Dikembalikan
                        </option>
                    </select>
                </div>


                <!-- ACTIVITY TYPE -->
                <div class="booking-filter-field">

                    <label for="bookingType">
                        Jenis Kegiatan
                    </label>

                    <select name="activity_type" id="bookingType">

                        <option value="">Semua Jenis</option>

                        @foreach($activityTypes as $type)

                            <option value="{{ $type }}"
                                @selected(request('activity_type') === $type)>

                                {{ $type }}

                            </option>

                        @endforeach

                    </select>

                </div>


                <!-- DATE FROM -->
                <div class="booking-filter-field booking-date-field">

                    <label for="dateFrom">
                        Tanggal Mulai
                    </label>

                    <input type="date"
                        id="dateFrom"
                        name="date_from"
                        value="{{ request('date_from') }}">

                </div>


                <!-- DATE TO -->
                <div class="booking-filter-field booking-date-field">

                    <label for="dateTo">
                        Tanggal Akhir
                    </label>

                    <input type="date"
                        id="dateTo"
                        name="date_to"
                        value="{{ request('date_to') }}">

                </div>


                <!-- FILTER BUTTON -->
                <div class="booking-filter-actions">

                    <button type="submit"
                        class="booking-filter-submit">

                        Terapkan

                    </button>


                    <a href="{{ route('admin.bookings.index') }}"
                        class="booking-filter-reset">

                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M3 12a9 9 0 1 0 2.6-6.4L3 8"/>
                            <path d="M3 3v5h5"/>

                        </svg>

                        Reset

                    </a>

                </div>

            </form>


            <!-- =================================================
                 BOOKING TABLE
            ================================================== -->

            <section class="admin-panel booking-table-panel">


                <!-- TABLE HEADER -->
                <div class="booking-table-heading">

                    <div class="booking-table-title">

                        <h2>
                            Daftar Permohonan Peminjaman Ruang
                        </h2>

                        <span class="booking-active-count">
                            {{ $counts['pending'] }} Antrean Aktif
                        </span>

                    </div>


                    <div class="booking-table-tools">

                        <span id="selectedBookingCount">
                            0 terpilih
                        </span>


                        <label for="bookingSort">

                            <svg viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8">

                                <path d="M4 6h16"/>
                                <path d="M7 12h10"/>
                                <path d="M10 18h4"/>

                            </svg>

                            <select id="bookingSort">

                                <option value="newest">
                                    Urutkan: Terbaru
                                </option>

                                <option value="oldest">
                                    Urutkan: Terlama
                                </option>

                            </select>

                        </label>

                    </div>

                </div>


                <!-- TABLE -->
                <div class="booking-table-scroll">

                    <table class="booking-data-table"
                        id="bookingDataTable">


                        <!-- TABLE HEAD -->
                        <thead>

                            <tr>

                                <th class="check-column">
                                    <input type="checkbox"
                                        id="selectAllBookings"
                                        aria-label="Pilih semua pengajuan">
                                </th>

                                <th>No.</th>

                                <th>
                                    Nama Kegiatan &amp; No. Referensi
                                </th>

                                <th>Pemohon</th>

                                <th>Ruangan</th>

                                <th>Tanggal &amp; Waktu</th>

                                <th>Jenis Kegiatan</th>

                                <th>Status</th>

                                <th>Surat (Dokumen)</th>

                                <th>Aksi</th>

                            </tr>

                        </thead>


                        <!-- TABLE BODY -->
                        <tbody>

                            @forelse($bookings as $booking)

                                @php
                                    $activityType = $booking->activity_type ?? 'Lainnya';

                                    $statusLabel = [
                                        'pending' => 'Menunggu',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        'cancelled' => 'Dibatalkan',
                                    ][$booking->status] ?? ucfirst($booking->status ?? 'Tidak diketahui');

                                    $bookingDate = $booking->booking_date
                                        ? \Carbon\Carbon::parse($booking->booking_date)
                                        : null;

                                    $startTime = $booking->start_time
                                        ? substr((string) $booking->start_time, 0, 5)
                                        : '--:--';

                                    $endTime = $booking->end_time
                                        ? substr((string) $booking->end_time, 0, 5)
                                        : '--:--';

                                    $documentCount = isset($booking->documents)
                                        ? $booking->documents->count()
                                        : 0;

                                    $applicantName = $booking->user->name
                                        ?? $booking->organization
                                        ?? 'Pemohon';

                                    $applicantIdentity = $booking->user->nim
                                        ?? $booking->user->email
                                        ?? '';

                                    $referenceYear = $booking->created_at
                                        ? $booking->created_at->format('Y')
                                        : now()->format('Y');
                                @endphp


                                <tr data-created="{{ $booking->created_at?->timestamp ?? 0 }}">


                                    <!-- CHECKBOX -->
                                    <td class="check-column">

                                        <input type="checkbox"
                                            class="booking-row-checkbox"
                                            value="{{ $booking->id }}"
                                            aria-label="Pilih {{ $booking->title }}">

                                    </td>


                                    <!-- NUMBER -->
                                    <td>
                                        {{ $bookings->firstItem() + $loop->index }}
                                    </td>


                                    <!-- BOOKING NAME -->
                                    <td class="booking-name-cell">

                                        <strong>
                                            {{ $booking->title ?? 'Tanpa Judul' }}
                                        </strong>

                                        <small>
                                            Ref: FTC-{{ $referenceYear }}-{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}
                                        </small>

                                    </td>


                                    <!-- APPLICANT -->
                                    <td class="booking-applicant-cell">

                                        <strong>
                                            {{ $applicantName }}
                                        </strong>

                                        <small>
                                            {{ $applicantIdentity }}
                                        </small>

                                    </td>


                                    <!-- ROOM -->
                                    <td class="booking-room-cell">

                                        <span class="booking-room-icon">

                                            <svg viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round">

                                                <path d="M4 21V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16"/>
                                                <path d="M2 21h20"/>
                                                <path d="M9 21v-5h6v5"/>
                                                <path d="M9 7h.01"/>
                                                <path d="M15 7h.01"/>
                                                <path d="M9 11h.01"/>
                                                <path d="M15 11h.01"/>

                                            </svg>

                                        </span>

                                        {{ $booking->room->name ?? '-' }}

                                    </td>


                                    <!-- DATE AND TIME -->
                                    <td class="booking-date-cell">

                                        <strong>

                                            {{ $bookingDate
                                                ? $bookingDate->translatedFormat('d M Y')
                                                : '-' }}

                                        </strong>

                                        <small>
                                            {{ $startTime }}–{{ $endTime }} WIB
                                        </small>

                                    </td>


                                    <!-- ACTIVITY TYPE -->
                                    <td>

                                        <span class="booking-type-badge
                                            {{ strtolower(str_replace(' ', '-', $activityType)) }}">

                                            {{ $activityType }}

                                        </span>

                                    </td>

                                    {{-- STATUS --}}
                                    <td class="booking-status-column">
                                        <div class="booking-status-stack">
                                            <a href="{{ route('admin.bookings.show', $booking) }}"
                                            class="booking-status-link"
                                            title="Lihat detail pengajuan">

                                                <span class="booking-status-badge status-{{ $booking->status }}">
                                                    @if($booking->status === 'approved')
                                                        <svg viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path d="m5 12 4 4L19 6"/>
                                                        </svg>
                                                    @elseif($booking->status === 'rejected')
                                                        <svg viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path d="m7 7 10 10M17 7 7 17"/>
                                                        </svg>
                                                    @else
                                                        <svg viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <circle cx="12" cy="12" r="9"/>
                                                            <path d="M12 7v5l3 2"/>
                                                        </svg>
                                                    @endif

                                                    {{ $statusLabel }}
                                                </span>
                                            </a>

                                            @if($booking->status === 'approved')
                                                @php
                                                    $returnStatus = $booking->returnRecord?->status;
                                                @endphp

                                                @if(!$returnStatus)
                                                    <span class="return-badge return-not-yet">
                                                        Belum dikembalikan
                                                    </span>
                                                @elseif($returnStatus === 'submitted')
                                                    <span class="return-badge return-waiting">
                                                        Menunggu verifikasi
                                                    </span>
                                                @elseif($returnStatus === 'verified')
                                                    <span class="return-badge return-complete">
                                                        Pengembalian selesai
                                                    </span>
                                                @elseif($returnStatus === 'needs_followup')
                                                    <span class="return-badge return-followup">
                                                        Perlu tindak lanjut
                                                    </span>
                                                @endif
                                            @endif
                                        </div>
                                    </td>

                                    {{-- SURAT / DOKUMEN --}}
                                    <td class="booking-document-column">
                                        @forelse($booking->documents as $document)
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($document->file_path) }}"
                                            class="booking-document-link"
                                            target="_blank"
                                            rel="noopener"
                                            title="Buka {{ $document->original_name }}">

                                                <svg viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                    <path d="M14 2v6h6"/>
                                                    <path d="M8 13h8M8 17h5"/>
                                                </svg>

                                                <span>{{ $document->original_name }}</span>

                                                <svg class="document-open-icon"
                                                    viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M14 3h7v7"/>
                                                    <path d="M10 14 21 3"/>
                                                    <path d="M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/>
                                                </svg>
                                            </a>
                                        @empty
                                            <span class="booking-document-empty">Tidak ada dokumen</span>
                                        @endforelse
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="booking-action-column">
                                        <div class="booking-action-cell">
                                            <a href="{{ route('admin.bookings.show', $booking) }}"
                                            class="booking-detail-button">

                                                Lihat Detail

                                                <svg viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M5 12h14m-6-6 6 6-6 6"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td colspan="10"
                                        class="booking-empty-cell">

                                        <svg viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round">

                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                            <path d="M14 2v6h6"/>
                                            <path d="M8 13h8"/>
                                            <path d="M8 17h5"/>

                                        </svg>

                                        <strong>
                                            Tidak ada pengajuan
                                        </strong>

                                        <span>
                                            Belum ada pengajuan yang sesuai dengan filter.
                                        </span>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- FOOTER TABEL: INFORMASI JUMLAH DATA + PAGINATION -->
                <div class="booking-table-footer">
                    <div class="booking-table-summary">
                        Menampilkan
                        <strong>{{ $bookings->firstItem() ?? 0 }}–{{ $bookings->lastItem() ?? 0 }}</strong>
                        dari
                        <strong>{{ $bookings->total() }}</strong>
                        pengajuan
                    </div>

                    @if ($bookings->lastPage() > 1)
                        <nav class="booking-pagination" aria-label="Navigasi halaman pengajuan">
                            <a class="booking-page-button {{ $bookings->onFirstPage() ? 'is-disabled' : '' }}"
                               href="{{ $bookings->previousPageUrl() ?? '#' }}"
                               aria-label="Halaman sebelumnya"
                               @if ($bookings->onFirstPage()) aria-disabled="true" tabindex="-1" @endif>
                                <svg viewBox="0 0 20 20" aria-hidden="true"><path d="m12 4-6 6 6 6" /></svg>
                            </a>

                            @php
                                $startPage = max(1, $bookings->currentPage() - 2);
                                $endPage = min($bookings->lastPage(), $bookings->currentPage() + 2);
                            @endphp

                            @foreach (range($startPage, $endPage) as $page)
                                <a class="booking-page-button {{ $bookings->currentPage() === $page ? 'is-active' : '' }}"
                                   href="{{ $bookings->url($page) }}"
                                   @if ($bookings->currentPage() === $page) aria-current="page" @endif>
                                    {{ $page }}
                                </a>
                            @endforeach

                            <a class="booking-page-button {{ $bookings->hasMorePages() ? '' : 'is-disabled' }}"
                               href="{{ $bookings->nextPageUrl() ?? '#' }}"
                               aria-label="Halaman berikutnya"
                               @if (!$bookings->hasMorePages()) aria-disabled="true" tabindex="-1" @endif>
                                <svg viewBox="0 0 20 20" aria-hidden="true"><path d="m8 4 6 6-6 6" /></svg>
                            </a>
                        </nav>
                    @endif
                </div>

            </section>

        </section>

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

<!-- =====================================================
     JAVASCRIPT
====================================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // =====================================================
    // TOPBAR: DROPDOWN NOTIFIKASI DAN PROFIL
    // Hanya script ini yang mengatur interaksi topbar halaman ini.
    // =====================================================

    const notificationButton = document.getElementById('adminNotificationButton');
    const notificationPanel = document.getElementById('adminNotificationPanel');
    const profileButton = document.getElementById('adminProfileButton');
    const profilePanel = document.getElementById('adminProfilePanel');

    function closeDropdowns() {
        notificationPanel?.classList.remove('show');
        profilePanel?.classList.remove('show');
        notificationButton?.setAttribute('aria-expanded', 'false');
        profileButton?.setAttribute('aria-expanded', 'false');
    }

    function toggleDropdown(button, panel, otherButton, otherPanel) {
        if (!button || !panel) return;

        const shouldOpen = !panel.classList.contains('show');
        otherPanel?.classList.remove('show');
        otherButton?.setAttribute('aria-expanded', 'false');
        panel.classList.toggle('show', shouldOpen);
        button.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
    }

    notificationButton?.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        toggleDropdown(notificationButton, notificationPanel, profileButton, profilePanel);
    });

    profileButton?.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        toggleDropdown(profileButton, profilePanel, notificationButton, notificationPanel);
    });

    notificationPanel?.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    profilePanel?.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.dropdown-wrapper')) closeDropdowns();
    });

    // =====================================================
    // MODAL PENGATURAN AKUN
    // =====================================================

    const accountModal = document.getElementById('adminAccountModal');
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
            console.error('RUKA: elemen #adminAccountModal tidak ditemukan.');
            return;
        }

        closeDropdowns();
        accountModal.classList.add('show');
        accountModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeAccountModal() {
        if (!accountModal) return;
        accountModal.classList.remove('show');
        accountModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    openAccountButtons.forEach(function (button) {
        button?.addEventListener('click', openAccountModal);
    });

    closeAccountButtons.forEach(function (button) {
        button?.addEventListener('click', function (event) {
            event.preventDefault();
            closeAccountModal();
        });
    });

    accountModal?.addEventListener('click', function (event) {
        if (event.target === accountModal) closeAccountModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDropdowns();
            closeAccountModal();
        }
    });

    // =====================================================
    // CHECKBOX PILIH SEMUA
    // =====================================================

    const selectAll = document.getElementById('selectAllBookings');
    const rowCheckboxes = Array.from(document.querySelectorAll('.booking-row-checkbox'));
    const selectedCount = document.getElementById('selectedBookingCount');

    function updateSelectedCount() {
        const checkedCount = rowCheckboxes.filter(checkbox => checkbox.checked).length;

        if (selectedCount) selectedCount.textContent = checkedCount + ' terpilih';

        if (selectAll) {
            selectAll.checked = rowCheckboxes.length > 0 && checkedCount === rowCheckboxes.length;
            selectAll.indeterminate = checkedCount > 0 && checkedCount < rowCheckboxes.length;
        }
    }

    selectAll?.addEventListener('change', function () {
        rowCheckboxes.forEach(checkbox => { checkbox.checked = this.checked; });
        updateSelectedCount();
    });

    rowCheckboxes.forEach(checkbox => checkbox.addEventListener('change', updateSelectedCount));

    // =====================================================
    // PENGURUTAN TABEL
    // =====================================================

    const sortSelect = document.getElementById('bookingSort');
    const tableBody = document.querySelector('#bookingDataTable tbody');

    if (sortSelect && tableBody) {
        const originalRows = Array.from(tableBody.querySelectorAll('tr'))
            .filter(row => row.querySelector('.booking-row-checkbox'));

        sortSelect.addEventListener('change', function () {
            const rows = [...originalRows];
            if (this.value === 'oldest') rows.reverse();
            rows.forEach(row => tableBody.appendChild(row));
        });
    }

    // =====================================================
    // EXPORT CSV
    // =====================================================

    const exportButton = document.getElementById('exportBookingsButton');

    exportButton?.addEventListener('click', function () {
        const table = document.getElementById('bookingDataTable');
        if (!table) return;

        const rows = Array.from(table.querySelectorAll('tr'));
        const csv = rows.map(row => {
            const cells = Array.from(row.querySelectorAll('th, td'))
                .filter(cell => !cell.classList.contains('check-column'));
            const exportCells = cells.slice(0, -1);

            return exportCells.map(cell => {
                const value = cell.innerText.replace(/\s+/g, ' ').trim();
                return '"' + value.replace(/"/g, '""') + '"';
            }).join(',');
        }).join('\n');

        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'data-pengajuan-ruka.csv';
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
    });

    // =====================================================
    // PENCARIAN TABEL DARI KOLOM SEARCH TOPBAR
    // =====================================================

    const globalSearch = document.getElementById('adminGlobalSearch');

    globalSearch?.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        document.querySelectorAll('#bookingDataTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });

    console.log('RUKA Pengajuan Masuk: seluruh interaksi berhasil diinisialisasi.');
});
</script>


</body>
</html>
