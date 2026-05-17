<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Tampilkan daftar event milik organizer yang sedang login.
     */
    public function index(): View
    {
        $events = Event::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('organizer.events.index', compact('events'));
    }

    /**
     * Form buat event baru.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('organizer.events.create', compact('categories'));
    }

    /**
     * Simpan event baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'location'    => ['required', 'string', 'max:255'],
            'start_time'  => ['required', 'date', 'before:end_time'],
            'end_time'    => ['required', 'date', 'after:start_time'],
            'quota'       => ['required', 'integer', 'min:1'],
        ]);

        Auth::user()->events()->create($validated);

        return redirect()->route('organizer.events.index')
            ->with('success', 'Event berhasil dibuat.');
    }

    /**
     * Tampilkan detail satu event.
     */
    public function show(Event $event): View
    {
        $this->authorizeEvent($event);

        $event->load('category', 'participants.user');

        return view('organizer.events.show', compact('event'));
    }

    /**
     * Form edit event.
     */
    public function edit(Event $event): View
    {
        $this->authorizeEvent($event);

        $categories = Category::orderBy('name')->get();

        return view('organizer.events.edit', compact('event', 'categories'));
    }

    /**
     * Update event di database.
     */
    public function update(Request $request, Event $event): RedirectResponse
    {
        $this->authorizeEvent($event);

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'location'    => ['required', 'string', 'max:255'],
            'start_time'  => ['required', 'date', 'before:end_time'],
            'end_time'    => ['required', 'date', 'after:start_time'],
            'quota'       => ['required', 'integer', 'min:1'],
        ]);

        $event->update($validated);

        return redirect()->route('organizer.events.index')
            ->with('success', 'Event berhasil diperbarui.');
    }

    /**
     * Hapus event.
     */
    public function destroy(Event $event): RedirectResponse
    {
        $this->authorizeEvent($event);

        $event->delete();

        return redirect()->route('organizer.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }

    /**
     * Pastikan event milik organizer yang sedang login.
     */
    private function authorizeEvent(Event $event): void
    {
        if ($event->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke event ini.');
        }
    }
}
