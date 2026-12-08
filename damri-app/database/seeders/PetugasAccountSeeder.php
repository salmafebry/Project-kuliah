<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PetugasAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update a specific petugas/officer account
        User::updateOrCreate(
            ['email' => 'petugas@transmetro.id'],
            [
                'name' => 'Petugas Dishub TMB',
                'password' => Hash::make('password123'),
                'role' => 'petugas',
                'id_user' => 'PTG-TMB-001',
                'no_hp' => '082222222222'
            ]
        );

        $this->command->info('Petugas account created: petugas@transmetro.id / password123');
    }
}
