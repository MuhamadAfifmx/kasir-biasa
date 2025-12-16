@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-lg font-semibold text-emerald-300 flex items-center gap-2">
            ☕ <span>Daftar Produk</span>
        </h2>

        {{-- Button Tambah Produk --}}
        <a href="{{ route('admin.products.create') }}"
           class="inline-flex items-center gap-2
                  bg-emerald-600 hover:bg-emerald-500
                  text-white text-sm font-semibold
                  px-4 py-2 rounded-xl
                  shadow-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5"
                 fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 4v16m8-8H4" />
            </svg>
            Tambah Produk
        </a>
    </div>

    <div class="bg-gradient-to-b from-slate-800 to-slate-900 rounded-2xl shadow-2xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-slate-300">
                <thead>
                    <tr class="bg-slate-700/60 text-emerald-200 text-xs uppercase">
                        <th class="p-4 text-left">Produk</th>
                        <th class="p-4 text-left">Harga Jual</th>
                        <th class="p-4 text-left">Stock</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $p)
                    <tr class="border-t border-slate-700 hover:bg-slate-700/40 transition">

                        {{-- Foto & Nama Produk --}}
                        <td class="p-4 flex items-center gap-4">
                            <div class="w-20 h-20 flex-shrink-0 overflow-hidden rounded-lg shadow-lg">
                                <img src="{{ $p->image_url }}"
                                     alt="{{ $p->name }}"
                                     class="w-full h-full object-cover">
                            </div>
                            <span class="font-medium text-white">{{ $p->name }}</span>
                        </td>

                        {{-- Harga Jual --}}
                        <td class="p-4 font-semibold text-emerald-400">
                            Rp {{ number_format($p->price, 0, ',', '.') }}
                        </td>

                        {{-- Stock --}}
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full
                                {{ $p->stock > 0
                                    ? 'bg-emerald-100 text-emerald-800'
                                    : 'bg-red-100 text-red-800' }}
                                font-semibold text-sm">
                                {{ $p->stock }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="p-4 align-middle">
                            <div class="flex justify-center items-start gap-6 pt-1">

                                {{-- Edit --}}
                                <a href="{{ route('admin.products.edit', $p->id) }}"
                                   class="text-blue-400 hover:text-blue-300
                                          transition transform hover:scale-110"
                                   title="Edit Produk">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-6 w-6"
                                         fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </a>

                                {{-- Hapus --}}
                                <form action="{{ route('admin.products.destroy', $p->id) }}"
                                      method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            class="delete-btn text-red-400 hover:text-red-300
                                                   transition transform hover:scale-110"
                                            title="Hapus Produk"
                                            data-name="{{ $p->name }}">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-6 w-6"
                                             fill="none" viewBox="0 0 24 24"
                                             stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="4"
                            class="p-6 text-center text-slate-400 italic">
                            Belum ada produk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

{{-- SweetAlert Hapus --}}
<script>
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('form');
        const name = this.dataset.name;

        Swal.fire({
            title: 'Hapus Produk?',
            text: `Produk "${name}" akan dihapus`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endsection
