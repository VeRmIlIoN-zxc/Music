<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Listener;
use App\Models\Track;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
                Listener::firstOrCreate(
            ['email' => 'admin@prof.ru'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('1111'),
            ]
        );

        Listener::firstOrCreate(
            ['email' => 'test@prof.ru'],
            [
                'name'     => 'Test User',
                'password' => Hash::make('1111'),
            ]
        );

        // User::factory(10)->create();
        $listeners = Listener::factory()->count(5)->create();
        $genres = Genre::factory()->count(5)->create();

        Track::factory()->count(25)->create([
            'listener_id' => fn () => $listeners->random()->id,
            'genre_id' => fn () => $genres->random()->id
        ]);
    }
}
