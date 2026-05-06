<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@aracoffee.com',
            'password' => bcrypt('password'),
        ]);

        $this->call([
            ProductSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
