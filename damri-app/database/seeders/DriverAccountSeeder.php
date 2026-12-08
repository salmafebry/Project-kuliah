<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DriverAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update a specific driver account
        User::create([
            'name' => 'Supir Damri',
            'email' => 'supir@damri.id',
            'password' => Hash::make('password123'),
            'role' => 'driver',
            'id_user' => 'DRV-B4567-XYZ',
            'no_hp' => '089876543210',
            'balance' => 250000
        ]);

        $this->command->info('Driver account created: supir@damri.id / password123');
    }
}
