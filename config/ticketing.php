<?php

return [
    'payment_window_minutes' => (int) env('TICKETING_PAYMENT_WINDOW', 15),

    'max_tickets_per_booking' => (int) env('TICKETING_MAX_TICKETS', 10),

    'max_visit_days_ahead' => (int) env('TICKETING_MAX_VISIT_DAYS', 90),

    'qris' => [
        'static_payload' => env('QRIS_STATIC_PAYLOAD'),
        'merchant_name' => env('QRIS_MERCHANT_NAME', 'Goa Lawa Purbalingga'),
    ],

    'bank' => [
        'name' => env('TICKETING_BANK_NAME'),
        'account_number' => env('TICKETING_BANK_ACCOUNT'),
        'account_holder' => env('TICKETING_BANK_HOLDER'),
    ],

    'storage' => [
        'qr_disk' => env('TICKETING_QR_DISK', 'local'),
        'qr_path' => 'ticketing/qr',
    ],
];
