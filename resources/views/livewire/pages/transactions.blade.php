@php
    $snapUrl = config('midtrans.is_production') 
        ? 'https://app.midtrans.com/snap/snap.js' 
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp

<div class="space-y-6">
    <!-- Midtrans Snap SDK -->
    <script src="{{ $snapUrl }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

    <div>
        <flux:heading size="xl" level="1">Riwayat Transaksi</flux:heading>
        <flux:text variant="subtle" class="mt-1">Daftar transaksi pembelian buku yang telah Anda lakukan.</flux:text>
    </div>

    @if (session()->has('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-lg text-sm dark:bg-rose-950/20 dark:border-rose-900/30 dark:text-rose-400">
            {{ session('error') }}
        </div>
    @endif

    <flux:card class="p-6">
        @if ($transactions->isEmpty())
            <div class="text-center py-12 space-y-4">
                <div class="mx-auto w-12 h-12 text-zinc-400 dark:text-zinc-600">
                    <flux:icon name="document-text" class="w-12 h-12" />
                </div>
                <div class="space-y-1">
                    <flux:heading size="md">Belum Ada Transaksi</flux:heading>
                    <flux:text variant="subtle" class="text-sm">Anda belum melakukan pemesanan buku apa pun.</flux:text>
                </div>
                <flux:button href="{{ route('home') }}" variant="primary">Mulai Belanja</flux:button>
            </div>
        @else
            <div class="overflow-x-auto">
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Order ID</flux:table.column>
                        <flux:table.column>Buku</flux:table.column>
                        <flux:table.column>Pelanggan</flux:table.column>
                        <flux:table.column>Total Bayar</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                        <flux:table.column>Tanggal</flux:table.column>
                        <flux:table.column></flux:table.column>
                    </flux:table.columns>
                    
                    <flux:table.rows>
                        @foreach ($transactions as $transaction)
                            <flux:table.row :key="$transaction->id">
                                <flux:table.cell class="font-mono text-xs font-semibold">{{ $transaction->order_id }}</flux:table.cell>
                                <flux:table.cell class="max-w-[200px] truncate font-medium">{{ $transaction->book->title }}</flux:table.cell>
                                <flux:table.cell>
                                    <div class="font-medium text-sm">{{ $transaction->customer_name }}</div>
                                    <div class="text-xs text-zinc-500">{{ $transaction->customer_email }}</div>
                                </flux:table.cell>
                                <flux:table.cell class="font-semibold text-zinc-800 dark:text-zinc-200">
                                    Rp {{ number_format($transaction->gross_amount, 0, ',', '.') }}
                                </flux:table.cell>
                                <flux:table.cell>
                                    @if ($transaction->isSuccess())
                                        <flux:badge color="emerald" size="sm" inset="top bottom">Berhasil</flux:badge>
                                    @elseif ($transaction->isPending())
                                        <flux:badge color="amber" size="sm" inset="top bottom">Tertunda</flux:badge>
                                    @else
                                        <flux:badge color="rose" size="sm" inset="top bottom">{{ strtoupper($transaction->status) }}</flux:badge>
                                    @endif
                                </flux:table.cell>
                                <flux:table.cell class="text-xs text-zinc-500">
                                    {{ $transaction->created_at->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                </flux:table.cell>
                                <flux:table.cell class="text-right">
                                    @if ($transaction->isPending() && $transaction->snap_token)
                                        <flux:button 
                                            size="sm" 
                                            wire:click="pay('{{ $transaction->order_id }}')" 
                                            variant="outline" 
                                            icon="credit-card"
                                        >
                                            Bayar
                                        </flux:button>
                                    @endif
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </div>
        @endif
    </flux:card>
</div>

@script
<script>
    $wire.on('initiate-payment', ({ snapToken, orderId }) => {
        window.snap.pay(snapToken, {
            onSuccess: function(result) {
                window.location.href = "{{ route('payment.success') }}?order_id=" + orderId + "&status_code=" + result.status_code + "&transaction_status=" + result.transaction_status;
            },
            onPending: function(result) {
                window.location.href = "{{ route('payment.success') }}?order_id=" + orderId + "&status_code=" + result.status_code + "&transaction_status=" + result.transaction_status;
            },
            onError: function(result) {
                window.location.href = "{{ route('payment.success') }}?order_id=" + orderId + "&status_code=" + result.status_code + "&transaction_status=" + result.transaction_status;
            },
            onClose: function() {
                // Stay on the transactions page, just refresh to update statuses if needed
                window.location.reload();
            }
        });
    });
</script>
@endscript
