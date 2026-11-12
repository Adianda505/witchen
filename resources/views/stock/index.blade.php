<x-app-layout>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-800/50 py-6">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- =========================================================
                HEADER
            ========================================================== --}}
            <div class="flex flex-col sm:flex-row
                        sm:items-center sm:justify-between
                        gap-4 mb-6">

                <div>
                    <div class="flex items-center gap-3">

                        {{-- Icon --}}
                        <div class="w-10 h-10
                                    bg-blue-600
                                    rounded-lg
                                    flex items-center justify-center">

                            <svg class="w-5 h-5 text-white"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M20 7l-8-4-8 4m16 0v10l-8 4-8-4V7m16 0l-8 4m-8-4l8 4m0 0v10"/>

                            </svg>

                        </div>

                        <div>

                            <h1 class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                                Kelola Stok
                            </h1>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                Tambah atau kurangi stok produk
                            </p>

                        </div>

                    </div>
                </div>

                <div class="flex items-center gap-3">
                    {{-- Export PDF --}}
                    <a href="{{ route('admin.stok.pdf', request()->only('search')) }}" target="_blank"
                        class="inline-flex items-center justify-center gap-2
                               px-4 py-2.5
                               bg-rose-600
                               hover:bg-rose-700
                               text-white
                               text-sm font-medium
                               rounded-lg
                               transition-colors">

                        <svg class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export PDF
                    </a>

                    {{-- Kembali ke Produk --}}
                    <a href="{{ route('admin.products.index') }}"
                        class="inline-flex items-center justify-center gap-2
                               px-4 py-2.5
                               bg-white dark:bg-slate-800
                               border border-slate-300 dark:border-slate-600
                               hover:bg-slate-50 dark:hover:bg-slate-800
                               text-slate-600 dark:text-slate-300
                               text-sm font-medium
                               rounded-lg
                               transition-colors">

                        <svg class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 19l-7-7 7-7"/>

                        </svg>

                        Kembali ke Produk

                    </a>
                </div>

            </div>


            {{-- =========================================================
                SUCCESS MESSAGE
            ========================================================== --}}
            @if (session('success'))

                <div class="mb-5
                            bg-white dark:bg-slate-800
                            border border-emerald-200
                            rounded-lg">

                    <div class="flex items-center gap-3 px-4 py-3">

                        <div class="w-8 h-8
                                    bg-emerald-50
                                    rounded-md
                                    flex items-center justify-center">

                            <svg class="w-4 h-4 text-emerald-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"/>

                            </svg>

                        </div>

                        <div>

                            <p class="text-sm font-medium text-emerald-700">
                                Berhasil
                            </p>

                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                {{ session('success') }}
                            </p>

                        </div>

                    </div>

                </div>

            @endif


            {{-- =========================================================
                ERROR MESSAGE
            ========================================================== --}}
            @if (session('error'))

                <div class="mb-5
                            bg-white dark:bg-slate-800
                            border border-red-200
                            rounded-lg">

                    <div class="flex items-center gap-3 px-4 py-3">

                        <div class="w-8 h-8
                                    bg-red-50 dark:bg-red-950/40
                                    rounded-md
                                    flex items-center justify-center">

                            <svg class="w-4 h-4 text-red-600 dark:text-red-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"/>

                            </svg>

                        </div>

                        <div>

                            <p class="text-sm font-medium text-red-700 dark:text-red-400">
                                Gagal
                            </p>

                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                {{ session('error') }}
                            </p>

                        </div>

                    </div>

                </div>

            @endif


            {{-- =========================================================
                SEARCH
            ========================================================== --}}
            <div class="bg-white dark:bg-slate-800
                        border border-slate-200 dark:border-slate-700
                        rounded-lg
                        p-5 mb-5">

                <div class="flex flex-col lg:flex-row
                            lg:items-center
                            lg:justify-between
                            gap-4">

                    <div>

                        <h2 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Daftar Stok Produk
                        </h2>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Cari produk berdasarkan nama
                        </p>

                    </div>


                    <form action="{{ route('admin.stok.index') }}"
                        method="GET"
                        class="flex flex-col sm:flex-row
                               gap-2 w-full lg:w-auto">

                        <div class="relative">

                            <svg class="absolute left-3 top-1/2
                                        -translate-y-1/2
                                        w-4 h-4 text-slate-400 dark:text-slate-500"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M21 21l-4.35-4.35
                                       M10.5 18a7.5 7.5 0 100-15
                                       7.5 7.5 0 000 15z"/>

                            </svg>

                            <input type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari nama produk..."
                                class="w-full sm:w-72
                                       pl-9 pr-3 py-2.5
                                       bg-white dark:bg-slate-800
                                       border border-slate-300 dark:border-slate-600
                                       rounded-lg
                                       text-sm text-slate-700 dark:text-slate-200
                                       placeholder-slate-400 dark:placeholder-slate-500
                                       focus:outline-none
                                       focus:ring-1
                                       focus:ring-blue-500
                                       focus:border-blue-500">

                        </div>


                        <button type="submit"
                            class="inline-flex items-center
                                   justify-center gap-2
                                   px-4 py-2.5
                                   bg-slate-800
                                   hover:bg-slate-900
                                   dark:bg-slate-700
                                   dark:hover:bg-slate-600
                                   text-white
                                   text-sm font-medium
                                   rounded-lg
                                   transition-colors">

                            <svg class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M21 21l-4.35-4.35
                                       M10.5 18a7.5 7.5 0 100-15
                                       7.5 7.5 0 000 15z"/>

                            </svg>

                            Cari

                        </button>


                        @if (request('search'))

                            <a href="{{ route('admin.stok.index') }}"
                                class="inline-flex items-center
                                       justify-center gap-2
                                       px-4 py-2.5
                                       bg-slate-100 dark:bg-slate-800
                                       hover:bg-slate-200 dark:hover:bg-slate-600
                                       text-slate-600 dark:text-slate-300
                                       text-sm font-medium
                                       rounded-lg
                                       transition-colors">

                                <svg class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 6l12 12M18 6L6 18"/>

                                </svg>

                                Reset

                            </a>

                        @endif

                    </form>

                </div>

            </div>


            {{-- =========================================================
                STOCK TABLE
            ========================================================== --}}
            <div class="bg-white dark:bg-slate-800
                        border border-slate-200 dark:border-slate-700
                        rounded-lg
                        overflow-hidden">

                {{-- Table Header --}}
                <div class="px-5 py-4
                            border-b border-slate-200 dark:border-slate-700
                            flex flex-col sm:flex-row
                            sm:items-center
                            sm:justify-between
                            gap-2">

                    <div>

                        <h2 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Semua Produk
                        </h2>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Kelola stok setiap produk
                        </p>

                    </div>

                    <span class="text-xs text-slate-400 dark:text-slate-500">
                        Data Stok
                    </span>

                </div>


                {{-- Responsive Table --}}
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[700px]">

                        <thead class="bg-slate-100 dark:bg-slate-800">

                            <tr>

                                <th class="px-5 py-3 text-left
                                           text-xs font-semibold
                                           text-slate-600 dark:text-slate-300">
                                    No
                                </th>

                                <th class="px-5 py-3 text-left
                                           text-xs font-semibold
                                           text-slate-600 dark:text-slate-300">
                                    Gambar
                                </th>

                                <th class="px-5 py-3 text-left
                                           text-xs font-semibold
                                           text-slate-600 dark:text-slate-300">
                                    Nama Produk
                                </th>

                                <th class="px-5 py-3 text-left
                                           text-xs font-semibold
                                           text-slate-600 dark:text-slate-300">
                                    Kategori
                                </th>

                                <th class="px-5 py-3 text-left
                                           text-xs font-semibold
                                           text-slate-600 dark:text-slate-300">
                                    Stok Saat Ini
                                </th>

                                <th class="px-5 py-3 text-left
                                           text-xs font-semibold
                                           text-slate-600 dark:text-slate-300">
                                    Status
                                </th>

                                <th class="px-5 py-3 text-left
                                           text-xs font-semibold
                                           text-slate-600 dark:text-slate-300">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                            @forelse ($products as $product)

                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">

                                    {{-- No --}}
                                    <td class="px-5 py-4">

                                        <span class="text-sm text-slate-500 dark:text-slate-400">
                                            {{ $products->firstItem() + $loop->index }}
                                        </span>

                                    </td>


                                    {{-- Gambar --}}
                                    <td class="px-5 py-4">

                                        @if ($product->gambar)

                                            <div class="w-14 h-14
                                                        rounded-lg
                                                        overflow-hidden
                                                        border border-slate-200 dark:border-slate-700">

                                                <img src="{{ asset('storage/' . $product->gambar) }}"
                                                    class="w-full h-full object-cover"
                                                    alt="{{ $product->nama_produk }}">

                                            </div>

                                        @else

                                            <div class="w-14 h-14
                                                        rounded-lg
                                                        bg-slate-100 dark:bg-slate-800
                                                        border border-slate-200 dark:border-slate-700
                                                        flex items-center
                                                        justify-center">

                                                <svg class="w-6 h-6 text-slate-400 dark:text-slate-500"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24">

                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M4 16l4.5-4.5
                                                           a2 2 0 012.8 0L16 16
                                                           m-2-2l1.5-1.5
                                                           a2 2 0 012.8 0L20 14
                                                           M14 8h.01
                                                           M5 20h14
                                                           a1 1 0 001-1V5
                                                           a1 1 0 00-1-1H5
                                                           a1 1 0 00-1 1v14
                                                           a1 1 0 001 1z"/>

                                                </svg>

                                            </div>

                                        @endif

                                    </td>


                                    {{-- Nama --}}
                                    <td class="px-5 py-4">

                                        <span class="text-sm font-medium
                                                     text-slate-800 dark:text-slate-100">

                                            {{ $product->nama_produk }}

                                        </span>

                                    </td>


                                    {{-- Kategori --}}
                                    <td class="px-5 py-4">

                                        <span class="text-sm text-slate-600 dark:text-slate-300">

                                            {{ $product->category->nama_kategori ?? '-' }}

                                        </span>

                                    </td>


                                    {{-- Stok Saat Ini --}}
                                    <td class="px-5 py-4">

                                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                            {{ $product->stok }} pcs
                                        </span>

                                    </td>


                                    {{-- Status --}}
                                    <td class="px-5 py-4">

                                        @if ($product->stok === 0)

                                            <span class="inline-flex items-center gap-1.5
                                                         px-2.5 py-1
                                                         text-xs font-semibold
                                                         bg-red-50 dark:bg-red-950/40
                                                         text-red-600 dark:text-red-400
                                                         rounded-full">

                                                <span class="w-1.5 h-1.5
                                                             bg-red-500
                                                             rounded-full">
                                                </span>

                                                Habis

                                            </span>

                                        @elseif ($product->stok <= 5)

                                            <span class="inline-flex items-center gap-1.5
                                                         px-2.5 py-1
                                                         text-xs font-semibold
                                                         bg-amber-50 dark:bg-amber-950/40
                                                         text-amber-600 dark:text-amber-400
                                                         rounded-full">

                                                <span class="w-1.5 h-1.5
                                                             bg-amber-500
                                                             rounded-full">
                                                </span>

                                                Hampir Habis

                                            </span>

                                        @else

                                            <span class="inline-flex items-center gap-1.5
                                                         px-2.5 py-1
                                                         text-xs font-semibold
                                                         bg-emerald-50
                                                         text-emerald-600
                                                         rounded-full">

                                                <span class="w-1.5 h-1.5
                                                             bg-emerald-500
                                                             rounded-full">
                                                </span>

                                                Tersedia

                                            </span>

                                        @endif

                                    </td>


                                    {{-- Aksi --}}
                                    <td class="px-5 py-4">

                                        <a href="{{ route('admin.stok.edit', $product) }}"
                                            class="inline-flex items-center gap-1.5
                                                   px-3 py-2
                                                   bg-blue-50 dark:bg-blue-950/40
                                                   hover:bg-blue-100
                                                   text-blue-700 dark:text-blue-300
                                                   text-sm font-medium
                                                   rounded-md
                                                   transition-colors">

                                            <svg class="w-4 h-4"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>

                                            </svg>

                                            Kelola Stok

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7"
                                        class="px-5 py-14 text-center">

                                        <div class="flex flex-col
                                                    items-center">

                                            <div class="w-12 h-12
                                                        bg-slate-100 dark:bg-slate-800
                                                        rounded-lg
                                                        flex items-center
                                                        justify-center
                                                        mb-3">

                                                <svg class="w-6 h-6 text-slate-400 dark:text-slate-500"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24">

                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M4 7l8-4 8 4
                                                           M4 7v10l8 4 8-4V7
                                                           M4 7l8 4 8-4
                                                           M12 11v10"/>

                                                </svg>

                                            </div>

                                            <p class="text-sm font-medium
                                                      text-slate-600 dark:text-slate-300">

                                                Belum ada data produk

                                            </p>

                                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">

                                                Silakan tambahkan produk terlebih dahulu.

                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- =====================================================
                    PAGINATION
                ====================================================== --}}
                @if ($products->hasPages())

                    <div class="px-5 py-4
                                border-t border-slate-200 dark:border-slate-700
                                bg-slate-50 dark:bg-slate-800/50">

                        {{ $products->links() }}

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>
