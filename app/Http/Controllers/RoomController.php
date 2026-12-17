<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    /**
     * Daftar ruangan menyesuaikan role pengguna.
     */
    public function index()
    {
        abort_unless(auth()->check(), 403);

        $rooms = Room::query()
            ->withCount('bookings')
            ->orderBy('building')
            ->orderBy('floor')
            ->orderBy('name')
            ->get();

        $totalRooms = $rooms->count();
        $totalBuildings = $rooms->pluck('building')->unique()->count();
        $largestCapacity = $rooms->max('capacity') ?? 0;

        // Halaman khusus Admin TU.
        if (auth()->user()->role === 'admin_tu') {

            $menunggu = Booking::where('status', 'pending')->count();

            $jumlahMenungguSidebar = $menunggu;

            $notifikasiBelumDibaca = 0;
            $notifikasiTerbaru = collect();

            $user = auth()->user();

            if (method_exists($user, 'unreadNotifications')) {
                $notifikasiBelumDibaca = $user
                    ->unreadNotifications()
                    ->count();

                $notifikasiTerbaru = $user
                    ->unreadNotifications()
                    ->latest()
                    ->take(5)
                    ->get();
            }

            return view('admin.rooms', compact(
                'rooms',
                'totalRooms',
                'totalBuildings',
                'largestCapacity',
                'menunggu',
                'jumlahMenungguSidebar',
                'notifikasiBelumDibaca',
                'notifikasiTerbaru'
            ));
        }

        // Halaman khusus Mahasiswa dan Ormawa.
        abort_unless(
            in_array(auth()->user()->role, ['mahasiswa', 'ormawa'], true),
            403
        );

        return view('mhs.rooms.index', [
            'rooms' => $rooms->map(function ($room) {
                return [
                    'id' => $room->id,
                    'name' => $room->name,
                    'building' => $room->building,
                    'floor' => 'Lantai ' . $room->floor,
                    'capacity' => $room->capacity,
                    'category' => $room->category ?? 'Umum',
                    'image' => $room->image,
                    'image_url' => $this->roomImageUrl($room->image),
                    'facilities' => $room->facilities ?? [],
                    'bookings_count' => $room->bookings_count,
                ];
            }),
            'totalRooms' => $totalRooms,
            'totalBuildings' => $totalBuildings,
            'largestCapacity' => $largestCapacity,
        ]);
    }

    /**
     * Pemeriksaan ketersediaan seluruh ruangan berdasarkan tanggal.
     */
    public function availability(Request $request)
    {
        abort_unless(auth()->check(), 403);

        abort_unless(
            in_array(
                auth()->user()->role,
                ['mahasiswa', 'ormawa', 'admin_tu'],
                true
            ),
            403
        );

        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $date = $validated['date'];

        $rooms = Room::orderBy('building')
            ->orderBy('floor')
            ->orderBy('name')
            ->get();

        $result = $rooms->map(function ($room) use ($date) {

            $bookings = Booking::where('room_id', $room->id)
                ->whereDate('booking_date', $date)
                ->where('status', 'approved')
                ->orderBy('start_time')
                ->get([
                    'id',
                    'title',
                    'organization',
                    'start_time',
                    'end_time',
                    'status',
                ]);

            return [
                'id' => $room->id,
                'name' => $room->name,
                'building' => $room->building,
                'floor' => $room->floor,
                'capacity' => $room->capacity,
                'image' => $room->image,
                'facilities' => $room->facilities ?? [],
                'available' => $bookings->isEmpty(),
                'status' => $bookings->isEmpty()
                    ? 'Tersedia'
                    : 'Terisi',
                'bookings' => $bookings->map(function ($booking) {
                    return [
                        'title' => $booking->title,
                        'organization' => $booking->organization,
                        'start_time' => substr($booking->start_time, 0, 5),
                        'end_time' => substr($booking->end_time, 0, 5),
                    ];
                })->values(),
            ];
        });

        return response()->json([
            'success' => true,
            'date' => $date,
            'rooms' => $result,
        ]);
    }

    /**
     * Menambahkan ruangan.
     */
    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($request);
        }

        Room::create($data);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Data ruangan berhasil ditambahkan.');
    }

    /**
     * Mengubah ruangan.
     */
    public function update(Request $request, Room $room)
    {
        $this->ensureAdmin();

        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $newImage = $this->saveImage($request);
            $oldImage = $room->image;
            $data['image'] = $newImage;

            DB::transaction(function () use ($room, $data) {
                $room->update($data);
            });

            if ($oldImage && $oldImage !== $newImage) {
                $this->deleteImage($oldImage);
            }
        } else {
            $room->update($data);
        }

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Data ruangan berhasil diperbarui.');
    }

    /**
     * Menghapus ruangan.
     */
    public function destroy(Room $room)
    {
        $this->ensureAdmin();

        if ($room->bookings()->exists()) {
            return back()->with(
                'error',
                'Ruangan tidak dapat dihapus karena memiliki riwayat peminjaman.'
            );
        }

        $oldImage = $room->image;

        $room->delete();

        $this->deleteImage($oldImage);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Data ruangan berhasil dihapus.');
    }

    /**
     * Validasi data ruangan.
     */
    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'building' => ['required', 'string', 'max:255'],
            'floor' => ['required', 'integer', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1'],
            'category' => ['nullable', 'string', 'max:255'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['nullable', 'string', 'max:100'],
        ]);

        $validated['facilities'] = collect(
            $validated['facilities'] ?? []
        )
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->values()
            ->all();

        unset($validated['image']);

        return $validated;
    }

    /**
     * Menyimpan gambar ruangan.
     */
    private function saveImage(Request $request): string
    {
        $directory = public_path('images/ruangan');

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $file = $request->file('image');

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        $filename = Str::uuid() . '.' . $extension;

        $file->move($directory, $filename);

        return 'ruangan/' . $filename;
    }

    /**
     * Menghasilkan URL gambar ruangan.
     */
    private function roomImageUrl(?string $image): ?string
    {
        if (!$image) {
            return null;
        }

        if (str_starts_with($image, 'ruangan/')) {
            return asset('images/' . $image);
        }

        if (
            !str_contains($image, '/') &&
            !str_contains($image, '\\')
        ) {
            return asset('images/ruangan/' . $image);
        }

        if (str_starts_with($image, 'rooms/')) {
            return asset('storage/' . $image);
        }

        return asset($image);
    }

    /**
     * Menghapus file gambar ruangan.
     */
    private function deleteImage(?string $image): void
    {
        if (!$image) {
            return;
        }

        if (str_starts_with($image, 'ruangan/')) {
            $path = public_path('images/' . $image);

            if (File::exists($path)) {
                File::delete($path);
            }

            return;
        }

        if (
            !str_contains($image, '/') &&
            !str_contains($image, '\\')
        ) {
            $path = public_path('images/ruangan/' . $image);

            if (File::exists($path)) {
                File::delete($path);
            }
        }
    }

    /**
     * Pemeriksaan hak akses Admin TU.
     */
    private function ensureAdmin(): void
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->role === 'admin_tu',
            403
        );
    }
}
