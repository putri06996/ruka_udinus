<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    /**
     * Menampilkan kalender dan ketersediaan ruangan mahasiswa.
     */
    public function index(Request $request)
    {
        // Zona waktu aplikasi
        $timezone = 'Asia/Jakarta';

        // Ambil seluruh data ruangan
        $rooms = Room::orderBy('floor')
            ->orderBy('name')
            ->get();

        // Gambar ruangan
        $roomImages = [
            // Sesuaikan dengan nama file gambar di public/images
            // 'Nama Ruangan' => 'nama-file.jpg',
        ];

        // Filter ruangan
        $roomParam = $request->query(
            'room',
            $rooms->first()?->id ?? 'all'
        );

        $isAllRooms = $roomParam === 'all';

        $selectedRoom = $isAllRooms
            ? null
            : Room::find($roomParam);

        // Jika ID ruangan tidak ditemukan, tampilkan semua ruangan
        if (!$isAllRooms && !$selectedRoom) {
            $isAllRooms = true;
        }

        // Filter lantai
        $selectedFloor = $request->query('floor', 'all');

        if ($selectedFloor === 'all') {
            $selectedFloor = null;
        }

        // Ambil bulan yang dipilih
        try {
            $monthStart = $request->filled('month')
                ? Carbon::createFromFormat(
                    'Y-m',
                    $request->query('month'),
                    $timezone
                )->startOfMonth()
                : Carbon::now($timezone)->startOfMonth();
        } catch (\Exception $e) {
            $monthStart = Carbon::now($timezone)->startOfMonth();
        }

        $monthEnd = $monthStart->copy()->endOfMonth();

        // Ambil tanggal yang dipilih
        try {
            $selectedDate = $request->filled('date')
                ? Carbon::parse(
                    $request->query('date'),
                    $timezone
                )
                : Carbon::now($timezone);
        } catch (\Exception $e) {
            $selectedDate = Carbon::now($timezone);
        }

        // Pastikan tanggal berada di bulan yang dipilih
        if (
            $selectedDate->format('Y-m') !==
            $monthStart->format('Y-m')
        ) {
            $selectedDate = $monthStart->copy();
        }

        // Awal dan akhir minggu (Senin - Minggu)
        $startOfWeek = $selectedDate->copy()->startOfWeek(
            Carbon::MONDAY
        );

        $endOfWeek = $selectedDate->copy()->endOfWeek(
            Carbon::SUNDAY
        );

        // Daftar hari dalam kalender mingguan
        $weekDays = collect();

        for ($i = 0; $i < 7; $i++) {
            $weekDays->push(
                $startOfWeek->copy()->addDays($i)
            );
        }

        // Jam kalender: 07.00 - 18.00
        $hours = range(7, 18);

        /*
        |--------------------------------------------------------------------------
        | DATA JADWAL KALENDER
        |--------------------------------------------------------------------------
        |
        | Hanya booking berstatus approved yang ditampilkan.
        | Booking pending dan rejected tidak ditampilkan
        | sebagai jadwal resmi kepada mahasiswa.
        |
        */

        $bookingQuery = Booking::with('room')
            ->whereBetween('booking_date', [
                $startOfWeek->toDateString(),
                $endOfWeek->toDateString()
            ])
            ->where('status', 'approved');

        // Filter berdasarkan ruangan
        if ($selectedRoom) {
            $bookingQuery->where(
                'room_id',
                $selectedRoom->id
            );
        }

        // Filter berdasarkan lantai
        if ($selectedFloor !== null) {
            $bookingQuery->whereHas('room', function ($query) use ($selectedFloor) {
                $query->where('floor', $selectedFloor);
            });
        }

        // Semua jadwal yang sudah disetujui
        $bookings = $bookingQuery
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get();

        // Jadwal pada tanggal yang sedang dipilih
        $dailyBookings = $bookings
            ->filter(function ($booking) use ($selectedDate) {
                return Carbon::parse($booking->booking_date)
                    ->toDateString() === $selectedDate->toDateString();
            })
            ->sortBy('start_time')
            ->values();

        // Slot waktu yang tersedia pada tabel harian
        $timeSlots = [
            [
                'start' => '09:00',
                'end' => '11:00',
            ],
            [
                'start' => '11:00',
                'end' => '13:00',
            ],
            [
                'start' => '13:00',
                'end' => '15:00',
            ],
            [
                'start' => '15:00',
                'end' => '17:00',
            ],
        ];

        // Tampilkan kalender mahasiswa
        return view('mhs.schedule.index', compact(
            'rooms',
            'selectedRoom',
            'selectedDate',
            'monthStart',
            'monthEnd',
            'startOfWeek',
            'endOfWeek',
            'weekDays',
            'hours',
            'bookings',
            'dailyBookings',
            'timeSlots',
            'roomImages'
        ));
    }

    /**
     * Menyimpan pengajuan peminjaman dari kalender.
     */
    public function store(Request $request)
    {
        // Validasi data pengajuan
        $validated = $request->validate([
            'room_id' => [
                'required',
                'exists:rooms,id',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'organization' => [
                'required',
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
        ]);

        // Pastikan jam peminjaman tidak bertabrakan
        $isConflict = Booking::where(
                'room_id',
                $validated['room_id']
            )
            ->whereDate(
                'booking_date',
                $validated['booking_date']
            )
            ->whereIn('status', [
                'pending',
                'approved',
            ])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($isConflict) {
            return back()
                ->withInput()
                ->withErrors([
                    'booking' => 'Jadwal ruangan sudah digunakan atau sedang menunggu persetujuan pada waktu tersebut.',
                ]);
        }

        // Simpan pengajuan dengan status pending
        Booking::create([
            'room_id' => $validated['room_id'],
            'title' => $validated['title'],
            'organization' => $validated['organization'],
            'booking_date' => $validated['booking_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('schedule.index', [
                'room' => $validated['room_id'],
                'date' => $validated['booking_date'],
                'month' => Carbon::parse(
                    $validated['booking_date']
                )->format('Y-m'),
            ])
            ->with(
                'success',
                'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan admin.'
            );
    }
}
