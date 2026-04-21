<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bikin User Mahasiswa
        $mahasiswa = User::create([
            'name' => 'Fazz',
            'email' => 'fazz@student.idn.ac.id',
            'password' => Hash::make('password123'),
            'rfid_uid' => '1234567890', // <-- Ini anggap aja nomor seri kartu RFID kamu
            'role' => 'student'
        ]);

        // 2. Kasih Saldo Awal di Wallet
        Wallet::create([
            'user_id' => $mahasiswa->id,
            'balance' => 100000 // Saldo Rp 100.000
        ]);
    }
}