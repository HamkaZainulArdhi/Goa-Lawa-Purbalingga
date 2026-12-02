<?php

namespace Modules\Ticketing\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Ticketing\Enums\ProductType;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\BookingItem;
use Modules\Ticketing\Models\Product;

/**
 * @extends Factory<BookingItem>
 */
class BookingItemFactory extends Factory
{
    protected $model = BookingItem::class;

    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'product_id' => Product::factory(),
            'product_name' => 'Tiket Dewasa',
            'product_type' => ProductType::TICKET,
            'unit_price' => 25000,
            'quantity' => 1,
            'subtotal' => 25000,
        ];
    }
}
