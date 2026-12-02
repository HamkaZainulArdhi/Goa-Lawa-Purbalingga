@php
    $typeColor = $product->type->value === 'package' ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-900';
@endphp

<article class="flex h-full flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <div class="flex h-32 items-end bg-gradient-to-br from-emerald-900 via-emerald-800 to-emerald-700 p-5">
        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $typeColor }}">{{ $product->type->label() }}</span>
    </div>

    <div class="flex flex-1 flex-col p-5">
        <h3 class="text-lg font-bold text-stone-900">{{ $product->name }}</h3>
        <p class="mt-2 line-clamp-3 text-sm leading-6 text-stone-600">{{ $product->description ?: 'Tiket wisata Goa Lawa Purbalingga.' }}</p>

        <div class="mt-auto pt-5">
            <p class="text-2xl font-black text-emerald-900">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-stone-500">per {{ $product->type->value === 'package' ? 'paket' : 'tiket' }}</p>
            <a href="{{ route('ticketing.products.show', $product) }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-emerald-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-800">
                Pesan Sekarang
            </a>
        </div>
    </div>
</article>
