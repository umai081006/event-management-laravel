<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $organizer = User::where('role', 'organizer')->first();

        $events = [
            [
                'category' => 'Teknologi',
                'title'    => 'Laravel Conference 2025',
                'desc'     => 'Konferensi tahunan komunitas Laravel Indonesia membahas fitur terbaru dan best practices.',
                'location' => 'Jakarta Convention Center, Jakarta',
                'start'    => '2025-08-10 09:00:00',
                'end'      => '2025-08-10 17:00:00',
            ],
            [
                'category' => 'Bisnis',
                'title'    => 'Startup Networking Night',
                'desc'     => 'Malam networking bagi para founder, investor, dan pelaku startup di Indonesia.',
                'location' => 'Gedung Cyber 2, Jakarta',
                'start'    => '2025-08-15 18:00:00',
                'end'      => '2025-08-15 21:00:00',
            ],
            [
                'category' => 'Pendidikan',
                'title'    => 'Workshop UI/UX Design',
                'desc'     => 'Workshop intensif satu hari tentang prinsip desain UI/UX modern menggunakan Figma.',
                'location' => 'Universitas Bina Nusantara, Jakarta',
                'start'    => '2025-09-05 08:00:00',
                'end'      => '2025-09-05 16:00:00',
            ],
            [
                'category' => 'Seni & Budaya',
                'title'    => 'Pameran Seni Nusantara',
                'desc'     => 'Pameran karya seni dari seniman-seniman berbakat seluruh nusantara.',
                'location' => 'Galeri Nasional, Jakarta',
                'start'    => '2025-09-20 10:00:00',
                'end'      => '2025-09-25 20:00:00',
            ],
            [
                'category' => 'Olahraga',
                'title'    => 'Fun Run Bandung 10K',
                'desc'     => 'Lari santai sejauh 10 km melewati jalur indah Kota Bandung.',
                'location' => 'Lapangan Gasibu, Bandung',
                'start'    => '2025-10-12 06:00:00',
                'end'      => '2025-10-12 10:00:00',
            ],
        ];

        foreach ($events as $data) {
            $category = Category::where('name', $data['category'])->first();

            Event::create([
                'user_id'     => $organizer->id,
                'category_id' => $category->id,
                'title'       => $data['title'],
                'description' => $data['desc'],
                'location'    => $data['location'],
                'start_time'  => $data['start'],
                'end_time'    => $data['end'],
                'quota'       => 100, // Default quota for seeded events
            ]);
        }
    }
}
