@extends('ticketing::public.layout')

@section('title', 'Golaga Ticketing — Goa Lawa Purbalingga')

@section('content')
    <section class="relative overflow-hidden bg-emerald-950 text-white">
        <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 20% 20%, #f59e0b 0, transparent 35%), radial-gradient(circle at 80% 10%, #10b981 0, transparent 40%);"></div>
        <div class="relative mx-auto grid max-w-6xl gap-10 px-4 py-20 sm:px-6 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
            <div>
                <p class="mb-3 text-sm font-bold uppercase tracking-[0.3em] text-amber-300">Goa Lawa Purbalingga</p>
                <h1 class="max-w-2xl text-4xl font-black leading-tight sm:text-5xl">Pesan tiket wisata Goa Lawa tanpa antre.</h1>
                <p class="mt-5 max-w-xl text-base leading-7 text-emerald-100/90">
                    Pilih tiket, isi data kunjungan, bayar lewat QRIS, lalu tunjukkan QR tiket di pintu masuk. Satu tiket, satu kunjungan.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('ticketing.products.index') }}" class="rounded-xl bg-amber-400 px-6 py-3 text-sm font-bold text-emerald-950 transition hover:bg-amber-300">Lihat Tiket</a>
                    <a href="#cara-pesan" class="rounded-xl border border-white/25 px-6 py-3 text-sm font-bold text-white transition hover:bg-white/10">Cara Pesan</a>
                </div>
            </div>

            <div class="rounded-3xl border border-white/15 bg-white/10 p-6 backdrop-blur">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-300">Alur singkat</p>
                <ol class="mt-5 space-y-4 text-sm text-emerald-50">
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-400 font-bold text-emerald-950">1</span>Pilih produk dan tanggal kunjungan.</li>
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-400 font-bold text-emerald-950">2</span>Bayar sesuai nominal QRIS yang tampil.</li>
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-400 font-bold text-emerald-950">3</span>Admin verifikasi, tiket digital langsung terbit.</li>
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-400 font-bold text-emerald-950">4</span>Tunjukkan QR tiket saat datang.</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.25em] text-emerald-700">Katalog</p>
                <h2 class="mt-2 text-3xl font-black text-stone-900">Tiket & paket tersedia</h2>
            </div>
            <a href="{{ route('ticketing.products.index') }}" class="text-sm font-bold text-emerald-800 hover:text-emerald-700">Lihat semua &rarr;</a>
        </div>

        @if ($products->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center text-stone-500">
                Belum ada produk tiket yang aktif.
            </div>
        @else
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    @include('ticketing::public.products.card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </section>

    <section id="cara-pesan" class="border-y border-stone-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
            <p class="text-sm font-bold uppercase tracking-[0.25em] text-emerald-700">Panduan</p>
            <h2 class="mt-2 text-3xl font-black text-stone-900">Cara pesan tiket</h2>
            <div class="mt-8 grid gap-5 md:grid-cols-3">
                <div class="rounded-2xl bg-stone-50 p-6">
                    <span class="text-3xl font-black text-amber-500">01</span>
                    <h3 class="mt-3 font-bold">Pilih produk</h3>
                    <p class="mt-2 text-sm leading-6 text-stone-600">Tentukan tiket atau paket yang sesuai, lalu isi tanggal kunjungan dan jumlah orang.</p>
                </div>
                <div class="rounded-2xl bg-stone-50 p-6">
                    <span class="text-3xl font-black text-amber-500">02</span>
                    <h3 class="mt-3 font-bold">Bayar QRIS</h3>
                    <p class="mt-2 text-sm leading-6 text-stone-600">Nominal QRIS sudah terkunci dari total pesanan. Simpan bukti transfer dengan referensi bank.</p>
                </div>
                <div class="rounded-2xl bg-stone-50 p-6">
                    <span class="text-3xl font-black text-amber-500">03</span>
                    <h3 class="mt-3 font-bold">Tunjukkan tiket</h3>
                    <p class="mt-2 text-sm leading-6 text-stone-600">Setelah admin verifikasi, QR tiket muncul di halaman pesanan dan bisa diunduh sebagai PDF.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
