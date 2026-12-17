<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Notifications\RukaNotification;
use App\Models\BookingReturn;

class AdminBookingController extends Controller
{
    private function ensureAdmin(Request $request): void
    {
        abort_unless(
            $request->user()?->role === 'admin_tu',
            403
        );
    }

    
    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $query = Booking::with([
            'user',
            'room',
            'documents',
            'returnRecord',
        ]);

        // PENCARIAN
        if ($request->filled('search')) {
            $keyword = trim($request->input('search'));

            $query->where(function ($builder) use ($keyword) {
                $builder->where('title', 'like', "%{$keyword}%")
                    ->orWhere('organization', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhere('nim', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('room', function ($roomQuery) use ($keyword) {
                        $roomQuery->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

       
        // FILTER STATUS PENGAJUAN
        $allowedStatuses = [
            'pending',
            'approved',
            'rejected',
            'cancelled',
        ];

        if (
            $request->filled('status') &&
            in_array($request->status, $allowedStatuses, true)
        ) {
            $query->where('status', $request->status);
        }

        // FILTER STATUS PENGEMBALIAN
        $returnStatus = $request->input('return_status');

        if (in_array($returnStatus, ['submitted', 'verified'], true)) {
            $query->whereHas('returnRecord', function ($returnQuery) use ($returnStatus) {
                $returnQuery->where('status', $returnStatus);
            });
        } elseif ($request->input('status') === 'returned') {
            $query->whereHas('returnRecord', function ($returnQuery) {
                $returnQuery->where('status', 'verified');
            });
        }

        // FILTER JENIS KEGIATAN
        if ($request->filled('activity_type')) {
            $query->where('activity_type', $request->activity_type);
        }

        // FILTER TANGGAL
        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        // FILTER STATUS PENGEMBALIAN
        if ($request->input('return_status') === 'verified') {
            $query->whereHas('returnRecord', function ($returnQuery) {
                $returnQuery->where('status', 'verified');
            });
        }

        $bookings = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // STATISTIK
        $today = now()->toDateString();

        $month = now()->month;
        $year = now()->year;

        $counts = [
            'all' => Booking::count(),

            'pending' => Booking::where('status', 'pending')->count(),

            'today' => Booking::whereDate('created_at', $today)->count(),

            'approved' => Booking::where('status', 'approved')
                ->whereMonth('updated_at', $month)
                ->whereYear('updated_at', $year)
                ->count(),

            'rejected' => Booking::where('status', 'rejected')
                ->whereMonth('updated_at', $month)
                ->whereYear('updated_at', $year)
                ->count(),

            // HANYA PENGEMBALIAN YANG SUDAH DIVERIFIKASI TU
            'returned' => BookingReturn::where('status', 'verified')->count(),

            // PENGEMBALIAN YANG MENUNGGU VERIFIKASI
            'return_pending' => BookingReturn::where('status', 'submitted')->count(),
        ];

        $activityTypes = Booking::query()
            ->whereNotNull('activity_type')
            ->where('activity_type', '!=', '')
            ->distinct()
            ->orderBy('activity_type')
            ->pluck('activity_type');

        // NOTIFIKASI ADMIN
        $user = $request->user();

        $notifikasiBelumDibaca = 0;
        $notifikasiTerbaru = collect();

        if (method_exists($user, 'unreadNotifications')) {
            $notifikasiBelumDibaca = $user->unreadNotifications()->count();

            $notifikasiTerbaru = $user
                ->notifications()
                ->latest()
                ->take(5)
                ->get();
        }

        return view('admin.bookings.index', compact(
            'bookings',
            'counts',
            'activityTypes',
            'notifikasiBelumDibaca',
            'notifikasiTerbaru'
        ));
    }
 
    public function show(Request $request, Booking $booking)
    {
        $this->ensureAdmin($request);

       $booking->load([
            'user',
            'room',
            'documents',
            'reviewer',
            'bookingReturn.user',
            'bookingReturn.verifier',
        ]);

        // Hitung pengajuan yang masih menunggu persetujuan
        $menunggu = Booking::where('status', 'pending')->count();

        return view('admin.bookings.show', compact(
            'booking',
            'menunggu'
        ));
    }
    /**
     * Verifikasi pengembalian oleh Petugas TU.
     */
    public function verifyReturn(Request $request, Booking $booking)
    {
        $this->ensureAdmin($request);

        $return = $booking->returnRecord;

        if (!$return) {
            return back()->withErrors([
                'return' => 'Data pengembalian belum dikirim oleh peminjam.',
            ]);
        }

        if ($return->status !== 'submitted') {
            return back()->withErrors([
                'return' => 'Pengembalian ini sudah diproses atau belum dapat diverifikasi.',
            ]);
        }

        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $return->update([
            'status' => 'verified',
            'verified_by' => $request->user()->id,
            'admin_note' => $validated['admin_note'] ?? null,
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pengembalian berhasil diverifikasi oleh Petugas TU.');
    }

    public function approve(Request $request, Booking $booking)
    {
        $this->ensureAdmin($request);

        if ($booking->status !== 'pending') {

            return back()->withErrors([
                'decision' => 'Pengajuan ini sudah diproses sebelumnya.',
            ]);

        }

        $booking->update([
            'status' => 'approved',
            'rejection_reason' => null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $booking->user->notify(
            new RukaNotification(
                'Pengajuan disetujui',
                'Pengajuan "' . $booking->title . '" telah disetujui oleh Admin TU.',
                route('booking.show', $booking->id, false),
                'check-circle',
                'green'
            )
        );

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pengajuan berhasil disetujui.');
    }

    public function reject(Request $request, Booking $booking)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        if ($booking->status !== 'pending') {

            return back()->withErrors([
                'decision' => 'Pengajuan ini sudah diproses sebelumnya.',
            ]);

        }

        $booking->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $booking->user->notify(
            new RukaNotification(
                'Pengajuan ditolak',
                'Pengajuan "' . $booking->title . '" ditolak. Alasan: ' . $validated['rejection_reason'],
                route('booking.show', $booking->id, false),
                'x-circle',
                'red'
            )
        );

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pengajuan berhasil ditolak.');
    }

    public function reports(Request $request)
    {
        $this->ensureAdmin($request);

        // FILTER
        $academicYear = $request->input('academic_year');
        $activityType = $request->input('activity_type');
        $status = $request->input('status');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        // BASE QUERY
        $query = Booking::with([
            'user',
            'room',
            'reviewer',
            'returnRecord',
        ]);

        // Filter tahun akademik
        if ($academicYear) {
            $query->where('academic_year', $academicYear);
        }

        // Filter jenis kegiatan
        if ($activityType) {
            $query->where('activity_type', $activityType);
        }

        // Filter status
        $allowedStatuses = [
            'pending',
            'approved',
            'rejected',
            'cancelled',
        ];

        if ($status === 'returned') {
            $query->whereHas('returnRecord', function ($returnQuery) {
                $returnQuery->where('status', 'verified');
            });
        } elseif (in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        }

        // Filter tanggal
        if ($dateFrom) {
            $query->whereDate('booking_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('booking_date', '<=', $dateTo);
        }

        // AMBIL DATA
        $bookings = $query
            ->orderByDesc('booking_date')
            ->get();

        // STATISTIK UTAMA
        $totalPengajuan = $bookings->count();

        $disetujui = $bookings
            ->where('status', 'approved')
            ->count();

        $menunggu = $bookings
            ->where('status', 'pending')
            ->count();

        $ditolak = $bookings
            ->where('status', 'rejected')
            ->count();

        $dibatalkan = $bookings
            ->where('status', 'cancelled')
            ->count();

        $persetujuan = $totalPengajuan > 0
            ? round(($disetujui / $totalPengajuan) * 100, 1)
            : 0;

        // JUMLAH PENGEMBALIAN YANG SUDAH DIVERIFIKASI
        $dikembalikan = $bookings
            ->filter(function ($booking) {
                return $booking->returnRecord?->status === 'verified';
            })
            ->count();

        $tingkatPemakaian = $persetujuan;

        // STATISTIK PER BULAN
        // Menggunakan collection agar kompatibel dengan SQLite dan MySQL.
        $monthlyStats = collect(range(1, 12))->map(function ($month) use ($bookings) {

            $monthlyBookings = $bookings->filter(function ($booking) use ($month) {
                return $booking->booking_date &&
                    (int) $booking->booking_date->format('n') === $month &&
                    (int) $booking->booking_date->format('Y') === (int) now()->year;
            });

            return [
                'month' => $month,
                'approved' => $monthlyBookings->where('status', 'approved')->count(),
                'pending' => $monthlyBookings->where('status', 'pending')->count(),
                'rejected' => $monthlyBookings->where('status', 'rejected')->count(),
            ];


// JUMLAH PENGEMBALIAN YANG SUDAH DIVERIFIKASI
$dikembalikan = $bookings
    ->filter(function ($booking) {
        return $booking->returnRecord?->status === 'verified';
    })
    ->count();
        })->values();

        // RANKING RUANGAN
        $roomStats = \App\Models\Room::all()
            ->map(function ($room) use ($bookings) {

                $roomBookings = $bookings->where('room_id', $room->id);

                $total = $roomBookings->count();

                $approved = $roomBookings
                    ->where('status', 'approved')
                    ->count();

                $rejected = $roomBookings
                    ->where('status', 'rejected')
                    ->count();

                $pending = $roomBookings
                    ->where('status', 'pending')
                    ->count();

                return (object) [
                    'id' => $room->id,
                    'name' => $room->name,
                    'building' => $room->building,
                    'floor' => $room->floor,
                    'capacity' => $room->capacity,
                    'total_bookings' => $total,
                    'approved_bookings' => $approved,
                    'rejected_bookings' => $rejected,
                    'pending_bookings' => $pending,
                    'usage_rate' => $total > 0
                        ? round(($approved / $total) * 100, 1)
                        : 0,
                ];
            })
            ->filter(fn ($room) => $room->total_bookings > 0)
            ->sortByDesc('total_bookings')
            ->take(5)
            ->values();

        // AKTIVITAS TERBARU
        $activities = $bookings
            ->sortByDesc('updated_at')
            ->take(8)
            ->values();

        // FILTER OPTIONS
        $academicYears = Booking::whereNotNull('academic_year')
            ->where('academic_year', '!=', '')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        $activityTypes = Booking::whereNotNull('activity_type')
            ->where('activity_type', '!=', '')
            ->distinct()
            ->orderBy('activity_type')
            ->pluck('activity_type');

        // NOTIFIKASI ADMIN
        $user = $request->user();

        $notifikasiBelumDibaca = 0;
        $notifikasiTerbaru = collect();

        if (method_exists($user, 'unreadNotifications')) {
            $notifikasiBelumDibaca = $user
                ->unreadNotifications()
                ->count();

            $notifikasiTerbaru = $user
                ->notifications()
                ->latest()
                ->take(5)
                ->get();
        }

        
        return view('admin.bookings.reports', compact(
            'totalPengajuan',
            'disetujui',
            'menunggu',
            'ditolak',
            'dibatalkan',
            'dikembalikan',
            'persetujuan',
            'tingkatPemakaian',
            'monthlyStats',
            'roomStats',
            'activities',
            'academicYears',
            'activityTypes',
            'academicYear',
            'activityType',
            'status',
            'dateFrom',
            'dateTo',
            'notifikasiBelumDibaca',
            'notifikasiTerbaru'
        ));
    }


    /**
     * EKSPOR LAPORAN PEMINJAMAN KE CSV
     */
    public function exportReports(Request $request)
    {
        $this->ensureAdmin($request);

        $query = Booking::with([
            'user',
            'room',
            'returnRecord',
        ]);

        if ($request->filled('academic_year')) {
            $query->where(
                'academic_year',
                $request->academic_year
            );
        }

        if ($request->filled('activity_type')) {
            $query->where(
                'activity_type',
                $request->activity_type
            );
        }

        $allowedStatuses = [
            'pending',
            'approved',
            'rejected',
            'cancelled',
        ];

        if ($request->status === 'returned') {
            $query->whereHas('returnRecord', function ($returnQuery) {
                $returnQuery->where('status', 'verified');
            });
        } elseif (in_array($request->status, $allowedStatuses, true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate(
                'booking_date',
                '>=',
                $request->date_from
            );
        }

        if ($request->filled('date_to')) {
            $query->whereDate(
                'booking_date',
                '<=',
                $request->date_to
            );
        }

        $bookings = $query
            ->orderBy('booking_date')
            ->get();

        return response()->streamDownload(function () use ($bookings) {

            $file = fopen('php://output', 'w');

            // UTF-8 BOM agar terbaca di Excel.
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Tanggal Peminjaman',
                'Nama Kegiatan',
                'Pemohon',
                'Organisasi',
                'Jenis Kegiatan',
                'Nama Ruangan',
                'Gedung',
                'Lantai',
                'Jumlah Peserta',
                'Jam Mulai',
                'Jam Selesai',
                'Tahun Akademik',
                'Semester',
                'Status',
            ], ';');

            foreach ($bookings as $booking) {

                fputcsv($file, [
                    $booking->booking_date?->format('d-m-Y'),
                    $booking->title,
                    $booking->user?->name ?? $booking->contact_name ?? '-',
                    $booking->organization ?? '-',
                    $booking->activity_type ?? '-',
                    $booking->room?->name ?? '-',
                    $booking->room?->building ?? '-',
                    $booking->room?->floor ?? '-',
                    $booking->participant_count ?? 0,
                    $booking->start_time,
                    $booking->end_time,
                    $booking->academic_year ?? '-',
                    $booking->semester ?? '-',
                    $booking->returnRecord?->status === 'verified'
                    ? 'Dikembalikan'
                    : ucfirst($booking->status),
                ], ';');
            }

            fclose($file);

        }, 'laporan-peminjaman-ruka-' . now()->format('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }


}
