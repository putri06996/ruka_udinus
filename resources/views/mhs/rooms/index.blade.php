<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ruangan RUKA UDINUS</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rooms.css') }}">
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

            <a href="{{ route('rooms.index') }}" class="menu-item active">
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
        
        <div class="dashboard-body room-page">

            <!-- HEADER HALAMAN -->
            <div class="room-page-heading">

                <div class="room-breadcrumb">
                    <a href="{{ route('dashboard') }}">Dashboard</a>

                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M9 18L15 12L9 6"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>
                    </svg>

                    <span>Daftar Ruangan</span>
                </div>

                <h1>Daftar Ruangan</h1>

                <p>
                    Temukan ruangan sesuai kebutuhan kegiatanmu
                    di Fakultas Teknologi Cerdas UDINUS.
                </p>

            </div>

            
            <!-- FILTER TANGGAL -->
            <section class="room-filter-card">

                <div class="room-filter-title">
                    <div class="room-filter-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </div>

                    <div>
                        <h3>Cek Ketersediaan Ruangan</h3>
                        <p>Pilih tanggal untuk melihat jadwal penggunaan setiap ruangan.</p>
                    </div>
                </div>

                <div class="room-date-control">
                    <label for="roomDate">Tanggal penggunaan</label>

                    <input
                        type="date"
                        id="roomDate"
                        min="{{ date('Y-m-d') }}"
                        value="{{ date('Y-m-d') }}"
                    >
                </div>

            </section>

            <div id="availabilityResults" class="availability-results" hidden></div>

            <!-- RINGKASAN -->
            <div class="room-summary">

                <div class="room-summary-item">
                    <span>Total Ruangan</span>
                    <strong>{{ $totalRooms }}</strong>
                </div>

                <div class="room-summary-item">
                    <span>Total Gedung</span>
                    <strong>{{ $totalBuildings }}</strong>
                </div>

                <div class="room-summary-item">
                    <span>Kapasitas Terbesar</span>
                    <strong>{{ $largestCapacity }} orang</strong>
                </div>

            </div>

            <!-- DAFTAR KARTU RUANGAN -->
            <section class="room-list-section">

                <div class="room-list-heading">

                    <div>
                        <h3>Pilihan Ruangan</h3>
                        <p>Informasi fasilitas dan kapasitas ruangan.</p>
                    </div>

                    <div class="room-search">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 4 4"/>
                        </svg>

                        <input
                            type="text"
                            id="roomSearch"
                            placeholder="Cari nama ruangan..."
                        >
                    </div>

                </div>

                <div class="room-list-grid" id="roomList">

                    @forelse ($rooms as $room)

                        <article
                            class="room-list-card"
                            data-name="{{ strtolower($room['name']) }}"
                        >

                            <!-- FOTO RUANGAN -->
                            <div class="room-list-image">

                                <img
                                    src="{{ $room['image']
                                        ? asset('images/' . $room['image'])
                                        : asset('images/placeholder-room.png') }}"
                                    alt="{{ $room['name'] }}"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';"
                                >

                                <div class="room-image-placeholder">
                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <path d="M3 9h18M9 21V9"/>
                                    </svg>
                                    <span>Foto ruangan belum tersedia</span>
                                </div>

                                <span class="room-list-category">
                                    {{ $room['category'] }}
                                </span>

                            </div>

                            <!-- DETAIL RUANGAN -->
                            <div class="room-list-body">

                                <h4>{{ $room['name'] }}</h4>

                                <div class="room-list-meta">

                                    <div>
                                        <svg viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 21h18M5 21V7l7-4 7 4v14"/>
                                            <path d="M9 9h.01M15 9h.01M9 13h.01M15 13h.01"/>
                                        </svg>
                                        <span>
                                            {{ $room['building'] }},
                                            {{ $room['floor'] }}
                                        </span>
                                    </div>

                                    <div>
                                        <svg viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                            <circle cx="9" cy="7" r="4"/>
                                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                        </svg>
                                        <span>
                                            Kapasitas {{ $room['capacity'] }} orang
                                        </span>
                                    </div>

                                </div>

                                <!-- FASILITAS -->
                                <div class="room-facility-section">

                                    <span class="room-facility-label">
                                        Fasilitas
                                    </span>

                                    <div class="room-facility-list">
                                        @foreach ($room['facilities'] as $facility)
                                            <span>{{ $facility }}</span>
                                        @endforeach
                                    </div>

                                </div>

                                <!-- KETERSEDIAAN -->
                                <div class="room-availability">

                                    <div class="room-availability-icon">
                                        <svg viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                                            <path d="M16 2v4M8 2v4M3 10h18"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <strong>Ketersediaan</strong>
                                        <span class="availability-text">
                                            Pilih tanggal untuk cek jadwal
                                        </span>
                                    </div>

                                </div>

                                <!-- TOMBOL DETAIL -->

                                <button
                                    type="button"
                                    class="room-list-detail"
                                    data-room-id="{{ $room['id'] }}"
                                    data-room-name="{{ $room['name'] }}"
                                    data-building="{{ $room['building'] }}"
                                    data-floor="{{ $room['floor'] }}"
                                    data-capacity="{{ $room['capacity'] }}"
                                    data-category="{{ $room['category'] }}"
                                    data-image="{{ $room['image'] ? asset('images/' . $room['image']) : '' }}"
                                    data-facilities='@json($room["facilities"])'
                                >
                                    Lihat Detail

                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14M13 6l6 6-6 6"/>
                                    </svg>
                                </button>
                            </div>

                        </article>

                    @empty

                        <div class="room-empty">
                            <strong>Belum ada data ruangan</strong>
                            <span>Data ruangan belum tersedia.</span>
                        </div>

                    @endforelse

                </div>

                <!-- HASIL PENCARIAN KOSONG -->
                <div id="roomEmpty" class="room-empty" hidden>
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>
                    </svg>
                    <strong>Ruangan tidak ditemukan</strong>
                    <span>Coba gunakan kata kunci lain.</span>
                </div>

            </section>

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


