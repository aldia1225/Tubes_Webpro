<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@eventhub.test'],
            ['nama' => 'Admin', 'password' => 'password', 'role' => 'admin'],
        );

        User::updateOrCreate(
            ['email' => 'user@eventhub.test'],
            ['nama' => 'User Demo', 'password' => 'password', 'role' => 'user'],
        );
    }
}
