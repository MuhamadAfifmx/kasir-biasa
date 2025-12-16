@extends('layouts.admin')

@section('content')

<h2 class="text-lg font-semibold mb-5 text-emerald-300 flex items-center gap-2">
    🧾 <span>Detail Transaksi - {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
</h2>

{{-- ================= LOOP TRANSAKSI PER TANGGAL ================= --}}
@forelse($transactions as $transaction)
<div class="bg-gradient-to-b from-slate-800 to-slate-900 rounded-2xl shadow-xl p-5 mb-6">

    {{-- ================= INFO TRANSAKSI ================= --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
        <div class="space-y-2 text-sm text-slate-200">
            <p>
                <span class="text-slate-400">Customer</span><br>
                <span class="text-white font-semibold">{{ $transaction->customer_name }}</span>
            </p>

            <p>
                <span class="text-slate-400">Tanggal</span><br>
                <span class="text-white">
                    {{ $transaction->created_at->timezone('Asia/Jakarta')->format('d M Y • H:i') }}
                </span>
            </p>

            <p>
                <span class="text-slate-400">Metode Pembayaran</span><br>
                <span class="uppercase text-emerald-400 font-semibold">{{ $transaction->payment_method }}</span>
            </p>
        </div>

        <div class="flex items-center justify-end text-lg font-bold text-emerald-400">
            Total: Rp {{ number_format($transaction->total) }}
        </div>
    </div>

    {{-- ================= PRODUK YANG DIPESAN ================= --}}
    <div class="overflow-x-auto mt-4">
        <table class="w-full text-sm text-slate-300 border-collapse">
            <thead>
                <tr class="border-b border-slate-700 text-slate-400">
                    <th class="p-2 text-left">Produk</th>
                    <th class="p-2 text-center">Harga</th>
                    <th class="p-2 text-center">Qty</th>
                    <th class="p-2 text-center">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->items as $item)
                <tr class="border-b border-slate-800 hover:bg-slate-700/40 transition">
                    <td class="p-2 text-white">{{ $item->product->name }}</td>
                    <td class="p-2 text-center">Rp {{ number_format($item->price) }}</td>
                    <td class="p-2 text-center font-semibold">{{ $item->quantity }}</td>
                    <td class="p-2 text-center text-emerald-400 font-semibold">
                        Rp {{ number_format($item->price * $item->quantity) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@empty
<p class="text-slate-400">Tidak ada transaksi pada tanggal ini.</p>
@endforelse

<a href="{{ route('admin.transactions.index') }}"
   class="inline-block mt-5 text-sm text-slate-400 hover:text-white transition">
    ← Kembali ke Riwayat Transaksi
</a>

@endsection