<!-- MODAL DETAIL RUANGAN -->
<div class="room-detail-overlay" id="roomDetailModal">

    <div class="room-detail-modal">

        <div class="room-detail-header">
            <div>
                <span>INFORMASI RUANGAN</span>
                <h2 id="detailRoomName">Detail Ruangan</h2>
            </div>

            <button type="button" id="closeRoomDetail"
                class="room-detail-close">&times;</button>
        </div>

        <div class="room-detail-content">

            <img id="detailRoomImage"
                src=""
                alt="Foto ruangan"
                class="room-detail-image"
                hidden>

            <div class="room-detail-info">
                <div>
                    <span>Gedung</span>
                    <strong id="detailBuilding">-</strong>
                </div>

                <div>
                    <span>Lantai</span>
                    <strong id="detailFloor">-</strong>
                </div>

                <div>
                    <span>Kapasitas</span>
                    <strong id="detailCapacity">-</strong>
                </div>

                <div>
                    <span>Kategori</span>
                    <strong id="detailCategory">-</strong>
                </div>
            </div>

            <div class="room-detail-facilities">
                <h3>Fasilitas Ruangan</h3>
                <div id="detailFacilities"></div>
            </div>

            <div class="room-detail-schedule">
                <div class="room-detail-schedule-heading">
                    <div>
                        <h3>Jadwal Penggunaan Ruangan</h3>
                        <p id="detailScheduleDate">Pilih tanggal penggunaan</p>
                    </div>
                    <span id="detailScheduleCount">0 Jadwal</span>
                </div>

                <div id="detailScheduleList">
                    <p class="detail-schedule-empty">
                        Memuat jadwal ruangan...
                    </p>
                </div>
            </div>

        </div>

        <div class="room-detail-footer">
            <button type="button" id="closeRoomDetailBottom">
                Tutup
            </button>
        </div>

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

<script>

