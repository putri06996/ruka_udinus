<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\BookingReturn;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD MAHASISWA DAN ORMAWA
        |--------------------------------------------------------------------------
        */

        if (in_array($user->role, ['mahasiswa', 'ormawa'], true)) {

            $pengajuanSaya = Booking::query()
                ->where('user_id', $user->id);

            $totalPengajuan = (clone $pengajuanSaya)->count();

            $menunggu = (clone $pengajuanSaya)
                ->where('status', 'pending')
                ->count();

            $disetujui = (clone $pengajuanSaya)
                ->where('status', 'approved')
                ->count();

            $ditolak = (clone $pengajuanSaya)
                ->where('status', 'rejected')
                ->count();

            $pengajuanAktif = (clone $pengajuanSaya)
                ->whereIn('status', ['pending', 'approved'])
                ->count();

            $riwayatPeminjaman = (clone $pengajuanSaya)
                ->whereIn('status', ['completed', 'finished'])
                ->count();

            /*
            |--------------------------------------------------------------------------
            | JADWAL HARI INI
            |--------------------------------------------------------------------------
            */

            $jadwalHariIni = Booking::with('room')
                ->whereDate('booking_date', today())
                ->where('status', 'approved')
                ->orderBy('start_time')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | RUANGAN FAVORIT
            |--------------------------------------------------------------------------
            */

            $ruanganFavorit = Room::query()
                ->withCount([
                    'bookings as total_peminjaman' => function ($query) {
                        $query->where('status', 'approved');
                    }
                ])
                ->with([
                    'bookings' => function ($query) {
                        $query->where('status', 'approved')
                            ->whereDate('booking_date', '>=', today())
                            ->orderBy('booking_date')
                            ->orderBy('start_time')
                            ->take(5);
                    }
                ])
                ->orderByDesc('total_peminjaman')
                ->orderBy('name')
                ->take(4)
                ->get();

            /*
            |--------------------------------------------------------------------------
            | PENGAJUAN TERBARU
            |--------------------------------------------------------------------------
            */

            $pengajuanTerbaru = Booking::with('room')
                ->where('user_id', $user->id)
                ->latest('created_at')
                ->take(5)
                ->get();

            return view('mhs.dashboard', compact(
                'totalPengajuan',
                'menunggu',
                'disetujui',
                'ditolak',
                'pengajuanAktif',
                'riwayatPeminjaman',
                'jadwalHariIni',
                'ruanganFavorit',
                'pengajuanTerbaru'
            ));
        }

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMIN TU
        |--------------------------------------------------------------------------
        */

        abort_unless($user->role === 'admin_tu', 403);

        $today = now()->toDateString();

        $monthStart = now()->copy()->startOfMonth();
        $monthEnd = now()->copy()->endOfMonth();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENGAJUAN SELURUH PERIODE
        |--------------------------------------------------------------------------
        */

        $totalPengajuan = Booking::count();

        $menungguPersetujuan = Booking::where('status', 'pending')
            ->count();

        $disetujui = Booking::where('status', 'approved')
            ->count();

        $ditolak = Booking::where('status', 'rejected')
            ->count();

        $dibatalkan = Booking::where('status', 'cancelled')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENGEMBALIAN SELURUH PERIODE
        |--------------------------------------------------------------------------
        */

        $totalPengembalian = Booking::whereHas('bookingReturn')
            ->count();

        $pengembalianMenunggu = Booking::whereHas(
            'bookingReturn',
            function ($query) {
                $query->whereIn('status', [
                    'submitted',
                    'needs_followup'
                ]);
            }
        )->count();

        $pengembalianSelesai = Booking::whereHas(
            'bookingReturn',
            function ($query) {
                $query->where('status', 'verified');
            }
        )->count();

        $persentasePengembalian = $totalPengembalian > 0
            ? round(
                ($pengembalianSelesai / $totalPengembalian) * 100,
                1
            )
            : 0;

        /*
        |--------------------------------------------------------------------------
        | JADWAL HARI INI
        |--------------------------------------------------------------------------
        */

        $jadwalHariIni = Booking::with(['user', 'room'])
            ->whereDate('booking_date', $today)
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('start_time')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENGAJUAN BULAN INI
        |--------------------------------------------------------------------------
        */

        $bookingBulanIni = Booking::whereBetween('created_at', [
            $monthStart,
            $monthEnd,
        ])->get();

        $totalPengajuanBulanIni = $bookingBulanIni->count();

        $statusPengajuan = [
            'pending' => $bookingBulanIni
                ->where('status', 'pending')
                ->count(),

            'approved' => $bookingBulanIni
                ->where('status', 'approved')
                ->count(),

            'rejected' => $bookingBulanIni
                ->where('status', 'rejected')
                ->count(),

            'cancelled' => $bookingBulanIni
                ->where('status', 'cancelled')
                ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENGEMBALIAN BULAN INI
        |--------------------------------------------------------------------------
        */

        $pengembalianBulanIni = BookingReturn::whereBetween(
            'submitted_at',
            [$monthStart, $monthEnd]
        )->get();

        $statusPengembalian = [
            'submitted' => $pengembalianBulanIni
                ->where('status', 'submitted')
                ->count(),

            'verified' => $pengembalianBulanIni
                ->where('status', 'verified')
                ->count(),

            'needs_followup' => $pengembalianBulanIni
                ->where('status', 'needs_followup')
                ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | TOTAL AKTIVITAS BULAN INI
        |--------------------------------------------------------------------------
        */

        $totalAktivitasBulanIni =
            array_sum($statusPengajuan) +
            array_sum($statusPengembalian);

        /*
        |--------------------------------------------------------------------------
        | STATISTIK JENIS KEGIATAN
        |--------------------------------------------------------------------------
        */

        $statistikJenisKegiatan = $bookingBulanIni
            ->groupBy(function ($booking) {
                return trim($booking->activity_type ?: 'Lainnya');
            })
            ->map(function ($items, $type) {
                return [
                    'label' => $type,
                    'total' => $items->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | PENGAJUAN TERBARU
        |--------------------------------------------------------------------------
        */

        $pengajuanTerbaru = Booking::with([
            'user',
            'room',
            'bookingReturn',
        ])
            ->latest('created_at')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | PENGEMBALIAN TERBARU UNTUK TABEL AKTIVITAS
        |--------------------------------------------------------------------------
        */

        $pengembalianBookingTerbaru = Booking::with([
            'user',
            'room',
            'bookingReturn',
        ])
            ->whereHas('bookingReturn')
            ->get()
            ->sortByDesc(function ($booking) {
                return $booking->bookingReturn->submitted_at
                    ?? $booking->bookingReturn->created_at;
            })
            ->take(5)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | GABUNGKAN PENGAJUAN DAN PENGEMBALIAN
        |--------------------------------------------------------------------------
        */

        $daftarAktivitasTerbaru = collect();

        foreach ($pengajuanTerbaru as $booking) {
            $daftarAktivitasTerbaru->push([
                'booking' => $booking,
                'type' => 'booking',
                'time' => $booking->created_at,
            ]);
        }

        foreach ($pengembalianBookingTerbaru as $booking) {
            $daftarAktivitasTerbaru->push([
                'booking' => $booking,
                'type' => 'return',
                'time' => $booking->bookingReturn->submitted_at
                    ?? $booking->bookingReturn->created_at,
            ]);
        }

        $daftarAktivitasTerbaru = $daftarAktivitasTerbaru
            ->sortByDesc('time')
            ->take(10)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | AKTIVITAS TERBARU
        |--------------------------------------------------------------------------
        */

        $aktivitasTerbaru = collect();

        /*
        |--------------------------------------------------------------------------
        | AKTIVITAS PENGAJUAN
        |--------------------------------------------------------------------------
        */

        $aktivitasBookings = Booking::with(['user', 'room'])
            ->where(function ($query) {
                $query->whereNotNull('created_at')
                    ->orWhereNotNull('reviewed_at');
            })
            ->latest('updated_at')
            ->take(20)
            ->get();

        foreach ($aktivitasBookings as $booking) {

            $pemohon = $booking->user->name
                ?? $booking->organization
                ?? 'Pemohon';

            if ($booking->created_at) {
                $aktivitasTerbaru->push([
                    'type' => 'created',
                    'title' => 'Pengajuan baru diterima',
                    'description' => ($booking->title ?? 'Kegiatan')
                        . ' oleh ' . $pemohon,
                    'time' => $booking->created_at,
                ]);
            }

            if (
                $booking->reviewed_at &&
                in_array($booking->status, ['approved', 'rejected'], true)
            ) {
                $aktivitasTerbaru->push([
                    'type' => $booking->status,
                    'title' => $booking->status === 'approved'
                        ? 'Pengajuan disetujui'
                        : 'Pengajuan ditolak',
                    'description' => ($booking->title ?? 'Kegiatan')
                        . ' oleh ' . $pemohon,
                    'time' => $booking->reviewed_at,
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | AKTIVITAS PENGEMBALIAN RUANGAN
        |--------------------------------------------------------------------------
        */

        $aktivitasPengembalian = BookingReturn::with([
            'booking.user',
            'booking.room',
            'user',
        ])
            ->latest('submitted_at')
            ->take(20)
            ->get();

        foreach ($aktivitasPengembalian as $return) {

            $booking = $return->booking;

            if (!$booking) {
                continue;
            }

            $pemohon = $return->user->name
                ?? $booking->user->name
                ?? $booking->organization
                ?? 'Pemohon';

            /*
             * PENTING:
             * Gunakan nama variabel berbeda.
             * Jangan menimpa array $statusPengembalian.
             */

            $labelStatusPengembalian = match ($return->status) {
                'verified' => 'Pengembalian ruangan selesai diverifikasi',

                'needs_followup' => 'Pengembalian memerlukan tindak lanjut',

                default => 'Konfirmasi pengembalian ruangan diterima',
            };

            $aktivitasTerbaru->push([
                'type' => 'return',
                'title' => $labelStatusPengembalian,
                'description' => ($booking->title ?? 'Kegiatan')
                    . ' oleh ' . $pemohon,
                'time' => $return->submitted_at
                    ?? $return->created_at,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | URUTKAN AKTIVITAS TERBARU
        |--------------------------------------------------------------------------
        */

        $aktivitasTerbaru = $aktivitasTerbaru
            ->sortByDesc('time')
            ->take(8)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI ADMIN
        |--------------------------------------------------------------------------
        */

        $notifikasiBelumDibaca = $user
            ->unreadNotifications()
            ->count();

        $notifikasiTerbaru = $user
            ->notifications()
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | RETURN DASHBOARD ADMIN
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(
            'totalPengajuan',
            'menungguPersetujuan',
            'disetujui',
            'ditolak',
            'dibatalkan',
            'pengajuanTerbaru',
            'jadwalHariIni',
            'totalPengajuanBulanIni',
            'statusPengajuan',
            'statistikJenisKegiatan',
            'aktivitasTerbaru',
            'daftarAktivitasTerbaru',
            'totalPengembalian',
            'pengembalianMenunggu',
            'pengembalianSelesai',
            'persentasePengembalian',
            'notifikasiBelumDibaca',
            'notifikasiTerbaru',
            'totalAktivitasBulanIni',
            'statusPengembalian'
        ));
    }
}
