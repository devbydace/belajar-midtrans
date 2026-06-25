<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    const STATUS_PENDING = 'pending';
    const STATUS_SETTLEMENT = 'settlement';
    const STATUS_EXPIRED = 'expire';
    const STATUS_CANCEL = 'cancel';
    const STATUS_DENY = 'deny';

    protected $fillable = [
        'book_id',
        'order_id',
        'gross_amount',
        'status',
        'snap_token',
        'payment_type',
        'customer_name',
        'customer_email',
    ];

    /**
     * Get the book associated with the transaction.
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Determine if the transaction is pending.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Determine if the transaction is successful/settled.
     */
    public function isSuccess(): bool
    {
        return in_array($this->status, [self::STATUS_SETTLEMENT, 'capture']);
    }
}
