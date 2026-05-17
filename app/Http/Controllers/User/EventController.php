<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * Daftarkan user ke event.
     */
    public function register(Request $request, Event $event): RedirectResponse
    {
        // Validasi event masih tersedia (belum lewat)
        if ($event->end_time < now()) {
            return back()->with('error', 'Event sudah berakhir.');
        }

        // Cek apakah user sudah terdaftar
        if ($event->participants()->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'Anda sudah terdaftar di event ini.');
        }

        // Validasi quota
        $currentParticipants = $event->participants()->count();
        if ($currentParticipants >= $event->quota) {
            return back()->with('error', 'Mohon maaf, quota event sudah penuh.');
        }

        // Daftarkan user
        $event->participants()->create([
            'user_id' => Auth::id()
        ]);

        return back()->with('success', 'Berhasil mendaftar ke event!');
    }

    /**
     * Batalkan pendaftaran.
     */
    public function cancel(Request $request, Event $event): RedirectResponse
    {
        // Cari participant
        $participant = $event->participants()->where('user_id', Auth::id())->first();

        if ($participant) {
            $participant->delete();
            return back()->with('success', 'Pendaftaran event berhasil dibatalkan.');
        }

        return back()->with('error', 'Anda tidak terdaftar di event ini.');
    }
}
