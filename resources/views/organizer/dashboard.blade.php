<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Organizer
            </h2>
            <a href="{{ route('organizer.events.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                + Buat Event Baru
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Stats --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-sm text-gray-500 font-medium">Total Event</p>
                    <p class="text-3xl font-bold text-indigo-600 mt-1">{{ $totalEvents }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-sm text-gray-500 font-medium">Event Mendatang</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $upcomingEvents }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-sm text-gray-500 font-medium">Total Peserta</p>
                    <p class="text-3xl font-bold text-yellow-500 mt-1">{{ $totalParticipants }}</p>
                </div>
            </div>

            {{-- Event Terbaru --}}
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Event Terbaru Saya</h3>
                    <a href="{{ route('organizer.events.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat semua</a>
                </div>

                @if ($recentEvents->isEmpty())
                    <div class="text-center py-12 text-gray-400">
                        <p class="text-lg">Belum ada event.</p>
                        <a href="{{ route('organizer.events.create') }}" class="mt-3 inline-block text-indigo-600 hover:underline text-sm">Buat event pertama →</a>
                    </div>
                @else
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3">Judul</th>
                                <th class="px-6 py-3">Kategori</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Lokasi</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($recentEvents as $event)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $event->title }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded text-xs font-medium">
                                        {{ $event->category->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $event->start_time->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $event->location }}</td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('organizer.events.edit', $event) }}" class="text-blue-600 hover:underline text-xs mr-3">Edit</a>
                                    <a href="{{ route('organizer.events.show', $event) }}" class="text-green-600 hover:underline text-xs">Detail</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
