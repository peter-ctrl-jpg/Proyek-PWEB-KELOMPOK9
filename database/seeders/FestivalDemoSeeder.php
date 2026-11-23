<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class FestivalDemoSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Membuat akun Admin
        |--------------------------------------------------------------------------
        */

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@festival.test'],
            [
                'name' => 'Administrator Festival',
                'phone' => '081234567890',
                'role' => 'admin',
                'password' => Hash::make('Admin12345!'),
                'email_verified_at' => now(),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 2. Membuat akun Pengunjung
        |--------------------------------------------------------------------------
        */

        DB::table('users')->updateOrInsert(
            ['email' => 'user@festival.test'],
            [
                'name' => 'Pengunjung Demo',
                'phone' => '081234567891',
                'role' => 'user',
                'password' => Hash::make('User12345!'),
                'email_verified_at' => now(),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 3. Membuat data Festival
        |--------------------------------------------------------------------------
        */

        DB::table('events')->updateOrInsert(
            ['slug' => 'nusantara-music-festival'],
            [
                'name' => 'Nusantara Music Festival 2027',
                'description' =>
                    'Festival musik dengan berbagai penampilan
                    musisi nasional dan internasional.',
                'location' => 'Jakarta, Indonesia',
                'poster' => null,
                'start_date' => '2027-08-14',
                'end_date' => '2027-08-16',
                'status' => 'published',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $eventId = DB::table('events')
            ->where('slug', 'nusantara-music-festival')
            ->value('id');

        /*
        |--------------------------------------------------------------------------
        | 4. Membuat Jadwal Festival
        |--------------------------------------------------------------------------
        */

        $days = [
            [
                'day_number' => 1,
                'name' => 'Day 1',
                'date' => '2027-08-14',
            ],
            [
                'day_number' => 2,
                'name' => 'Day 2',
                'date' => '2027-08-15',
            ],
            [
                'day_number' => 3,
                'name' => 'Day 3',
                'date' => '2027-08-16',
            ],
        ];

        $dayIds = [];

        foreach ($days as $day) {

            DB::table('event_days')->updateOrInsert(
                [
                    'event_id' => $eventId,
                    'day_number' => $day['day_number'],
                ],
                [
                    'name' => $day['name'],
                    'event_date' => $day['date'],
                    'open_time' => '10:00:00',
                    'close_time' => '23:00:00',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $dayIds[$day['day_number']] =
                DB::table('event_days')
                    ->where('event_id', $eventId)
                    ->where('day_number', $day['day_number'])
                    ->value('id');
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Membuat Kategori Tiket
        |--------------------------------------------------------------------------
        */

        $categoryIds = [];

        foreach ($dayIds as $number => $dayId) {

            $categories = [
                [
                    'name' => "Festival Standing Day {$number}",
                    'zone_type' => 'standing',
                    'price' => 250000,
                    'quota' => 500,
                ],
                [
                    'name' => "Tribune Seated Day {$number}",
                    'zone_type' => 'seated',
                    'price' => 350000,
                    'quota' => 50,
                ],
            ];

            foreach ($categories as $category) {

                DB::table('ticket_categories')->updateOrInsert(
                    [
                        'event_id' => $eventId,
                        'event_day_id' => $dayId,
                        'name' => $category['name'],
                    ],
                    [
                        'access_scope' => 'single_day',
                        'zone_type' => $category['zone_type'],
                        'price' => $category['price'],
                        'quota' => $category['quota'],
                        'sold_count' => 0,
                        'description' => 'Tiket resmi festival.',
                        'is_active' => true,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $categoryIds[$category['name']] =
                    DB::table('ticket_categories')
                        ->where('event_id', $eventId)
                        ->where('event_day_id', $dayId)
                        ->where('name', $category['name'])
                        ->value('id');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 6. Membuat Kategori Bundling
        |--------------------------------------------------------------------------
        */

        DB::table('ticket_categories')->updateOrInsert(
            [
                'event_id' => $eventId,
                'event_day_id' => null,
                'name' => 'Bundling All-Day',
            ],
            [
                'access_scope' => 'all_days',
                'zone_type' => 'standing',
                'price' => 600000,
                'quota' => 300,
                'sold_count' => 0,
                'description' => 'Akses seluruh hari festival.',
                'is_active' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 7. Membuat Denah Kursi
        |--------------------------------------------------------------------------
        */

        foreach ($dayIds as $number => $dayId) {

            $categoryName = "Tribune Seated Day {$number}";

            $categoryId = $categoryIds[$categoryName];

            // Membuat 5 baris, masing-masing 10 kursi.
            for ($row = 0; $row < 5; $row++) {

                $rowName = chr(65 + $row);

                for ($seat = 1; $seat <= 10; $seat++) {

                    $seatCode = $rowName . $seat;

                    DB::table('seats')->updateOrInsert(
                        [
                            'ticket_category_id' => $categoryId,
                            'seat_code' => $seatCode,
                        ],
                        [
                            'row_name' => $rowName,
                            'seat_number' => $seat,
                            'is_active' => true,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );
                }
            }
        }

        $this->command->info(
            'Festival demo berhasil dibuat!'
        );
    }
}
