<?php

namespace App\Livewire\Pages;

use App\Models\Book;
use Livewire\Component;

class Products extends Component
{
    public function render()
    {
        return view('livewire.pages.products', [
            'books' => Book::all(),
        ]);
    }
}
