<x-app-layout>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-800/50 py-6">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- =========================================================
                HEADER
            ========================================================== --}}
            <div class="mb-6">

                <div class="flex items-center gap-3">

                    {{-- Tombol Kembali --}}
                    <a href="{{ route('admin.products.index') }}"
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
                            Edit Produk
                        </h1>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Perbarui informasi produk yang sudah tersedia.
                        </p>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                FORM CARD
            ========================================================== --}}
            <div class="bg-white dark:bg-slate-800
                        rounded-lg
                        border border-slate-200 dark:border-slate-700
                        overflow-hidden">


                {{-- =====================================================
                    CARD HEADER
                ====================================================== --}}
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
                                d="M11 4H6a2 2 0 00-2 2v12
                                   a2 2 0 002 2h12a2 2 0 002-2v-5
                                   M16.5 3.5a2.121 2.121 0 013 3L12 14l-4 1 1-4 7.5-7.5"/>

                        </svg>

                    </div>


                    <div>

                        <h2 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Informasi Produk
                        </h2>

                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                            Ubah informasi produk sesuai kebutuhan.
                        </p>

                    </div>

                </div>


                {{-- =====================================================
                    FORM
                ====================================================== --}}
                <form action="{{ route('admin.products.update', $product) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')


                    <div class="p-5 sm:p-6 space-y-5">


                        {{-- =================================================
                            KATEGORI
                        ================================================== --}}
                        <div>

                            <label class="block text-sm font-medium
                                          text-slate-700 dark:text-slate-200 mb-2">

                                Kategori

                            </label>


                            <div class="relative">

                                <select
                                    name="category_id"
                                    class="w-full appearance-none
                                           rounded-lg
                                           border border-slate-300 dark:border-slate-600
                                           bg-white dark:bg-slate-800
                                           px-3 py-2.5 pr-10
                                           text-sm text-slate-700 dark:text-slate-200
                                           focus:outline-none
                                           focus:border-emerald-500
                                           focus:ring-1
                                           focus:ring-emerald-500">

                                    <option value="">
                                        Pilih Kategori
                                    </option>


                                    @foreach ($categories as $category)

                                        <option
                                            value="{{ $category->id }}"
                                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>

                                            {{ $category->nama_kategori }}

                                        </option>

                                    @endforeach

                                </select>


                                <svg class="absolute right-3 top-1/2
                                            -translate-y-1/2
                                            w-4 h-4
                                            text-slate-400 dark:text-slate-500
                                            pointer-events-none"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 9l-7 7-7-7"/>

                                </svg>

                            </div>


                            @error('category_id')

                                <p class="text-red-500 text-xs mt-1.5">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- =================================================
                            NAMA PRODUK
                        ================================================== --}}
                        <div>

                            <label class="block text-sm font-medium
                                          text-slate-700 dark:text-slate-200 mb-2">

                                Nama Produk

                            </label>


                            <input
                                type="text"
                                name="nama_produk"
                                value="{{ old('nama_produk', $product->nama_produk) }}"
                                placeholder="Nama produk"
                                class="w-full
                                       rounded-lg
                                       border border-slate-300 dark:border-slate-600
                                       bg-white dark:bg-slate-800
                                       px-3 py-2.5
                                       text-sm text-slate-700 dark:text-slate-200
                                       placeholder-slate-400 dark:placeholder-slate-500
                                       focus:outline-none
                                       focus:border-emerald-500
                                       focus:ring-1
                                       focus:ring-emerald-500">


                            @error('nama_produk')

                                <p class="text-red-500 text-xs mt-1.5">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- =================================================
                            DESKRIPSI
                        ================================================== --}}
                        <div>

                            <label class="block text-sm font-medium
                                          text-slate-700 dark:text-slate-200 mb-2">

                                Deskripsi

                            </label>


                            <textarea
                                name="deskripsi"
                                rows="5"
                                placeholder="Deskripsi produk..."
                                class="w-full
                                       rounded-lg
                                       border border-slate-300 dark:border-slate-600
                                       bg-white dark:bg-slate-800
                                       px-3 py-2.5
                                       text-sm text-slate-700 dark:text-slate-200
                                       placeholder-slate-400 dark:placeholder-slate-500
                                       resize-none
                                       focus:outline-none
                                       focus:border-emerald-500
                                       focus:ring-1
                                       focus:ring-emerald-500">{{ old('deskripsi', $product->deskripsi) }}</textarea>


                            @error('deskripsi')

                                <p class="text-red-500 text-xs mt-1.5">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- =================================================
                            HARGA & STOK
                        ================================================== --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


                            {{-- HARGA --}}
                            <div>

                                <label class="block text-sm font-medium
                                              text-slate-700 dark:text-slate-200 mb-2">

                                    Harga

                                </label>


                                <div class="relative">

                                    <span class="absolute left-3 top-1/2
                                                 -translate-y-1/2
                                                 text-sm
                                                 text-slate-400 dark:text-slate-500">

                                        Rp

                                    </span>


                                    <input
                                        type="number"
                                        name="harga"
                                        value="{{ old('harga', $product->harga) }}"
                                        placeholder="0"
                                        min="0"
                                        class="w-full
                                               rounded-lg
                                               border border-slate-300 dark:border-slate-600
                                               bg-white dark:bg-slate-800
                                               pl-10 pr-3 py-2.5
                                               text-sm text-slate-700 dark:text-slate-200
                                               focus:outline-none
                                               focus:border-emerald-500
                                               focus:ring-1
                                               focus:ring-emerald-500">

                                </div>


                                @error('harga')

                                    <p class="text-red-500 text-xs mt-1.5">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>

                        </div>


                        {{-- =================================================
                            GAMBAR PRODUK
                        ================================================== --}}
                        <div>

                            <label class="block text-sm font-medium
                                          text-slate-700 dark:text-slate-200 mb-2">

                                Gambar Produk

                            </label>


                            <div class="grid grid-cols-1 sm:grid-cols-[128px_1fr]
                                        gap-4 items-start">


                                {{-- GAMBAR SAAT INI --}}
                                @if ($product->gambar)

                                    <div>

                                        <div class="w-32 h-32
                                                    rounded-lg
                                                    overflow-hidden
                                                    border border-slate-200 dark:border-slate-700
                                                    bg-slate-100 dark:bg-slate-800">

                                            <img
                                                src="{{ asset('storage/' . $product->gambar) }}"
                                                class="w-full h-full object-cover"
                                                alt="{{ $product->nama_produk }}">

                                        </div>


                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-2">
                                            Gambar saat ini
                                        </p>

                                    </div>

                                @else

                                    <div class="w-32 h-32
                                                rounded-lg
                                                bg-slate-100 dark:bg-slate-800
                                                border border-slate-200 dark:border-slate-700
                                                flex flex-col
                                                items-center
                                                justify-center">

                                        <svg class="w-7 h-7 text-slate-400 dark:text-slate-500"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="1.5"
                                                d="M4 16l4.586-4.586
                                                   a2 2 0 012.828 0L16 16
                                                   m-2-2l1.586-1.586
                                                   a2 2 0 012.828 0L20 14
                                                   M14 8h.01
                                                   M4 19h16
                                                   a1 1 0 001-1V6
                                                   a1 1 0 00-1-1H4
                                                   a1 1 0 00-1 1v12
                                                   a1 1 0 001 1z"/>

                                        </svg>


                                        <span class="text-[10px]
                                                     text-slate-400 dark:text-slate-500 mt-1">

                                            Belum ada gambar

                                        </span>

                                    </div>

                                @endif


                                {{-- UPLOAD GAMBAR BARU --}}
                                <div>

                                    <label for="gambar"
                                           class="flex flex-col
                                                  items-center
                                                  justify-center
                                                  w-full
                                                  min-h-32
                                                  rounded-lg
                                                  border border-dashed
                                                  border-slate-300 dark:border-slate-600
                                                  bg-slate-50 dark:bg-slate-800/50
                                                  hover:bg-slate-100 dark:hover:bg-slate-700
                                                  hover:border-slate-400 dark:hover:border-slate-500
                                                  cursor-pointer
                                                  transition-colors">


                                        <div class="w-10 h-10
                                                    rounded-lg
                                                    bg-white dark:bg-slate-800
                                                    border border-slate-200 dark:border-slate-700
                                                    flex items-center
                                                    justify-center">

                                            <svg class="w-5 h-5 text-slate-400 dark:text-slate-500"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M12 16V4
                                                       m0 0L8 8
                                                       m4-4l4 4
                                                       M4 16v3
                                                       a1 1 0 001 1h14
                                                       a1 1 0 001-1v-3"/>

                                            </svg>

                                        </div>


                                        <p class="mt-2 text-sm
                                                  font-medium
                                                  text-slate-600 dark:text-slate-300">

                                            Ganti gambar produk

                                        </p>


                                        <p class="mt-1 text-xs text-slate-400 dark:text-slate-500">

                                            PNG, JPG atau JPEG

                                        </p>


                                        <input
                                            id="gambar"
                                            type="file"
                                            name="gambar"
                                            accept="image/png,image/jpeg,image/jpg"
                                            class="hidden">

                                    </label>


                                    <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-2">
                                        Kosongkan jika tidak ingin mengganti gambar.
                                    </p>

                                </div>

                            </div>


                            @error('gambar')

                                <p class="text-red-500 text-xs mt-1.5">
                                    {{ $message }}
                                </p>

                            @enderror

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
                        <a href="{{ route('admin.products.index') }}"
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


                        {{-- SIMPAN PERUBAHAN --}}
                        <button
                            type="submit"
                            class="inline-flex items-center
                                   justify-center
                                   gap-2
                                   px-4 py-2.5
                                   rounded-lg
                                   bg-emerald-600
                                   hover:bg-emerald-700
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

                            Simpan Perubahan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>