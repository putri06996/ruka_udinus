<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Models\BookingDocument;
use App\Models\BookingReturn;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Notifications\RukaNotification;

class BookingController extends Controller
{
    /**
     * Menampilkan halaman pengajuan peminjaman.
     */
    public function create(Request $request)
    {
        $rooms = Room::orderBy('floor')
            ->orderBy('name')
            ->get();

        $selectedRoomId = $request->query('room');

        return view('mhs.booking.create', compact(
            'rooms',
            'selectedRoomId'
        ));
    }
    
    /**
     * Menyimpan pengajuan peminjaman.
     */
    public function store(Request $request)
    {
        // 1. VALIDASI INFORMASI PENGAJUAN
        $validated = $request->validate([

            // Informasi kegiatan
            'title' => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'activity_type' => ['required', 'string', 'max:100'],
            'participant_count' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],

            // Detail peminjaman
            'room_id' => ['required', 'exists:rooms,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time'
            ],

            // Penanggung jawab
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:25'],

            // Informasi akademik
            'academic_year' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'in:Gasal,Genap'],

            // Dokumen pendukung
            'documents' => ['nullable', 'array'],
            'documents.*' => [
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120'
            ],

            'document_types' => ['nullable', 'array'],
            'document_types.*' => [
                'nullable',
                'in:surat_permohonan,proposal,dokumen_pendukung'
            ],

        ], [
            'room_id.required' => 'Silakan pilih ruangan.',
            'room_id.exists' => 'Ruangan yang dipilih tidak ditemukan.',
            'booking_date.after_or_equal' => 'Tanggal peminjaman tidak boleh sebelum hari ini.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
            'documents.*.mimes' => 'Dokumen harus berformat PDF, JPG, JPEG, atau PNG.',
            'documents.*.max' => 'Ukuran setiap dokumen maksimal 5 MB.',
        ]);

        // 2. PROSES PENYIMPANAN DATA BOOKING
        $booking = DB::transaction(function () use ($request, $validated) {

            // Kunci data ruangan selama pemeriksaan jadwal
            Room::whereKey($validated['room_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Cek bentrok jadwal
            $conflict = Booking::where('room_id', $validated['room_id'])
                ->whereDate('booking_date', $validated['booking_date'])
                ->whereIn('status', ['pending', 'approved'])
                ->where('start_time', '<', $validated['end_time'])
                ->where('end_time', '>', $validated['start_time'])
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'booking' => 'Ruangan sudah memiliki jadwal pada waktu tersebut. Silakan pilih waktu lain.',
                ]);
            }

            // Simpan data pengajuan
            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'room_id' => $validated['room_id'],

                'title' => $validated['title'],
                'organization' => $validated['organization'],

                'activity_type' => $validated['activity_type'],
                'participant_count' => $validated['participant_count'],
                'description' => $validated['description'] ?? null,

                'booking_date' => $validated['booking_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],

                'contact_name' => $validated['contact_name'],
                'contact_phone' => $validated['contact_phone'],

                'academic_year' => $validated['academic_year'],
                'semester' => $validated['semester'],

                'status' => 'pending',
            ]);

            // Simpan dokumen pendukung
            $documents = $request->file('documents', []);

            foreach ($documents as $index => $file) {

                $path = $file->store(
                    'booking-documents',
                    'public'
                );

                BookingDocument::create([
                    'booking_id' => $booking->id,

                    'document_type' =>
                        $validated['document_types'][$index]
                        ?? 'dokumen_pendukung',

                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }

            return $booking;
        });

        // 3. NOTIFIKASI UNTUK MAHASISWA
        $request->user()->notify(
            new RukaNotification(
                'Pengajuan berhasil dikirim',
                'Pengajuan "' . $booking->title . '" berhasil dikirim dan menunggu persetujuan Admin TU.',
                route('booking.show', $booking->id, false),
                'file-text',
                'blue'
            )
        );

        // 4. NOTIFIKASI UNTUK SELURUH ADMIN TU
        User::where('role', 'admin_tu')
            ->get()
            ->each(function ($admin) use ($booking) {

                $admin->notify(
                    new RukaNotification(
                        'Pengajuan peminjaman baru',
                        'Ada pengajuan baru "' . $booking->title . '" yang perlu diperiksa.',
                        route('admin.bookings.show', $booking->id, false),
                        'file-text',
                        'orange'
                    )
                );
            });

        // 5. KEMBALI SETELAH PENGAJUAN BERHASIL
        return redirect()
            ->route('booking.create')
            ->with(
                'success',
                'Pengajuan peminjaman berhasil dikirim dan menunggu verifikasi Tata Usaha.'
            );
    }

    /**
     * Menampilkan daftar pengajuan milik pengguna yang sedang login.
     */
    public function myBookings(Request $request)
    {
        $userId = $request->user()->id;

        // Query dasar: hanya pengajuan milik pengguna login
        $baseQuery = Booking::with('bookingReturn')
        ->leftJoin(
            'rooms',
            'bookings.room_id',
            '=',
            'rooms.id'
        )
        ->where('bookings.user_id', $userId);

        // Ringkasan jumlah pengajuan
        $totalPengajuan = (clone $baseQuery)->count();

        $menunggu = (clone $baseQuery)
            ->where('bookings.status', 'pending')
            ->count();

        $disetujui = (clone $baseQuery)
            ->where('bookings.status', 'approved')
            ->count();

        $ditolak = (clone $baseQuery)
            ->where('bookings.status', 'rejected')
            ->count();

        // Query daftar pengajuan
        $query = (clone $baseQuery)
            ->select('bookings.*', 'rooms.name as room_name');

        // Pencarian nama kegiatan, organisasi, atau ruangan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('bookings.title', 'like', "%{$search}%")
                    ->orWhere('bookings.organization', 'like', "%{$search}%")
                    ->orWhere('rooms.name', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('bookings.status', $request->status);
        }

        // Filter jenis kegiatan
        if ($request->filled('activity_type')) {
            $query->where(
                'bookings.activity_type',
                $request->activity_type
            );
        }

        // Filter tanggal mulai
        if ($request->filled('start_date')) {
            $query->whereDate(
                'bookings.booking_date',
                '>=',
                $request->start_date
            );
        }

        // Filter tanggal selesai
        if ($request->filled('end_date')) {
            $query->whereDate(
                'bookings.booking_date',
                '<=',
                $request->end_date
            );
        }

        // Ambil data pengajuan terbaru
        $bookings = $query
            ->orderByDesc('bookings.created_at')
            ->paginate(10)
            ->withQueryString();

        return view('mhs.booking.mine', compact(
            'bookings',
            'totalPengajuan',
            'menunggu',
            'disetujui',
            'ditolak'
        ));
    }
  
    /**
     * Menampilkan detail peminjaman dan formulir pengembalian.
     */
    public function show(Request $request, Booking $booking)
    {
        // Batasi akses untuk mahasiswa dan ormawa
        abort_unless(
            in_array($request->user()->role, [
                'mahasiswa',
                'ormawa',
            ], true),
            403
        );

        // Pastikan pengajuan milik pengguna yang login
        abort_unless(
            (int) $booking->user_id === (int) $request->user()->id,
            404
        );

        // Ambil seluruh relasi yang dibutuhkan
        $booking->load([
            'user',
            'room',
            'documents',
            'reviewer',
            'bookingReturn',
        ]);

        // Hitung waktu berakhirnya peminjaman
        $bookingEndAt = Carbon::parse(
            $booking->booking_date->format('Y-m-d')
            . ' '
            . $booking->end_time
        );

        // Formulir aktif jika waktu peminjaman sudah berakhir
        $returnPeriodEnded = now()->greaterThanOrEqualTo(
            $bookingEndAt
        );

        $returnEligible =
            $booking->status === 'approved'
            && $returnPeriodEnded;

        return view('mhs.booking.show', compact(
            'booking',
            'returnPeriodEnded',
            'returnEligible'
        ));
    }

    /**
     * Membatalkan pengajuan atau peminjaman sebelum hari H.
     */
    public function cancel(Request $request, Booking $booking)
    {
        abort_unless(
            in_array($request->user()->role, ['mahasiswa', 'ormawa'], true),
            403
        );

        abort_unless(
            (int) $booking->user_id === (int) $request->user()->id,
            404
        );

        // Hanya pengajuan pending atau approved yang bisa dibatalkan.
        abort_unless(
            in_array($booking->status, ['pending', 'approved'], true),
            403,
            'Pengajuan ini tidak dapat dibatalkan.'
        );

        // Pembatalan hanya dapat dilakukan sebelum tanggal peminjaman.
        if ($booking->booking_date->toDateString() <= now()->toDateString()) {
            return back()->with(
                'error',
                'Pembatalan hanya dapat dilakukan sebelum hari peminjaman.'
            );
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('booking.mine')
            ->with(
                'success',
                'Peminjaman berhasil dibatalkan.'
            );
    }

    /**
     * Menampilkan halaman konfirmasi pengembalian.
     */
    public function showReturn(Request $request, Booking $booking)
    {
        // Hak akses mahasiswa dan ormawa
        abort_unless(
            in_array($request->user()->role, ['mahasiswa', 'ormawa'], true),
            403
        );

        // Pastikan pengajuan milik pengguna yang login
        abort_unless(
            (int) $booking->user_id === (int) $request->user()->id,
            404
        );

        // Muat relasi yang diperlukan halaman return
        $booking->load([
            'user',
            'room',
            'documents',
            'bookingReturn',
        ]);

        // Hitung waktu berakhirnya peminjaman
        $bookingEndAt = \Carbon\Carbon::parse(
            $booking->booking_date->format('Y-m-d')
            . ' '
            . $booking->end_time
        );

        // Periksa apakah waktu peminjaman sudah berakhir
        $returnPeriodEnded = now()->greaterThanOrEqualTo(
            $bookingEndAt
        );

        // Syarat pengembalian
        $returnEligible =
            $booking->status === 'approved'
            && $returnPeriodEnded;

        return view('mhs.booking.return', compact(
            'booking',
            'returnPeriodEnded',
            'returnEligible'
        ));
    }

    /**
     * Menyimpan konfirmasi pengembalian ruangan.
     */
    public function storeReturn(Request $request, Booking $booking)
    {
        // Hak akses mahasiswa dan ormawa
        abort_unless(
            in_array($request->user()->role, [
                'mahasiswa',
                'ormawa',
            ], true),
            403
        );

        // Pastikan booking milik pengguna
        abort_unless(
            (int) $booking->user_id === (int) $request->user()->id,
            404
        );

        // Pengembalian hanya untuk peminjaman disetujui
        abort_unless(
            $booking->status === 'approved',
            403
        );

        // Pastikan waktu peminjaman telah berakhir
        $bookingEndAt = Carbon::parse(
            $booking->booking_date->format('Y-m-d')
            . ' '
            . $booking->end_time
        );

        if (now()->lt($bookingEndAt)) {
            return back()->withErrors([
                'return' => 'Konfirmasi pengembalian hanya dapat dilakukan setelah waktu peminjaman berakhir.',
            ]);
        }

        // Cegah pengiriman konfirmasi berulang
        if ($booking->bookingReturn()->exists()) {
            return redirect()
                ->route('booking.show', $booking->id)
                ->with(
                    'error',
                    'Konfirmasi pengembalian sudah pernah dikirim.'
                );
        }

        // Validasi formulir
        $validated = $request->validate([
            'condition' => [
                'required',
                'in:good,damaged,other',
            ],

            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'condition.required' =>
                'Silakan pilih kondisi ruangan.',

            'photo.required' =>
                'Foto dokumentasi pengembalian wajib diunggah.',

            'photo.image' =>
                'File harus berupa gambar.',

            'photo.mimes' =>
                'Foto harus berformat JPG, JPEG, atau PNG.',

            'photo.max' =>
                'Ukuran foto maksimal 5 MB.',
        ]);

        // Simpan foto ke storage public
        $photoPath = $request->file('photo')->store(
            'booking-returns',
            'public'
        );

        try {
            \Illuminate\Support\Facades\DB::transaction(
                function () use (
                    $booking,
                    $request,
                    $validated,
                    $photoPath
                ) {
                    // Kunci booking untuk mencegah pengiriman bersamaan
                    $lockedBooking = Booking::whereKey($booking->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    // Periksa kembali apakah sudah ada pengembalian
                    if ($lockedBooking->bookingReturn()->exists()) {
                        throw ValidationException::withMessages([
                            'return' =>
                                'Konfirmasi pengembalian sudah dikirim sebelumnya.',
                        ]);
                    }

                    // Simpan data pengembalian
                    $lockedBooking->bookingReturn()->create([
                        'user_id' => $request->user()->id,

                        'condition' => $validated['condition'],

                        'photo_path' => $photoPath,

                        'notes' => $validated['notes'] ?? null,

                        'status' => 'submitted',

                        'submitted_at' => now(),
                    ]);
                }
            );
        } catch (\Throwable $exception) {
            // Hapus file jika proses database gagal
            Storage::disk('public')->delete($photoPath);

            throw $exception;
        }

        // Notifikasi untuk Admin TU
        User::where('role', 'admin_tu')->get()->each(function ($admin) use ($booking) {
            $admin->notify(
                new RukaNotification(
                    'Konfirmasi pengembalian baru',
                    'Mahasiswa telah mengirim konfirmasi pengembalian untuk "' . $booking->title . '".',
                    route('admin.bookings.show', $booking->id, false),
                    'clipboard-check',
                    'orange'
                )
            );
        });

        return redirect()
            ->route('booking.show', $booking->id)
            ->with(
                'success',
                'Konfirmasi pengembalian berhasil dikirim dan menunggu verifikasi Admin TU.'
            );
    }

    /**
     * Menampilkan detail pengajuan milik pengguna yang sedang login.
     * Pengguna tidak dapat membuka detail pengajuan milik akun lain.
     */
    public function showMine(Request $request, Booking $booking)
    {
        abort_unless(
            in_array($request->user()->role, ['mahasiswa', 'ormawa'], true),
            403
        );

        abort_unless($booking->user_id === $request->user()->id, 404);

        $booking->load([
            'user',
            'room',
            'documents',
            'reviewer',
        ]);

        $isCompleted = $booking->status === 'approved'
            && ($booking->booking_date->format('Y-m-d') < now()->toDateString()
                || ($booking->booking_date->isToday()
                    && $booking->end_time <= now()->format('H:i:s')));

        return view('mhs.booking.show', compact('booking', 'isCompleted'));
    }

    /**
     * Menampilkan riwayat peminjaman yang sudah selesai dilaksanakan.
     */
    public function history(Request $request)
    {
        $today = now()->toDateString();
        $currentTime = now()->format('H:i:s');
        $userId = $request->user()->id;

        // Query dasar: hanya pengajuan milik pengguna,
        // berstatus disetujui, dan waktu pelaksanaannya sudah selesai.
        $baseQuery = Booking::query()
            ->leftJoin('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->where('bookings.user_id', $userId)
            ->where('bookings.status', 'approved')
            ->where(function ($query) use ($today, $currentTime) {
                $query->whereDate('bookings.booking_date', '<', $today)
                    ->orWhere(function ($subQuery) use ($today, $currentTime) {
                        $subQuery->whereDate('bookings.booking_date', $today)
                            ->where('bookings.end_time', '<=', $currentTime);
                    });
            });

        // Ringkasan riwayat
        $totalRiwayat = (clone $baseQuery)->count();

        $totalPeserta = (clone $baseQuery)
            ->sum('bookings.participant_count');

        $totalRuangan = (clone $baseQuery)
            ->distinct('bookings.room_id')
            ->count('bookings.room_id');

        $riwayatBulanIni = (clone $baseQuery)
            ->whereMonth('bookings.booking_date', now()->month)
            ->whereYear('bookings.booking_date', now()->year)
            ->count();

        // Query daftar riwayat
        $query = (clone $baseQuery)
            ->select(
                'bookings.*',
                'rooms.name as room_name'
            );

        // Pencarian kegiatan, organisasi, atau ruangan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('bookings.title', 'like', "%{$search}%")
                    ->orWhere('bookings.organization', 'like', "%{$search}%")
                    ->orWhere('rooms.name', 'like', "%{$search}%");
            });
        }

        // Filter bulan pelaksanaan
        if ($request->filled('month')) {
            $query->whereMonth(
                'bookings.booking_date',
                $request->month
            );
        }

        // Filter tahun pelaksanaan
        if ($request->filled('year')) {
            $query->whereYear(
                'bookings.booking_date',
                $request->year
            );
        }

        // Urutkan dari pelaksanaan paling baru
        $histories = $query
            ->orderByDesc('bookings.booking_date')
            ->orderByDesc('bookings.end_time')
            ->paginate(10)
            ->withQueryString();

        // Pilihan tahun berdasarkan riwayat pengguna
        $availableYears = (clone $baseQuery)
            ->selectRaw('YEAR(bookings.booking_date) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('mhs.booking.history', compact(
            'histories',
            'totalRiwayat',
            'totalPeserta',
            'totalRuangan',
            'riwayatBulanIni',
            'availableYears'
        ));
    }
}
