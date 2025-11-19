<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Artist;
use App\Models\Album;
use App\Models\Genre;
use App\Models\Song;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::create([
            'name' => 'Admin',
            'email' => 'admin@spotify.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $normalUser = User::create([
            'name' => 'John Doe',
            'email' => 'user@spotify.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $genres = [
            'Pop',
            'Rock',
            'Hip Hop',
            'Electronic',
            'Jazz',
            'Classical',
            'R&B',
            'Country',
        ];

        foreach ($genres as $genreName) {
            Genre::create(['name' => $genreName]);
        }

        $artist1 = Artist::create([
            'name' => 'The Weeknd',
            'bio' => 'Canadian singer, songwriter, and record producer.',
        ]);

        $artist2 = Artist::create([
            'name' => 'Taylor Swift',
            'bio' => 'American singer-songwriter.',
        ]);

        $artist3 = Artist::create([
            'name' => 'Ed Sheeran',
            'bio' => 'English singer-songwriter.',
        ]);

        $album1 = Album::create([
            'title' => 'After Hours',
            'artist_id' => $artist1->id,
            'release_date' => '2020-03-20',
        ]);

        $album2 = Album::create([
            'title' => 'Midnights',
            'artist_id' => $artist2->id,
            'release_date' => '2022-10-21',
        ]);

        $album3 = Album::create([
            'title' => 'Divide',
            'artist_id' => $artist3->id,
            'release_date' => '2017-03-03',
        ]);

        $popGenre = Genre::where('name', 'Pop')->first();
        $rockGenre = Genre::where('name', 'Rock')->first();
        $r1 = Genre::where('name', 'R&B')->first();

        $song1 = Song::create([
            'title' => 'Blinding Lights',
            'file_path' => 'songs/demo.mp3',
            'album_id' => $album1->id,
            'duration' => 200,
            'is_premium' => false,
        ]);
        $song1->artists()->attach($artist1->id);
        $song1->genres()->attach($popGenre->id);

        $song2 = Song::create([
            'title' => 'Save Your Tears',
            'file_path' => 'songs/demo.mp3',
            'album_id' => $album1->id,
            'duration' => 215,
            'is_premium' => false,
        ]);
        $song2->artists()->attach($artist1->id);
        $song2->genres()->attach([$popGenre->id, $r1->id]);

        $song3 = Song::create([
            'title' => 'Anti-Hero',
            'file_path' => 'songs/demo.mp3',
            'album_id' => $album2->id,
            'duration' => 200,
            'is_premium' => false,
        ]);
        $song3->artists()->attach($artist2->id);
        $song3->genres()->attach($popGenre->id);

        $song4 = Song::create([
            'title' => 'Shape of You',
            'file_path' => 'songs/demo.mp3',
            'album_id' => $album3->id,
            'duration' => 234,
            'is_premium' => false,
        ]);
        $song4->artists()->attach($artist3->id);
        $song4->genres()->attach($popGenre->id);

        $song5 = Song::create([
            'title' => 'Perfect',
            'file_path' => 'songs/demo.mp3',
            'album_id' => $album3->id,
            'duration' => 263,
            'is_premium' => true,
        ]);
        $song5->artists()->attach($artist3->id);
        $song5->genres()->attach($popGenre->id);

        $this->command->info('✅ Demo data seeded successfully!');
        $this->command->info('📧 Admin: admin@spotify.com / password');
        $this->command->info('📧 User: user@spotify.com / password');
    }
}

