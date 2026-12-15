<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@zaid.com'],
            [
                'name' => 'Admin Apotek',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        Doctor::updateOrCreate(
            ['sip' => '1234567890'],
            [
                'nama' => 'dr. Ahmad Pratama',
                'alamat_praktik' => 'Jl. Contoh No. 123, Bandung, Jawa Barat',
                'nomor_telepon' => '(022) 1234567',
                'is_active' => true,
            ]
        );

        Doctor::updateOrCreate(
            ['sip' => '9876543210'],
            [
                'nama' => 'dr. Siti Nurhaliza',
                'alamat_praktik' => 'Jl. Merdeka No. 45, Bandung, Jawa Barat',
                'nomor_telepon' => '(022) 7654321',
                'is_active' => true,
            ]
        );
    }
}
