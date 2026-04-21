<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TopUpController extends Controller
{
    public function webhook(Request $request)
    {
        // 1. Log setiap request masuk (Bermanfaat banget buat debugging)
        Log::info('Midtrans Webhook Received', $request->all());

        // 2. Keamanan: Verifikasi Signature Key dari Midtrans
        $serverKey = config('services.midtrans.server_key');
        $signature = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($signature !== $request->signature_key) {
            Log::warning('Invalid Signature Key from Midtrans');
            return response()->json(['message' => 'Invalid Signature'], 403);
        }

        // 3. Cari transaksi berdasarkan Order ID (UUID)
        $transaction = Transaction::find($request->order_id);

        if (!$transaction) {
            Log::error('Transaction Not Found: ' . $request->order_id);
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        // 4. Cek Status Transaksi dari Midtrans
        $status = $request->transaction_status;

        if ($status == 'settlement' || $status == 'capture') {
            // Hindari double processing kalau status sudah success
            if ($transaction->status !== 'success') {

                // Gunakan DB Transaction agar data Saldo & Transaksi konsisten
                DB::transaction(function () use ($transaction) {
                    // Update status transaksi
                    $transaction->update(['status' => 'success']);

                    // Tambah saldo ke dompet user
                    $wallet = Wallet::firstOrCreate(
                        ['user_id' => $transaction->user_id],
                        ['balance' => 0]
                    );
                    $wallet->increment('balance', $transaction->amount);
                });

                Log::info('Saldo berhasil ditambahkan untuk user ID: ' . $transaction->user_id);
            }
        } else if (in_array($status, ['expire', 'cancel', 'deny'])) {
            $transaction->update(['status' => 'failed']);
            Log::info('Transaksi gagal/expired: ' . $request->order_id);
        }

        return response()->json(['message' => 'OK']);
    }

    public function payWithRfid(Request $request)
    {
        // ESP32 akan mengirim JSON: {"rfid_uid": "ABC12345", "amount": 15000}
        $request->validate([
            'rfid_uid' => 'required',
            'amount' => 'required|integer'
        ]);

        $user = \App\Models\User::where('rfid_uid', $request->rfid_uid)->first();

        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Kartu tidak dikenal'], 404);
        }

        $wallet = $user->wallet;

        if (!$wallet || $wallet->balance < $request->amount) {
            return response()->json(['status' => 'error', 'message' => 'Saldo tipis, bos!'], 400);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($wallet, $request, $user) {
            $wallet->decrement('balance', $request->amount);

            \App\Models\Transaction::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'user_id' => $user->id,
                'type' => 'payment',
                'amount' => $request->amount,
                'status' => 'success'
            ]);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Mantap, saldo ' . $user->name . ' berkurang!',
            'sisa_saldo' => $wallet->balance
        ]);
    }
}