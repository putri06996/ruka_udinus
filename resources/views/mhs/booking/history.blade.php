
@php
    use Carbon\Carbon;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman | RUKA UDINUS</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking-history.css') }}">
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

            <a href="{{ route('booking.history') }}" class="menu-item active">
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

        {{-- TOPBAR: SAMA DENGAN JADWAL & KETERSEDIAAN --}}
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


        {{-- DASHBOARD BODY --}}
        <section class="dashboard-body">

            <div class="booking-history-page">

                {{-- PAGE HEADING --}}
                <div class="history-heading">

                    <div>
                        <div class="history-breadcrumb">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                            <span>›</span>
                            <span>Riwayat Peminjaman</span>
                        </div>

                        <h1>Riwayat Peminjaman</h1>

                        <p>
                            Daftar peminjaman ruang yang telah disetujui
                            dan selesai dilaksanakan di lingkungan FTC UDINUS.
                        </p>
                    </div>

                    <a href="{{ route('booking.create') }}" class="history-new-button">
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
                <div class="history-statistics">

                    <div class="history-stat-card history-stat-total">
                        <div class="history-stat-top">
                            <div class="history-stat-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M7 3h7l5 5v13H5V3h2z"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linejoin="round"/>
                                    <path d="M14 3v5h5M8 13h8M8 17h6"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"/>
                                </svg>
                            </div>
                            <span class="history-stat-caption">Total</span>
                        </div>

                        <strong>{{ number_format($totalRiwayat, 0, ',', '.') }}</strong>
                        <span>Total Peminjaman Selesai</span>
                        <small>Seluruh periode</small>
                    </div>


                    <div class="history-stat-card history-stat-month">
                        <div class="history-stat-top">
                            <div class="history-stat-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect x="3" y="4" width="18" height="17" rx="2"
                                        stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M16 2v4M8 2v4M3 10h18"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"/>
                                    <path d="m9 15 2 2 4-4"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <span class="history-stat-caption">Bulan Ini</span>
                        </div>

                        <strong>{{ number_format($riwayatBulanIni, 0, ',', '.') }}</strong>
                        <span>Peminjaman Selesai</span>
                        <small>{{ now()->translatedFormat('F Y') }}</small>
                    </div>


                    <div class="history-stat-card history-stat-participant">
                        <div class="history-stat-top">
                            <div class="history-stat-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <circle cx="9" cy="8" r="3.5"
                                        stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M2.5 20a6.5 6.5 0 0 1 13 0"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"/>
                                    <path d="M16 5a3.5 3.5 0 0 1 0 7M18 14a5.5 5.5 0 0 1 3.5 5"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"/>
                                </svg>
                            </div>
                            <span class="history-stat-caption">Peserta</span>
                        </div>

                        <strong>{{ number_format($totalPeserta, 0, ',', '.') }}</strong>
                        <span>Total Peserta</span>
                        <small>Akumulasi seluruh kegiatan</small>
                    </div>


                    <div class="history-stat-card history-stat-room">
                        <div class="history-stat-top">
                            <div class="history-stat-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M3 21h18M5 21V4h14v17"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9 8h.01M15 8h.01M9 12h.01M15 12h.01M10 21v-5h4v5"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round"/>
                                </svg>
                            </div>
                            <span class="history-stat-caption">Ruangan</span>
                        </div>

                        <strong>{{ number_format($totalRuangan, 0, ',', '.') }}</strong>
                        <span>Ruangan Digunakan</span>
                        <small>Ruangan berbeda</small>
                    </div>

                </div>


                {{-- FILTER --}}
                <form action="{{ route('booking.history') }}"
                    method="GET"
                    class="history-filter">

                    <div class="history-filter-group history-search-group">
                        <label for="historySearch">Cari Riwayat</label>

                        <div class="history-search-input">
                            <svg viewBox="0 0 24 24" fill="none">
                                <circle cx="11" cy="11" r="7"
                                    stroke="currentColor" stroke-width="1.8"/>
                                <path d="m16 16 4 4"
                                    stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round"/>
                            </svg>

                            <input type="text"
                                id="historySearch"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Nama kegiatan, ruangan...">
                        </div>
                    </div>


                    <div class="history-filter-group">
                        <label for="historyMonth">Bulan Pelaksanaan</label>

                        <div class="history-select-wrapper">
                            <select name="month" id="historyMonth">
                                <option value="">Semua Bulan</option>

                                @foreach ([
                                    1 => 'Januari',
                                    2 => 'Februari',
                                    3 => 'Maret',
                                    4 => 'April',
                                    5 => 'Mei',
                                    6 => 'Juni',
                                    7 => 'Juli',
                                    8 => 'Agustus',
                                    9 => 'September',
                                    10 => 'Oktober',
                                    11 => 'November',
                                    12 => 'Desember'
                                ] as $monthNumber => $monthName)
                                    <option value="{{ $monthNumber }}"
                                        @selected((string) request('month') === (string) $monthNumber)>
                                        {{ $monthName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="history-filter-group">
                        <label for="historyYear">Tahun</label>

                        <div class="history-select-wrapper">
                            <select name="year" id="historyYear">
                                <option value="">Semua Tahun</option>

                                @foreach ($availableYears as $year)
                                    <option value="{{ $year }}"
                                        @selected((string) request('year') === (string) $year)>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <button type="submit"
                        class="history-filter-button"
                        aria-label="Terapkan filter"
                        title="Terapkan filter">

                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M20 11A8 8 0 0 0 5.4 6.4L4 8"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4 4V8H8M4 13a8 8 0 0 0 14.8 4L20 15"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>

                    @if (request()->hasAny(['search', 'month', 'year']))
                        <a href="{{ route('booking.history') }}"
                            class="history-reset-button">
                            Reset Filter
                        </a>
                    @endif

                </form>


                {{-- TABLE --}}
                <div class="history-table-card">

                    <div class="history-table-heading">
                        <div>
                            <h2>Daftar Riwayat Peminjaman</h2>
                            <p>
                                Menampilkan peminjaman yang telah selesai dilaksanakan.
                            </p>
                        </div>

                        <span class="history-total-label">
                            {{ $histories->total() }} Data
                        </span>
                    </div>


                    <div class="history-table-scroll">
                        <table class="history-table">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Kegiatan</th>
                                    <th>Ruangan</th>
                                    <th>Tanggal</th>
                                    <th>Waktu</th>
                                    <th>Peserta</th>
                                    <th>Jenis Kegiatan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($histories as $index => $history)

                                    <tr>
                                        <td class="history-number">
                                            {{ $histories->firstItem() + $index }}
                                        </td>

                                        <td class="history-activity">
                                            <strong>{{ $history->title }}</strong>
                                            <small>
                                                Ref: FTC-REQ-{{ str_pad($history->id, 6, '0', STR_PAD_LEFT) }}
                                            </small>
                                        </td>

                                        <td class="history-room">
                                            <svg viewBox="0 0 24 24" fill="none">
                                                <path d="M4 21V4h12v17M4 21h16M16 10h4v11"
                                                    stroke="currentColor"
                                                    stroke-width="1.7"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"/>
                                            </svg>
                                            {{ $history->room_name ?? 'Ruangan tidak tersedia' }}
                                        </td>

                                        <td>
                                            {{ Carbon::parse($history->booking_date)->translatedFormat('d M Y') }}
                                        </td>

                                        <td class="history-time">
                                            {{ substr($history->start_time, 0, 5) }}
                                            –
                                            {{ substr($history->end_time, 0, 5) }}
                                        </td>

                                        <td class="history-participants">
                                            {{ number_format($history->participant_count, 0, ',', '.') }}
                                            orang
                                        </td>

                                        <td>
                                            <span class="history-type-badge">
                                                {{ $history->activity_type ?: 'Umum' }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="history-completed-badge">
                                                <svg viewBox="0 0 24 24" fill="none">
                                                    <circle cx="12" cy="12" r="9"
                                                        stroke="currentColor" stroke-width="1.8"/>
                                                    <path d="m8 12 2.5 2.5L16 9"
                                                        stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"/>
                                                </svg>
                                                Selesai
                                            </span>
                                        </td>

                                        <td class="history-action">
                                            <a href="{{ route('booking.show', $history->id) }}"
                                            class="history-detail-button">
                                                Lihat Detail
                                            </a>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9" class="history-empty-cell">

                                            <div class="history-empty-state">

                                                <div class="history-empty-icon">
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

                                                <strong>Belum Ada Riwayat Peminjaman</strong>

                                                <span>
                                                    Peminjaman yang telah disetujui dan
                                                    selesai dilaksanakan akan muncul di sini.
                                                </span>

                                                <a href="{{ route('booking.mine') }}">
                                                    Lihat Pengajuan Saya
                                                </a>

                                            </div>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>
                    </div>


                    @if ($histories->hasPages())
                        <div class="history-pagination">
                            {{ $histories->links() }}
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

{{-- JAVASCRIPT --}}
<script src="{{ asset('js/dashboard.js') }}" defer></script>
<script src="{{ asset('js/booking-history.js') }}" defer></script>

@if ($errors->has('name') || $errors->has('email') || $errors->has('password'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('accountModal')?.classList.add('show');
        document.body.style.overflow = 'hidden';
    });
</script>
@endif

</body>
</html>
