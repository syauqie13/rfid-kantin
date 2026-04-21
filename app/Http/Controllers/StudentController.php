<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function dashboard()
    {
        // Simulasi login mahasiswa (ambil user ID 1 yang kita buat di Seeder)
        // Nanti bisa diganti pakai: $user = auth()->user();
        $user = User::with('wallet')->find(1); 
        
        return view('student.dashboard', compact('user'));
    }

    public function generateToken(Request $request)
    {
        $request->validate(['amount' => 'required|integer|min:10000']);
        $user = User::find(1); // Simulasi user yang lagi login

        // Buat record pending
        $transaction = Transaction::create([
            'id' => Str::uuid(),
            'user_id' => $user->id,
            'type' => 'topup',
            'amount' => $request->amount,
            'status' => 'pending'
        ]);

        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');

        $params = [
            'transaction_details' => [
                'order_id' => $transaction->id,
                'gross_amount' => $transaction->amount,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ]
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        return response()->json(['snap_token' => $snapToken]);
    }
}