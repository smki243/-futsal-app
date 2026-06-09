<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Schedule;
use Illuminate\Support\Facades\Hash;

class FutsalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create Admin/Coach
        $admin = User::create([
            'name' => 'Coach Budi',
            'email' => 'coach@futsal.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        // Create Players
        $players = [
            ['name' => 'Ahmad', 'email' => 'ahmad@player.com', 'position' => 'Pivot'],
            ['name' => 'Syarif', 'email' => 'syarif@player.com', 'position' => 'Anchor'],
            ['name' => 'Dedi', 'email' => 'dedi@player.com', 'position' => 'Flank'],
            ['name' => 'Rizky', 'email' => 'rizky@player.com', 'position' => 'Gk'],
            ['name' => 'Andi', 'email' => 'andi@player.com', 'position' => 'Flank'],
        ];

        foreach ($players as $p) {
            User::create([
                'name' => $p['name'],
                'email' => $p['email'],
                'password' => Hash::make('12345678'),
                'role' => 'player',
                'position' => $p['position'],
            ]);
        }

        // Create Schedules
        Schedule::create([
            'title' => 'Latihan Rutin Selasa',
            'date' => now()->toDateString(),
            'time' => '19:00',
            'location' => 'Futsal Pro Arena',
            'coach_id' => $admin->id,
            'status' => 'scheduled',
        ]);

        Schedule::create([
            'title' => 'Sparing vs Tim ABC',
            'date' => now()->addDays(2)->toDateString(),
            'time' => '20:00',
            'location' => 'Gor Sumantri',
            'coach_id' => $admin->id,
            'status' => 'scheduled',
        ]);
    }
}
