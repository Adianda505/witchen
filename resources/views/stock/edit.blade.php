<x-app-layout>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-800/50 py-6">

        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- =========================================================
                HEADER
            ========================================================== --}}
            <div class="mb-6">

                <div class="flex items-center gap-3">

                    {{-- Tombol Kembali --}}
                    <a href="{{ route('admin.stok.index') }}"
                       class="w-9 h-9
                              rounded-lg
                              bg-white dark:bg-slate-800
                              border border-slate-200 dark:border-slate-700
                              flex items-center justify-center
                              text-slate-500 dark:text-slate-400
                              hover:text-slate-800
                              hover:bg-slate-50 dark:hover:bg-slate-800
                              transition-colors">

                        <svg class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 19l-7-7 7-7"/>

                        </svg>

                    </a>


                    <div>

                        <h1 class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                            Kelola Stok
                        </h1>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Tambah atau kurangi stok produk.
                        </p>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                PRODUCT INFO CARD
            ========================================================== --}}
            <div class="bg-white dark:bg-slate-800
                        rounded-lg
                        border border-slate-200 dark:border-slate-700
                        overflow-hidden
                        mb-5">

                <div class="px-5 sm:px-6 py-4
                            border-b border-slate-200 dark:border-slate-700
                            flex items-center gap-3">

                    <div class="w-9 h-9
                                rounded-lg
                                bg-blue-50 dark:bg-blue-950/40
                                flex items-center justify-center">

                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400"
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

                        <h2 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Informasi Produk
                        </h2>

                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                            Detail produk yang akan dikelola stoknya
                        </p>

                    </div>

                </div>

                <div class="p-5 sm:p-6">

                    <div class="flex items-start gap-4">

                        {{-- Gambar Produk --}}
                        @if ($product->gambar)

                            <div class="w-20 h-20
                                        rounded-lg
                                        overflow-hidden
                                        border border-slate-200 dark:border-slate-700
                                        flex-shrink-0">

                                <img src="{{ asset('storage/' . $product->gambar) }}"
                                    class="w-full h-full object-cover"
                                    alt="{{ $product->nama_produk }}">

                            </div>

                        @else

                            <div class="w-20 h-20
                                        rounded-lg
                                        bg-slate-100 dark:bg-slate-800
                                        border border-slate-200 dark:border-slate-700
                                        flex items-center
                                        justify-center
                                        flex-shrink-0">

                                <svg class="w-8 h-8 text-slate-400 dark:text-slate-500"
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


                        {{-- Detail Produk --}}
                        <div class="flex-1">

                            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">
                                {{ $product->nama_produk }}
                            </h3>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                {{ $product->category->nama_kategori ?? '-' }}
                            </p>

                            <div class="flex items-center gap-4 mt-3">

                                <div class="flex items-center gap-2">

                                    <span class="text-xs text-slate-400 dark:text-slate-500">
                                        Harga:
                                    </span>

                                    <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                                    </span>

                                </div>

                                <div class="w-px h-4 bg-slate-200 dark:bg-slate-700"></div>

                                <div class="flex items-center gap-2">

                                    <span class="text-xs text-slate-400 dark:text-slate-500">
                                        Stok saat ini:
                                    </span>

                                    <span class="text-sm font-bold
                                                 {{ $product->stok === 0 ? 'text-red-600 dark:text-red-400' : ($product->stok <= 5 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600') }}">
                                        {{ $product->stok }} pcs
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                FORM KELOLA STOK
            ========================================================== --}}
            <div class="bg-white dark:bg-slate-800
                        rounded-lg
                        border border-slate-200 dark:border-slate-700
                        overflow-hidden">

                <div class="px-5 sm:px-6 py-4
                            border-b border-slate-200 dark:border-slate-700
                            flex items-center gap-3">

                    <div class="w-9 h-9
                                rounded-lg
                                bg-emerald-50
                                flex items-center justify-center">

                        <svg class="w-5 h-5 text-emerald-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>

                        </svg>

                    </div>

                    <div>

                        <h2 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Ubah Stok
                        </h2>

                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                            Pilih tipe perubahan dan masukkan jumlah.
                        </p>

                    </div>

                </div>


                <form action="{{ route('admin.stok.update', $product) }}"
                      method="POST"
                      id="stock-form">

                    @csrf
                    @method('PATCH')

                    <div class="p-5 sm:p-6 space-y-5">

                        {{-- =================================================
                            TIPE PERUBAHAN
                        ================================================== --}}
                        <div>

                            <label class="block text-sm font-medium
                                          text-slate-700 dark:text-slate-200 mb-3">
                                Tipe Perubahan
                            </label>

                            <div class="grid grid-cols-2 gap-3">

                                {{-- Tambah Stok --}}
                                <label class="relative cursor-pointer">

                                    <input type="radio"
                                           name="tipe"
                                           value="tambah"
                                           class="peer sr-only"
                                           {{ old('tipe', 'tambah') === 'tambah' ? 'checked' : '' }}
                                           id="tipe-tambah">

                                    <div class="flex items-center gap-3
                                                px-4 py-3.5
                                                rounded-lg
                                                border-2
                                                border-slate-200 dark:border-slate-700
                                                peer-checked:border-emerald-500
                                                peer-checked:bg-emerald-50
                                                transition-all">

                                        <div class="w-8 h-8
                                                    rounded-full
                                                    bg-emerald-100
                                                    flex items-center justify-center">

                                            <svg class="w-4 h-4 text-emerald-600"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2.5"
                                                    d="M12 6v12m6-6H6"/>

                                            </svg>

                                        </div>

                                        <div>

                                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                                Tambah Stok
                                            </p>

                                            <p class="text-xs text-slate-400 dark:text-slate-500">
                                                Menambahkan jumlah stok
                                            </p>

                                        </div>

                                    </div>

                                </label>


                                {{-- Kurangi Stok --}}
                                <label class="relative cursor-pointer">

                                    <input type="radio"
                                           name="tipe"
                                           value="kurang"
                                           class="peer sr-only"
                                           {{ old('tipe') === 'kurang' ? 'checked' : '' }}
                                           id="tipe-kurang">

                                    <div class="flex items-center gap-3
                                                px-4 py-3.5
                                                rounded-lg
                                                border-2
                                                border-slate-200 dark:border-slate-700
                                                peer-checked:border-red-500
                                                peer-checked:bg-red-50
                                                transition-all">

                                        <div class="w-8 h-8
                                                    rounded-full
                                                    bg-red-100 dark:bg-red-900/40
                                                    flex items-center justify-center">

                                            <svg class="w-4 h-4 text-red-600 dark:text-red-400"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2.5"
                                                    d="M18 12H6"/>

                                            </svg>

                                        </div>

                                        <div>

                                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                                Kurangi Stok
                                            </p>

                                            <p class="text-xs text-slate-400 dark:text-slate-500">
                                                Mengurangi jumlah stok
                                            </p>

                                        </div>

                                    </div>

                                </label>

                            </div>


                            @error('tipe')

                                <p class="text-red-500 text-xs mt-1.5">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- =================================================
                            JUMLAH
                        ================================================== --}}
                        <div>

                            <label class="block text-sm font-medium
                                          text-slate-700 dark:text-slate-200 mb-2">
                                Jumlah
                            </label>

                            <div class="relative">

                                <input
                                    type="number"
                                    name="jumlah"
                                    id="jumlah-input"
                                    value="{{ old('jumlah') }}"
                                    placeholder="Masukkan jumlah"
                                    min="1"
                                    class="w-full
                                           rounded-lg
                                           border border-slate-300 dark:border-slate-600
                                           bg-white dark:bg-slate-800
                                           px-3 pr-14 py-2.5
                                           text-sm text-slate-700 dark:text-slate-200
                                           focus:outline-none
                                           focus:border-blue-500
                                           focus:ring-1
                                           focus:ring-blue-500">

                                <span class="absolute right-3 top-1/2
                                             -translate-y-1/2
                                             text-xs
                                             text-slate-400 dark:text-slate-500">

                                    pcs

                                </span>

                            </div>


                            @error('jumlah')

                                <p class="text-red-500 text-xs mt-1.5">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- =================================================
                            PREVIEW STOK AKHIR
                        ================================================== --}}
                        <div class="bg-slate-50 dark:bg-slate-800/50
                                    rounded-lg
                                    border border-slate-200 dark:border-slate-700
                                    p-4">

                            <div class="flex items-center justify-between">

                                <div>

                                    <p class="text-xs text-slate-400 dark:text-slate-500 mb-1">
                                        Preview Stok Akhir
                                    </p>

                                    <p class="text-2xl font-bold"
                                       id="preview-stok">
                                        {{ $product->stok }} pcs
                                    </p>

                                </div>

                                <div class="text-right">

                                    <p class="text-xs text-slate-400 dark:text-slate-500 mb-1">
                                        Stok Sebelumnya
                                    </p>

                                    <p class="text-lg font-semibold text-slate-500 dark:text-slate-400">
                                        {{ $product->stok }} pcs
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                        FOOTER
                    ====================================================== --}}
                    <div class="px-5 sm:px-6 py-4
                                bg-slate-50 dark:bg-slate-800/50
                                border-t border-slate-200 dark:border-slate-700
                                flex flex-col-reverse
                                sm:flex-row
                                sm:justify-end
                                gap-2">


                        {{-- BATAL --}}
                        <a href="{{ route('admin.stok.index') }}"
                           class="inline-flex items-center
                                  justify-center
                                  px-4 py-2.5
                                  rounded-lg
                                  border border-slate-300 dark:border-slate-600
                                  bg-white dark:bg-slate-800
                                  text-sm font-medium
                                  text-slate-600 dark:text-slate-300
                                  hover:bg-slate-100 dark:hover:bg-slate-700
                                  transition-colors">

                            Batal

                        </a>


                        {{-- SIMPAN --}}
                        <button
                            type="submit"
                            class="inline-flex items-center
                                   justify-center
                                   gap-2
                                   px-4 py-2.5
                                   rounded-lg
                                   bg-blue-600
                                   hover:bg-blue-700 dark:hover:bg-blue-600
                                   text-white
                                   text-sm font-medium
                                   transition-colors">

                            <svg class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 12l4 4L19 6"/>

                            </svg>

                            Simpan Perubahan Stok

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- =========================================================
        JAVASCRIPT - Preview Stok Akhir
    ========================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const currentStok = {{ $product->stok }};
            const jumlahInput = document.getElementById('jumlah-input');
            const tipeTambah = document.getElementById('tipe-tambah');
            const tipeKurang = document.getElementById('tipe-kurang');
            const previewEl = document.getElementById('preview-stok');

            function updatePreview() {
                const jumlah = parseInt(jumlahInput.value) || 0;
                let finalStok = currentStok;

                if (tipeTambah.checked) {
                    finalStok = currentStok + jumlah;
                } else if (tipeKurang.checked) {
                    finalStok = currentStok - jumlah;
                }

                previewEl.textContent = finalStok + ' pcs';

                // Update color based on result
                previewEl.classList.remove('text-red-600 dark:text-red-400', 'text-amber-600 dark:text-amber-400', 'text-emerald-600', 'text-slate-800 dark:text-slate-100');

                if (finalStok < 0) {
                    previewEl.classList.add('text-red-600 dark:text-red-400');
                } else if (finalStok === 0) {
                    previewEl.classList.add('text-red-600 dark:text-red-400');
                } else if (finalStok <= 5) {
                    previewEl.classList.add('text-amber-600 dark:text-amber-400');
                } else {
                    previewEl.classList.add('text-emerald-600');
                }
            }

            jumlahInput.addEventListener('input', updatePreview);
            tipeTambah.addEventListener('change', updatePreview);
            tipeKurang.addEventListener('change', updatePreview);

            // Initialize
            updatePreview();
        });
    </script>

</x-app-layout>
