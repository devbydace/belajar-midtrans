<div class="max-w-xl mx-auto space-y-8 py-8">
    @if ($transaction)
        @if ($transaction->isSuccess())
            <!-- STATUS SUCCESS -->
            <flux:card class="p-8 text-center space-y-6">
                <div class="mx-auto w-16 h-16 bg-emerald-100 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 rounded-full flex items-center justify-center">
                    <flux:icon name="check-circle" class="w-10 h-10" />
                </div>
                
                <div class="space-y-2">
                    <flux:heading size="xl" level="1">Pembayaran Berhasil!</flux:heading>
                    <flux:text variant="subtle">Terima kasih atas pembelian Anda. Transaksi Anda telah berhasil diproses.</flux:text>
                </div>

                <div class="pt-6 border-t border-zinc-100 dark:border-zinc-800/60 text-left space-y-4">
                    <div class="flex justify-between text-sm">
                        <flux:text variant="subtle">Order ID</flux:text>
                        <flux:text class="font-mono font-medium">{{ $transaction->order_id }}</flux:text>
                    </div>
                    <div class="flex justify-between text-sm">
                        <flux:text variant="subtle">Buku</flux:text>
                        <flux:text class="font-medium truncate max-w-[200px]">{{ $transaction->book->title }}</flux:text>
                    </div>
                    <div class="flex justify-between text-sm">
                        <flux:text variant="subtle">Total Bayar</flux:text>
                        <flux:text class="font-bold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($transaction->gross_amount, 0, ',', '.') }}</flux:text>
                    </div>
                    @if ($transaction->payment_type)
                        <div class="flex justify-between text-sm">
                            <flux:text variant="subtle">Metode Pembayaran</flux:text>
                            <flux:text class="font-medium capitalize">{{ str_replace('_', ' ', $transaction->payment_type) }}</flux:text>
                        </div>
                    @endif
                </div>

                <div class="pt-6 flex flex-col sm:flex-row gap-4 justify-center">
                    <flux:button href="{{ route('home') }}" variant="primary">Kembali Belanja</flux:button>
                    <flux:button href="{{ route('transactions.index') }}" variant="outline">Lihat Transaksi</flux:button>
                </div>
            </flux:card>

        @elseif ($transaction->isPending())
            <!-- STATUS PENDING -->
            <flux:card class="p-8 text-center space-y-6">
                <div class="mx-auto w-16 h-16 bg-amber-100 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 rounded-full flex items-center justify-center">
                    <flux:icon name="clock" class="w-10 h-10" />
                </div>
                
                <div class="space-y-2">
                    <flux:heading size="xl" level="1">Menunggu Pembayaran</flux:heading>
                    <flux:text variant="subtle">Silakan selesaikan pembayaran Anda melalui instruksi di Midtrans.</flux:text>
                </div>

                <div class="pt-6 border-t border-zinc-100 dark:border-zinc-800/60 text-left space-y-4">
                    <div class="flex justify-between text-sm">
                        <flux:text variant="subtle">Order ID</flux:text>
                        <flux:text class="font-mono font-medium">{{ $transaction->order_id }}</flux:text>
                    </div>
                    <div class="flex justify-between text-sm">
                        <flux:text variant="subtle">Buku</flux:text>
                        <flux:text class="font-medium truncate max-w-[200px]">{{ $transaction->book->title }}</flux:text>
                    </div>
                    <div class="flex justify-between text-sm">
                        <flux:text variant="subtle">Total Bayar</flux:text>
                        <flux:text class="font-bold text-amber-600 dark:text-amber-400">Rp {{ number_format($transaction->gross_amount, 0, ',', '.') }}</flux:text>
                    </div>
                </div>

                <div class="pt-6 flex flex-col sm:flex-row gap-4 justify-center">
                    <flux:button href="{{ route('home') }}" variant="primary">Kembali Belanja</flux:button>
                    <flux:button href="{{ route('transactions.index') }}" variant="outline">Cek Status Transaksi</flux:button>
                </div>
            </flux:card>

        @else
            <!-- STATUS FAIL / CANCEL / DENY -->
            <flux:card class="p-8 text-center space-y-6">
                <div class="mx-auto w-16 h-16 bg-rose-100 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 rounded-full flex items-center justify-center">
                    <flux:icon name="x-circle" class="w-10 h-10" />
                </div>
                
                <div class="space-y-2">
                    <flux:heading size="xl" level="1">Transaksi Gagal</flux:heading>
                    <flux:text variant="subtle">Pembayaran Anda tidak berhasil diproses atau telah dibatalkan.</flux:text>
                </div>

                <div class="pt-6 border-t border-zinc-100 dark:border-zinc-800/60 text-left space-y-4">
                    <div class="flex justify-between text-sm">
                        <flux:text variant="subtle">Order ID</flux:text>
                        <flux:text class="font-mono font-medium">{{ $transaction->order_id }}</flux:text>
                    </div>
                    <div class="flex justify-between text-sm">
                        <flux:text variant="subtle">Status Transaksi</flux:text>
                        <flux:badge color="rose" size="sm">{{ strtoupper($transaction->status) }}</flux:badge>
                    </div>
                </div>

                <div class="pt-6 flex flex-col sm:flex-row gap-4 justify-center">
                    <flux:button href="{{ route('home') }}" variant="primary">Kembali Belanja</flux:button>
                </div>
            </flux:card>
        @endif

    @else
        <!-- DATA TIDAK DITEMUKAN -->
        <flux:card class="p-8 text-center space-y-6">
            <div class="mx-auto w-16 h-16 bg-zinc-100 dark:bg-zinc-800 text-zinc-500 rounded-full flex items-center justify-center">
                <flux:icon name="exclamation-triangle" class="w-10 h-10" />
            </div>
            
            <div class="space-y-2">
                <flux:heading size="xl" level="1">Data Tidak Ditemukan</flux:heading>
                <flux:text variant="subtle">Detail transaksi tidak ditemukan atau URL tidak valid.</flux:text>
            </div>

            <div class="pt-6 flex justify-center">
                <flux:button href="{{ route('home') }}" variant="primary">Kembali Belanja</flux:button>
            </div>
        </flux:card>
    @endif
</div>
