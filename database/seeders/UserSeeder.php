<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Pembuat User',
            'email' => 'pembuat@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'pembuat',
        ]);

        User::create([
            'name' => 'Pemeriksa User',
            'email' => 'pemeriksa@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'pemeriksa',
        ]);

        User::create([
            'name' => 'Penandatangan User',
            'email' => 'penandatangan@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'penandatangan',
        ]);
    }
}
