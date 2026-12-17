@php
    $referenceCode = 'FTC-REQ-' .
        str_pad((string) $booking->id, 6, '0', STR_PAD_LEFT);

    $return = $booking->bookingReturn;

    $conditionLabels = [
        'good' => 'Baik',
        'damaged' => 'Ada Kerusakan',
        'other' => 'Lainnya',
    ];

    $returnStatusLabels = [
        'submitted' => 'Menunggu Verifikasi',
        'verified' => 'Sudah Diverifikasi',
        'needs_followup' => 'Perlu Tindak Lanjut',
    ];
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Konfirmasi Pengembalian | RUKA UDINUS</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking-show.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking-return.css') }}">
</head>

<body>

<div class="app-layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8">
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
                <span>Dashboard</span>
            </a>

            <a href="{{ route('rooms.index') }}" class="menu-item">
                <span>Daftar Ruangan</span>
            </a>

            <a href="{{ route('schedule.index') }}" class="menu-item">
                <span>Jadwal & Ketersediaan</span>
            </a>

            <a href="{{ route('booking.create') }}" class="menu-item">
                <span>Ajukan Peminjaman</span>
            </a>

            <a href="{{ route('booking.mine') }}" class="menu-item active">
                <span>Pengajuan Saya</span>
            </a>

            <a href="{{ route('booking.history') }}" class="menu-item">
                <span>Riwayat Peminjaman</span>
            </a>

        </nav>

    </aside>


    {{-- MAIN CONTENT --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m16 16 4 4"/>
                </svg>
                <input type="text" id="dashboardSearch" placeholder="Cari ruangan, lokasi, atau kegiatan..." autocomplete="off">
                <button type="button" id="clearSearch" class="clear-search" aria-label="Hapus pencarian">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="m18 6-12 12M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="topbar-right">
                @include('components.notification-dropdown')

                <div class="dropdown-wrapper profile-wrapper">
                    <button type="button" class="profile" id="profileButton" aria-expanded="false">
                        <div class="profile-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21a7 7 0 0 1 14 0"/>
                            </svg>
                        </div>
                        <div class="profile-info">
                            <strong>{{ Auth::user()->name }}</strong>
                            <small>{{ Auth::user()->role ?? Auth::user()->email }}</small>
                        </div>
                        <svg class="profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </button>
                    <div class="dropdown-panel profile-panel" id="profilePanel">
                        <div class="profile-dropdown-header">
                            <div class="profile-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 21a7 7 0 0 1 14 0"/>
                                </svg>
                            </div>
                            <div>
                                <strong>{{ Auth::user()->name }}</strong>
                                <small>{{ Auth::user()->email }}</small>
                            </div>
                        </div>
                        <div class="profile-divider"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="profile-menu-item logout-item">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>


        <section class="dashboard-body">

            <div class="return-page">

                {{-- BREADCRUMB --}}
                <div class="return-breadcrumb">

                    <div>
                        <a href="{{ route('booking.mine') }}">
                            Pengajuan Saya
                        </a>

                        <span>›</span>

                        <a href="{{ route('booking.show', $booking->id) }}">
                            Detail Pengajuan
                        </a>

                        <span>›</span>

                        <strong>Konfirmasi Pengembalian</strong>
                    </div>

                    <a
                        href="{{ route('booking.show', $booking->id) }}"
                        class="return-back-button"
                    >
                        ← Kembali ke Detail
                    </a>

                </div>


                {{-- PAGE HEADER --}}
                <div class="return-page-header">

                    <div>
                        <span class="return-reference">
                            Ref: {{ $referenceCode }}
                        </span>

                        <h1>Konfirmasi Pengembalian Ruangan</h1>

                        <p>
                            Lengkapi informasi kondisi ruangan setelah
                            kegiatan peminjaman selesai.
                        </p>
                    </div>

                </div>


                {{-- NOTIFICATION --}}
                @if (session('success'))
                    <div class="return-alert success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="return-alert error">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->has('return'))
                    <div class="return-alert error">
                        {{ $errors->first('return') }}
                    </div>
                @endif


                {{-- TWO COLUMN --}}
                <div class="return-layout">

                    {{-- ==================================
                         LEFT: DETAIL PEMINJAMAN
                    =================================== --}}
                    <div class="return-left-column">

                        {{-- INFORMASI KEGIATAN --}}
                        <section class="return-card">

                            <div class="return-card-heading">
                                <div class="return-icon">
                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="M7 3h7l5 5v13H5V3h2z"/>
                                        <path d="M14 3v5h5M8 13h8M8 17h8"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Informasi Kegiatan</h2>
                                    <p>Identitas agenda peminjaman ruang</p>
                                </div>
                            </div>

                            <div class="return-info-grid">

                                <div class="return-info-item">
                                    <span>Nama Kegiatan</span>
                                    <strong>{{ $booking->title }}</strong>
                                </div>

                                <div class="return-info-item">
                                    <span>Jenis Kegiatan</span>
                                    <strong>{{ $booking->activity_type ?: '-' }}</strong>
                                </div>

                                <div class="return-info-item">
                                    <span>Penyelenggara</span>
                                    <strong>{{ $booking->organization ?: '-' }}</strong>
                                </div>

                                <div class="return-info-item">
                                    <span>Estimasi Peserta</span>
                                    <strong>{{ number_format($booking->participant_count ?? 0) }} Orang</strong>
                                </div>

                                <div class="return-info-item wide">
                                    <span>Deskripsi Kegiatan</span>
                                    <p>{{ $booking->description ?: 'Tidak ada deskripsi kegiatan.' }}</p>
                                </div>

                            </div>

                            <div class="return-contact">

                                <h3>Narahubung / Penanggung Jawab</h3>

                                <div class="return-contact-grid">

                                    <div>
                                        <span>Nama</span>
                                        <strong>{{ $booking->contact_name ?: '-' }}</strong>
                                    </div>

                                    <div>
                                        <span>Nomor Telepon</span>
                                        <strong>{{ $booking->contact_phone ?: '-' }}</strong>
                                    </div>

                                    <div>
                                        <span>Email</span>
                                        <strong>{{ $booking->user?->email ?? '-' }}</strong>
                                    </div>

                                </div>

                            </div>

                        </section>


                        {{-- DETAIL PEMINJAMAN --}}
                        <section class="return-card">

                            <div class="return-card-heading">
                                <div class="return-icon">
                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                                        <path d="M16 2v4M8 2v4M3 10h18"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Detail Peminjaman</h2>
                                    <p>Lokasi ruangan, tanggal, dan fasilitas</p>
                                </div>
                            </div>

                            <div class="return-room-layout">

                                <div class="return-room-image">

                                    @php
                                        $roomImage = $booking->room?->image;

                                        if ($roomImage) {
                                            if (str_starts_with($roomImage, 'ruangan/')) {
                                                $roomImageUrl = asset('images/' . $roomImage);
                                            } elseif (str_starts_with($roomImage, 'rooms/')) {
                                                $roomImageUrl = asset('storage/' . $roomImage);
                                            } elseif (!str_contains($roomImage, '/') && !str_contains($roomImage, '\\')) {
                                                $roomImageUrl = asset('images/ruangan/' . $roomImage);
                                            } else {
                                                $roomImageUrl = asset($roomImage);
                                            }
                                        } else {
                                            $roomImageUrl = null;
                                        }
                                    @endphp

                                    @if ($roomImageUrl)
                                        <img
                                            src="{{ $roomImageUrl }}"
                                            alt="{{ $booking->room?->name ?? 'Foto ruangan' }}"
                                            onerror="this.style.display='none'; this.nextElementSibling.hidden=false;"
                                        >
                                    @endif

                                    <div class="return-room-placeholder" @if ($roomImageUrl) hidden @endif>
                                        <svg viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                            <path d="M3 9h18M9 21V9"/>
                                        </svg>
                                        <span>Foto ruangan belum tersedia</span>
                                    </div>

                                    <span class="room-image-label">
                                        {{ $booking->room?->name ?? 'Ruangan' }}
                                    </span>

                                </div>

                                <div class="return-room-details">

                                    <div class="return-detail-row">
                                        <span>Nama Ruangan</span>
                                        <strong>{{ $booking->room?->name ?? '-' }}</strong>
                                    </div>

                                    <div class="return-detail-row">
                                        <span>Gedung</span>
                                        <strong>{{ $booking->room?->building ?? '-' }}</strong>
                                    </div>

                                    <div class="return-detail-row">
                                        <span>Lantai</span>
                                        <strong>{{ $booking->room?->floor ?? '-' }}</strong>
                                    </div>

                                    <div class="return-detail-row">
                                        <span>Kapasitas</span>
                                        <strong>{{ $booking->room?->capacity ?? '-' }} Orang</strong>
                                    </div>

                                    <div class="return-detail-row">
                                        <span>Tanggal Peminjaman</span>
                                        <strong>
                                            {{ $booking->booking_date?->translatedFormat('d F Y') ?? '-' }}
                                        </strong>
                                    </div>

                                    <div class="return-detail-row">
                                        <span>Waktu Peminjaman</span>
                                        <strong>
                                            {{ substr((string) $booking->start_time, 0, 5) }}
                                            -
                                            {{ substr((string) $booking->end_time, 0, 5) }} WIB
                                        </strong>
                                    </div>

                                </div>

                            </div>

                            <div class="return-facilities">

                                <strong>Fasilitas Ruangan</strong>

                                <div class="return-facility-list">

                                    @forelse ($booking->room?->facilities ?? [] as $facility)
                                        <span>{{ $facility }}</span>
                                    @empty
                                        <span>Informasi fasilitas tidak tersedia</span>
                                    @endforelse

                                </div>

                            </div>

                        </section>


                        {{-- DOKUMEN --}}
                        <section class="return-card">

                            <div class="return-card-heading">
                                <div class="return-icon">
                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <path d="M14 2v6h6M8 13h8M8 17h8"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Dokumen Pendukung</h2>
                                    <p>Dokumen yang dilampirkan pada pengajuan</p>
                                </div>
                            </div>

                            @forelse ($booking->documents as $document)

                                <a
                                    href="{{ asset('storage/' . $document->file_path) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="return-document"
                                >
                                    <span>{{ $document->original_name }}</span>
                                    <span>Lihat Dokumen ↗</span>
                                </a>

                            @empty

                                <p class="return-muted">
                                    Tidak ada dokumen pendukung.
                                </p>

                            @endforelse

                        </section>

                    </div>


                    {{-- ==================================
                         RIGHT: FORM / DETAIL PENGEMBALIAN
                    =================================== --}}
                    <aside class="return-right-column">

                        <section class="return-card return-form-card">

                            <div class="return-card-heading">

                                <div class="return-icon">
                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                                        <path d="M12 7v10M7 12h10"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>
                                        {{ $return ? 'Detail Pengembalian' : 'Formulir Pengembalian Ruangan' }}
                                    </h2>

                                    <p>
                                        {{ $return ? 'Informasi konfirmasi kondisi ruangan.' : 'Pilih kondisi dan unggah dokumentasi ruangan.' }}
                                    </p>
                                </div>

                            </div>

                            <div class="return-divider"></div>


                            {{-- JIKA SUDAH DIKIRIM --}}
                            @if ($return)

                                <div class="return-status
                                    {{ $return->status === 'verified' ? 'verified' : '' }}
                                    {{ $return->status === 'needs_followup' ? 'followup' : '' }}">

                                    {{ $returnStatusLabels[$return->status] ?? 'Menunggu Verifikasi' }}

                                </div>

                                <div class="return-summary">

                                    <div>
                                        <span>Nomor Referensi</span>
                                        <strong>{{ $referenceCode }}</strong>
                                    </div>

                                    <div>
                                        <span>Kondisi Ruangan</span>
                                        <strong>{{ $conditionLabels[$return->condition] ?? '-' }}</strong>
                                    </div>

                                    <div>
                                        <span>Waktu Pengiriman</span>
                                        <strong>
                                            {{ $return->submitted_at?->translatedFormat('d F Y, H.i') ?? '-' }} WIB
                                        </strong>
                                    </div>

                                    <div>
                                        <span>Waktu Verifikasi</span>
                                        <strong>
                                            {{ $return->verified_at?->translatedFormat('d F Y, H.i') ?? 'Belum diverifikasi' }}
                                        </strong>
                                    </div>

                                </div>

                                <div class="return-section-title">
                                    Foto Dokumentasi
                                </div>

                                <a
                                    href="{{ asset('storage/' . $return->photo_path) }}"
                                    target="_blank"
                                    rel="noopener"
                                >
                                    <img
                                        class="return-result-photo"
                                        src="{{ asset('storage/' . $return->photo_path) }}"
                                        alt="Dokumentasi pengembalian"
                                    >
                                </a>

                                <div class="return-section-title">
                                    Catatan Tambahan
                                </div>

                                <div class="return-note-box">
                                    {{ $return->notes ?: 'Tidak ada catatan tambahan.' }}
                                </div>

                                <div class="return-section-title">
                                    Catatan Admin TU
                                </div>

                                <div class="return-note-box">
                                    {{ $return->admin_note ?: 'Belum ada catatan dari Admin TU.' }}
                                </div>


                            {{-- BELUM MEMENUHI SYARAT --}}
                            @elseif (!$returnEligible)

                                <div class="return-waiting">

                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 7v5l3 2"/>
                                    </svg>

                                    <strong>
                                        {{ $booking->status !== 'approved'
                                            ? 'Pengajuan Belum Disetujui'
                                            : 'Menunggu Waktu Pengembalian' }}
                                    </strong>

                                    <p>
                                        {{ $booking->status !== 'approved'
                                            ? 'Formulir pengembalian tersedia setelah pengajuan disetujui.'
                                            : 'Konfirmasi pengembalian dapat dilakukan setelah waktu peminjaman berakhir.' }}
                                    </p>

                                </div>


                            {{-- FORMULIR --}}
                            @else

                                <form
                                    action="{{ route('booking.return.store', $booking->id) }}"
                                    method="POST"
                                    enctype="multipart/form-data"
                                    id="returnBookingForm"
                                >

                                    @csrf

                                    <div class="return-form-field">

                                        <label>Pengajuan Ruang</label>

                                        <div class="return-selected-booking">
                                            {{ $booking->title }} - {{ $booking->room?->name ?? '-' }}
                                        </div>

                                        <small>
                                            {{ $booking->room?->building ?? '-' }},
                                            Lt. {{ $booking->room?->floor ?? '-' }}
                                            · {{ $booking->booking_date?->translatedFormat('d M Y') }}
                                            · {{ substr((string) $booking->start_time, 0, 5) }} -
                                            {{ substr((string) $booking->end_time, 0, 5) }} WIB
                                        </small>

                                    </div>

                                    <div class="return-form-field">

                                        <label>Kondisi Ruangan</label>

                                        <div class="return-radio-group">

                                            <label class="return-radio-option">
                                                <input
                                                    type="radio"
                                                    name="condition"
                                                    value="good"
                                                    @checked(old('condition', 'good') === 'good')
                                                    required
                                                >
                                                <span class="radio-indicator"></span>
                                                <span>Baik</span>
                                            </label>

                                            <label class="return-radio-option">
                                                <input
                                                    type="radio"
                                                    name="condition"
                                                    value="damaged"
                                                    @checked(old('condition') === 'damaged')
                                                >
                                                <span class="radio-indicator"></span>
                                                <span>Ada Kerusakan</span>
                                            </label>

                                            <label class="return-radio-option">
                                                <input
                                                    type="radio"
                                                    name="condition"
                                                    value="other"
                                                    @checked(old('condition') === 'other')
                                                >
                                                <span class="radio-indicator"></span>
                                                <span>Lainnya</span>
                                            </label>

                                        </div>

                                        @error('condition')
                                            <small class="return-error">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <div class="return-form-field">

                                        <div class="return-upload-heading">
                                            <label for="returnPhoto">
                                                Unggah Foto Dokumentasi
                                            </label>
                                            <span>Wajib</span>
                                        </div>

                                        <label
                                            for="returnPhoto"
                                            class="return-upload-box"
                                            id="returnUploadBox"
                                        >

                                            <div class="return-upload-icon" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 16V4m0 0L7.5 8.5M12 4l4.5 4.5"/>
                                                    <path d="M5 14.5v3A2.5 2.5 0 0 0 7.5 20h9a2.5 2.5 0 0 0 2.5-2.5v-3"/>
                                                </svg>
                                            </div>

                                            <strong id="returnUploadText">
                                                Pilih foto atau tarik file ke sini
                                            </strong>

                                            <small>JPG atau PNG · Maksimal 5 MB</small>

                                            <img
                                                id="returnPhotoPreview"
                                                src=""
                                                alt="Preview foto"
                                            >

                                        </label>

                                        <input
                                            type="file"
                                            name="photo"
                                            id="returnPhoto"
                                            accept="image/jpeg,image/png"
                                            hidden
                                            required
                                        >

                                        @error('photo')
                                            <small class="return-error">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <div class="return-form-field">

                                        <label for="returnNotes">
                                            Catatan Tambahan (Opsional)
                                        </label>

                                        <textarea
                                            name="notes"
                                            id="returnNotes"
                                            rows="4"
                                            maxlength="2000"
                                            placeholder="Tambahkan keterangan kondisi ruangan atau perlengkapan..."
                                        >{{ old('notes') }}</textarea>

                                        @error('notes')
                                            <small class="return-error">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <button
                                        type="submit"
                                        class="return-submit-button"
                                        id="returnSubmitButton"
                                    >

                                        <svg viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path d="m22 2-7 20-4-9-9-4Z"/>
                                            <path d="M22 2 11 13"/>
                                        </svg>

                                        <span>Kirim Pengembalian</span>

                                    </button>

                                </form>

                            @endif

                        </section>

                    </aside>

                </div>

            </div>

        </section>

    </main>

</div>

<script src="{{ asset('js/booking-return.js') }}" defer></script>
<script src="{{ asset('js/dashboard.js') }}" defer></script>

</body>
</html>