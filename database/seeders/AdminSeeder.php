<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'alvaro.fuentes.27@unsch.edu.pe'],
            [
                'name' => 'Alvaro Fuentes - AFUZ TECH',
                'password' => Hash::make('alvaxino2608#'),
            ]
        );
    }
}

