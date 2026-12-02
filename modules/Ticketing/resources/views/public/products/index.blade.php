@extends('ticketing::public.layout')

@section('title', 'Katalog Tiket — Golaga Ticketing')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
        <p class="text-sm font-bold uppercase tracking-[0.25em] text-emerald-700">Katalog</p>
        <h1 class="mt-2 text-3xl font-black text-stone-900">Tiket & paket Goa Lawa</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-stone-600">Pilih produk yang ingin dipesan. Harga dan ketersediaan mengikuti data terbaru dari pengelola.</p>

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
@endsection
