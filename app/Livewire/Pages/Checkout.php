<?php

namespace App\Livewire\Pages;

use App\Models\Book;
use App\Models\Transaction;
use App\Services\MidtransService;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\Validate;

class Checkout extends Component
{
    public Book $book;

    #[Validate('required|string|max:255')]
    public string $customer_name = '';

    #[Validate('required|email|max:255')]
    public string $customer_email = '';

    public ?string $snapToken = null;
    public ?string $orderId = null;

    /**
     * Mount the component.
     */
    public function mount(Book $book)
    {
        if ($book->stock <= 0) {
            session()->flash('error', 'Buku ini sedang habis stock.');
            return redirect()->route('home');
        }

        $this->book = $book;

        if (auth()->check()) {
            $this->customer_name = auth()->user()->name;
            $this->customer_email = auth()->user()->email;
        }
    }

    /**
     * Process checkout and request Midtrans Snap Token.
     */
    public function processCheckout(MidtransService $midtransService)
    {
        $this->validate();

        if ($this->book->stock <= 0) {
            session()->flash('error', 'Stok buku tidak mencukupi.');
            return redirect()->route('home');
        }

        // Generate unique order ID
        $this->orderId = 'ORDER-' . time() . '-' . strtoupper(Str::random(5));

        // Create transaction in pending state
        $transaction = Transaction::create([
            'book_id' => $this->book->id,
            'order_id' => $this->orderId,
            'gross_amount' => $this->book->price,
            'status' => Transaction::STATUS_PENDING,
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
        ]);

        try {
            // Get Snap Token from Midtrans Service
            $this->snapToken = $midtransService->createSnapToken($transaction);
            
            // Save snap token to transaction
            $transaction->update([
                'snap_token' => $this->snapToken,
            ]);

            // Dispatch browser event to invoke Snap.js modal
            $this->dispatch('initiate-payment', snapToken: $this->snapToken, orderId: $this->orderId);

        } catch (\Exception $e) {
            // Cancel transaction if Midtrans fails
            $transaction->update([
                'status' => Transaction::STATUS_CANCEL,
            ]);

            session()->flash('error', 'Gagal memproses pembayaran ke Midtrans. Silakan coba beberapa saat lagi.');
        }
    }

    public function render()
    {
        return view('livewire.pages.checkout');
    }
}
