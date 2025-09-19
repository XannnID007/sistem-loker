<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Karirku',
            'email' => 'admin@karirku.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->command->info('Admin account created successfully!');
        $this->command->info('Email: admin@karirku.com');
        $this->command->info('Password: admin123');
    }
} 