@extends('layouts.user')

@section('content')
<h2 class="text-lg font-semibold mb-6">🧾 Riwayat Transaksi</h2>

<div class="space-y-4">
@foreach($transactions as $trx)
<div class="bg-slate-800 rounded-xl p-4 shadow">

    <div class="flex justify-between mb-2">
        <div>
            <p class="font-semibold">{{ $trx->customer_name }}</p>
            <p class="text-xs text-slate-400">{{ $trx->created_at_wib }} WIB</p>
        </div>
        <div class="text-green-400 font-semibold">
            Rp {{ number_format($trx->total) }}
        </div>
    </div>

    <div class="text-xs text-slate-300 space-y-1 mb-3">
        @foreach($trx->items as $item)
        <div class="flex justify-between">
            <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
            <span>Rp {{ number_format($item->price * $item->quantity) }}</span>
        </div>
        @endforeach
    </div>

    <a href="{{ route('user.transactions.print',$trx) }}"
       class="inline-block bg-green-600 hover:bg-green-700
              text-white px-4 py-1 rounded-lg text-xs">
        🖨 Cetak Struk
    </a>

</div>
@endforeach
</div>
@endsection
