<x-filament-panels::page>
    <div class="grid gap-6 lg:grid-cols-5">
        <div class="space-y-6 lg:col-span-3">
            <x-filament::section>
                <x-slot name="heading">Scan QR tiket</x-slot>
                <x-slot name="description">Arahkan kamera ke QR tiket, atau masukkan token secara manual.</x-slot>

                <form wire:submit="checkIn" class="space-y-4">
                    <div>
                        <label for="ticket-token" class="mb-1 block text-sm font-medium text-gray-950 dark:text-white">
                            Token tiket
                        </label>
                        <input
                            id="ticket-token"
                            type="text"
                            wire:model="token"
                            autocomplete="off"
                            autofocus
                            placeholder="Tempel token QR di sini"
                            class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-950 shadow-sm outline-none transition focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        >
                        @error('token')
                            <p class="mt-1 text-sm text-danger-600 dark:text-danger-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <x-filament::button type="submit">
                            Proses check-in
                        </x-filament::button>

                        <button
                            type="button"
                            id="start-scanner"
                            class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                        >
                            Mulai kamera
                        </button>

                        <button
                            type="button"
                            id="stop-scanner"
                            style="display: none;"
                            class="items-center gap-2 rounded-lg border border-danger-300 bg-white px-4 py-2 text-sm font-semibold text-danger-700 transition hover:bg-danger-50 dark:border-danger-600 dark:bg-gray-800 dark:text-danger-300"
                        >
                            Hentikan kamera
                        </button>
                    </div>
                </form>

                <div
                    id="qr-reader"
                    class="mt-4 hidden overflow-hidden rounded-xl border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900"
                ></div>

                <p id="scanner-status" class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                    Kamera memerlukan koneksi aman (HTTPS atau localhost) dan izin akses kamera.
                </p>
            </x-filament::section>

            @if ($result)
                <x-filament::section>
                    <div @class([
                        'rounded-xl border p-5',
                        'border-success-200 bg-success-50 dark:border-success-700 dark:bg-success-950/30' => $result['success'],
                        'border-danger-200 bg-danger-50 dark:border-danger-700 dark:bg-danger-950/30' => ! $result['success'],
                    ])>
                        <p @class([
                            'text-base font-bold',
                            'text-success-800 dark:text-success-300' => $result['success'],
                            'text-danger-800 dark:text-danger-300' => ! $result['success'],
                        ])>
                            {{ $result['message'] }}
                        </p>

                        @if ($result['ticket'])
                            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Nomor tiket</dt>
                                    <dd class="font-semibold text-gray-950 dark:text-white">{{ $result['ticket']['ticket_number'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Pemesan</dt>
                                    <dd class="font-semibold text-gray-950 dark:text-white">{{ $result['ticket']['customer_name'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Produk</dt>
                                    <dd class="font-semibold text-gray-950 dark:text-white">{{ $result['ticket']['product_name'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">Tanggal kunjungan</dt>
                                    <dd class="font-semibold text-gray-950 dark:text-white">
                                        {{ \Carbon\Carbon::parse($result['ticket']['visit_date'])->translatedFormat('d F Y') }}
                                    </dd>
                                </div>
                            </dl>
                        @endif

                        <div class="mt-4">
                            <x-filament::button color="gray" size="sm" wire:click="resetResult">
                                Scan tiket berikutnya
                            </x-filament::button>
                        </div>
                    </div>
                </x-filament::section>
            @endif
        </div>

        <div class="lg:col-span-2">
            <x-filament::section>
                <x-slot name="heading">Check-in hari ini</x-slot>

                @if ($this->recentCheckIns->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada check-in hari ini.</p>
                @else
                    <ul class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($this->recentCheckIns as $checkIn)
                            <li class="py-3 text-sm">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-gray-950 dark:text-white">
                                            {{ $checkIn->ticket?->booking?->customer_name ?? 'Tanpa nama' }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $checkIn->ticket?->ticket_number }} &middot; {{ $checkIn->ticket?->bookingItem?->product_name }}
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-950 dark:text-white">{{ $checkIn->checked_in_at->format('H:i') }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $checkIn->checkedInBy?->name ?? '-' }}</p>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-filament::section>
        </div>
    </div>

    @script
    <script>
        let qrScanner = null;
        let scannerLibraryPromise = null;

        const startButton = document.getElementById('start-scanner');
        const stopButton = document.getElementById('stop-scanner');
        const reader = document.getElementById('qr-reader');
        const status = document.getElementById('scanner-status');

        const setStatus = (message) => {
            if (status) {
                status.textContent = message;
            }
        };

        const loadScannerLibrary = () => {
            if (window.Html5Qrcode) {
                return Promise.resolve();
            }

            if (scannerLibraryPromise) {
                return scannerLibraryPromise;
            }

            scannerLibraryPromise = new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js';
                script.async = true;
                script.onload = () => resolve();
                script.onerror = () => reject(new Error('Gagal memuat library scanner.'));
                document.head.appendChild(script);
            });

            return scannerLibraryPromise;
        };

        const stopScanner = async () => {
            if (qrScanner) {
                try {
                    await qrScanner.stop();
                    await qrScanner.clear();
                } catch (error) {
                    // Abaikan; kamera mungkin belum berjalan.
                }

                qrScanner = null;
            }

            reader?.classList.add('hidden');

            if (stopButton) {
                stopButton.style.display = 'none';
            }

            if (startButton) {
                startButton.style.display = 'inline-flex';
            }
        };

        startButton?.addEventListener('click', async () => {
            setStatus('Memuat scanner dan meminta izin kamera...');

            try {
                await loadScannerLibrary();
            } catch (error) {
                setStatus(error.message + ' Gunakan input manual.');
                return;
            }

            reader?.classList.remove('hidden');

            if (startButton) {
                startButton.style.display = 'none';
            }

            if (stopButton) {
                stopButton.style.display = 'inline-flex';
            }

            qrScanner = new Html5Qrcode('qr-reader');

            try {
                await qrScanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 250, height: 250 } },
                    async (decodedText) => {
                        await stopScanner();
                        setStatus('QR terbaca. Memproses check-in...');
                        await $wire.set('token', decodedText);
                        await $wire.call('checkIn');
                    },
                    () => {},
                );

                setStatus('Kamera aktif. Arahkan ke QR tiket.');
            } catch (error) {
                setStatus('Tidak dapat membuka kamera. Gunakan input manual.');
                await stopScanner();
            }
        });

        stopButton?.addEventListener('click', async () => {
            await stopScanner();
            setStatus('Kamera dihentikan.');
        });

        document.addEventListener('livewire:navigating', () => {
            stopScanner();
        }, { once: true });
    </script>
    @endscript
</x-filament-panels::page>
