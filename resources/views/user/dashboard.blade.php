<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard User') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Events Terdaftar --}}
            <div class="bg-white p-6 border border-gray-200 shadow-sm rounded-lg">
                <h3 class="text-lg font-bold mb-4">Event Saya ({{ $registeredEvents->total() }})</h3>

                @if($registeredEvents->isEmpty())
                    <p class="text-gray-500">Belum ada event yang Anda ikuti.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($registeredEvents as $event)
                            <div class="border border-gray-300 p-4 rounded bg-gray-50">
                                <h4 class="font-bold text-md">{{ $event->title }}</h4>
                                <p class="text-sm text-gray-600 mb-2">Kategori: {{ $event->category->name }}</p>
                                
                                <p class="text-sm"><strong>Waktu:</strong> {{ $event->start_time->format('d M Y H:i') }} - {{ $event->end_time->format('H:i') }}</p>
                                <p class="text-sm"><strong>Lokasi:</strong> {{ $event->location }}</p>
                                <p class="text-sm mb-4"><strong>Organizer:</strong> {{ $event->user->name }}</p>
                                
                                <form action="{{ route('user.events.cancel', $event) }}" method="POST" onsubmit="return confirm('Batalkan pendaftaran?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                        Batal Ikut
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        {{ $registeredEvents->links() }}
                    </div>
                @endif
            </div>

            {{-- Events Tersedia --}}
            <div class="bg-white p-6 border border-gray-200 shadow-sm rounded-lg">
                <h3 class="text-lg font-bold mb-4">Event Tersedia</h3>

                @if($availableEvents->isEmpty())
                    <p class="text-gray-500">Tidak ada event baru.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($availableEvents as $event)
                            <div class="border border-gray-300 p-4 rounded bg-white">
                                <h4 class="font-bold text-md">{{ $event->title }}</h4>
                                <p class="text-sm text-gray-600 mb-2">Kategori: {{ $event->category->name }}</p>
                                <p class="text-sm mb-2 text-gray-700">{{ $event->description }}</p>

                                <p class="text-sm"><strong>Waktu:</strong> {{ $event->start_time->format('d M Y H:i') }}</p>
                                <p class="text-sm"><strong>Lokasi:</strong> {{ $event->location }}</p>
                                <p class="text-sm"><strong>Organizer:</strong> {{ $event->user->name }}</p>
                                <p class="text-sm mb-4">
                                    <strong>Kuota:</strong> {{ $event->participants_count }} / {{ $event->quota }} 
                                    @if($event->participants_count >= $event->quota)
                                        <span class="text-red-500">(Penuh)</span>
                                    @endif
                                </p>
                                
                                @if ($event->participants_count >= $event->quota)
                                    <button disabled class="bg-gray-400 text-white px-3 py-1 rounded text-sm cursor-not-allowed">Penuh</button>
                                @else
                                    <form action="{{ route('user.events.register', $event) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                            Daftar
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        {{ $availableEvents->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
