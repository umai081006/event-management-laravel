<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        $totalEvents      = Event::where('user_id', $userId)->count();
        $upcomingEvents   = Event::where('user_id', $userId)->where('start_time', '>', now())->count();
        $totalParticipants = Event::where('user_id', $userId)
            ->withCount('participants')
            ->get()
            ->sum('participants_count');

        $recentEvents = Event::with('category')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('organizer.dashboard', compact(
            'totalEvents',
            'upcomingEvents',
            'totalParticipants',
            'recentEvents'
        ));
    }
}
