@extends('layouts.user')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-start mb-4 gap-3">
    <h2 class="text-lg font-semibold text-white flex items-center gap-2">
        ☕ <span>Daftar Menu</span>
    </h2>

    <div class="flex-1 flex justify-center">
        <form method="GET" class="relative w-full sm:w-64">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari produk A-Z..."
                   class="w-full bg-slate-800 text-white text-sm
                          rounded-xl pl-10 pr-4 py-2
                          focus:ring-2 focus:ring-emerald-500">
            <span class="absolute left-3 top-2.5 text-slate-400">🔍</span>
        </form>
    </div>
</div>

{{-- ================= CATEGORY FILTER ================= --}}
<div class="flex gap-3 mb-6 overflow-x-auto pb-2">
    <a href="{{ route('user.dashboard', ['search'=>request('search')]) }}"
       class="px-4 py-1.5 rounded-full text-sm font-semibold
              {{ request('category') ? 'bg-slate-700 text-white' : 'bg-emerald-600 text-white' }}">
        Semua
    </a>

    @foreach($categories as $cat)
        <a href="{{ route('user.dashboard', [
                'category'=>$cat->id,
                'search'=>request('search')
            ]) }}"
           class="px-4 py-1.5 rounded-full text-sm font-semibold whitespace-nowrap
           {{ request('category') == $cat->id
                ? 'bg-emerald-600 text-white'
                : 'bg-slate-700 text-slate-300 hover:bg-slate-600' }}">
            {{ $cat->name }}
        </a>
    @endforeach
</div>

<div class="flex gap-6">

{{-- ================= LEFT : MENU ================= --}}
<div class="{{ $cartItems->count() ? 'w-2/3' : 'w-full' }} transition-all duration-300">
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">

        @forelse($products as $product)
        <div class="bg-slate-800 rounded-xl shadow-md p-3 aspect-square flex flex-col
                    hover:-translate-y-1 hover:shadow-xl transition">

            <div class="flex-1 flex items-center justify-center">
                <img src="{{ $product->image_url }}"
                     class="max-h-24 object-contain drop-shadow">
            </div>

            {{-- INFO --}}
            <div class="mt-2 flex justify-between items-center">
                <div class="pr-1">
                    <p class="text-xs font-semibold text-white truncate">
                        {{ $product->name }}
                    </p>
                    <p class="text-[11px] text-slate-300">
                        Rp {{ number_format($product->price) }}
                    </p>
                </div>

                {{-- STOCK + CART --}}
                <div class="flex items-center gap-2">
                    <span class="text-[11px]
                        {{ $product->stock > 0 ? 'text-emerald-400' : 'text-red-400' }}">
                        Stok: {{ $product->stock }}
                    </span>

                    <form action="{{ route('cart.add',$product->id) }}" method="POST">
                        @csrf
                        <button
                            class="text-green-500 text-xl hover:scale-125 transition
                                   {{ $product->stock == 0 ? 'opacity-40 cursor-not-allowed' : '' }}"
                            {{ $product->stock == 0 ? 'disabled' : '' }}>
                            🛒
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center text-slate-400 italic">
            Produk tidak ditemukan
        </div>
        @endforelse

    </div>
</div>

