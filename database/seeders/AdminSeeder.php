<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $user = User::create([
            'name' => 'Administrador',
            'email' => 'admin@devinsight.com',
            'password' => Hash::make('12345678')
        ]);
        $user->assignRole('Administrador');
    }
}