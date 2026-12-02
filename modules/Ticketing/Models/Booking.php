<?php

namespace Modules\Ticketing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Ticketing\Database\Factories\BookingFactory;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\PaymentStatus;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_number',
        'access_token_hash',
        'customer_name',
        'customer_phone',
        'customer_email',
        'visit_date',
        'total_amount',
        'status',
        'payment_due_at',
        'paid_at',
        'cancelled_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'total_amount' => 'integer',
            'status' => BookingStatus::class,
            'payment_due_at' => 'datetime',
            'paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function newFactory(): BookingFactory
    {
        return BookingFactory::new();
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function isPending(): bool
    {
        return $this->status === BookingStatus::PENDING;
    }

    public function isPaid(): bool
    {
        return $this->status === BookingStatus::PAID;
    }

    public function isExpired(): bool
    {
        return $this->status === BookingStatus::EXPIRED;
    }

    public function hasPendingPayment(): bool
    {
        return $this->payments()->where('status', PaymentStatus::PENDING)->exists();
    }
}
