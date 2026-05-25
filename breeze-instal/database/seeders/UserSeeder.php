<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    
         public function run(): void
    {
        user::create([
            'name' => 'ban',
            'email' => 'bandalam@gmail.com',
            'password' => Hash::make('12345'),
        ]);

        user::create([
            'name' => 'balkom',
            'email' => 'balkom@gmail.com',
            'password' => Hash::make('12345'),
        ]);
    }
}