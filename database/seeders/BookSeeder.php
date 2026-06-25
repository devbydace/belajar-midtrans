<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            'title' => 'Laravel Mastery & Midtrans Integration',
            'description' => 'Panduan lengkap membangun aplikasi web modern menggunakan Laravel, Livewire, dan integrasi Payment Gateway Midtrans dari dasar hingga production.',
            'price' => 150000,
            'stock' => 10,
            'cover_image' => '/images/laravel_midtrans_book.png',
        ]);

        Book::create([
            'title' => 'Tailwind CSS in Action',
            'description' => 'Kuasai pembuatan antarmuka web yang responsif, modern, dan sangat cepat menggunakan utilitas Tailwind CSS v4.',
            'price' => 120000,
            'stock' => 15,
            'cover_image' => '/images/tailwind_css_book.png',
        ]);
    }
}
