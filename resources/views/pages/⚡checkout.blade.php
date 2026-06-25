<?php

use Livewire\Volt\Component;
use App\Models\Book;
use App\Models\Transaction;
use Livewire\Attributes\Layout;
use Illuminate\Support\Str;

new #[Layout('layouts.app')] class extends Component {
    public Book $book;

    public function mount(Book $book)
    {
        $this->book = $book;
    }

    public function checkout()
    {
        $orderId = 'ORDER-' . Str::uuid();

        Transaction::create([
            'book_id' => $this->book->id,
            'gross_amount' => $this->book->price,
            'status' => 'pending',
            'order_id' => $orderId,
        ]);

        // Mock Midtrans snap token logic
        $snapToken = 'dummy-token-' . $orderId;
        
        // Redirect to payment success for now
        return redirect()->route('payment.success');
    }
}; ?>

<div class="p-6">
    <h1 class="text-2xl font-bold">Checkout: {{ $book->title }}</h1>
    <p>Harga: Rp{{ number_format($book->price, 0, ',', '.') }}</p>
    <button wire:click="checkout" class="mt-4 bg-green-500 text-white px-4 py-2 rounded">Bayar Sekarang</button>
</div>