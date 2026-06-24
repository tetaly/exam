<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrateur RH',
            'email' => 'admin@rh-manager.ma',
            'password' => 'password',
        ]);
    }
}
