<?php

use Livewire\Volt\Component;
use App\Models\Book;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    public function with()
    {
        return [
            'books' => Book::all(),
        ];
    }
}; ?>

<div class="p-6">
    <h1 class="text-2xl font-bold">Daftar Buku</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
        @foreach($books as $book)
            <div class="p-4 border rounded">
                <h2 class="text-lg font-semibold">{{ $book->title }}</h2>
                <p>{{ $book->description }}</p>
                <p>Harga: Rp{{ number_format($book->price, 0, ',', '.') }}</p>
                <a href="{{ route('checkout', $book->id) }}" class="mt-2 inline-block bg-blue-500 text-white px-4 py-2 rounded">Beli Sekarang</a>
            </div>
        @endforeach
    </div>
</div>