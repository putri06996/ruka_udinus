<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function open(Request $request, string $id)
    {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        // Tandai sudah dibaca
        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;

        // Hanya izinkan redirect ke URL internal aplikasi
        if (
            is_string($url) &&
            str_starts_with($url, '/') &&
            !str_starts_with($url, '//')
        ) {
            return redirect($url);
        }

        return redirect()->route('dashboard');
    }

    public function readAll(Request $request)
    {
        $request->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sudah dibaca.'
        );
    }
}
