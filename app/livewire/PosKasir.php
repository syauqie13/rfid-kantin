<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class PosKasir extends Component
{
    public $amount = 0; // Total belanjaan yang diketik kasir
    public $rfid_uid = ''; // UID dari scanner
    public $message = '';
    public $status = ''; // 'success' atau 'error'

    public function processPayment()
    {
        // 1. Validasi input
        if ($this->amount <= 0) {
            $this->status = 'error';
            $this->message = 'Masukkan total belanja dulu!';
            $this->rfid_uid = '';
            return;
        }

        // 2. Cari mahasiswa berdasarkan kartu
        $user = User::where('rfid_uid', $this->rfid_uid)->first();

        if (!$user) {
            $this->status = 'error';
            $this->message = 'Kartu tidak terdaftar!';
            $this->rfid_uid = '';
            return;
        }

        $wallet = $user->wallet;

        // 3. Cek saldo
        if (!$wallet || $wallet->balance < $this->amount) {
            $this->status = 'error';
            $this->message = 'Saldo ' . $user->name . ' tidak cukup! (Sisa: Rp ' . number_format($wallet->balance ?? 0, 0, ',', '.') . ')';
            $this->rfid_uid = '';
            return;
        }

        // 4. Eksekusi pemotongan saldo
        DB::transaction(function () use ($user, $wallet) {
            $wallet->decrement('balance', $this->amount);

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'payment',
                'amount' => $this->amount,
                'status' => 'success'
            ]);
        });

        // 5. Reset form & tampilkan sukses
        $this->status = 'success';
        $this->message = 'Berhasil! Saldo ' . $user->name . ' terpotong Rp ' . number_format($this->amount, 0, ',', '.');
        $this->amount = 0;
        $this->rfid_uid = '';
    }

    public function render()
    {
        // Beri tahu secara eksplisit untuk pakai layout app.blade.php
        return view('livewire.pos-kasir')
            ->layout('components.layouts.app');
    }
}