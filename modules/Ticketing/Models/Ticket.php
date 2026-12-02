<?php

namespace Modules\Ticketing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Modules\Ticketing\Database\Factories\TicketFactory;
use Modules\Ticketing\Enums\TicketStatus;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'booking_item_id',
        'ticket_number',
        'qr_token_hash',
        'qr_image_path',
        'status',
        'visit_date',
        'sequence',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => TicketStatus::class,
            'visit_date' => 'date',
            'sequence' => 'integer',
            'issued_at' => 'datetime',
        ];
    }

    protected static function newFactory(): TicketFactory
    {
        return TicketFactory::new();
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function bookingItem(): BelongsTo
    {
        return $this->belongsTo(BookingItem::class);
    }

    public function checkIn(): HasOne
    {
        return $this->hasOne(CheckIn::class);
    }

    public function qrDataUri(): ?string
    {
        if (blank($this->qr_image_path)) {
            return null;
        }

        $disk = Storage::disk((string) config('ticketing.storage.qr_disk', 'local'));

        if (! $disk->exists($this->qr_image_path)) {
            return null;
        }

        return 'data:image/png;base64,'.base64_encode($disk->get($this->qr_image_path));
    }
}
