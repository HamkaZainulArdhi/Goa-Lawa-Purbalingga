<?php

/*
|--------------------------------------------------------------------------
| Filament Broadcasting (Laravel Echo)
|--------------------------------------------------------------------------
|
| Filament bundles Laravel Echo and Pusher, so the admin panel does not need
| its own Vite entry point. Setting the `echo` array below makes Filament
| bootstrap `window.Echo` on every panel page.
|
| When REVERB_APP_KEY is empty the feature is disabled and the panel keeps
| working without a websocket server (useful for local work without Reverb).
|
*/

$reverbKey = env('REVERB_APP_KEY');
$reverbScheme = env('REVERB_SCHEME', 'https');

return [

    'broadcasting' => [

        'echo' => filled($reverbKey) ? [
            'broadcaster' => 'reverb',
            'key' => $reverbKey,
            'wsHost' => env('REVERB_HOST', 'localhost'),
            'wsPort' => (int) env('REVERB_PORT', 8080),
            'wssPort' => (int) env('REVERB_PORT', 443),
            'forceTLS' => $reverbScheme === 'https',
            'enabledTransports' => ['ws', 'wss'],
            'authEndpoint' => '/broadcasting/auth',
            'namespace' => '',
            'disableStats' => true,
        ] : null,

    ],

];
