<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\KategoriTiket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriTiketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tambah kategori tiket untuk Konser Music Vierra
        $eventVierra = Event::where('nama_event', 'Konser Music Vierra')->first();
        if ($eventVierra) {
            KategoriTiket::updateOrCreate(
                [
                    'event_id' => $eventVierra->id,
                    'nama_kategori' => 'VIP'
                ],
                [
                    'harga' => 500000,
                    'kuota' => 100,
                    'benefit' => 'Tempat duduk premium di depan panggung, merchandise eksklusif, meet and greet dengan artis'
                ]
            );

            KategoriTiket::updateOrCreate(
                [
                    'event_id' => $eventVierra->id,
                    'nama_kategori' => 'Regular'
                ],
                [
                    'harga' => 250000,
                    'kuota' => 300,
                    'benefit' => 'Tempat duduk standar, akses penuh ke venue'
                ]
            );
        }

        // Tambah kategori tiket untuk Stand Up Comedy Night - Raditya Dika
        $eventComedy = Event::where('nama_event', 'Stand Up Comedy Night - Raditya Dika')->first();
        if ($eventComedy) {
            KategoriTiket::updateOrCreate(
                [
                    'event_id' => $eventComedy->id,
                    'nama_kategori' => 'Platinum'
                ],
                [
                    'harga' => 500000,
                    'kuota' => 50,
                    'benefit' => 'Tempat terbaik di depan panggung, merchandise, foto bersama comedian'
                ]
            );

            KategoriTiket::updateOrCreate(
                [
                    'event_id' => $eventComedy->id,
                    'nama_kategori' => 'Gold'
                ],
                [
                    'harga' => 350000,
                    'kuota' => 100,
                    'benefit' => 'Tempat di area medium, akses penuh ke venue'
                ]
            );

            KategoriTiket::updateOrCreate(
                [
                    'event_id' => $eventComedy->id,
                    'nama_kategori' => 'Silver'
                ],
                [
                    'harga' => 250000,
                    'kuota' => 150,
                    'benefit' => 'Tempat standar, akses penuh ke venue'
                ]
            );
        }

        // Tambah kategori tiket untuk Konser Music Noah
        $eventNoah = Event::where('nama_event', 'Konser Music Noah')->first();
        if ($eventNoah) {
            KategoriTiket::updateOrCreate(
                [
                    'event_id' => $eventNoah->id,
                    'nama_kategori' => 'VIP'
                ],
                [
                    'harga' => 450000,
                    'kuota' => 80,
                    'benefit' => 'Tempat duduk premium, merchandise eksklusif, akses area VIP'
                ]
            );

            KategoriTiket::updateOrCreate(
                [
                    'event_id' => $eventNoah->id,
                    'nama_kategori' => 'Regular'
                ],
                [
                    'harga' => 200000,
                    'kuota' => 400,
                    'benefit' => 'Tempat duduk standar, akses penuh ke venue'
                ]
            );
        }
    }
}
