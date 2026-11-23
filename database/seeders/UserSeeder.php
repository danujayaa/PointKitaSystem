<?php

namespace Database\Seeders;

use App\Models\Core\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |----------------------------------------------------------------------
        | SUPERADMIN
        |----------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'superadmin@pointkita.test'],
            [
                'name'              => 'Superadmin',
                'password'          => Hash::make('Superadmin123!'),
                'is_active'         => true,
                'is_superadmin'     => true,
                'email_verified_at' => now(),
            ]
        );

        /*
        |----------------------------------------------------------------------
        | RESTO
        |----------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'resto@pointkita.test'],
            [
                'name'              => 'Resto Point Kita',
                'password'          => Hash::make('Resto123!'),
                'is_active'         => true,
                'is_superadmin'     => false,
                'email_verified_at' => now(),
            ]
        );

        /*
        |----------------------------------------------------------------------
        | CAFE
        |----------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'cafe@pointkita.test'],
            [
                'name'              => 'Cafe Point Kita',
                'password'          => Hash::make('Cafe123!'),
                'is_active'         => true,
                'is_superadmin'     => false,
                'email_verified_at' => now(),
            ]
        );

        /*
        |----------------------------------------------------------------------
        | RETAIL
        |----------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'retail@pointkita.test'],
            [
                'name'              => 'Retail Point Kita',
                'password'          => Hash::make('Retail123!'),
                'is_active'         => true,
                'is_superadmin'     => false,
                'email_verified_at' => now(),
            ]
        );
    }
}
