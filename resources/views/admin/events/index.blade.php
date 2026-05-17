<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Semua Event</h2>
            <a href="{{ route('admin.events.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                + Tambah Event
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Judul</th>
                            <th class="px-6 py-3">Organizer</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Peserta</th>
                            <th class="px-6 py-3">Waktu Mulai</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($events as $event)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 text-gray-400">{{ $loop->iteration }}</td>
                            <td class="px-6 py-3 font-medium text-gray-800">{{ $event->title }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $event->user->name }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded text-xs">{{ $event->category->name }}</span>
                            </td>
                            <td class="px-6 py-3 text-gray-600">{{ $event->participants_count }}</td>
                            <td class="px-6 py-3 text-gray-500">{{ $event->start_time->format('d M Y, H:i') }}</td>
                            <td class="px-6 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.events.show', $event) }}"
                                       class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded hover:bg-green-200 transition">Detail</a>
                                    <a href="{{ route('admin.events.edit', $event) }}"
                                       class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition">Edit</a>
                                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                          onsubmit="return confirm('Yakin hapus event ini?')">
                                        @csrf @method('DELETE')
                                        <button class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200 transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="px-6 py-4 border-t">{{ $events->links() }}</div>
            </div>

        </div>
    </div>
</x-app-layout>
