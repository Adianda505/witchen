<x-app-layout>
    <div class="bg-gray-50 dark:bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            {{-- Hero Section --}}
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center mb-14">
                {{-- Teks kiri --}}
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-gray-100 leading-tight mb-4">
                        Temukan Produk UMKM Terbaik
                    </h1>

                    <p class="text-gray-600 dark:text-gray-300 text-lg leading-relaxed max-w-xl">
                        Nikmati berbagai pilihan produk berkualitas dari Witchen.
                        Mulai dari makanan, camilan, hingga produk rumahan yang dibuat
                        dengan cita rasa terbaik.
                    </p>
                </div>

                {{-- ========================================================= --}}
                {{-- CAROUSEL GAMBAR KANAN --}}
                {{-- ========================================================= --}}
                <div x-data="{
                    activeSlide: 0,
                    slides: [
                        'https://img-global.cpcdn.com/recipes/2119b916098a7844/1200x630cq80/photo.jpg',
                        'https://cdn0-production-images-kly.akamaized.net/t5Vwrk-p3QTnGN4LBOVPZRxBfHE=/1280x720/smart/filters:quality(75):strip_icc():format(webp)/kly-media-production/medias/1563156/original/051316700_1491886986-Donat.jpg',
                        'https://s2.bukalapak.com/uploads/content_attachment/20119825368dd8fe7c0a49b5/original/resep_cilok_goang_1.jpg',
                        'https://image.idntimes.com/post/20260310/vecteezy_freshly-baked-nastar-cookies-cooling-on-wire-rack_77656404_f9f5f62d-2dc8-4baf-8d74-c05afa017c20.jpg?tr=w-1200',
                        'https://wiratech.co.id/wp-content/uploads/2018/09/cara-membuat-kue-bolu.jpg'
                    ],
                    next() {
                        this.activeSlide = (this.activeSlide + 1) % this.slides.length
                    },
                    prev() {
                        this.activeSlide =
                            (this.activeSlide - 1 + this.slides.length) % this.slides.length
                    }
                }" x-init="setInterval(() => next(), 5000)"
                    class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-lg overflow-hidden border border-gray-100 dark:border-slate-800">

                    {{-- Gambar --}}
                    <div class="h-72 md:h-96 relative overflow-hidden">

                        <template x-for="(slide, index) in slides" :key="index">

                            <img :src="slide" :alt="'Witchen Kitchen & Bakery - ' + (index + 1)"
                                x-show="activeSlide === index" x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                class="absolute inset-0 w-full h-full object-cover">

                        </template>

                    </div>


                    {{-- Tombol Previous --}}
                    <button type="button" @click="prev()"
                        class="absolute left-4 top-1/2 -translate-y-1/2
               w-10 h-10
               flex items-center justify-center
               bg-white dark:bg-slate-800/90 dark:bg-slate-900/90 hover:bg-white
               text-gray-700 dark:text-gray-200
               rounded-full
               shadow-md
               transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>


                    {{-- Tombol Next --}}
                    <button type="button" @click="next()"
                        class="absolute right-4 top-1/2 -translate-y-1/2
               w-10 h-10
               flex items-center justify-center
               bg-white dark:bg-slate-800/90 dark:bg-slate-900/90 hover:bg-white
               text-gray-700 dark:text-gray-200
               rounded-full
               shadow-md
               transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>


                    {{-- Indicator --}}
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2
               flex items-center gap-2">

                        <template x-for="(slide, index) in slides" :key="index">

                            <button type="button" @click="activeSlide = index"
                                class="transition-all duration-300 rounded-full"
                                :class="activeSlide === index ?
                                    'w-7 h-2 bg-white dark:bg-slate-800' :
                                    'w-2 h-2 bg-white dark:bg-slate-800/60 hover:bg-white/80'"></button>

                        </template>

                    </div>

                </div>
            </section>

            <!-- @php
                $categories = ['Kategori 1', 'Kategori 2', 'Kategori 3', 'Kategori 4', 'Kategori 5', 'Kategori 6'];
            @endphp -->

            <!-- {{-- Kategori --}}
            <section id="kategori" class="mb-10">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
                    @foreach ($categories as $category)
<button
                            class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-700 dark:text-gray-200 shadow-sm hover:shadow-md hover:border-orange-400 hover:text-orange-600 dark:hover:text-orange-400 transition">
                            {{ $category }}
                        </button>
@endforeach
                </div>
            </section> -->

            {{-- Produk --}}
            <section id="produk">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            Produk tersedia
                        </h2>
                    </div>
                </div>

                @if ($products->count())

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">

                        @foreach ($products as $product)
                            <a href="{{ route('pelanggan.produk.show', $product->id) }}" class="group">

                                <div
                                    class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800 overflow-hidden hover:shadow-lg transition duration-300">

                                    @if ($product->gambar)
                                        <img src="{{ asset('storage/' . $product->gambar) }}"
                                            class="aspect-square w-full object-cover">
                                    @else
                                        <div class="aspect-square bg-gray-100 dark:bg-slate-800 flex items-center justify-center">
                                            <span class="text-5xl">🛍️</span>
                                        </div>
                                    @endif

                                    <div class="p-3">

                                        <h3 class="text-sm font-bold text-gray-800 dark:text-gray-100 truncate">
                                            {{ $product->nama_produk }}
                                        </h3>

                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            {{ $product->category->nama_kategori ?? '-' }}
                                        </p>

                                        <p class="text-orange-600 dark:text-orange-400 font-bold mt-2">
                                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                                        </p>

                                    </div>

                                </div>

                            </a>
                        @endforeach

                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="bg-white dark:bg-slate-800 rounded-xl shadow p-10 text-center">
                        <p class="text-gray-500 dark:text-gray-400">
                            Produk tidak ditemukan.
                        </p>
                    </div>

                @endif
            </section>
</x-app-layout>
