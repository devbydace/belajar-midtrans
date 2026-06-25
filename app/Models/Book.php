<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'stock',
        'cover_image',
    ];

    /**
     * Get the transactions for the book.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}