<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Member;
use App\Models\Rank;
use App\Models\ScoutEvent;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin Totikum',
            'email' => 'admin@kwarrantotikum.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Staff User
        $staff = User::create([
            'name' => 'Staff Kwarran',
            'email' => 'staff@kwarrantotikum.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'email_verified_at' => now(),
        ]);

        // Create Sekretariat User
        User::create([
            'name' => 'Sekretariat Kwarran',
            'email' => 'sekretariat@kwarrantotikum.id',
            'password' => Hash::make('password'),
            'role' => 'sekretariat',
            'email_verified_at' => now(),
        ]);

        // Create Units
        $siaga = Unit::create(['name' => 'Siaga', 'description' => 'Pramuka usia 7-10 tahun']);
        $penggalang = Unit::create(['name' => 'Penggalang', 'description' => 'Pramuka usia 11-15 tahun']);
        $penegak = Unit::create(['name' => 'Penegak', 'description' => 'Pramuka usia 16-20 tahun']);
        $pandega = Unit::create(['name' => 'Pandega', 'description' => 'Pramuka usia 21-25 tahun']);
        $pembina = Unit::create(['name' => 'Pembina', 'description' => 'Pembina Pramuka']);

        // Create Ranks
        $ranks = [
            // Siaga Ranks
            ['name' => 'Siaga Mula', 'description' => 'Tingkat awal Siaga'],
            ['name' => 'Siaga Bantu', 'description' => 'Tingkat menengah Siaga'],
            ['name' => 'Siaga Tata', 'description' => 'Tingkat tertinggi Siaga'],
            // Penggalang Ranks
            ['name' => 'Penggalang Ramu', 'description' => 'Tingkat awal Penggalang'],
            ['name' => 'Penggalang Rakit', 'description' => 'Tingkat menengah Penggalang'],
            ['name' => 'Penggalang Terap', 'description' => 'Tingkat tertinggi Penggalang'],
            // Penegak Ranks
            ['name' => 'Penegak Bantara', 'description' => 'Tingkat awal Penegak'],
            ['name' => 'Penegak Laksana', 'description' => 'Tingkat tertinggi Penegak'],
            // Pandega Ranks
            ['name' => 'Pandega', 'description' => 'Tingkat Pandega'],
            // Pembina Ranks
            ['name' => 'Pembina Mahir Dasar', 'description' => 'Pembina tingkat dasar'],
            ['name' => 'Pembina Mahir Lanjutan', 'description' => 'Pembina tingkat lanjutan'],
        ];

        foreach ($ranks as $rank) {
            Rank::create($rank);
        }

        // Create Groups
        $groups = [
            ['name' => 'Barung Merah', 'unit_id' => $siaga->id],
            ['name' => 'Barung Kuning', 'unit_id' => $siaga->id],
            ['name' => 'Regu Garuda', 'unit_id' => $penggalang->id],
            ['name' => 'Regu Elang', 'unit_id' => $penggalang->id],
            ['name' => 'Regu Rajawali', 'unit_id' => $penggalang->id],
            ['name' => 'Sangga Bima', 'unit_id' => $penegak->id],
            ['name' => 'Sangga Arjuna', 'unit_id' => $penegak->id],
            ['name' => 'Racana Putra', 'unit_id' => $pandega->id],
            ['name' => 'Racana Putri', 'unit_id' => $pandega->id],
        ];

        $createdGroups = [];
        foreach ($groups as $group) {
            $createdGroups[] = Group::create($group);
        }

        // Create Members
        $members = [
            // Siaga
            ['full_name' => 'Ahmad Rizky', 'gender' => 'L', 'unit_id' => $siaga->id, 'group_id' => $createdGroups[0]->id],
            ['full_name' => 'Siti Fatimah', 'gender' => 'P', 'unit_id' => $siaga->id, 'group_id' => $createdGroups[0]->id],
            ['full_name' => 'Budi Santoso', 'gender' => 'L', 'unit_id' => $siaga->id, 'group_id' => $createdGroups[1]->id],
            ['full_name' => 'Dewi Lestari', 'gender' => 'P', 'unit_id' => $siaga->id, 'group_id' => $createdGroups[1]->id],
            // Penggalang
            ['full_name' => 'Eko Prasetyo', 'gender' => 'L', 'unit_id' => $penggalang->id, 'group_id' => $createdGroups[2]->id],
            ['full_name' => 'Fitriani Wahyuni', 'gender' => 'P', 'unit_id' => $penggalang->id, 'group_id' => $createdGroups[2]->id],
            ['full_name' => 'Gilang Ramadhan', 'gender' => 'L', 'unit_id' => $penggalang->id, 'group_id' => $createdGroups[3]->id],
            ['full_name' => 'Hana Pertiwi', 'gender' => 'P', 'unit_id' => $penggalang->id, 'group_id' => $createdGroups[3]->id],
            ['full_name' => 'Irfan Hakim', 'gender' => 'L', 'unit_id' => $penggalang->id, 'group_id' => $createdGroups[4]->id],
            ['full_name' => 'Jihan Aulia', 'gender' => 'P', 'unit_id' => $penggalang->id, 'group_id' => $createdGroups[4]->id],
            // Penegak
            ['full_name' => 'Kevin Wijaya', 'gender' => 'L', 'unit_id' => $penegak->id, 'group_id' => $createdGroups[5]->id],
            ['full_name' => 'Lina Marlina', 'gender' => 'P', 'unit_id' => $penegak->id, 'group_id' => $createdGroups[5]->id],
            ['full_name' => 'Muhammad Fadli', 'gender' => 'L', 'unit_id' => $penegak->id, 'group_id' => $createdGroups[6]->id],
            ['full_name' => 'Nur Aisyah', 'gender' => 'P', 'unit_id' => $penegak->id, 'group_id' => $createdGroups[6]->id],
            // Pandega
            ['full_name' => 'Omar Faruk', 'gender' => 'L', 'unit_id' => $pandega->id, 'group_id' => $createdGroups[7]->id],
            ['full_name' => 'Putri Handayani', 'gender' => 'P', 'unit_id' => $pandega->id, 'group_id' => $createdGroups[8]->id],
            // Pembina
            ['full_name' => 'Rudi Hartono', 'gender' => 'L', 'unit_id' => $pembina->id, 'group_id' => null],
            ['full_name' => 'Sari Murni', 'gender' => 'P', 'unit_id' => $pembina->id, 'group_id' => null],
        ];

        $birthPlaces = ['Totikum', 'Banggai', 'Luwuk', 'Palu', 'Manado'];
        $counter = 1;

        foreach ($members as $memberData) {
            $member = Member::create([
                'member_number' => sprintf('21.05.%03d.%03d', rand(1, 10), $counter),
                'full_name' => $memberData['full_name'],
                'birth_place' => $birthPlaces[array_rand($birthPlaces)],
                'birth_date' => now()->subYears(rand(8, 25))->subDays(rand(1, 365)),
                'gender' => $memberData['gender'],
                'address' => 'Jl. Pramuka No. ' . rand(1, 100) . ', Totikum',
                'phone' => '08' . rand(100000000, 999999999),
                'email' => strtolower(str_replace(' ', '.', $memberData['full_name'])) . '@email.com',
                'joined_date' => now()->subMonths(rand(1, 24)),
                'status' => rand(1, 10) > 2 ? 'active' : 'inactive',
                'unit_id' => $memberData['unit_id'],
                'group_id' => $memberData['group_id'],
                'created_by' => $admin->id,
            ]);

            // Assign a rank based on unit
            $rankMapping = [
                $siaga->id => [1, 2, 3],       // Siaga ranks
                $penggalang->id => [4, 5, 6],  // Penggalang ranks
                $penegak->id => [7, 8],        // Penegak ranks
                $pandega->id => [9],           // Pandega rank
                $pembina->id => [10, 11],      // Pembina ranks
            ];

            if (isset($rankMapping[$memberData['unit_id']])) {
                $rankIds = $rankMapping[$memberData['unit_id']];
                $member->ranks()->attach(
                    $rankIds[array_rand($rankIds)],
                    ['assigned_at' => now()->subMonths(rand(0, 12)), 'notes' => 'Kenaikan tingkat']
                );
            }

            $counter++;
        }

        // Create Sample Events
        $events = [
            [
                'title' => 'Latihan Rutin Mingguan',
                'description' => 'Latihan rutin setiap minggu untuk semua anggota',
                'location' => 'Lapangan SDN 1 Totikum',
                'start_datetime' => now()->next('Saturday')->setTime(8, 0),
                'end_datetime' => now()->next('Saturday')->setTime(11, 0),
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Perkemahan Sabtu Minggu (Persami)',
                'description' => 'Kegiatan perkemahan dua hari satu malam',
                'location' => 'Bumi Perkemahan Totikum',
                'start_datetime' => now()->addWeeks(2)->setTime(14, 0),
                'end_datetime' => now()->addWeeks(2)->addDay()->setTime(10, 0),
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Upacara Hari Pramuka',
                'description' => 'Upacara peringatan Hari Pramuka ke-64',
                'location' => 'Alun-alun Totikum',
                'start_datetime' => now()->addMonth()->setTime(7, 0),
                'end_datetime' => now()->addMonth()->setTime(9, 0),
                'created_by' => $admin->id,
            ],
        ];

        foreach ($events as $event) {
            ScoutEvent::create($event);
        }
    }
}
