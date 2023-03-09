<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * 
     * php artisan db:seed
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // 後台資料
        $this->call(LaravelAdmin01UserSeeder::class);
        $this->call(LaravelAdmin02RoleSeeder::class);
        $this->call(LaravelAdmin03PermissionsSeeder::class);
        $this->call(LaravelAdmin04MenuSeeder::class);

    }
}
