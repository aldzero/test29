<?php

namespace Database\Seeders;

use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\User;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User 1',
            'email' => 'test1@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User 2',
            'email' => 'test2@example.com',
        ]);

        CarBrand::factory()->create([
            'id' => 1,
            'name' => 'Toyota',
        ]);
        CarBrand::factory()->create([
            'id' => 2,
            'name' => 'Honda',
        ]);
        CarBrand::factory()->create([
            'id' => 3,
            'name' => 'Subaru',
        ]);

        CarModel::factory()->create([
            'id' => 1,
            'name' => 'Corolla',
            'brand_id' => 1,
        ]);
        CarModel::factory()->create([
            'id' => 2,
            'name' => 'Camry',
            'brand_id' => 1,
        ]);
        CarModel::factory()->create([
            'id' => 3,
            'name' => 'Fit',
            'brand_id' => 2,
        ]);
        CarModel::factory()->create([
            'id' => 4,
            'name' => 'Civic',
            'brand_id' => 2,
        ]);
        CarModel::factory()->create([
            'id' => 5,
            'name' => 'Impreza',
            'brand_id' => 3,
        ]);
        CarModel::factory()->create([
            'id' => 6,
            'name' => 'Levorg',
            'brand_id' => 3,
        ]);
    }
}
