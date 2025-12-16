@extends('layouts.admin')

@section('content')

<div class="flex justify-center items-start min-h-screen py-12 px-4">

    <div class="w-full max-w-xl bg-gradient-to-b from-slate-800 to-slate-900
                rounded-2xl shadow-2xl p-10">

        <h2 class="text-lg font-semibold mb-8 text-emerald-300 flex items-center gap-2">
            ✏️ <span>Edit Kategori</span>
        </h2>

        {{-- Error --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-500/10 border border-red-500/30
                        text-red-300 p-4 rounded-xl text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.categories.update', $category) }}"
              method="POST"
              class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama Kategori --}}
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">
                    Nama Kategori
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $category->name) }}"
                       required
                       class="w-full bg-slate-700 border border-slate-600
                              text-slate-200 rounded-xl px-4 py-3
                              focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            {{-- Tombol --}}
            <div class="flex justify-between items-center pt-4">

                <a href="{{ route('admin.categories.index') }}"
                   class="text-slate-400 hover:text-slate-200
                          transition text-sm">
                    ← Kembali
                </a>

                <button type="submit"
                        class="flex items-center gap-2
                               bg-emerald-600 hover:bg-emerald-700
                               text-white font-semibold px-6 py-3
                               rounded-2xl shadow-lg transition">
                    💾 Update
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
