<div wire:poll.2s>
    <div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-lg shadow-xl">
        <h2 class="text-2xl font-bold mb-6 text-center">POS Kantin Cashless</h2>

        @if ($message)
            <div class="p-4 mb-4 text-white rounded {{ $status === 'success' ? 'bg-green-500' : 'bg-red-500' }}">
                {{ $message }}
            </div>
        @endif

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Total Belanja (Rp)</label>
            <input type="number" wire:model="amount"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Contoh: 15000">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Tap Kartu RFID / KTM</label>
            <input type="text" wire:model="rfid_uid" wire:keydown.enter="processPayment"
                class="w-full px-3 py-2 border rounded-lg bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Arahkan kursor ke sini, lalu tap kartu..." autofocus>
            <p class="text-xs text-gray-500 mt-1">*Pastikan kursor ada di kolom ini sebelum nge-tap kartu.</p>
        </div>

        <button wire:click="processPayment"
            class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700">
            Proses Pembayaran
        </button>
    </div>

</div>