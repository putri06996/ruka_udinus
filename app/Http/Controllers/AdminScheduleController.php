<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminScheduleController extends Controller
{
    /**
     * Memastikan pengguna adalah admin TU.
     */
    private function ensureAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin_tu',
            403
        );
    }

    /**
     * Halaman kalender jadwal khusus admin.
     */
    public function index(Request $request)
    {
        $this->ensureAdmin();

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | DATA PENGAJUAN DAN NOTIFIKASI ADMIN
        |--------------------------------------------------------------------------
        */

        // Jumlah pengajuan yang menunggu persetujuan.
        $menunggu = Booking::where('status', 'pending')->count();

        // Alias agar bisa digunakan pada sidebar.
        $jumlahMenungguSidebar = $menunggu;

        // Nilai default notifikasi.
        $notifikasiBelumDibaca = 0;
        $notifikasiTerbaru = collect();

        // Mengambil notifikasi jika fitur Laravel Notifications tersedia.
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

        /*
        |--------------------------------------------------------------------------
        | DATA KALENDER
        |--------------------------------------------------------------------------
        */

        $rooms = Room::orderBy('name')->get();

        $selectedDateInput = $request->query('date');

        try {
            $selectedDate = $selectedDateInput
                ? Carbon::parse($selectedDateInput, 'Asia/Jakarta')->startOfDay()
                : now('Asia/Jakarta')->startOfDay();
        } catch (\Throwable $exception) {
            $selectedDate = now('Asia/Jakarta')->startOfDay();
        }

        $viewMode = $request->query('view', 'week') === 'day'
            ? 'day'
            : 'week';

        $monthValue = $selectedDate->format('Y-m');

        $monthStart = $selectedDate->copy()->startOfMonth();
        $monthEnd = $selectedDate->copy()->endOfMonth();

        $calendarStart = $selectedDate->copy();

        $calendarEnd = $viewMode === 'day'
            ? $selectedDate->copy()
            : $selectedDate->copy()->addDays(6);

        /*
        |--------------------------------------------------------------------------
        | FILTER RUANGAN
        |--------------------------------------------------------------------------
        */

        $selectedRoom = null;

        if ($request->filled('room')) {
            $selectedRoom = $rooms->firstWhere(
                'id',
                (int) $request->query('room')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DAFTAR HARI KALENDER
        |--------------------------------------------------------------------------
        */

        $weekDays = collect();

        $cursor = $calendarStart->copy();

        while ($cursor->lte($calendarEnd)) {
            $weekDays->push($cursor->copy());
            $cursor->addDay();
        }

        /*
        |--------------------------------------------------------------------------
        | DATA BOOKING
        |--------------------------------------------------------------------------
        */

        $bookingQuery = Booking::with([
            'room',
            'user',
        ])
            ->whereBetween('booking_date', [
                $calendarStart->toDateString(),
                $calendarEnd->toDateString(),
            ])
            ->whereIn('status', [
                'pending',
                'approved',
                'rejected',
            ]);

        if ($selectedRoom) {
            $bookingQuery->where(
                'room_id',
                $selectedRoom->id
            );
        }

        $bookings = $bookingQuery
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | JADWAL HARI YANG DIPILIH
        |--------------------------------------------------------------------------
        */

        $dailyBookings = $bookings
            ->filter(function ($booking) use ($selectedDate) {
                return Carbon::parse($booking->booking_date)
                    ->isSameDay($selectedDate);
            })
            ->values();

        $selectedDate = $selectedDate->toDateString();

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('admin.bookings.schedule', compact(
            'rooms',
            'selectedRoom',
            'selectedDate',
            'monthStart',
            'monthEnd',
            'monthValue',
            'viewMode',
            'calendarStart',
            'calendarEnd',
            'weekDays',
            'bookings',
            'dailyBookings',

            // Data pengajuan dan notifikasi.
            'menunggu',
            'jumlahMenungguSidebar',
            'notifikasiBelumDibaca',
            'notifikasiTerbaru'
        ));
    }

    /**
     * Membuat jadwal langsung dari panel admin.
     */
    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $this->validateSchedule($request);

        if ($this->hasConflict($validated)) {
            return back()->withErrors([
                'booking' => 'Ruangan sudah memiliki jadwal pada rentang waktu tersebut. Pilih waktu lain.',
            ])->withInput();
        }

        $admin = Auth::user();

        $date = Carbon::parse(
            $validated['booking_date'],
            'Asia/Jakarta'
        );

        Booking::create([
            'user_id' => $admin->id,
            'room_id' => $validated['room_id'],
            'title' => $validated['title'],
            'organization' => $validated['organization'] ?? 'Administrasi FTC',
            'activity_type' => 'Lainnya',
            'participant_count' => 1,
            'description' => 'Jadwal ditambahkan oleh Petugas TU melalui kalender admin.',
            'contact_name' => $admin->name,
            'contact_phone' => $admin->phone ?? '-',
            'academic_year' => $this->academicYear($date),
            'semester' => $date->month >= 8 || $date->month === 1
                ? 'Gasal'
                : 'Genap',
            'booking_date' => $validated['booking_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => $validated['status'] ?? 'approved',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
        ]);

        return $this->redirectToCalendar(
            $validated,
            'Jadwal berhasil ditambahkan.'
        );
    }

    /**
     * Memperbarui jadwal yang dipilih dari kalender.
     */
    public function update(Request $request, Booking $booking)
    {
        $this->ensureAdmin();

        $validated = $this->validateSchedule($request);

        if ($this->hasConflict($validated, $booking->id)) {
            return back()->withErrors([
                'booking' => 'Ruangan sudah memiliki jadwal pada rentang waktu tersebut. Pilih waktu lain.',
            ])->withInput();
        }

        $admin = Auth::user();

        $booking->update([
            'room_id' => $validated['room_id'],
            'title' => $validated['title'],
            'organization' => $validated['organization'] ?? 'Administrasi FTC',
            'booking_date' => $validated['booking_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => $validated['status'] ?? $booking->status,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
        ]);

        return $this->redirectToCalendar(
            $validated,
            'Jadwal berhasil diperbarui.'
        );
    }

    /**
     * Validasi input jadwal.
     */
    private function validateSchedule(Request $request): array
    {
        return $request->validate([
            'room_id' => [
                'required',
                'integer',
                'exists:rooms,id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'organization' => [
                'nullable',
                'string',
                'max:255',
            ],
            'booking_date' => [
                'required',
                'date',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
            'status' => [
                'nullable',
                'in:pending,approved,rejected',
            ],
        ]);
    }

    /**
     * Memeriksa bentrok jadwal ruangan.
     */
    private function hasConflict(
        array $data,
        ?int $ignoreId = null
    ): bool {
        $query = Booking::where('room_id', $data['room_id'])
            ->whereDate('booking_date', $data['booking_date'])
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time']);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }

    /**
     * Redirect setelah menyimpan jadwal.
     */
    private function redirectToCalendar(
        array $data,
        string $message
    ) {
        return redirect()
            ->route('admin.schedule.index', [
                'room' => $data['room_id'],
                'month' => Carbon::parse(
                    $data['booking_date'],
                    'Asia/Jakarta'
                )->format('Y-m'),
                'date' => $data['booking_date'],
            ])
            ->with('success', $message);
    }

    /**
     * Menghitung tahun akademik.
     */
    private function academicYear(Carbon $date): string
    {
        $year = (int) $date->format('Y');

        $startYear = $date->month >= 8
            ? $year
            : $year - 1;

        return $startYear . '/' . ($startYear + 1);
    }
}
