<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with(['user', 'category'])
            ->withCount('participants')
            ->latest()
            ->paginate(15);

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $organizers = User::where('role', 'organizer')->orderBy('name')->get();

        return view('admin.events.create', compact('categories', 'organizers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id'     => ['required', 'exists:users,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location'    => ['required', 'string', 'max:255'],
            'start_time'  => ['required', 'date', 'before:end_time'],
            'end_time'    => ['required', 'date', 'after:start_time'],
            'quota'       => ['required', 'integer', 'min:1'],
        ]);

        Event::create($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil dibuat.');
    }

    public function show(Event $event): View
    {
        $event->load('category', 'user', 'participants.user');

        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event): View
    {
        $categories = Category::orderBy('name')->get();
        $organizers = User::where('role', 'organizer')->orderBy('name')->get();

        return view('admin.events.edit', compact('event', 'categories', 'organizers'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'user_id'     => ['required', 'exists:users,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location'    => ['required', 'string', 'max:255'],
            'start_time'  => ['required', 'date', 'before:end_time'],
            'end_time'    => ['required', 'date', 'after:start_time'],
            'quota'       => ['required', 'integer', 'min:1'],
        ]);

        $event->update($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }
}
