<?php

namespace App\Livewire\Pages;

use App\Models\Transaction;
use Livewire\Component;

class PaymentSuccess extends Component
{
    public ?Transaction $transaction = null;
    public ?string $status = null;

    public function mount()
    {
        $orderId = request()->query('order_id');
        $this->status = request()->query('transaction_status');

        if ($orderId) {
            $this->transaction = Transaction::with('book')->where('order_id', $orderId)->first();

            if ($this->transaction) {
                // If transaction is still pending, check redirect status parameters to update state
                if ($this->transaction->isPending() && $this->status) {
                    $mappedStatus = $this->status;
                    
                    if ($this->status === 'capture') {
                        $mappedStatus = Transaction::STATUS_SETTLEMENT;
                    }

                    $this->transaction->update([
                        'status' => $mappedStatus,
                        'payment_type' => request()->query('payment_type') ?: $this->transaction->payment_type,
                    ]);

                    // Decrement stock if successfully settled
                    if ($this->transaction->isSuccess()) {
                        $book = $this->transaction->book;
                        if ($book->stock > 0) {
                            $book->decrement('stock');
                        }
                    }
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.pages.payment-success');
    }
}
