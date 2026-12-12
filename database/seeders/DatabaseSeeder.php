<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['login' => 'Admin26'], [
            'name' => 'Администратор', 'email' => 'admin@example.test',
            'phone' => '—', 'password' => 'Demo20', 'is_admin' => true,
        ]);
    }
}
