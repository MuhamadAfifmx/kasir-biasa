@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-8">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-semibold text-emerald-300 flex items-center gap-2">
            📁 <span>Data Kategori</span>
        </h2>

        <a href="{{ route('admin.categories.create') }}"
           class="bg-emerald-600 hover:bg-emerald-700
                  text-white font-semibold px-5 py-2
                  rounded-xl shadow-lg transition">
            + Tambah Kategori
        </a>
    </div>

    {{-- SweetAlert Flash --}}
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: "{{ session('success') }}",
                confirmButtonColor: '#10b981'
            })
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: "{{ session('error') }}",
                confirmButtonColor: '#ef4444'
            })
        </script>
    @endif

    {{-- Table --}}
    <div class="bg-gradient-to-b from-slate-800 to-slate-900
                rounded-2xl shadow-2xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-slate-300">
                <thead>
                    <tr class="bg-slate-700/60 text-emerald-200 text-xs uppercase">
                        <th class="p-4 text-center w-16">No</th>
                        <th class="p-4 text-left">Nama Kategori</th>
                        <th class="p-4 text-center w-40">Jumlah Produk</th>
                        <th class="p-4 text-center w-40">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                    <tr class="border-t border-slate-700 hover:bg-slate-700/40 transition">

                        <td class="p-4 text-center text-slate-200">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4 font-medium text-white">
                            {{ $category->name }}
                        </td>

                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded-full
                                         bg-slate-700 text-slate-200
                                         text-xs font-semibold">
                                {{ $category->products_count }} Produk
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="p-4 align-middle">
                            <div class="flex justify-center items-start gap-6 pt-1">

                                {{-- Edit --}}
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="text-blue-400 hover:text-blue-300
                                          transition transform hover:scale-110"
                                   title="Edit Kategori">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-6 w-6"
                                         fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </a>

                                {{-- Hapus --}}
                                <form action="{{ route('admin.categories.destroy', $category) }}"
                                      method="POST"
                                      class="delete-form">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                            class="delete-btn
                                                   text-red-400 hover:text-red-300
                                                   transition transform hover:scale-110
                                                   {{ $category->products_count > 0 ? 'opacity-40 cursor-not-allowed' : '' }}"
                                            data-name="{{ $category->name }}"
                                            data-disabled="{{ $category->products_count > 0 ? 'true' : 'false' }}"
                                            title="Hapus Kategori"
                                            {{ $category->products_count > 0 ? 'disabled' : '' }}>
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
                            Data kategori kosong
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

        if (this.dataset.disabled === 'true') {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Bisa Dihapus',
                text: 'Kategori masih memiliki produk',
                confirmButtonColor: '#f59e0b'
            })
            return;
        }

        const form = this.closest('form')
        const name = this.dataset.name

        Swal.fire({
            title: 'Hapus Kategori?',
            text: `Kategori "${name}" akan dihapus`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                form.submit()
            }
        })
    })
})
</script>

@endsection
