<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\FacilityStatus;
use App\Enums\ReportStatus;
use App\Enums\Role;
use App\Enums\RoomStatus;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\FacilityReport;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@telkomuniversity.ac.id',
            'password' => 'password',
            'role' => Role::Admin,
        ]);

        $pengelola = User::create([
            'name' => 'Bapak Pengelola',
            'email' => 'pengelola@telkomuniversity.ac.id',
            'password' => 'password',
            'role' => Role::Pengelola,
        ]);

        $faisa = User::create([
            'name' => 'Faisa Abhinaya',
            'email' => 'faisa@student.telkomuniversity.ac.id',
            'password' => 'password',
            'role' => Role::Mahasiswa,
        ]);

        $ilham = User::create([
            'name' => 'Ilham Fawwaz Hairasikh',
            'email' => 'ilham.f@student.telkomuniversity.ac.id',
            'password' => 'password',
            'role' => Role::Mahasiswa,
        ]);

        User::factory()->count(4)->create(['role' => Role::Mahasiswa]);

        $facilities = collect([
            ['name' => 'Proyektor HD', 'category' => 'Teknologi Presentasi', 'description' => 'Proyektor resolusi tinggi untuk presentasi kelompok', 'status' => FacilityStatus::Tersedia],
            ['name' => 'AC (Air Conditioner)', 'category' => 'Pendingin Ruangan', 'description' => 'Pendingin ruangan kapasitas 1.5 PK', 'status' => FacilityStatus::Tersedia],
            ['name' => 'Smart TV 55 inch', 'category' => 'Teknologi Presentasi', 'description' => 'Layar Smart TV untuk presentasi dan konferensi video', 'status' => FacilityStatus::Tersedia],
            ['name' => 'Whiteboard', 'category' => 'Alat Tulis', 'description' => 'Papan tulis standar dengan spidol dan penghapus', 'status' => FacilityStatus::Tersedia],
            ['name' => 'WiFi 100Mbps', 'category' => 'Konektivitas', 'description' => 'Koneksi internet berkecepatan tinggi', 'status' => FacilityStatus::Tersedia],
            ['name' => 'Sound System', 'category' => 'Audio', 'description' => 'Sistem audio untuk presentasi dan diskusi kelompok besar', 'status' => FacilityStatus::Tersedia],
            ['name' => 'Stopkontak', 'category' => 'Kelistrikan', 'description' => 'Stop kontak multi-colokan untuk perangkat elektronik', 'status' => FacilityStatus::Tersedia],
        ])->mapWithKeys(fn (array $data): array => [$data['name'] => Facility::create($data)]);

        $rooms = collect([
            [
                'name' => 'Ruang Diskusi Alpha 101',
                'location' => 'Gedung Tokong Nanas - Lt. 2',
                'capacity' => 8,
                'status' => RoomStatus::Tersedia,
                'description' => 'Cocok untuk diskusi kelompok sedang, dilengkapi Smart TV dan AC dingin.',
                'facilities' => ['AC (Air Conditioner)', 'Proyektor HD', 'Whiteboard', 'WiFi 100Mbps', 'Stopkontak'],
            ],
            [
                'name' => 'Ruang Diskusi Beta 202',
                'location' => 'Gedung Telkom University Jakarta - Lt. 3',
                'capacity' => 12,
                'status' => RoomStatus::Tersedia,
                'description' => 'Ruangan luas dengan fasilitas presentasi modern untuk kelompok besar.',
                'facilities' => ['AC (Air Conditioner)', 'Smart TV 55 inch', 'Whiteboard', 'WiFi 100Mbps'],
            ],
            [
                'name' => 'Ruang Diskusi Gamma 303',
                'location' => 'Gedung Perpustakaan - Lt. 1',
                'capacity' => 6,
                'status' => RoomStatus::Perbaikan,
                'description' => 'Suasana tenang di area perpustakaan, ideal untuk kerja fokus.',
                'facilities' => ['AC (Air Conditioner)', 'Whiteboard', 'WiFi 100Mbps', 'Stopkontak'],
            ],
            [
                'name' => 'Ruang Diskusi Delta 404',
                'location' => 'Gedung Tokong Nanas - Lt. 4',
                'capacity' => 15,
                'status' => RoomStatus::Tersedia,
                'description' => 'Ruang diskusi besar untuk rapat organisasi atau workshop kelompok.',
                'facilities' => ['AC (Air Conditioner)', 'Proyektor HD', 'Sound System', 'Whiteboard', 'WiFi 100Mbps'],
            ],
        ])->mapWithKeys(function (array $data) use ($facilities): array {
            $facilityNames = $data['facilities'];
            unset($data['facilities']);

            $room = Room::create($data);
            $room->facilities()->sync($facilities->only($facilityNames)->pluck('id'));

            return [$room->name => $room];
        });

        Booking::create([
            'user_id' => $faisa->id,
            'room_id' => $rooms['Ruang Diskusi Alpha 101']->id,
            'tanggal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
            'status' => BookingStatus::Disetujui,
            'reviewed_by' => $pengelola->id,
        ]);

        Booking::create([
            'user_id' => $faisa->id,
            'room_id' => $rooms['Ruang Diskusi Beta 202']->id,
            'tanggal' => now()->addDays(3)->toDateString(),
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '15:00:00',
            'status' => BookingStatus::Pending,
        ]);

        Booking::create([
            'user_id' => $faisa->id,
            'room_id' => $rooms['Ruang Diskusi Gamma 303']->id,
            'tanggal' => now()->subDay()->toDateString(),
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'status' => BookingStatus::Ditolak,
            'reviewed_by' => $pengelola->id,
            'rejection_reason' => 'Ruangan sedang digunakan untuk perbaikan AC.',
        ]);

        Booking::create([
            'user_id' => $ilham->id,
            'room_id' => $rooms['Ruang Diskusi Delta 404']->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'status' => BookingStatus::Pending,
        ]);

        FacilityReport::create([
            'room_id' => $rooms['Ruang Diskusi Alpha 101']->id,
            'facility_id' => $facilities['Proyektor HD']->id,
            'reported_by' => $faisa->id,
            'description' => 'Kabel HDMI proyektor agak longgar dan tampilan berkedip.',
            'status' => ReportStatus::Proses,
        ]);

        FacilityReport::create([
            'room_id' => $rooms['Ruang Diskusi Gamma 303']->id,
            'facility_id' => $facilities['AC (Air Conditioner)']->id,
            'reported_by' => $ilham->id,
            'description' => 'AC kurang dingin dan mengeluarkan suara bising.',
            'status' => ReportStatus::Selesai,
        ]);
    }
}
