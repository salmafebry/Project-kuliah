<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update a specific admin account
        User::updateOrCreate(
            ['email' => 'admin@damri.id'],
            [
                'name' => 'Administrator TMB',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'id_user' => 'ADM-001',
                'no_hp' => '080000000000'
            ]
        );

        $this->command->info('Admin account created: admin@damri.id / password123');
    }
}
