<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Peminjaman RUKA UDINUS</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
</head>
<body>
<div class="app-layout">

    <!-- SIDEBAR: mengikuti struktur halaman Jadwal & Ketersediaan -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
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
                </svg>
                <span>Daftar Ruangan</span>
            </a>

            <a href="{{ route('schedule.index') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18M9 15l2 2 4-4"/>
                </svg>
                <span>Jadwal &amp; Ketersediaan</span>
            </a>

            <a href="{{ route('booking.create') }}" class="menu-item active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 5v14M5 12h14"/>
                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                </svg>
                <span>Ajukan Peminjaman</span>
            </a>

            <a href="{{ route('booking.mine') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M8 3h8l4 4v14H4V3h4zM14 3v5h6M8 13h8M8 17h8"/>
                </svg>
                <span>Pengajuan Saya</span>
            </a>

            <a href="{{ route('booking.history') }}" class="menu-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/>
                    <path d="M3 3v5h5M12 7v5l3 2"/>
                </svg>
                <span>Riwayat Peminjaman</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="footer-heading">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m12 3 9 5-9 5-9-5 9-5zM3 12l9 5 9-5M3 16l9 5 9-5"/>
                </svg>
                <strong>FTC UDINUS</strong>
            </div>
            <p>Gedung H Lt. 1, Jl. Imam Bonjol No. 207<br>Semarang</p>
        </div>
    </aside>

    <main class="main-content">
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

        <section class="dashboard-body">
            <div class="booking-page">

                <div class="booking-heading">
                    <div>
                        <div class="breadcrumb">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                            <span>›</span>
                            <span>Ajukan Peminjaman</span>
                        </div>
                        <h1>Pengajuan Surat Peminjaman Ruang</h1>
                        <p>Lengkapi formulir di bawah ini dengan akurat untuk diverifikasi oleh Tata Usaha Fakultas Teknologi Cerdas.</p>
                    </div>
                    <div class="academic-badge">
                        <span class="academic-dot"></span>
                        <span>Pengajuan Peminjaman Ruang</span>
                    </div>
                </div>

                @if (session('success'))
                    <div class="booking-alert success-alert">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="booking-alert error-alert">
                        <strong>Periksa kembali data pengajuan.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="bookingForm" action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf

                    <!-- PROGRESS STEPS -->
                    <div class="booking-stepper">
                        <button type="button" class="step-item active" data-step-target="0">
                            <span class="step-number">1</span>
                            <span class="step-copy"><small>TAHAP 1</small><strong>Informasi Kegiatan</strong></span>
                        </button>
                        <span class="step-connector"></span>
                        <button type="button" class="step-item" data-step-target="1">
                            <span class="step-number">2</span>
                            <span class="step-copy"><small>TAHAP 2</small><strong>Detail Peminjaman</strong></span>
                        </button>
                        <span class="step-connector"></span>
                        <button type="button" class="step-item" data-step-target="2">
                            <span class="step-number">3</span>
                            <span class="step-copy"><small>TAHAP 3</small><strong>Dokumen Pendukung</strong></span>
                        </button>
                        <span class="step-connector"></span>
                        <button type="button" class="step-item" data-step-target="3">
                            <span class="step-number">4</span>
                            <span class="step-copy"><small>TAHAP 4</small><strong>Konfirmasi</strong></span>
                        </button>
                    </div>

                    <!-- STEP 1 -->
                    <section class="booking-card booking-step active" data-step="0">
                        <div class="form-section-heading">
                            <div class="section-icon">01</div>
                            <div>
                                <h2>Informasi Kegiatan</h2>
                                <p>Masukkan informasi kegiatan yang akan diselenggarakan.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="title">Nama Kegiatan <span>*</span></label>
                                <input id="title" name="title" type="text" value="{{ old('title') }}" placeholder="Contoh: Seminar Nasional Teknologi Informasi" required>
                            </div>

                            <div class="form-group">
                                <label for="organization">Penyelenggara / Organisasi <span>*</span></label>
                                <input id="organization" name="organization" type="text" value="{{ old('organization') }}" placeholder="Nama organisasi atau unit" required>
                            </div>

                            <div class="form-group">
                                <label for="activity_type">Jenis Kegiatan <span>*</span></label>
                                <select id="activity_type" name="activity_type" required>
                                    <option value="">Pilih jenis kegiatan</option>
                                    @foreach (['Perkuliahan','Seminar','Workshop','Rapat','Pelatihan','Kegiatan Organisasi','Ujian','Lainnya'] as $type)
                                        <option value="{{ $type }}" @selected(old('activity_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="participant_count">Perkiraan Jumlah Peserta <span>*</span></label>
                                <input id="participant_count" name="participant_count" type="number" min="1" value="{{ old('participant_count') }}" placeholder="Contoh: 40" required>
                            </div>

                            <div class="form-group">
                                <label for="contact_name">Nama Penanggung Jawab <span>*</span></label>
                                <input id="contact_name" name="contact_name" type="text" value="{{ old('contact_name') }}" placeholder="Nama lengkap" required>
                            </div>

                            <div class="form-group">
                                <label for="contact_phone">Nomor WhatsApp / Telepon <span>*</span></label>
                                <input id="contact_phone" name="contact_phone" type="tel" value="{{ old('contact_phone') }}" placeholder="08xxxxxxxxxx" required>
                            </div>

                            <div class="form-group">
                                <label for="academic_year">Tahun Akademik <span>*</span></label>
                                <input id="academic_year" name="academic_year" type="text" value="{{ old('academic_year', '2026/2027') }}" placeholder="2026/2027" required>
                            </div>

                            <div class="form-group">
                                <label for="semester">Semester <span>*</span></label>
                                <select id="semester" name="semester" required>
                                    <option value="">Pilih semester</option>
                                    <option value="Gasal" @selected(old('semester') === 'Gasal')>Gasal</option>
                                    <option value="Genap" @selected(old('semester') === 'Genap')>Genap</option>
                                </select>
                            </div>

                            <div class="form-group full-width">
                                <label for="description">Deskripsi / Keterangan Kegiatan</label>
                                <textarea id="description" name="description" rows="4" placeholder="Jelaskan tujuan dan gambaran singkat kegiatan...">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <div class="form-actions">
                            <span class="required-note"><span>*</span> Wajib diisi</span>
                            <button type="button" class="btn-primary next-step">Selanjutnya <span>→</span></button>
                        </div>
                    </section>

                    <!-- STEP 2 -->
                    <section class="booking-card booking-step" data-step="1" hidden>
                        <div class="form-section-heading">
                            <div class="section-icon">02</div>
                            <div>
                                <h2>Detail Peminjaman</h2>
                                <p>Pilih ruangan dan waktu penggunaan. Jadwal akan diperiksa sebelum pengajuan disimpan.</p>
                            </div>
                        </div>

                        <div class="booking-info-note">
                            <strong>Periksa ketersediaan ruangan</strong>
                            <span>Pilih ruangan dan tanggal terlebih dahulu. Sistem akan menolak pengajuan jika jadwal bertabrakan dengan peminjaman berstatus menunggu atau disetujui.</span>
                            <a href="{{ route('schedule.index') }}" target="_blank" rel="noopener">Lihat Jadwal &amp; Ketersediaan</a>
                        </div>

                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="room_id">Pilih Ruangan <span>*</span></label>
                                <select id="room_id" name="room_id" required>
                                    <option value="">Pilih ruangan yang akan digunakan</option>
                                    @foreach ($rooms as $room)
                                        <option value="{{ $room->id }}" @selected((string) old('room_id', $selectedRoomId) === (string) $room->id)>
                                            {{ $room->name }} ({{ $room->building }}, {{ $room->floor }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="field-hint" id="roomCapacityHint">Pilih ruangan untuk melihat informasi kapasitas.</small>
                            </div>

                            <div class="form-group full-width">
                                <label for="booking_date">Tanggal Penggunaan <span>*</span></label>
                                <input id="booking_date" name="booking_date" type="date" value="{{ old('booking_date') }}" min="{{ now()->toDateString() }}" required>
                            </div>

                            <div class="form-group">
                                <label for="start_time">Waktu Mulai <span>*</span></label>
                                <input id="start_time" name="start_time" type="time" value="{{ old('start_time') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="end_time">Waktu Selesai <span>*</span></label>
                                <input id="end_time" name="end_time" type="time" value="{{ old('end_time') }}" required>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn-secondary previous-step">Sebelumnya</button>
                            <button type="button" class="btn-primary next-step">Selanjutnya <span>→</span></button>
                        </div>
                    </section>

                    <!-- STEP 3 -->
                    <section class="booking-card booking-step" data-step="2" hidden>
                        <div class="form-section-heading">
                            <div class="section-icon">03</div>
                            <div>
                                <h2>Dokumen Pendukung</h2>
                                <p>Unggah dokumen untuk membantu proses verifikasi pengajuan.</p>
                            </div>
                        </div>

                        <div class="document-guidance">
                            Format yang didukung: PDF, JPG, JPEG, dan PNG. Ukuran maksimal setiap file 5 MB. Dokumen bersifat opsional sesuai kebutuhan pengajuan.
                        </div>

                        <div class="document-upload-list">
                            <div class="document-upload-item">
                                <div class="document-symbol">PDF</div>
                                <div class="document-upload-copy">
                                    <strong>Surat Permohonan</strong>
                                    <span>Surat resmi pengajuan peminjaman ruang.</span>
                                </div>
                                <label class="file-picker">
                                    Pilih File
                                    <input class="document-input" type="file" name="documents[]" data-document-type="surat_permohonan" accept=".pdf,.jpg,.jpeg,.png">
                                </label>
                                <span class="selected-file" aria-live="polite">Belum ada file</span>
                            </div>

                            <div class="document-upload-item">
                                <div class="document-symbol">PDF</div>
                                <div class="document-upload-copy">
                                    <strong>Proposal Kegiatan</strong>
                                    <span>Proposal atau kerangka acuan kegiatan.</span>
                                </div>
                                <label class="file-picker">
                                    Pilih File
                                    <input class="document-input" type="file" name="documents[]" data-document-type="proposal" accept=".pdf,.jpg,.jpeg,.png">
                                </label>
                                <span class="selected-file" aria-live="polite">Belum ada file</span>
                            </div>

                            <div class="document-upload-item">
                                <div class="document-symbol">FILE</div>
                                <div class="document-upload-copy">
                                    <strong>Dokumen Pendukung Lainnya</strong>
                                    <span>Dokumen tambahan jika diperlukan.</span>
                                </div>
                                <label class="file-picker">
                                    Pilih File
                                    <input class="document-input" type="file" name="documents[]" data-document-type="dokumen_pendukung" accept=".pdf,.jpg,.jpeg,.png">
                                </label>
                                <span class="selected-file" aria-live="polite">Belum ada file</span>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn-secondary previous-step">Sebelumnya</button>
                            <button type="button" class="btn-primary next-step">Selanjutnya <span>→</span></button>
                        </div>
                    </section>

                    <!-- STEP 4 -->
                    <section class="booking-card booking-step" data-step="3" hidden>
                        <div class="form-section-heading">
                            <div class="section-icon">04</div>
                            <div>
                                <h2>Konfirmasi Pengajuan</h2>
                                <p>Periksa kembali informasi sebelum mengirim pengajuan peminjaman.</p>
                            </div>
                        </div>

                        <div class="review-section">
                            <h3>Informasi Kegiatan</h3>
                            <div class="review-grid">
                                <div><span>Nama Kegiatan</span><strong id="reviewTitle">-</strong></div>
                                <div><span>Penyelenggara</span><strong id="reviewOrganization">-</strong></div>
                                <div><span>Jenis Kegiatan</span><strong id="reviewActivityType">-</strong></div>
                                <div><span>Jumlah Peserta</span><strong id="reviewParticipants">-</strong></div>
                                <div><span>Penanggung Jawab</span><strong id="reviewContact">-</strong></div>
                                <div><span>Nomor Kontak</span><strong id="reviewPhone">-</strong></div>
                                <div><span>Tahun Akademik</span><strong id="reviewAcademicYear">-</strong></div>
                                <div><span>Semester</span><strong id="reviewSemester">-</strong></div>
                                <div class="review-full"><span>Deskripsi</span><strong id="reviewDescription">-</strong></div>
                            </div>
                        </div>

                        <div class="review-section">
                            <h3>Detail Peminjaman</h3>
                            <div class="review-grid">
                                <div><span>Ruangan</span><strong id="reviewRoom">-</strong></div>
                                <div><span>Tanggal</span><strong id="reviewDate">-</strong></div>
                                <div><span>Waktu</span><strong id="reviewTime">-</strong></div>
                            </div>
                        </div>

                        <div class="review-section">
                            <h3>Dokumen Pendukung</h3>
                            <ul id="reviewDocuments" class="review-documents"><li>Belum ada dokumen yang dipilih.</li></ul>
                        </div>

                        <div class="confirmation-note">
                            <input type="checkbox" id="confirmAccuracy">
                            <label for="confirmAccuracy">Saya menyatakan bahwa informasi yang diberikan sudah benar dan dapat dipertanggungjawabkan.</label>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn-secondary previous-step">Sebelumnya</button>
                            <button type="submit" id="submitBooking" class="btn-primary">Kirim Pengajuan</button>
                        </div>
                    </section>
                </form>
            </div>
        </section>
    </main>
</div>

<script src="{{ asset('js/dashboard.js') }}" defer></script>
<script src="{{ asset('js/booking.js') }}" defer></script>
</body>
</html>
