<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Stats Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach ([
                    ['label' => 'Total User',       'value' => $totalUsers,        'color' => 'indigo'],
                    ['label' => 'Admin',             'value' => $totalAdmins,       'color' => 'red'],
                    ['label' => 'Organizer',         'value' => $totalOrganizers,   'color' => 'purple'],
                    ['label' => 'Total Event',       'value' => $totalEvents,       'color' => 'blue'],
                    ['label' => 'Event Mendatang',   'value' => $upcomingEvents,    'color' => 'green'],
                    ['label' => 'Total Peserta',     'value' => $totalParticipants, 'color' => 'yellow'],
                ] as $stat)
                <div class="bg-white rounded-xl shadow p-5 text-center">
                    <p class="text-xs font-medium text-gray-500 mb-1">{{ $stat['label'] }}</p>
                    <p class="text-3xl font-bold text-{{ $stat['color'] }}-600">{{ $stat['value'] }}</p>
                </div>
                @endforeach
            </div>

            {{-- Quick Links --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('admin.users.index') }}"
                   class="block bg-white rounded-xl shadow p-6 hover:bg-indigo-50 transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-200 transition">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Kelola User</p>
                            <p class="text-sm text-gray-500">{{ $totalUsers }} user terdaftar</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.events.index') }}"
                   class="block bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Kelola Event</p>
                            <p class="text-sm text-gray-500">{{ $totalEvents }} event tersedia</p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Recent Events --}}
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Event Terbaru</h3>
                    <a href="{{ route('admin.events.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat semua</a>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Judul</th>
                            <th class="px-6 py-3">Organizer</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($recentEvents as $event)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 font-medium text-gray-800">{{ $event->title }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $event->user->name }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded text-xs">{{ $event->category->name }}</span>
                            </td>
                            <td class="px-6 py-3 text-gray-500">{{ $event->start_time->format('d M Y') }}</td>
                            <td class="px-6 py-3 text-center">
                                <a href="{{ route('admin.events.edit', $event) }}" class="text-blue-600 hover:underline text-xs mr-2">Edit</a>
                                <a href="{{ route('admin.events.show', $event) }}" class="text-green-600 hover:underline text-xs">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
