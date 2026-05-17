<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers        = User::count();
        $totalAdmins       = User::where('role', 'admin')->count();
        $totalOrganizers   = User::where('role', 'organizer')->count();
        $totalEvents       = Event::count();
        $upcomingEvents    = Event::where('start_time', '>', now())->count();
        $totalParticipants = Participant::count();

        $recentEvents = Event::with(['user', 'category'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalOrganizers',
            'totalEvents',
            'upcomingEvents',
            'totalParticipants',
            'recentEvents'
        ));
    }
}