{{-- ================= RIGHT : CART / PAYMENT ================= --}}
@if($cartItems->count())
<div class="w-1/3 bg-gradient-to-b from-slate-800 to-slate-900
            rounded-2xl shadow-2xl p-5 flex flex-col">

    @if($step === 'cart')

    {{-- CART --}}
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-white font-semibold text-sm">🧾 Keranjang</h3>
        <span class="text-xs text-slate-400">{{ $cartItems->count() }} item</span>
    </div>

    <div class="flex-1 space-y-3 overflow-y-auto pr-1">
        @foreach($cartItems as $item)
        <div class="flex items-center justify-between bg-slate-700/50 rounded-lg p-2">
            <div class="flex items-center gap-3 w-2/3">
                <img src="{{ $item->product->image_url }}"
                     class="w-11 h-11 object-contain rounded-md">
                <div>
                    <p class="text-sm text-white truncate">
                        {{ $item->product->name }}
                    </p>
                    <p class="text-xs text-slate-400">
                        Rp {{ number_format($item->product->price) }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <form action="{{ route('cart.decrease',$item->id) }}" method="POST">
                    @csrf
                    <button class="w-7 h-7 rounded-full bg-red-600 text-white">−</button>
                </form>

                <span class="text-sm font-semibold text-white">
                    {{ $item->quantity }}
                </span>

                <form action="{{ route('cart.add',$item->product_id) }}" method="POST">
                    @csrf
                    <button class="w-7 h-7 rounded-full bg-green-600 text-white">+</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="border-t border-slate-700 mt-4 pt-4">
        <div class="flex justify-between text-white text-sm font-semibold mb-4">
            <span>Total</span>
            <span class="text-green-400">Rp {{ number_format($total) }}</span>
        </div>

        <a href="{{ route('user.dashboard',['step'=>'payment',
                'category'=>request('category'),
                'search'=>request('search')
            ]) }}"
           class="block text-center bg-green-600 hover:bg-green-700
                  text-white py-2 rounded-xl text-sm transition">
            Proses Pembayaran
        </a>
    </div>

    @else
    {{-- PAYMENT --}}
    <h3 class="text-white font-semibold text-sm mb-3">💳 Pembayaran</h3>

    <form action="{{ route('transaction.store') }}" method="POST" class="space-y-4">
        @csrf

        {{-- DAFTAR PRODUK --}}
        <div class="bg-slate-700/40 p-3 rounded-lg text-white text-sm mb-3 max-h-52 overflow-y-auto">
            @foreach($cartItems as $item)
            <div class="flex justify-between mb-1">
                <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                <span>Rp {{ number_format($item->product->price * $item->quantity) }}</span>
            </div>
            @endforeach
            <hr class="border-slate-500 my-2">
            <div class="flex justify-between font-semibold text-green-400">
                <span>Total</span>
                <span>Rp {{ number_format($total) }}</span>
            </div>
        </div>

        {{-- NAMA CUSTOMER --}}
        <div>
            <label class="text-xs text-slate-400">Atas Nama</label>
            <input type="text" name="customer_name" required
                   class="w-full mt-1 p-2 rounded-lg bg-slate-700 text-white text-sm">
        </div>

        {{-- METODE PEMBAYARAN --}}
        <div>
            <label class="text-xs text-slate-400">Metode Pembayaran</label>
            <select name="payment_method" id="payment"
                    class="w-full mt-1 p-2 rounded-lg bg-slate-700 text-white text-sm" required>
                <option value="">Pilih metode</option>
                <option value="cash">Cash</option>
                <option value="dana">Dana</option>
                <option value="bank">Bank</option>
            </select>
        </div>

        {{-- CASH INFO --}}
        <div id="paymentInfo" class="hidden text-xs text-green-400 bg-slate-700 rounded-lg p-2 space-y-2">
            <div id="cashInputContainer" class="hidden">
                <label>Uang yang diberikan:</label>
                <input type="number" id="cashAmount" name="cash_given" min="{{ $total }}" 
                       class="w-full mt-1 p-2 rounded-lg bg-slate-800 text-white text-sm"
                       placeholder="Masukkan jumlah uang">
            </div>
            <div id="paymentText"></div>
        </div>

        <button type="submit" id="payButton" 
                class="w-full bg-green-600 hover:bg-green-700
                       text-white py-2 rounded-xl text-sm transition">
            Bayar Sekarang
        </button>

        <a href="{{ route('user.dashboard',[
                'category'=>request('category'),
                'search'=>request('search')
            ]) }}"
           class="block text-center text-xs text-slate-400 hover:text-white">
            ← Kembali ke Keranjang
        </a>
    </form>
    @endif
</div>
@endif
</div>

{{-- ================= SCRIPT ================= --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const paymentSelect = document.getElementById('payment');
const paymentInfo = document.getElementById('paymentInfo');
const cashInputContainer = document.getElementById('cashInputContainer');
const paymentText = document.getElementById('paymentText');
const totalAmount = {{ $total }};
const form = document.querySelector('form');

paymentSelect?.addEventListener('change', function () {
    const value = this.value;
    paymentInfo.classList.remove('hidden');

    if (value === 'cash') {
        cashInputContainer.classList.remove('hidden');
        paymentText.innerText = 'Pembayaran Cash';
    } else {
        cashInputContainer.classList.add('hidden');
        if (value === 'dana') paymentText.innerText = 'Dana : 085774407831';
        else if (value === 'bank') paymentText.innerText = 'Bank BCA : 3210987654';
        else paymentText.innerText = '';
    }
});

// Bayar Sekarang
form.addEventListener('submit', function(e) {
    if(paymentSelect.value === 'cash'){
        const cashInput = document.getElementById('cashAmount');
        const cashAmount = parseInt(cashInput.value);

        if(!cashAmount || cashAmount < totalAmount){
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Uang kurang!',
                text: 'Jumlah uang yang diberikan harus ≥ total pembayaran.'
            });
            return;
        }

        const change = cashAmount - totalAmount;

        e.preventDefault(); // stop submit sementara

        Swal.fire({
            title: 'Konfirmasi Pembayaran',
            html: `
                <p>Total: Rp ${totalAmount.toLocaleString()}</p>
                <p>Uang Diberikan: Rp ${cashAmount.toLocaleString()}</p>
                <p>Kembalian: Rp ${change.toLocaleString()}</p>
            `,
            icon: 'success',
            confirmButtonText: 'Bayar'
        }).then((result) => {
            if(result.isConfirmed){
                cashInput.value = cashAmount; // pastikan dikirim ke backend
                form.submit();
            }
        });
    }
});
</script>

@endsection
