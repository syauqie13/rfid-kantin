<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - RFID Kantin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
</head>
<body class="bg-gray-50 p-10">

    <div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6">
        <h2 class="text-2xl font-bold mb-2">Halo, {{ $user->name }}! 👋</h2>
        
        <div class="bg-blue-600 text-white rounded-lg p-6 mt-4 mb-6 shadow-inner">
            <p class="text-sm opacity-80">Saldo Kantin Kamu</p>
            <h1 class="text-3xl font-bold mt-1">Rp {{ number_format($user->wallet->balance ?? 0, 0, ',', '.') }}</h1>
            <p class="text-sm mt-4 opacity-80 font-mono">UID Kartu: {{ $user->rfid_uid }}</p>
        </div>

        <hr class="my-4">

        <h3 class="font-bold text-gray-700 mb-3">Mau Top-Up Berapa?</h3>
        <input type="number" id="topup-amount" class="w-full px-4 py-2 border rounded-lg focus:ring-blue-500 mb-4" placeholder="Min. 10000" value="50000">
        
        <button id="pay-button" class="w-full bg-green-500 text-white font-bold py-3 rounded-lg hover:bg-green-600 transition">
            Top Up Sekarang
        </button>
    </div>

    <script>
        document.getElementById('pay-button').onclick = async function () {
            const amount = document.getElementById('topup-amount').value;
            
            if(amount < 10000) {
                alert("Minimal top-up Rp 10.000 ya!");
                return;
            }

            // Minta Snap Token ke Laravel
            const response = await fetch('/student/topup-token', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ amount: amount })
            });

            const data = await response.json();

            if (data.snap_token) {
                // Tampilkan Pop-Up Midtrans Snap
                window.snap.pay(data.snap_token, {
                    onSuccess: function(result){
                        alert("Pembayaran berhasil! Saldo akan masuk sebentar lagi.");
                        location.reload();
                    },
                    onPending: function(result){
                        alert("Menunggu pembayaranmu nih!");
                    },
                    onError: function(result){
                        alert("Yah, pembayaran gagal.");
                    },
                    onClose: function(){
                        alert('Kamu menutup pop-up tanpa menyelesaikan pembayaran');
                    }
                });
            } else {
                alert("Gagal mendapatkan token dari server.");
            }
        };
    </script>
</body>
</html>