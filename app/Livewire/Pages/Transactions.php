<?php

namespace App\Livewire\Pages;

use App\Models\Transaction;
use Livewire\Component;

class Transactions extends Component
{
    /**
     * Trigger the Midtrans Snap modal for a pending transaction.
     */
    public function pay(string $orderId)
    {
        $transaction = Transaction::where('order_id', $orderId)->first();

        if ($transaction && $transaction->isPending() && $transaction->snap_token) {
            $this->dispatch('initiate-payment', snapToken: $transaction->snap_token, orderId: $transaction->order_id);
        } else {
            session()->flash('error', 'Transaksi tidak dapat dibayar.');
        }
    }

    public function render()
    {
        return view('livewire.pages.transactions', [
            'transactions' => Transaction::with('book')->orderBy('created_at', 'desc')->get(),
        ]);
    }
}
