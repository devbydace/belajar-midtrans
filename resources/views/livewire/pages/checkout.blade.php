@php
    $snapUrl = config('midtrans.is_production') 
        ? 'https://app.midtrans.com/snap/snap.js' 
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp

<div class="space-y-6" x-data>
    <!-- Midtrans Snap SDK -->
    <script src="{{ $snapUrl }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

    <div class="flex items-center space-x-2">
        <flux:button href="{{ route('home') }}" icon="arrow-left" variant="ghost" size="sm">Kembali ke Katalog</flux:button>
    </div>

    <div>
        <flux:heading size="xl" level="1">Checkout</flux:heading>
        <flux:text variant="subtle" class="mt-1">Selesaikan pembayaran untuk mendapatkan akses ke buku pilihan Anda.</flux:text>
    </div>

    @if (session()->has('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-lg text-sm dark:bg-rose-950/20 dark:border-rose-900/30 dark:text-rose-400">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Detail Buku -->
        <div class="lg:col-span-5 space-y-6">
            <flux:card class="p-6 space-y-6">
                <flux:heading size="lg" level="2">Detail Pembelian</flux:heading>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    @if($book->cover_image)
                        <div class="w-full sm:w-28 h-36 flex-shrink-0 rounded-lg overflow-hidden bg-zinc-100 dark:bg-zinc-900 shadow-sm border border-zinc-200/50 dark:border-zinc-800/50 mx-auto sm:mx-0">
                            <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="w-full sm:w-28 h-36 flex-shrink-0 rounded-lg bg-zinc-100 dark:bg-zinc-900 flex items-center justify-center border border-zinc-200/50 dark:border-zinc-800/50 mx-auto sm:mx-0">
                            <flux:icon name="book-open" class="w-10 h-10 text-zinc-400" />
                        </div>
                    @endif

                    <div class="flex-1 space-y-2 text-center sm:text-left min-w-0">
                        <flux:heading size="md" level="3" class="truncate font-semibold">{{ $book->title }}</flux:heading>
                        <flux:text variant="subtle" class="text-xs line-clamp-3 leading-relaxed">
                            {{ $book->description }}
                        </flux:text>
                    </div>
                </div>

                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800/60 space-y-2">
                    <div class="flex justify-between text-sm">
                        <flux:text variant="subtle">Harga Buku</flux:text>
                        <flux:text class="font-medium">Rp {{ number_format($book->price, 0, ',', '.') }}</flux:text>
                    </div>
                    <div class="flex justify-between text-sm">
                        <flux:text variant="subtle">Jumlah</flux:text>
                        <flux:text class="font-medium">1x</flux:text>
                    </div>
                    <div class="flex justify-between text-base font-bold pt-2 border-t border-zinc-100 dark:border-zinc-800/60">
                        <flux:text>Total Bayar</flux:text>
                        <span class="text-emerald-600 dark:text-emerald-400">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </flux:card>
        </div>

        <!-- Form Informasi Pelanggan -->
        <div class="lg:col-span-7">
            <flux:card class="p-6">
                <form wire:submit="processCheckout" class="space-y-6">
                    <flux:heading size="lg" level="2">Informasi Pembayaran</flux:heading>
                    
                    <flux:field>
                        <flux:label>Nama Lengkap</flux:label>
                        <flux:input 
                            type="text" 
                            wire:model="customer_name" 
                            placeholder="Masukkan nama lengkap" 
                            icon="user"
                        />
                        <flux:error name="customer_name" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Alamat Email</flux:label>
                        <flux:input 
                            type="email" 
                            wire:model="customer_email" 
                            placeholder="nama@email.com" 
                            icon="envelope"
                        />
                        <flux:error name="customer_email" />
                    </flux:field>

                    <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800/60 flex items-center justify-between">
                        <flux:text class="text-xs text-zinc-500">Transaksi diproses aman melalui Midtrans</flux:text>
                        <flux:button 
                            type="submit" 
                            variant="primary" 
                            icon="credit-card"
                            wire:loading.attr="disabled"
                        >
                            <span wire:loading.remove>Bayar Sekarang</span>
                            <span wire:loading>Memproses...</span>
                        </flux:button>
                    </div>
                </form>
            </flux:card>
        </div>
    </div>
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
                // Redirect user to their transaction page if they close the snap modal
                window.location.href = "{{ route('transactions.index') }}";
            }
        });
    });
</script>
@endscript
