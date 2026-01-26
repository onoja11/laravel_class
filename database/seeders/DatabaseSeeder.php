<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Car;
use App\Models\UserType;
use Illuminate\Database\Seeder;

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

        Car::create([
            'user_id'=> 1,
            'model'=> 'Toyota Camry',
            'plate_no'=> '122',
            'description'=> "very sahrp car",
            'price'=> 20000,
            'rate'=> 2,
            'status' => 1
            
        ]);



    }
}
