<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Location;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        $users = [
            ['name' => 'Alif', 'email' => 'alif@piket.com'],
            ['name' => 'Nauval', 'email' => 'nauval@piket.com'],
            ['name' => 'Igan', 'email' => 'igan@piket.com'],
            ['name' => 'Fauzan', 'email' => 'fauzan@piket.com'],
        ];

        foreach ($users as $userData) {
            User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make('password'),
            ]);
        }
    }
}
    
