<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PassengerAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update a specific passenger account
        User::updateOrCreate(
            ['email' => 'penumpang@transmetro.id'],
            [
                'name' => 'Kakang Penumpang',
                'password' => Hash::make('password123'),
                'role' => 'passenger',
                'id_user' => 'USR-C119DB54',
                'no_hp' => '081234567890'
            ]
        );

        $this->command->info('Passenger account created: penumpang@transmetro.id / password123');
    }
}
