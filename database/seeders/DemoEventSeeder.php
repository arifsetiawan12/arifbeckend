<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\KategoriTiket;
use Carbon\Carbon;

class DemoEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Event 1: Konser Music Vierra
        $event1 = Event::create([
            'nama_event' => 'Konser Music Vierra',
            'deskripsi' => 'Konser spektakuler dari band Vierra dengan hits terbaik mereka. Nikmati pengalaman musik yang tak terlupakan bersama ribuan penggemar!',
            'tanggal_event' => Carbon::now()->addDays(15)->format('Y-m-d'),
            'waktu_mulai' => '19:00:00',
            'waktu_selesai' => '22:00:00',
            'lokasi' => 'Jakarta Convention Center',
            'foto_banner' => null, // Will be added manually via admin
            'kapasitas' => 5000,
            'harga_tiket' => 250000,
            'status' => 'open'
        ]);

        KategoriTiket::create([
            'event_id' => $event1->id,
            'nama_kategori' => 'VIP',
            'harga' => 500000,
            'kuota' => 200,
            'benefit' => 'Akses VIP dengan tempat duduk terbaik dan meet & greet'
        ]);

        KategoriTiket::create([
            'event_id' => $event1->id,
            'nama_kategori' => 'Regular',
            'harga' => 250000,
            'kuota' => 3000,
            'benefit' => 'Tiket standing area dengan view terbaik'
        ]);

        KategoriTiket::create([
            'event_id' => $event1->id,
            'nama_kategori' => 'Festival',
            'harga' => 150000,
            'kuota' => 1800,
            'benefit' => 'Tiket area festival dengan suasana meriah'
        ]);

        // Event 2: Tech Summit 2025
        $event2 = Event::create([
            'nama_event' => 'Tech Summit Indonesia 2025',
            'deskripsi' => 'Konferensi teknologi terbesar di Indonesia. Bertemu dengan para ahli teknologi, startup founder, dan investor. Workshop, networking, dan inspirasi!',
            'tanggal_event' => Carbon::now()->addDays(30)->format('Y-m-d'),
            'waktu_mulai' => '08:00:00',
            'waktu_selesai' => '17:00:00',
            'lokasi' => 'Bali International Convention Center',
            'foto_banner' => null,
            'kapasitas' => 2000,
            'harga_tiket' => 500000,
            'status' => 'open'
        ]);

        KategoriTiket::create([
            'event_id' => $event2->id,
            'nama_kategori' => 'Early Bird',
            'harga' => 350000,
            'kuota' => 500,
            'benefit' => 'Harga spesial untuk pendaftar awal'
        ]);

        KategoriTiket::create([
            'event_id' => $event2->id,
            'nama_kategori' => 'Regular',
            'harga' => 500000,
            'kuota' => 1000,
            'benefit' => 'Tiket reguler dengan akses penuh'
        ]);

        KategoriTiket::create([
            'event_id' => $event2->id,
            'nama_kategori' => 'Student',
            'harga' => 250000,
            'kuota' => 500,
            'benefit' => 'Harga khusus pelajar/mahasiswa (wajib tunjukkan kartu pelajar)'
        ]);

        // Event 3: Food Festival Jakarta
        $event3 = Event::create([
            'nama_event' => 'Jakarta Food Festival 2025',
            'deskripsi' => 'Festival kuliner terbesar dengan 100+ booth makanan dari seluruh Indonesia. Live music, cooking demo, dan food competition!',
            'tanggal_event' => Carbon::now()->addDays(20)->format('Y-m-d'),
            'waktu_mulai' => '10:00:00',
            'waktu_selesai' => '22:00:00',
            'lokasi' => 'Gelora Bung Karno, Jakarta',
            'foto_banner' => null,
            'kapasitas' => 10000,
            'harga_tiket' => 50000,
            'status' => 'open'
        ]);

        KategoriTiket::create([
            'event_id' => $event3->id,
            'nama_kategori' => 'General Admission',
            'harga' => 50000,
            'kuota' => 8000,
            'benefit' => 'Akses ke semua area festival'
        ]);

        KategoriTiket::create([
            'event_id' => $event3->id,
            'nama_kategori' => 'VIP Lounge',
            'harga' => 200000,
            'kuota' => 500,
            'benefit' => 'Akses VIP lounge dengan AC dan free drinks'
        ]);

        KategoriTiket::create([
            'event_id' => $event3->id,
            'nama_kategori' => 'Family Package',
            'harga' => 150000,
            'kuota' => 1500,
            'benefit' => 'Paket untuk 4 orang (2 dewasa + 2 anak)'
        ]);

        // Event 4: Stand Up Comedy Night
        $event4 = Event::create([
            'nama_event' => 'Stand Up Comedy Night - Raditya Dika',
            'deskripsi' => 'Malam penuh tawa bersama Raditya Dika dan komika-komika terbaik Indonesia. Dijamin perut sakit karena ketawa!',
            'tanggal_event' => Carbon::now()->addDays(10)->format('Y-m-d'),
            'waktu_mulai' => '20:00:00',
            'waktu_selesai' => '23:00:00',
            'lokasi' => 'The Kasablanka Hall, Jakarta',
            'foto_banner' => null,
            'kapasitas' => 1500,
            'harga_tiket' => 300000,
            'status' => 'open'
        ]);

        KategoriTiket::create([
            'event_id' => $event4->id,
            'nama_kategori' => 'Platinum',
            'harga' => 500000,
            'kuota' => 100,
            'benefit' => 'Kursi paling depan dengan photo session'
        ]);

        KategoriTiket::create([
            'event_id' => $event4->id,
            'nama_kategori' => 'Gold',
            'harga' => 350000,
            'kuota' => 400,
            'benefit' => 'Kursi kategori premium'
        ]);

        KategoriTiket::create([
            'event_id' => $event4->id,
            'nama_kategori' => 'Silver',
            'harga' => 250000,
            'kuota' => 1000,
            'benefit' => 'Kursi kategori reguler'
        ]);

        // Event 5: Marathon Run 2025
        $event5 = Event::create([
            'nama_event' => 'Jakarta Marathon Run 2025',
            'deskripsi' => 'Event lari marathon tahunan terbesar di Jakarta. Tersedia kategori 5K, 10K, Half Marathon, dan Full Marathon. Finisher medal dan certificate untuk semua peserta!',
            'tanggal_event' => Carbon::now()->addDays(45)->format('Y-m-d'),
            'waktu_mulai' => '05:00:00',
            'waktu_selesai' => '12:00:00',
            'lokasi' => 'Bundaran HI - Monas, Jakarta',
            'foto_banner' => null,
            'kapasitas' => 15000,
            'harga_tiket' => 150000,
            'status' => 'open'
        ]);

        KategoriTiket::create([
            'event_id' => $event5->id,
            'nama_kategori' => '5K Fun Run',
            'harga' => 100000,
            'kuota' => 5000,
            'benefit' => 'Kategori 5 kilometer untuk pemula'
        ]);

        KategoriTiket::create([
            'event_id' => $event5->id,
            'nama_kategori' => '10K Run',
            'harga' => 150000,
            'kuota' => 4000,
            'benefit' => 'Kategori 10 kilometer'
        ]);

        KategoriTiket::create([
            'event_id' => $event5->id,
            'nama_kategori' => 'Half Marathon',
            'harga' => 250000,
            'kuota' => 3000,
            'benefit' => 'Kategori 21 kilometer'
        ]);

        KategoriTiket::create([
            'event_id' => $event5->id,
            'nama_kategori' => 'Full Marathon',
            'harga' => 350000,
            'kuota' => 3000,
            'benefit' => 'Kategori 42 kilometer untuk pelari profesional'
        ]);

        $this->command->info('✅ 5 Demo events created successfully!');
        $this->command->info('📊 Total events: ' . Event::count());
        $this->command->info('🎫 Total ticket categories: ' . KategoriTiket::count());
    }
}
