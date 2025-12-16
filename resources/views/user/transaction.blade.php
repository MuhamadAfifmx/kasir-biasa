@extends('layouts.user')

@section('content')

<h2 class="text-base font-semibold mb-4 text-white">
    💳 Proses Transaksi
</h2>

<div class="bg-slate-800 rounded-xl p-6 max-w-lg mx-auto shadow-lg">

    {{-- RINGKASAN --}}
    @foreach($cartItems as $item)
    <div class="flex justify-between text-sm text-gray-200 mb-2">
        <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
        <span>
            Rp {{ number_format($item->product->price * $item->quantity) }}
        </span>
    </div>
    @endforeach

    <hr class="border-slate-600 my-4">

    <div class="flex justify-between text-white font-semibold mb-5">
        <span>Total</span>
        <span class="text-green-400">
            Rp {{ number_format($total) }}
        </span>
    </div>

    {{-- FORM --}}
    <form action="{{ route('transaction.store') }}" method="POST">
        @csrf

        {{-- ATAS NAMA --}}
        <label class="text-sm text-gray-300">
            Atas Nama
        </label>
        <input
            type="text"
            name="customer_name"
            required
            placeholder="Contoh: Aulia"
            class="w-full mt-2 mb-4 p-2 rounded
                   bg-slate-700 text-white
                   placeholder-gray-400 focus:ring-2
                   focus:ring-green-500 outline-none">

        {{-- METODE --}}
        <label class="text-sm text-gray-300">
            Metode Pembayaran
        </label>

        <select name="payment_method" id="payment"
            class="w-full mt-2 p-2 rounded
                   bg-slate-700 text-white
                   focus:ring-2 focus:ring-green-500 outline-none">
            <option value="">-- Pilih --</option>
            <option value="dana">Dana</option>
            <option value="bank">Bank BCA</option>
        </select>

        {{-- INFO --}}
        <div id="info"
            class="text-sm text-green-400 mt-3 hidden">
        </div>

        <button
            class="mt-6 w-full bg-green-600 hover:bg-green-700
                   py-2 rounded-lg text-white
                   font-semibold transition">
            Bayar Sekarang
        </button>
    </form>

</div>

<script>
document.getElementById('payment').addEventListener('change', function () {
    const info = document.getElementById('info');
    info.classList.remove('hidden');

    if (this.value === 'dana') {
        info.innerText = 'Dana: 085774407831';
    } else if (this.value === 'bank') {
        info.innerText = 'BCA: 1234567890';
    } else {
        info.classList.add('hidden');
    }
});
</script>

@endsection
