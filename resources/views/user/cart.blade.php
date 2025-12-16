@extends('layouts.user')

@section('content')

<h2 class="text-base font-semibold mb-6 text-white">
    🛒 Keranjang Belanja
</h2>

<div class="bg-slate-800 rounded-xl shadow-lg p-6 max-w-3xl mx-auto">

@forelse($cartItems as $item)
<div class="flex justify-between items-center py-3 border-b border-slate-700 gap-4">

    <!-- FOTO -->
    <div class="w-14 h-14 bg-slate-700 rounded-lg flex items-center justify-center">
        <img
            src="{{ $item->product->image_url }}"
            alt="{{ $item->product->name }}"
            class="max-h-12 object-contain">
    </div>

    <!-- INFO -->
    <div class="flex-1">
        <p class="text-sm font-semibold text-white">
            {{ $item->product->name }}
        </p>
        <p class="text-xs text-slate-300">
            Rp {{ number_format($item->product->price) }}
        </p>
    </div>

    <!-- QTY -->
    <div class="flex items-center gap-3">

        <form action="{{ route('cart.decrease',$item->id) }}" method="POST">
            @csrf
            <button
                class="w-9 h-9 rounded-full bg-red-600 hover:bg-red-700
                       text-white font-bold transition">
                −
            </button>
        </form>

        <span class="font-semibold text-white text-sm">
            {{ $item->quantity }}
        </span>

        <form action="{{ route('cart.add',$item->product_id) }}" method="POST">
            @csrf
            <button
                class="w-9 h-9 rounded-full bg-green-600 hover:bg-green-700
                       text-white font-bold transition">
                +
            </button>
        </form>

    </div>

</div>
@empty
<p class="text-center text-slate-400 py-6">
    Keranjang masih kosong
</p>
@endforelse

@if($cartItems->count())
<div class="mt-6 flex justify-between items-center">
    <span class="text-base font-semibold text-white">
        Total
    </span>
    <span class="text-lg font-bold text-green-400">
        Rp {{ number_format($total) }}
    </span>
</div>
@endif

</div>

@endsection
