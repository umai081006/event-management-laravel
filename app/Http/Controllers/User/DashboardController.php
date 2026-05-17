<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Get events where user is NOT registered, and end_time > now()
        $availableEvents = Event::with(['category', 'user'])
            ->withCount('participants')
            ->where('end_time', '>', now())
            ->whereDoesntHave('participants', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->orderBy('start_time', 'asc')
            ->paginate(6, ['*'], 'available_page');

        // Get events where user is registered
        $registeredEvents = Event::with(['category', 'user'])
            ->whereHas('participants', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->orderBy('start_time', 'asc')
            ->paginate(6, ['*'], 'registered_page');

        return view('user.dashboard', compact('availableEvents', 'registeredEvents'));
    }
}
