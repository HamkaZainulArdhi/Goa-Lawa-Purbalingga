@if (config('filament.broadcasting.echo'))
    <script data-navigate-once>
        (function () {
            const resync = () => {
                if (window.Livewire) {
                    window.Livewire.dispatch('ticketing-orders-synced');
                }
            };

            let hasConnected = false;

            const bindConnection = () => {
                const connection = window.Echo?.connector?.pusher?.connection;

                if (! connection) {
                    window.setTimeout(bindConnection, 250);

                    return;
                }

                connection.bind('connected', () => {
                    // Only resync after a reconnection; the first connection
                    // is already backed by fresh server-rendered data.
                    if (hasConnected) {
                        resync();
                    }

                    hasConnected = true;
                });
            };

            bindConnection();

            // A tab that was hidden may have missed events entirely.
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') {
                    resync();
                }
            });
        })();
    </script>
@endif
