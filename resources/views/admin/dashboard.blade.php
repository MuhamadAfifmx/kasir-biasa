@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <h1 class="text-3xl font-bold mb-6 text-white">
        ☕ CofiArbok Dashboard
    </h1>

    <!-- STAT CARD -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Produk -->
        <div
            class="bg-[#054545] p-6 rounded-2xl shadow-xl
                   hover:scale-105 transition">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-80">Jumlah Produk</p>
                    <h3 class="text-4xl font-bold mt-2">
                        {{ $productCount }}
                    </h3>
                </div>

                <div class="text-4xl opacity-70">
                    📦
                </div>
            </div>

            <a href="{{ route('admin.products.index') }}"
               class="inline-block mt-4
                      bg-[#076d6d] hover:bg-[#0a7f7f]
                      px-4 py-2 rounded-lg text-sm transition">
                Kelola Produk →
            </a>
        </div>

        <!-- Kategori -->
        <div
            class="bg-[#054545] p-6 rounded-2xl shadow-xl
                   hover:scale-105 transition">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-80">Jumlah Kategori</p>
                    <h3 class="text-4xl font-bold mt-2">
                        {{ $categoryCount }}
                    </h3>
                </div>

                <div class="text-4xl opacity-70">
                    🗂️
                </div>
            </div>

            <a href="{{ route('admin.categories.index') }}"
               class="inline-block mt-4
                      bg-[#076d6d] hover:bg-[#0a7f7f]
                      px-4 py-2 rounded-lg text-sm transition">
                Kelola Kategori →
            </a>
        </div>

        <!-- Transaksi -->
        <div
            class="bg-[#054545] p-6 rounded-2xl shadow-xl
                   hover:scale-105 transition">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-80">Jumlah Transaksi</p>
                    <h3 class="text-4xl font-bold mt-2">
                        {{ $transactionCount }}
                    </h3>
                </div>

                <div class="text-4xl opacity-70">
                    🧾
                </div>
            </div>

            <a href="{{ route('admin.transactions.index') }}"
               class="inline-block mt-4
                      bg-[#076d6d] hover:bg-[#0a7f7f]
                      px-4 py-2 rounded-lg text-sm transition">
                Lihat Transaksi →
            </a>
        </div>

    </div>

</div>

@endsection
