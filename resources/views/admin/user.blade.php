
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Kelola Pengguna | RUKA FTC UDINUS</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-users.css') }}">
</head>

<body>
<div class="app-layout">

    <!-- SIDEBAR ADMIN -->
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
            <a href="{{ route('dashboard') }}"
                class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.bookings.index') }}"
                class="menu-item {{ request()->routeIs('admin.bookings.index', 'admin.bookings.show') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6M8 13h8M8 17h5"/>
                </svg>
                <span>Pengajuan Masuk</span>
                @if(($menunggu ?? 0) > 0)
                    <span class="admin-menu-count">
                        {{ $menunggu > 99 ? '99+' : $menunggu }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.schedule.index') }}"
                class="menu-item {{ request()->routeIs('admin.schedule.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                    <path d="M8 14h.01M12 14h.01M16 14h.01M8 17h.01"/>
                </svg>
                <span>Jadwal Ruangan</span>
            </a>

            <a href="{{ route('rooms.index') }}"
                class="menu-item {{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18M5 21V5l7-2v18M19 21V9l-7-2"/>
                    <path d="M9 8h.01M9 12h.01M9 16h.01"/>
                </svg>
                <span>Data Ruangan</span>
            </a>

            <a href="{{ route('admin.bookings.reports') }}"
                class="menu-item {{ request()->routeIs('admin.bookings.reports*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3v18h18M7 14l4-4 3 3 6-8"/>
                </svg>
                <span>Laporan</span>
            </a>
        </nav>

        <div class="admin-menu-label admin-menu-label-spaced">ADMINISTRASI</div>

        <nav class="menu admin-menu">
            <a href="{{ route('admin.users.index') }}"
                class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                    <path d="M16 3.5a4 4 0 0 1 0 7.5M18 15a5 5 0 0 1 3 4.5V21"/>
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

    <!-- MAIN -->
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

                <!-- NOTIFIKASI -->
                <div class="dropdown-wrapper">
                    <button type="button" class="notification"
                        id="adminNotificationButton" aria-label="Notifikasi">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>

                        @if(($notifikasiBelumDibaca ?? 0) > 0)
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
                                <div class="admin-notification-empty">
                                    Belum ada notifikasi.
                                </div>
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

                <!-- PROFIL -->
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
                            fill="none" stroke="currentColor" stroke-width="1.8">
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
                            <button type="submit"
                                class="profile-menu-item logout-item">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <section class="dashboard-body admin-dashboard-body user-content">

            <!-- HEADER HALAMAN -->
            <div class="user-page-header">
                <div class="user-heading-content">
                    <div class="user-breadcrumb">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                        <span class="current">Pengguna</span>
                    </div>

                    <h1>Kelola Pengguna</h1>
                    <p>
                        Kelola data pengguna yang terdaftar dan atur hak akses
                        berdasarkan peran di lingkungan Fakultas Teknologi Cerdas.
                    </p>
                </div>

                <div class="user-header-info">
                    <div class="user-header-info-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                            <path d="M16 3.5a4 4 0 0 1 0 7.5"/>
                        </svg>
                    </div>
                    <div>
                        <strong>Manajemen Pengguna</strong>
                        <span>Akses Admin TU</span>
                        <p>Pengaturan data dan hak akses akun pengguna.</p>
                    </div>
                </div>
            </div>

            <!-- ALERT -->
            @if(session('success'))
                <div class="user-alert user-alert-success">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="user-alert user-alert-error">
                    <div>
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- STATISTIK -->
            <div class="user-stats-grid">

                <div class="user-stat-card">
                    <div class="user-stat-top">
                        <span>Total Pengguna</span>
                        <div class="user-stat-icon blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M3 21v-2a6 6 0 0 1 12 0v2M16 3.5a4 4 0 0 1 0 7.5"/>
                            </svg>
                        </div>
                    </div>
                    <h2>{{ number_format($totalUsers, 0, ',', '.') }}</h2>
                    <small>Seluruh akun terdaftar</small>
                </div>

                <div class="user-stat-card">
                    <div class="user-stat-top">
                        <span>Mahasiswa</span>
                        <div class="user-stat-icon purple">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m2 9 10-5 10 5-10 5L2 9Z"/>
                                <path d="M6 11v5c3.5 3 8.5 3 12 0v-5M22 9v6"/>
                            </svg>
                        </div>
                    </div>
                    <h2>{{ number_format($totalMahasiswa, 0, ',', '.') }}</h2>
                    <small>Akun mahasiswa</small>
                </div>

                <div class="user-stat-card">
                    <div class="user-stat-top">
                        <span>Organisasi Mahasiswa</span>
                        <div class="user-stat-icon orange">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="3"/>
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2M4 5a3 3 0 0 0 0 6M20 5a3 3 0 0 1 0 6"/>
                            </svg>
                        </div>
                    </div>
                    <h2>{{ number_format($totalOrmawa, 0, ',', '.') }}</h2>
                    <small>Akun organisasi mahasiswa</small>
                </div>

                <div class="user-stat-card">
                    <div class="user-stat-top">
                        <span>Admin TU</span>
                        <div class="user-stat-icon green">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3 20 6v5c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-3Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>
                    </div>
                    <h2>{{ number_format($totalAdmin, 0, ',', '.') }}</h2>
                    <small>Akun administrator</small>
                </div>
            </div>

            <!-- DAFTAR PENGGUNA -->
            <section class="user-panel">

                <div class="user-panel-heading">
                    <div>
                        <h3>Daftar Pengguna</h3>
                        <p>Informasi seluruh akun yang terdaftar pada sistem RUKA.</p>
                    </div>
                    <span class="user-total-badge">
                        {{ $users->total() }} Pengguna
                    </span>
                </div>

                <!-- FILTER -->
                <form action="{{ route('admin.users.index') }}" method="GET"
                    class="user-filter-form">

                    <div class="user-search-field">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 4 4"/>
                        </svg>
                        <input type="search" name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama, NIM, atau email pengguna...">
                    </div>

                    <div class="user-role-filter">
                        <select name="role">
                            <option value="">Semua Role</option>
                            <option value="mahasiswa" @selected(request('role') === 'mahasiswa')>
                                Mahasiswa
                            </option>
                            <option value="ormawa" @selected(request('role') === 'ormawa')>
                                Organisasi Mahasiswa
                            </option>
                            <option value="admin_tu" @selected(request('role') === 'admin_tu')>
                                Admin TU
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="user-filter-button">
                        Terapkan Filter
                    </button>

                    @if(request()->filled('search') || request()->filled('role'))
                        <a href="{{ route('admin.users.index') }}"
                            class="user-reset-button">Reset</a>
                    @endif
                </form>

                <!-- TABLE -->
                <div class="user-table-wrapper">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th class="user-number-column">NO</th>
                                <th>INFORMASI PENGGUNA</th>
                                <th>NIM</th>
                                <th>EMAIL</th>
                                <th>ROLE</th>
                                <th class="user-action-column">AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $index => $user)
                                <tr>
                                    <td class="user-number-column">
                                        {{ $users->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <div class="user-identity">
                                            <div class="user-avatar">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div class="user-identity-info">
                                                <strong>{{ $user->name }}</strong>
                                                <small>
                                                    Terdaftar
                                                    {{ $user->created_at?->format('d M Y') ?? '-' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $user->nim ?: '-' }}</td>
                                    <td class="user-email-cell">{{ $user->email }}</td>

                                    <td>
                                        @if($user->role === 'mahasiswa')
                                            <span class="user-role-badge role-mahasiswa">
                                                Mahasiswa
                                            </span>
                                        @elseif($user->role === 'ormawa')
                                            <span class="user-role-badge role-ormawa">
                                                Organisasi Mahasiswa
                                            </span>
                                        @else
                                            <span class="user-role-badge role-admin">
                                                Admin TU
                                            </span>
                                        @endif
                                    </td>

                                    <td class="user-action-column">
                                        @if($user->id !== Auth::id())
                                            <button type="button"
                                                class="user-edit-button"
                                                data-user-id="{{ $user->id }}"
                                                data-user-name="{{ $user->name }}"
                                                data-user-nim="{{ $user->nim }}"
                                                data-user-email="{{ $user->email }}"
                                                data-user-role="{{ $user->role }}">
                                                <svg viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m14 5 5 5M4 20l4.5-1 11-11a2.1 2.1 0 0 0-3-3l-11 11L4 20Z"/>
                                                </svg>
                                                Edit
                                            </button>
                                        @else
                                            <span class="user-self-label">Akun Anda</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="user-empty-cell">
                                        <div class="user-empty-state">
                                            <div class="user-empty-icon">
                                                <svg viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.7"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="11" cy="11" r="7"/>
                                                    <path d="m16 16 4 4"/>
                                                </svg>
                                            </div>
                                            <strong>Pengguna tidak ditemukan</strong>
                                            <p>Ubah kata kunci pencarian atau filter role.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- FOOTER TABLE -->
                <div class="user-table-footer">
                    <span>
                        Menampilkan
                        {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                        dari {{ $users->total() }} pengguna
                    </span>

                    <div class="user-pagination">
                        {{ $users->links() }}
                    </div>
                </div>
            </section>
        </section>
    </main>
</div>

<!-- MODAL EDIT PENGGUNA -->
<div class="user-modal-overlay" id="userEditModal">
    <div class="user-modal">

        <div class="user-modal-header">
            <div>
                <span class="user-modal-eyebrow">MANAJEMEN AKUN</span>
                <h2>Edit Pengguna</h2>
                <p>Perbarui informasi dan hak akses pengguna.</p>
            </div>
            <button type="button" class="user-modal-close"
                id="closeUserModal" aria-label="Tutup">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>

        <form id="userEditForm" method="POST"
            data-update-url="{{ url('/admin/users') }}">
            @csrf
            @method('PUT')

            <div class="user-modal-body">
                <div class="user-form-group">
                    <label for="editUserName">Nama Lengkap</label>
                    <input type="text" id="editUserName" name="name" required>
                </div>

                <div class="user-form-group">
                    <label for="editUserNim">NIM</label>
                    <input type="text" id="editUserNim" name="nim">
                </div>

                <div class="user-form-group">
                    <label for="editUserEmail">Email</label>
                    <input type="email" id="editUserEmail" name="email" required>
                </div>

                <div class="user-form-group">
                    <label for="editUserRole">Role Pengguna</label>
                    <select id="editUserRole" name="role" required>
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="ormawa">Organisasi Mahasiswa</option>
                        <option value="admin_tu">Admin TU</option>
                    </select>
                    <small>
                        Perubahan role akan memengaruhi hak akses akun pengguna.
                    </small>
                </div>
            </div>

            <div class="user-modal-footer">
                <button type="button" class="user-modal-cancel"
                    id="cancelUserModal">Batal</button>
                <button type="submit" class="user-modal-save">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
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


<script>
document.addEventListener('DOMContentLoaded', function () {

    // ========================================
    // MODAL EDIT USER
    // ========================================

    const modal = document.getElementById('userEditModal');
    const form = document.getElementById('userEditForm');

    const nameInput = document.getElementById('editUserName');
    const nimInput = document.getElementById('editUserNim');
    const emailInput = document.getElementById('editUserEmail');
    const roleInput = document.getElementById('editUserRole');

    function openUserModal() {
        modal?.classList.add('show');
        document.body.classList.add('user-modal-open');
    }

    function closeUserModal() {
        modal?.classList.remove('show');
        document.body.classList.remove('user-modal-open');
    }

    document.querySelectorAll('.user-edit-button').forEach(button => {
        button.addEventListener('click', function () {

            const userId = this.dataset.userId;

            if (nameInput) nameInput.value = this.dataset.userName || '';
            if (nimInput) nimInput.value = this.dataset.userNim || '';
            if (emailInput) emailInput.value = this.dataset.userEmail || '';
            if (roleInput) roleInput.value = this.dataset.userRole || 'mahasiswa';

            if (form) {
                form.action = `${form.dataset.updateUrl}/${userId}`;
            }

            openUserModal();
        });
    });

    document.getElementById('closeUserModal')
        ?.addEventListener('click', closeUserModal);

    document.getElementById('cancelUserModal')
        ?.addEventListener('click', closeUserModal);

    modal?.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeUserModal();
        }
    });


    // ========================================
    // DROPDOWN NOTIFIKASI DAN PROFIL
    // ========================================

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


    // ========================================
    // PENCARIAN GLOBAL
    // ========================================

    const globalSearch = document.getElementById('adminGlobalSearch');

    globalSearch?.addEventListener('keydown', function (event) {

        if (event.key === 'Enter' && this.value.trim()) {

            const url = new URL(
                "{{ route('admin.users.index') }}",
                window.location.origin
            );

            url.searchParams.set('search', this.value.trim());

            window.location.href = url.toString();
        }
    });


    // ========================================
    // MODAL PENGATURAN AKUN ADMIN
    // ========================================

    const accountModal = document.getElementById('adminAccountModal');

    const openSettings = document.getElementById('openAccountSettings');
    const openSettingsDropdown = document.getElementById('openAccountSettingsDropdown');

    const closeSettings = document.getElementById('closeAdminAccountModal');
    const cancelSettings = document.getElementById('cancelAdminAccountModal');

    // Buka modal
    function showAccountModal() {
        accountModal?.classList.add('show');
    }

    // Tutup modal
    function hideAccountModal() {
        accountModal?.classList.remove('show');
    }

    // Tombol pengaturan sidebar
    openSettings?.addEventListener('click', showAccountModal);

    // Tombol pengaturan dropdown profil
    openSettingsDropdown?.addEventListener('click', showAccountModal);

    // Tombol X
    closeSettings?.addEventListener('click', hideAccountModal);

    // Tombol Batal
    cancelSettings?.addEventListener('click', hideAccountModal);

    // Klik area luar modal
    accountModal?.addEventListener('click', function (event) {
        if (event.target === accountModal) {
            hideAccountModal();
        }
    });


    // ========================================
    // TOMBOL ESCAPE UNTUK SEMUA MODAL
    // ========================================

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeUserModal();
            hideAccountModal();
        }

    });

});
</script>

</body>
</html>
