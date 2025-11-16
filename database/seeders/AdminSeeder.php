<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::firstOrCreate(
            [
                'email' => 'dev@gmail.com'
            ],
            [
                'name' => 'Developer',
                'password' => bcrypt('11224411')
            ]
        );
    }
}
