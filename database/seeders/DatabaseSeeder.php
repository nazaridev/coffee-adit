<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Category;
use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        Category::insert([
            [
                "name" => "Snack"
            ],
            [
                "name" => "Minuman"
            ],
            [
                "name" => "Makanan"
            ]
        ]);

        Customer::create([
            "username" => "adit",
            "password" => Hash::make("123"),
            "name" => "Niko Adit",
        ]);
    }
}
