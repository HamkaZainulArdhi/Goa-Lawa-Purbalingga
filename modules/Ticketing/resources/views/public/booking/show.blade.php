@extends('ticketing::public.layout')

@section('title', 'Pesanan '.$booking->booking_number.' — Golaga Ticketing')

@php
    $status = $booking->status;
    $statusClasses = match ($status->value) {
        'paid' => 'border-emerald-200 bg-emerald-50 text-emerald-900',
        'pending' => 'border-amber-200 bg-amber-50 text-amber-900',
        'cancelled' => 'border-red-200 bg-red-50 text-red-900',
        'refunded' => 'border-sky-200 bg-sky-50 text-sky-900',
        default => 'border-stone-200 bg-stone-100 text-stone-700',
    };
@endphp

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <a href="{{ route('ticketing.products.index') }}" class="text-sm font-semibold text-emerald-800 hover:text-emerald-700">&larr; Katalog tiket</a>
                <h1 class="mt-3 text-3xl font-black text-stone-900">Pesanan {{ $booking->booking_number }}</h1>
                <p class="mt-2 text-sm text-stone-500">Simpan tautan halaman ini. Tautan ini adalah kunci untuk membuka pesanan Anda.</p>
            </div>
            <div class="rounded-2xl border px-4 py-3 text-sm font-bold {{ $statusClasses }}">
                {{ $status->label() }}
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="space-y-6">
                <div class="rounded-2xl border border-stone-200 bg-white p-6">
                    <h2 class="text-sm font-bold uppercase tracking-wide text-stone-500">Data kunjungan</h2>
                    <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-stone-500">Nama pemesan</dt>
                            <dd class="mt-1 font-semibold text-stone-900">{{ $booking->customer_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-stone-500">Nomor kontak</dt>
                            <dd class="mt-1 font-semibold text-stone-900">{{ $booking->customer_phone }}</dd>
                        </div>
                        <div>
                            <dt class="text-stone-500">Tanggal kunjungan</dt>
                            <dd class="mt-1 font-semibold text-stone-900">{{ $booking->visit_date->translatedFormat('d F Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-stone-500">Jumlah tiket</dt>
                            <dd class="mt-1 font-semibold text-stone-900">{{ $booking->items->sum('quantity') }} tiket</dd>
                        </div>
                    </dl>

                    <div class="mt-5 overflow-hidden rounded-xl border border-stone-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                                <tr>
                                    <th class="px-4 py-3">Produk</th>
                                    <th class="px-4 py-3 text-center">Qty</th>
                                    <th class="px-4 py-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @foreach ($booking->items as $item)
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-stone-800">{{ $item->product_name }}</td>
                                        <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                                        <td class="px-4 py-3 text-right">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-emerald-50">
                                <tr>
                                    <td colspan="2" class="px-4 py-3 text-right font-bold text-emerald-900">Total</td>
                                    <td class="px-4 py-3 text-right font-black text-emerald-900">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                @if ($status->value === 'pending')
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="text-sm font-bold uppercase tracking-wide text-amber-800">Selesaikan pembayaran</h2>
                                <p class="mt-1 text-sm text-amber-900/80">Bayar sebelum batas waktu berakhir. Admin akan memverifikasi dana yang masuk.</p>
                            </div>
                            <div class="rounded-xl bg-white px-4 py-2 text-center">
                                <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Sisa waktu</p>
                                <p id="countdown" class="text-lg font-black text-amber-900">--:--</p>
                            </div>
                        </div>

                        <div class="mt-5 grid gap-5 sm:grid-cols-[auto_1fr] sm:items-start">
                            @if ($qrisDataUri)
                                <img src="{{ $qrisDataUri }}" alt="QRIS pembayaran" class="mx-auto h-52 w-52 rounded-xl border border-amber-200 bg-white p-2">
                            @else
                                <div class="flex h-52 w-52 items-center justify-center rounded-xl border border-dashed border-amber-300 bg-white p-4 text-center text-xs text-amber-800">
                                    QRIS belum dikonfigurasi. Silakan transfer manual sesuai instruksi.
                                </div>
                            @endif

                            <div class="text-sm text-amber-900/90">
                                <p class="font-bold">Nominal yang harus dibayar</p>
                                <p class="mt-1 text-3xl font-black text-amber-950">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                                <p class="mt-3">Nominal harus sama persis. Pembayaran kurang atau berbeda tidak akan diverifikasi.</p>

                                @if (filled($bank['name']) || filled($bank['account_number']))
                                    <div class="mt-4 rounded-xl bg-white/70 p-4">
                                        <p class="font-bold">Transfer manual</p>
                                        <p class="mt-1">{{ $bank['name'] ?: 'Bank' }} — {{ $bank['account_number'] ?: '-' }}</p>
                                        <p>a.n. {{ $bank['account_holder'] ?: '-' }}</p>
                                    </div>
                                @endif

                                <p class="mt-4 text-xs">Setelah membayar, halaman ini akan berubah otomatis ketika admin selesai memverifikasi.</p>
                                <button type="button" id="refresh-status" class="mt-4 rounded-xl bg-amber-900 px-4 py-2.5 text-xs font-bold text-white hover:bg-amber-800">Cek Status Sekarang</button>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($status->value === 'expired')
                    <div class="rounded-2xl border border-stone-200 bg-stone-100 p-6 text-sm text-stone-700">
                        <p class="font-bold">Pesanan sudah kedaluwarsa.</p>
                        <p class="mt-1">Hubungi admin untuk perpanjangan. Pesanan yang kedaluwarsa tidak dapat diverifikasi sebelum diperpanjang.</p>
                    </div>
                @endif

                @if ($status->value === 'cancelled')
                    <div class="rounded-2xl border border-red-200 bg-red-50 p-6 text-sm text-red-800">
                        <p class="font-bold">Pesanan dibatalkan.</p>
                        <p class="mt-1">Pesanan yang telah dibatalkan tidak dapat diaktifkan kembali.</p>
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                @if ($booking->isPaid() && $booking->tickets->isNotEmpty())
                    <div class="rounded-2xl border border-emerald-200 bg-white p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="text-sm font-bold uppercase tracking-wide text-emerald-800">Tiket digital</h2>
                                <p class="mt-1 text-xs text-stone-500">Tunjukkan QR di pintu masuk. Satu tiket hanya bisa dipakai sekali.</p>
                            </div>
                            <a href="{{ route('ticketing.bookings.pdf', $token) }}" class="rounded-xl bg-emerald-900 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-800">Unduh PDF</a>
                        </div>

                        <div class="mt-5 space-y-4">
                            @foreach ($booking->tickets as $ticket)
                                <div class="rounded-xl border border-stone-200 p-4">
                                    <div class="flex items-start gap-4">
                                        <img src="{{ route('ticketing.bookings.ticket.qr', [$token, $ticket]) }}" alt="QR {{ $ticket->ticket_number }}" class="h-28 w-28 rounded-lg border border-stone-200 bg-white p-1">
                                        <div class="min-w-0 text-sm">
                                            <p class="font-black text-stone-900">{{ $ticket->ticket_number }}</p>
                                            <p class="mt-1 text-stone-600">{{ $ticket->bookingItem?->product_name }}</p>
                                            <p class="mt-1 text-stone-500">{{ $ticket->visit_date->translatedFormat('d F Y') }}</p>
                                            <span class="mt-2 inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $ticket->status->value === 'used' ? 'bg-stone-100 text-stone-600' : 'bg-emerald-100 text-emerald-800' }}">
                                                {{ $ticket->status->label() }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="rounded-2xl border border-stone-200 bg-white p-6">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-stone-500">Tiket digital</h2>
                        <p class="mt-3 text-sm leading-6 text-stone-600">Tiket akan muncul di sini setelah pembayaran diverifikasi admin. Simpan tautan halaman ini.</p>
                    </div>
                @endif

                <div class="rounded-2xl border border-stone-200 bg-white p-6">
                    <h2 class="text-sm font-bold uppercase tracking-wide text-stone-500">Butuh bantuan?</h2>
                    <p class="mt-3 text-sm leading-6 text-stone-600">Hubungi pengelola Goa Lawa dengan menyebutkan nomor pesanan <strong>{{ $booking->booking_number }}</strong>.</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        const statusUrl = @json(route('ticketing.bookings.status', $token));
        const dueAt = @json($booking->payment_due_at?->toIso8601String());
        const currentStatus = @json($status->value);
        const countdown = document.getElementById('countdown');
        const refreshButton = document.getElementById('refresh-status');
        let reloaded = false;

        function tick() {
            if (!countdown || !dueAt) return;

            const diff = new Date(dueAt).getTime() - Date.now();

            if (diff <= 0) {
                countdown.textContent = '00:00';
                if (!reloaded) {
                    reloaded = true;
                    window.location.reload();
                }
                return;
            }

            const minutes = Math.floor(diff / 60000);
            const seconds = Math.floor((diff % 60000) / 1000);
            countdown.textContent = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
        }

        async function checkStatus() {
            try {
                const response = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
                const data = await response.json();

                if (data.status !== currentStatus) {
                    window.location.reload();
                }
            } catch (error) {
                // Diamkan; pengguna tetap bisa memuat ulang halaman secara manual.
            }
        }

        tick();
        setInterval(tick, 1000);
        setInterval(checkStatus, 15000);
        refreshButton?.addEventListener('click', checkStatus);
    </script>
@endsection
