<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reservation;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ellenőrizzük, hogy van-e User az adatbázisban
        $user = \App\Models\User::first();
        
        if (!$user) {
            // Ha nincs user, hozzunk létre egyet
            $user = \App\Models\User::factory()->create();
        }

        // Kézi seed példa
        Reservation::create([
            'user_id' => $user->id,
            'name' => 'Kiss János',
            'email' => 'kiss.janos@example.com',
            'reservation_time' => '2025-12-01 18:30:00',
            'guests' => 4,
            'note' => 'Születésnapi vacsora, ablak melletti asztal kérem'
        ]);

        // További 9 random foglalás a factory-val
        Reservation::factory()->count(9)->create();
    }
}
