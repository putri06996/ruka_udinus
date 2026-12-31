
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminScheduleController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\NotificationController;

Route::get('/session-debug', function (\Illuminate\Http\Request $request) {
    $request->session()->put('session_probe', 'RUKA_OK');

    $file = null;
    $line = null;

    $sent = headers_sent($file, $line);

    return response()->json([
        'session_driver' => config('session.driver'),
        'session_started' => $request->hasSession(),
        'session_id' => $request->session()->getId(),
        'session_value' => $request->session()->get('session_probe'),
        'headers_sent' => $sent,
        'headers_sent_file' => $file,
        'headers_sent_line' => $line,
    ]);
});

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| GUEST ROUTES
|--------------------------------------------------------------------------
| Route untuk pengguna yang belum login.
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'index'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'authenticate'])
        ->name('login.authenticate');

    Route::get('/register', [LoginController::class, 'register'])
        ->name('register');

    Route::post('/register', [LoginController::class, 'storeRegister'])
        ->name('register.store');

});


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
| Semua route di bawah ini hanya dapat diakses setelah login.
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Notifikasi MHS
    |--------------------------------------------------------------------------
    */

    Route::get('/notifikasi/{id}/buka', [
        NotificationController::class,
        'open'
    ])->name('notifications.open');

    Route::post('/notifikasi/baca-semua', [
        NotificationController::class,
        'readAll'
    ])->name('notifications.read-all');


    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI ADMIN
    |--------------------------------------------------------------------------
    */

    Route::post('/admin/notifikasi/baca-semua', function (Request $request) {

        abort_unless(
            $request->user()->role === 'admin_tu',
            403
        );

        $request->user()
            ->unreadNotifications()
            ->get()
            ->markAsRead();

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sudah dibaca.'
        );

    })->name('admin.notifications.read-all');


    // DATA NOTIFIKASI ADMIN - DIPERBARUI OTOMATIS
    Route::get('/admin/notifikasi/data', function (Request $request) {

        abort_unless(
            $request->user()->role === 'admin_tu',
            403
        );

        $user = $request->user();

        $notifications = $user->notifications()
            ->latest()
            ->take(7)
            ->get()
            ->map(function ($notification) {

                $data = $notification->data ?? [];

                return [
                    'id' => $notification->id,
                    'title' => $data['title']
                        ?? $data['message']
                        ?? 'Pemberitahuan RUKA',
                    'message' => $data['message'] ?? '',
                    'url' => $data['url'] ?? null,
                    'icon' => $data['icon'] ?? 'bell',
                    'color' => $data['color'] ?? 'blue',
                    'read' => $notification->read_at !== null,
                    'time' => $notification->created_at?->diffForHumans(),
                ];
            });

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'notifications' => $notifications,
        ]);

    })->name('admin.notifications.data');

    Route::get('/admin/notifikasi/{notification}/buka', function (
        Request $request,
        string $notification
    ) {
        abort_unless(
            $request->user()->role === 'admin_tu',
            403
        );

        $item = $request->user()
            ->notifications()
            ->where('id', $notification)
            ->firstOrFail();

        $item->markAsRead();

        $url = $item->data['url'] ?? null;

        if ($url && str_starts_with($url, '/')) {
            return redirect($url);
        }

        return redirect()->route('admin.bookings.index');

    })->name('admin.notifications.open');

    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES
    |--------------------------------------------------------------------------
    | Prefix URL       : /admin
    | Prefix nama route: admin.
    */

    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | LAPORAN PEMINJAMAN
            |--------------------------------------------------------------------------
            */

            Route::get('/pengajuan/laporan', [
                AdminBookingController::class,
                'reports'
            ])->name('bookings.reports');

            Route::get('/pengajuan/laporan/export', [
                AdminBookingController::class,
                'exportReports'
            ])->name('bookings.reports.export');


            /*
            |--------------------------------------------------------------------------
            | DAFTAR PENGAJUAN
            |--------------------------------------------------------------------------
            */

            Route::get('/pengajuan', [
                AdminBookingController::class,
                'index'
            ])->name('bookings.index');


            /*
            |--------------------------------------------------------------------------
            | JADWAL RUANGAN ADMIN
            |--------------------------------------------------------------------------
            */

            Route::get('/jadwal', [
                AdminScheduleController::class,
                'index'
            ])->name('schedule.index');

            Route::post('/jadwal', [
                AdminScheduleController::class,
                'store'
            ])->name('schedule.store');

            Route::put('/jadwal/{booking}', [
                AdminScheduleController::class,
                'update'
            ])->name('schedule.update');


            /*
            |--------------------------------------------------------------------------
            | PERSETUJUAN PENGAJUAN
            |--------------------------------------------------------------------------
            */

            Route::post('/pengajuan/{booking}/setujui', [
                AdminBookingController::class,
                'approve'
            ])->name('bookings.approve');


            /*
            |--------------------------------------------------------------------------
            | PENOLAKAN PENGAJUAN
            |--------------------------------------------------------------------------
            */

            Route::post('/pengajuan/{booking}/tolak', [
                AdminBookingController::class,
                'reject'
            ])->name('bookings.reject');


            /*
            |--------------------------------------------------------------------------
            | DETAIL PENGAJUAN
            |--------------------------------------------------------------------------
            */

            Route::get('/pengajuan/{booking}', [
                AdminBookingController::class,
                'show'
            ])->name('bookings.show');

            Route::post(
                '/pengajuan/{booking}/pengembalian/verifikasi',
                [AdminBookingController::class, 'verifyReturn']
            )->name('bookings.return.verify');

            /*
            |--------------------------------------------------------------------------
            | MANAJEMEN USER
            |--------------------------------------------------------------------------
            */

            Route::get('/users', [
                AdminUserController::class,
                'index'
            ])->name('users.index');

            Route::put('/users/{user}', [
                AdminUserController::class,
                'update'
            ])->name('users.update');

        });


    /*
    |--------------------------------------------------------------------------
    | DATA RUANGAN
    |--------------------------------------------------------------------------
    | Mahasiswa dan Ormawa:
    | resources/views/mhs/rooms/index.blade.php
    |
    | Admin:
    | Menggunakan view admin yang sudah tersedia.
    */

    Route::get('/ruangan', [
        RoomController::class,
        'index'
    ])->name('rooms.index');


    /*
    |--------------------------------------------------------------------------
    | CEK KETERSEDIAAN RUANGAN
    |--------------------------------------------------------------------------
    */

    Route::get('/ruangan/ketersediaan', [
        RoomController::class,
        'availability'
    ])->name('rooms.availability');


    /*
    |--------------------------------------------------------------------------
    | CRUD RUANGAN ADMIN
    |--------------------------------------------------------------------------
    */

    Route::post('/ruangan', [
        RoomController::class,
        'store'
    ])->name('rooms.store');

    Route::put('/ruangan/{room}', [
        RoomController::class,
        'update'
    ])->name('rooms.update');

    Route::delete('/ruangan/{room}', [
        RoomController::class,
        'destroy'
    ])->name('rooms.destroy');


    /*
    |--------------------------------------------------------------------------
    | JADWAL KETERSEDIAAN MAHASISWA
    |--------------------------------------------------------------------------
    | View:
    | resources/views/mhs/schedule/index.blade.php
    */

    Route::get('/jadwal-ketersediaan', [
        ScheduleController::class,
        'index'
    ])->name('schedule.index');

    Route::post('/jadwal-ketersediaan', [
        ScheduleController::class,
        'store'
    ])->name('schedule.store');


    /*
    |--------------------------------------------------------------------------
    | PENGAJUAN PEMINJAMAN
    |--------------------------------------------------------------------------
    | View:
    | resources/views/mhs/booking/create.blade.php
    */

    Route::get('/ajukan-peminjaman', [
        BookingController::class,
        'create'
    ])->name('booking.create');

    Route::post('/ajukan-peminjaman', [
        BookingController::class,
        'store'
    ])->name('booking.store');


    /*
    |--------------------------------------------------------------------------
    | PENGAJUAN SAYA
    |--------------------------------------------------------------------------
    | View:
    | resources/views/mhs/booking/mine.blade.php
    */

    Route::get('/pengajuan-saya', [
        BookingController::class,
        'myBookings'
    ])->name('booking.mine');

    /*
    |--------------------------------------------------------------------------
    | DETAIL PENGAJUAN
    |--------------------------------------------------------------------------
    */

    Route::get('/pengajuan-saya/{booking}', [
        BookingController::class,
        'show'
    ])->whereNumber('booking')
    ->name('booking.show');



    /*
    |--------------------------------------------------------------------------
    | KONFIRMASI PENGEMBALIAN
    |--------------------------------------------------------------------------
    */
    
    Route::get('/pengajuan-saya/{booking}/pengembalian', [
        BookingController::class,
        'showReturn'
    ])->whereNumber('booking')
    ->name('booking.return');

    Route::post('/pengajuan-saya/{booking}/pengembalian', [
        BookingController::class,
        'storeReturn'
    ])->whereNumber('booking')
    ->name('booking.return.store');

    Route::post('/pengajuan-saya/{booking}/batalkan', [
        BookingController::class,
        'cancel'
    ])->whereNumber('booking')
    ->name('booking.cancel');

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT PEMINJAMAN
    |--------------------------------------------------------------------------
    | View:
    | resources/views/mhs/booking/history.blade.php
    */

    Route::get('/riwayat-peminjaman', [
        BookingController::class,
        'history'
    ])->name('booking.history');


    /*
    |--------------------------------------------------------------------------
    | PENGATURAN AKUN
    |--------------------------------------------------------------------------
    */

    Route::put('/account/settings', [
        LoginController::class,
        'updateAccount'
    ])->name('account.update');


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [
        LoginController::class,
        'logout'
    ])->name('logout');

});
