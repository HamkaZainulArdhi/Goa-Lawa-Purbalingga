@extends('ticketing::public.layout')

@section('title', $product->name.' — Golaga Ticketing')

@php
    $maxTickets = (int) config('ticketing.max_tickets_per_booking', 10);
    $maxDate = now('Asia/Jakarta')->addDays((int) config('ticketing.max_visit_days_ahead', 90))->toDateString();
    $minDate = now('Asia/Jakarta')->toDateString();
@endphp

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <a href="{{ route('ticketing.products.index') }}" class="text-sm font-semibold text-emerald-800 hover:text-emerald-700">&larr; Kembali ke katalog</a>

        <div class="mt-6 grid gap-8 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <div class="rounded-3xl bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-700 p-8 text-white">
                    <span class="rounded-full bg-amber-300 px-3 py-1 text-xs font-bold text-emerald-950">{{ $product->type->label() }}</span>
                    <h1 class="mt-5 text-3xl font-black">{{ $product->name }}</h1>
                    <p class="mt-4 text-3xl font-black text-amber-300">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="mt-1 text-sm text-emerald-100/80">per {{ $product->type->value === 'package' ? 'paket' : 'tiket' }}</p>

                    <div class="mt-8 text-sm leading-7 text-emerald-50/90">
                        {{ $product->description ?: 'Tiket wisata Goa Lawa Purbalingga.' }}
                    </div>
                </div>

                @if ($product->terms)
                    <div class="mt-5 rounded-2xl border border-stone-200 bg-white p-5">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-stone-500">Ketentuan</h2>
                        <div class="mt-3 whitespace-pre-line text-sm leading-6 text-stone-600">{{ $product->terms }}</div>
                    </div>
                @endif
            </div>

            <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-xl font-black text-stone-900">Isi data pemesanan</h2>
                <p class="mt-2 text-sm text-stone-500">Harga dihitung di server berdasarkan katalog terbaru.</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <p class="font-bold">Periksa kembali data Anda.</p>
                        <ul class="mt-1 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('ticketing.bookings.store') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div>
                        <label for="customer_name" class="text-sm font-semibold text-stone-700">Nama pemesan</label>
                        <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" required
                               class="mt-1 w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="customer_phone" class="text-sm font-semibold text-stone-700">Nomor kontak</label>
                            <input id="customer_phone" name="customer_phone" type="text" value="{{ old('customer_phone') }}" required
                                   class="mt-1 w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        </div>
                        <div>
                            <label for="customer_email" class="text-sm font-semibold text-stone-700">Email <span class="font-normal text-stone-400">(opsional)</span></label>
                            <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}"
                                   class="mt-1 w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="visit_date" class="text-sm font-semibold text-stone-700">Tanggal kunjungan</label>
                            <input id="visit_date" name="visit_date" type="date" value="{{ old('visit_date', $minDate) }}" min="{{ $minDate }}" max="{{ $maxDate }}" required
                                   class="mt-1 w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        </div>
                        <div>
                            <label for="quantity" class="text-sm font-semibold text-stone-700">Jumlah</label>
                            <input id="quantity" name="quantity" type="number" value="{{ old('quantity', 1) }}" min="1" max="{{ $maxTickets }}" required
                                   class="mt-1 w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        </div>
                    </div>

                    <div class="rounded-2xl bg-stone-50 p-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-stone-600">Harga per tiket</span>
                            <span class="font-semibold">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-2 flex items-center justify-between border-t border-stone-200 pt-2 text-base font-black text-emerald-900">
                            <span>Total</span>
                            <span id="total-preview">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <label class="flex items-start gap-3 text-sm text-stone-600">
                        <input type="checkbox" name="agree" value="1" required class="mt-1 h-4 w-4 rounded border-stone-300 text-emerald-700">
                        <span>Saya menyetujui ketentuan pemesanan dan akan membayar sesuai nominal yang tertera.</span>
                    </label>

                    <button type="submit" class="w-full rounded-xl bg-emerald-900 px-4 py-3 text-sm font-bold text-white transition hover:bg-emerald-800">
                        Buat Pesanan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <script>
        const price = {{ (int) $product->price }};
        const quantity = document.getElementById('quantity');
        const total = document.getElementById('total-preview');

        function formatRupiah(value) {
            return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
        }

        quantity?.addEventListener('input', () => {
            const qty = Math.max(1, Math.min({{ $maxTickets }}, parseInt(quantity.value) || 1));
            total.textContent = formatRupiah(price * qty);
        });
    </script>
@endsection
