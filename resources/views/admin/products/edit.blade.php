@extends('layouts.admin')

@section('content')

<div class="flex justify-center items-start min-h-screen py-12 px-4">

    <div class="w-full max-w-3xl bg-gradient-to-b from-slate-800 to-slate-900
                rounded-2xl shadow-2xl p-10">

        <h2 class="text-lg font-semibold mb-8 text-emerald-300 flex items-center gap-2">
            ✏️ <span>Edit Produk</span>
        </h2>

        {{-- Error --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-500/10 border border-red-500/30
                        text-red-300 p-4 rounded-xl">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama Produk --}}
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">
                    Nama Produk
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $product->name) }}"
                       required
                       class="w-full bg-slate-700 border border-slate-600
                              text-slate-200 rounded-xl px-4 py-3
                              focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">
                    Kategori
                </label>
                <select name="category_id"
                        required
                        class="w-full bg-slate-700 border border-slate-600
                               text-slate-200 rounded-xl px-4 py-3
                               focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Harga & Stock --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">
                        Harga Jual
                    </label>
                    <input type="number"
                           name="price"
                           min="1"
                           value="{{ old('price', $product->price) }}"
                           required
                           class="w-full bg-slate-700 border border-slate-600
                                  text-slate-200 rounded-xl px-4 py-3
                                  focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">
                        Stock Produk
                    </label>
                    <input type="number"
                           name="stock"
                           min="0"
                           value="{{ old('stock', $product->stock) }}"
                           required
                           class="w-full bg-slate-700 border border-slate-600
                                  text-slate-200 rounded-xl px-4 py-3
                                  focus:ring-emerald-500 focus:border-emerald-500">
                    <p class="text-xs text-slate-400 mt-1">
                        Stock boleh 0, tidak boleh minus
                    </p>
                </div>
            </div>

            {{-- Foto Produk --}}
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">
                    Foto Produk
                </label>

                @if($product->image_url)
                    <div class="mb-3">
                        <img src="{{ $product->image_url }}"
                             alt="{{ $product->name }}"
                             class="w-32 h-32 object-cover rounded-xl shadow-lg border border-slate-700">
                    </div>
                @endif

                <input type="file"
                       name="image"
                       accept="image/*"
                       class="w-full bg-slate-700 border border-slate-600
                              text-slate-200 rounded-xl px-4 py-3">

                <p class="text-xs text-slate-400 mt-1">
                    Kosongkan jika tidak ingin mengganti foto (Max 2MB)
                </p>
            </div>

            {{-- Tombol --}}
            <div class="pt-4">
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2
                               bg-emerald-600 hover:bg-emerald-700
                               text-white font-semibold py-3
                               rounded-2xl shadow-lg transition">
                    💾 Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
