<x-app-layout>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-800/50 py-6">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- =========================================================
                HEADER
            ========================================================== --}}
            <div class="mb-6">

                <div class="flex items-center gap-3">

                    {{-- Tombol Kembali --}}
                    <a href="{{ route('admin.categories.index') }}"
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
                            Edit Kategori
                        </h1>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Perbarui informasi kategori
                            <span class="font-medium text-slate-700 dark:text-slate-200">
                                {{ $category->nama_kategori }}
                            </span>.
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
                                bg-amber-50 dark:bg-amber-950/40
                                flex items-center justify-center">

                        <svg class="w-5 h-5 text-amber-600 dark:text-amber-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M12 20h9
                                   M16.5 3.5
                                   a2.1 2.1 0 013 3L8 18l-4 1 1-4L16.5 3.5z"/>

                        </svg>

                    </div>

                    <div>

                        <h2 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Informasi Kategori
                        </h2>

                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                            Perubahan langsung diterapkan ke seluruh produk dalam kategori ini.
                        </p>

                    </div>

                </div>


                {{-- =====================================================
                    FORM
                ====================================================== --}}
                <form action="{{ route('admin.categories.update', $category) }}"
                      method="POST">

                    @csrf
                    @method('PUT')


                    <div class="p-5 sm:p-6 space-y-5">


                        {{-- =================================================
                            NAMA KATEGORI
                        ================================================== --}}
                        <div>

                            <label class="block text-sm font-medium
                                          text-slate-700 dark:text-slate-200 mb-2">

                                Nama Kategori

                            </label>

                            <input
                                type="text"
                                name="nama_kategori"
                                value="{{ old('nama_kategori', $category->nama_kategori) }}"
                                placeholder="Contoh: Frozen Food"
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


                            @error('nama_kategori')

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
                        <a href="{{ route('admin.categories.index') }}"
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