document.addEventListener('DOMContentLoaded', function () {

    const roomDate = document.getElementById('roomDate');
    const resultContainer = document.getElementById('availabilityResults');

    const detailModal = document.getElementById('roomDetailModal');

    let roomScheduleData = [];

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function formatDate(dateString) {
        return new Date(dateString + 'T00:00:00')
            .toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
    }

    function renderRoomSchedule(bookings) {

        if (!bookings || bookings.length === 0) {
            return `
                <div class="detail-schedule-empty">
                    <strong>Belum ada jadwal penggunaan</strong>
                    <span>Ruangan tersedia pada tanggal ini.</span>
                </div>
            `;
        }

        return `
            <div class="detail-booking-list">
                ${bookings.map(booking => `
                    <div class="detail-booking-item">
                        <div class="detail-booking-time">
                            ${escapeHTML(booking.start_time)}
                            -
                            ${escapeHTML(booking.end_time)}
                        </div>

                        <div class="detail-booking-info">
                            <strong>${escapeHTML(booking.title)}</strong>
                            <span>${escapeHTML(booking.organization || 'Tidak dicantumkan')}</span>
                        </div>

                        <span class="detail-booking-status">
                            Disetujui
                        </span>
                    </div>
                `).join('')}
            </div>
        `;
    }

    async function loadAvailability() {

        const date = roomDate.value;

        if (!date) {
            return;
        }

        resultContainer.hidden = false;
        resultContainer.innerHTML =
            '<p class="availability-loading">Memuat jadwal ruangan...</p>';

        try {

            const params = new URLSearchParams({ date });

            const response = await fetch(
                `{{ route('rooms.availability') }}?${params.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Gagal memuat jadwal.');
            }

            roomScheduleData = data.rooms;

            // Perbarui status pada setiap kartu ruangan.
            document.querySelectorAll('.room-list-card').forEach(card => {

                const detailButton = card.querySelector('.room-list-detail');
                const roomId = detailButton?.dataset.roomId;

                const room = roomScheduleData.find(
                    item => String(item.id) === String(roomId)
                );

                if (!room) return;

                const statusText = card.querySelector('.availability-text');

                if (statusText) {
                    statusText.textContent = room.available
                        ? 'Tersedia sepanjang hari'
                        : `${room.bookings.length} jadwal disetujui`;
                }

                card.dataset.availability = room.available
                    ? 'available'
                    : 'occupied';
            });

            resultContainer.innerHTML = `
                <div class="availability-result-heading">
                    <div>
                        <strong>Hasil Ketersediaan Ruangan</strong>
                        <span>${formatDate(data.date)}</span>
                    </div>

                    <span>${data.rooms.length} Ruangan</span>
                </div>

                <div class="availability-result-list">
                    ${data.rooms.map(room => `
                        <div class="availability-result-item">
                            <div>
                                <strong>${escapeHTML(room.name)}</strong>
                                <small>
                                    ${escapeHTML(room.building)},
                                    Lantai ${escapeHTML(room.floor)}
                                </small>
                            </div>

                            <span class="${room.available ? 'available' : 'unavailable'}">
                                ${room.available ? 'Tersedia' : 'Terisi'}
                            </span>
                        </div>
                    `).join('')}
                </div>
            `;

            // Jika modal detail sedang terbuka, perbarui jadwalnya.
            const activeRoomId = detailModal.dataset.roomId;

            if (activeRoomId) {
                const selectedRoom = roomScheduleData.find(
                    room => String(room.id) === String(activeRoomId)
                );

                if (selectedRoom) {
                    updateDetailSchedule(selectedRoom);
                }
            }

        } catch (error) {
            console.error(error);
            resultContainer.innerHTML =
                '<p class="availability-error">Gagal memuat data ketersediaan. Silakan coba lagi.</p>';
        }
    }

    function updateDetailSchedule(room) {

        document.getElementById('detailScheduleDate').textContent =
            formatDate(roomDate.value);

        document.getElementById('detailScheduleCount').textContent =
            `${room.bookings.length} Jadwal`;

        document.getElementById('detailScheduleList').innerHTML =
            renderRoomSchedule(room.bookings);
    }

    // Pilih tanggal: langsung periksa semua ruangan.
    roomDate?.addEventListener('change', loadAvailability);

    // Tombol lihat detail.
    document.querySelectorAll('.room-list-detail[data-room-id]')
        .forEach(button => {

            button.addEventListener('click', function () {

                const roomId = this.dataset.roomId;

                const room = roomScheduleData.find(
                    item => String(item.id) === String(roomId)
                );

                detailModal.dataset.roomId = roomId;

                document.getElementById('detailRoomName').textContent =
                    this.dataset.roomName;

                document.getElementById('detailBuilding').textContent =
                    this.dataset.building;

                document.getElementById('detailFloor').textContent =
                    this.dataset.floor;

                document.getElementById('detailCapacity').textContent =
                    `${this.dataset.capacity} orang`;

                document.getElementById('detailCategory').textContent =
                    this.dataset.category || 'Umum';

                const image = document.getElementById('detailRoomImage');

                if (this.dataset.image) {
                    image.src = this.dataset.image;
                    image.hidden = false;
                } else {
                    image.hidden = true;
                }

                let facilities = [];

                try {
                    facilities = JSON.parse(
                        this.dataset.facilities || '[]'
                    );
                } catch (error) {
                    facilities = [];
                }

                document.getElementById('detailFacilities').innerHTML =
                    facilities.length
                        ? facilities.map(item =>
                            `<span>${escapeHTML(item)}</span>`
                          ).join('')
                        : '<span>Belum ada informasi fasilitas.</span>';

                if (room) {
                    updateDetailSchedule(room);
                } else {
                    document.getElementById('detailScheduleList').innerHTML =
                        '<p class="detail-schedule-empty">Memuat jadwal...</p>';
                }

                detailModal.classList.add('show');
                document.body.style.overflow = 'hidden';

                // Pastikan data jadwal tersedia untuk tanggal terpilih.
                if (!roomScheduleData.length) {
                    loadAvailability();
                }
            });
        });

    function closeDetailModal() {
        detailModal.classList.remove('show');
        detailModal.dataset.roomId = '';
        document.body.style.overflow = '';
    }

    document.getElementById('closeRoomDetail')
        ?.addEventListener('click', closeDetailModal);

    document.getElementById('closeRoomDetailBottom')
        ?.addEventListener('click', closeDetailModal);

    detailModal?.addEventListener('click', function (event) {
        if (event.target === detailModal) {
            closeDetailModal();
        }
    });

    // Muat jadwal tanggal hari ini ketika halaman dibuka.
    loadAvailability();

});
</script>
</body>
</html>
