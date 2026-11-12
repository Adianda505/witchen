<nav x-data="{ open: false }" class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 shadow-sm sticky top-0 z-50 transition-colors duration-200">

    {{-- ========================================================= --}}
    {{-- PRIMARY NAVIGATION --}}
    {{-- ========================================================= --}}

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            {{-- ================================================= --}}
            {{-- LEFT SIDE --}}
            {{-- ================================================= --}}

            <div class="flex items-center">

                {{-- ================= LOGO ================= --}}

                <div class="shrink-0 flex items-center">

                    @auth

                        {{-- ADMIN LOGO --}}

                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">

                                <div
                                    class="w-10 h-10 rounded-xl flex items-center justify-center
                                           shadow-lg shadow-witchen-500/20
                                           group-hover:scale-105 transition overflow-hidden">

                                    <img src="{{ asset('image/logo_witchen-modified.png') }}" alt="Witchen Logo"
                                        class="w-full h-full object-cover">

                                </div>

                                <div class="hidden sm:block">

                                    <span class="text-xl ml-3 font-extrabold text-slate-900 dark:text-white">
                                        Admin
                                    </span>

                                </div>

                            </a>

                            {{-- PELANGGAN LOGO --}}
                        @elseif (Auth::user()->role === 'pelanggan')
                            <a href="{{ route('pelanggan.beranda') }}" class="flex items-center gap-3 group">
                                
                                 <div
                                    class="w-10 h-10 rounded-xl flex items-center justify-center
                                           shadow-lg shadow-witchen-500/20
                                           group-hover:scale-105 transition overflow-hidden">

                                    <img src="{{ asset('image/logo_witchen-modified.png') }}" alt="Witchen Logo"
                                        class="w-full h-full object-cover">

                                </div>
                                
                                <div class="hidden sm:block">
                                    
                                    <span
                                        class="text-xl font-extrabold">

                                        Witchen

                                    </span>

                                </div>

                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">

                                <div
                                    class="w-10 h-10
                                           bg-gradient-to-br from-witchen-400 to-witchen-600
                                           rounded-xl
                                           flex items-center justify-center">

                                    <span class="text-lg font-bold text-white">
                                        W
                                    </span>

                                </div>

                                <span class="text-xl font-extrabold text-slate-900 dark:text-white">
                                    Witchen
                                </span>

                            </a>
                        @endif

                    @endauth

                </div>


                {{-- ================================================= --}}
                {{-- DESKTOP NAVIGATION LINKS --}}
                {{-- ================================================= --}}

                <div class="hidden sm:flex sm:items-center sm:ms-10 gap-1">

                    @auth

                        {{-- ================================================= --}}
                        {{-- ADMIN NAVIGATION --}}
                        {{-- ================================================= --}}

                        @if (Auth::user()->role === 'admin')
                            {{-- Dashboard --}}

                            <a href="{{ route('admin.dashboard') }}"
                                class="inline-flex items-center gap-2
                                       px-4 py-2.5 rounded-xl
                                       text-sm font-semibold
                                       transition-all duration-200
                                       {{ request()->routeIs('admin.dashboard')
                                           ? 'bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 shadow-sm'
                                           : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-800' }}">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />

                                </svg>

                                Dashboard

                            </a>


                            {{-- Produk --}}

                            <a href="{{ route('admin.products.index') }}"
                                class="inline-flex items-center gap-2
                                       px-4 py-2.5 rounded-xl
                                       text-sm font-semibold
                                       transition-all duration-200
                                       {{ request()->routeIs('admin.products.*')
                                           ? 'bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 shadow-sm'
                                           : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-800' }}">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0v10l-8 4-8-4V7m16 0l-8 4m-8-4l8 4m0 0v10" />

                                </svg>

                                Produk

                            </a>


                            {{-- Kategori --}}

                            <a href="{{ route('admin.categories.index') }}"
                                class="inline-flex items-center gap-2
                                       px-4 py-2.5 rounded-xl
                                       text-sm font-semibold
                                       transition-all duration-200
                                       {{ request()->routeIs('admin.categories.*')
                                           ? 'bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 shadow-sm'
                                           : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-800' }}">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 5h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />

                                </svg>

                                Kategori

                            </a>


                            {{-- Pesanan --}}

                            <a href="{{ route('admin.pesanan.index') }}"
                                class="inline-flex items-center gap-2
                                       px-4 py-2.5 rounded-xl
                                       text-sm font-semibold
                                       transition-all duration-200
                                       {{ request()->routeIs('admin.pesanan.*')
                                           ? 'bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 shadow-sm'
                                           : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-800' }}">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0M9 5a3 3 0 016 0m-3 7h3m-3 4h3m-8-4h.01M9 16h.01" />

                                </svg>

                                Pesanan

                            </a>


                            {{-- Return --}}

                            <a href="{{ route('admin.returns.index') }}"
                                class="relative inline-flex items-center gap-2
                                       px-4 py-2.5 rounded-xl
                                       text-sm font-semibold
                                       transition-all duration-200
                                       {{ request()->routeIs('admin.returns.*')
                                           ? 'bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 shadow-sm'
                                           : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-800' }}">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />

                                </svg>

                                Return

                                @php
                                    $pendingReturns = \App\Models\ProductReturn::where('status', 'pending')->count();
                                @endphp

                                @if ($pendingReturns > 0)
                                    <span class="absolute -top-1 -right-1
                                                 min-w-5 h-5 px-1
                                                 flex items-center justify-center
                                                 bg-red-500 text-white
                                                 text-[11px] font-bold
                                                 rounded-full">
                                        {{ $pendingReturns }}
                                    </span>
                                @endif

                            </a>


                            {{-- Pelanggan --}}

                            <a href="{{ route('admin.pelanggan.index') }}"
                                class="inline-flex items-center gap-2
                                       px-4 py-2.5 rounded-xl
                                       text-sm font-semibold
                                       transition-all duration-200
                                       {{ request()->routeIs('admin.pelanggan.*')
                                           ? 'bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 shadow-sm'
                                           : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-800' }}">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857
                                               M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857
                                               M7 20H2v-2a3 3 0 005.356-1.857
                                               M7 20v-2c0-.656.126-1.283.356-1.857
                                               m0 0a5.002 5.002 0 019.288 0
                                               M15 7a3 3 0 11-6 0 3 3 0 016 0z" />

                                </svg>

                                Pelanggan

                            </a>
                        @endif


                        {{-- ================================================= --}}
                        {{-- PELANGGAN NAVIGATION --}}
                        {{-- ================================================= --}}

                        @if (Auth::user()->role === 'pelanggan')
                            {{-- Beranda --}}

                            <a href="{{ route('pelanggan.beranda') }}"
                                class="inline-flex items-center gap-2
                                       px-4 py-2.5 rounded-xl
                                       text-sm font-semibold
                                       transition-all duration-200
                                       {{ request()->routeIs('pelanggan.beranda')
                                           ? 'bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 shadow-sm'
                                           : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-800' }}">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6" />

                                </svg>

                                Beranda

                            </a>


                            {{-- Kategori --}}

                            <div class="relative group">

                                <button type="button"
                                    class="inline-flex items-center gap-2
                                           px-4 py-2.5 rounded-xl
                                           text-sm font-semibold
                                           text-slate-500 dark:text-slate-400
                                           hover:bg-slate-50 dark:hover:bg-slate-800
                                           hover:text-slate-800
                                           transition-all">

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16M4 18h16" />

                                    </svg>

                                    Kategori

                                    <svg class="w-3.5 h-3.5
                                                transition-transform
                                                group-hover:rotate-180"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />

                                    </svg>

                                </button>


                                {{-- Dropdown Kategori --}}

                                <div
                                    class="absolute left-0 top-full mt-2
                                           w-[600px]
                                           bg-white dark:bg-slate-800
                                           rounded-2xl
                                           border border-slate-200 dark:border-slate-700
                                           shadow-2xl
                                           shadow-slate-300/30 dark:shadow-black/20
                                           opacity-0 invisible
                                           group-hover:opacity-100
                                           group-hover:visible
                                           transition-all duration-200
                                           z-50">

                                    <div class="p-4">

                                        <a href="{{ route('pelanggan.beranda') }}"
                                            class="flex items-center gap-3
                                                   px-4 py-3
                                                   rounded-xl
                                                   bg-slate-50 dark:bg-slate-800/50
                                                   hover:bg-witchen-50 dark:hover:bg-witchen-950
                                                   text-slate-700 dark:text-slate-200
                                                   hover:text-witchen-700
                                                   font-semibold
                                                   text-sm
                                                   transition">

                                            <div
                                                class="w-9 h-9
                                                       rounded-lg
                                                       bg-witchen-100 dark:bg-witchen-900
                                                       flex items-center
                                                       justify-center">

                                                <svg class="w-4 h-4 text-witchen-600 dark:text-witchen-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">

                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 6h16M4 12h16M4 18h16" />

                                                </svg>

                                            </div>

                                            Semua Produk

                                        </a>


                                        <div class="grid grid-cols-3 gap-2 mt-3">

                                            @forelse ($categories as $category)
                                                <a href="{{ route('pelanggan.beranda', ['category' => $category->id]) }}"
                                                    class="px-4 py-3
                                                           rounded-xl
                                                           text-sm
                                                           text-slate-600 dark:text-slate-300
                                                           hover:bg-witchen-50 dark:hover:bg-witchen-950
                                                           hover:text-witchen-700
                                                           transition">

                                                    {{ $category->nama_kategori }}

                                                </a>

                                            @empty

                                                <div
                                                    class="col-span-3
                                                           px-4 py-5
                                                           text-sm
                                                           text-slate-400 dark:text-slate-500
                                                           text-center">

                                                    Belum ada kategori

                                                </div>
                                            @endforelse

                                        </div>

                                    </div>

                                </div>

                            </div>
                        @endif

                    @endauth

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- RIGHT SIDE --}}
            {{-- ================================================= --}}

            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-2">

                @auth

                    {{-- ================================================= --}}
                    {{-- ADMIN --}}
                    {{-- ================================================= --}}

                    @if (Auth::user()->role === 'admin')
                        {{-- Chat --}}

                        <a href="{{ route('admin.chat.index') }}"
                            class="w-10 h-10 rounded-xl
                                   flex items-center justify-center
                                   text-slate-500 dark:text-slate-400
                                   hover:text-witchen-600 dark:hover:text-witchen-400
                                   hover:bg-witchen-50 dark:hover:bg-witchen-950
                                   transition"
                            title="Chat">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01
                                           M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-4 4v-4z" />

                            </svg>

                        </a>


                        {{-- ADMIN NOTIFICATION --}}

                        <div class="relative" x-data="{ openNotif: false }">

                            <button type="button" @click="openNotif = !openNotif"
                                class="relative p-2.5 rounded-xl
                                       hover:bg-slate-100 dark:hover:bg-slate-800 transition">

                                <svg class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 17h5l-1.5-1.5V11a6.5 6.5 0 00-13 0v4.5L4 17h5m6 0a3 3 0 01-6 0" />

                                </svg>


                                @if (auth()->user()->unreadNotifications->count() > 0)
                                    <span
                                        class="absolute -top-1 -right-1
                                               min-w-5 h-5 px-1
                                               flex items-center justify-center
                                               bg-red-500 text-white
                                               text-[11px] font-bold
                                               rounded-full">

                                        {{ auth()->user()->unreadNotifications->count() }}

                                    </span>
                                @endif

                            </button>


                            {{-- Dropdown Notification --}}

                            <div x-show="openNotif" @click.outside="openNotif = false" x-transition
                                class="absolute right-0 mt-3 w-[380px]
                                       bg-white dark:bg-slate-800 rounded-2xl
                                       shadow-xl
                                       border border-slate-200 dark:border-slate-700
                                       overflow-hidden z-50"
                                style="display: none;">

                                <div class="px-5 py-4 border-b">

                                    <div class="flex items-center justify-between">

                                        <div>

                                            <h3 class="font-bold text-slate-800 dark:text-slate-100">
                                                Notifikasi
                                            </h3>

                                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                                Aktivitas terbaru sistem
                                            </p>

                                        </div>

                                        @if (auth()->user()->unreadNotifications->count() > 0)
                                            <div class="flex flex-col items-end gap-1">
                                                <span class="text-xs font-medium text-witchen-600 dark:text-witchen-400">
                                                    {{ auth()->user()->unreadNotifications->count() }} belum dibaca
                                                </span>
                                                <form action="{{ route('admin.notifications.markAllAsRead') }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-[11px] text-slate-500 dark:text-slate-400 hover:text-witchen-600 dark:hover:text-witchen-400 font-medium hover:underline transition">
                                                        Tandai semua dibaca
                                                    </button>
                                                </form>
                                            </div>
                                        @endif

                                    </div>

                                </div>


                                <div class="max-h-[400px] overflow-y-auto">

                                    @forelse (auth()->user()->notifications->take(5) as $notification)
                                        <form action="{{ route('admin.notifications.markAsRead', $notification->id) }}"
                                            method="POST" @click="openNotif = false" class="block">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="w-full text-left px-5 py-4
                                                       hover:bg-slate-50 dark:hover:bg-slate-800
                                                       border-b border-slate-100 dark:border-slate-800
                                                       transition
                                                       {{ $notification->read_at ? '' : 'bg-witchen-50/40 dark:bg-witchen-900/40' }}">

                                                <div class="flex gap-3">

                                                    <div
                                                        class="flex-shrink-0
                                                               w-10 h-10
                                                               rounded-xl
                                                               bg-witchen-100 dark:bg-witchen-900
                                                               text-witchen-600 dark:text-witchen-400
                                                               flex items-center
                                                               justify-center">

                                                        🔔

                                                    </div>


                                                    <div class="flex-1 min-w-0">

                                                        <div class="flex items-start justify-between gap-2">

                                                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">

                                                                {{ $notification->data['title'] ?? 'Notifikasi' }}

                                                            </p>

                                                            @if (is_null($notification->read_at))
                                                                <span
                                                                    class="w-2 h-2 mt-1.5
                                                                           bg-witchen-500
                                                                           rounded-full
                                                                           flex-shrink-0">
                                                                </span>
                                                            @endif

                                                        </div>


                                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">

                                                            {{ $notification->data['message'] ?? '' }}

                                                        </p>


                                                        @if (isset($notification->data['nama_pesanan']) || isset($notification->data['kode_transaksi']))
                                                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">

                                                                {{ $notification->data['nama_pesanan'] ?? $notification->data['kode_transaksi'] }}

                                                            </p>
                                                        @endif


                                                        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-2">

                                                            {{ $notification->created_at->diffForHumans() }}

                                                        </p>

                                                    </div>

                                                </div>

                                            </button>

                                        </form>

                                    @empty

                                        <div class="py-10 text-center">

                                            <div class="text-3xl mb-2">
                                                🔕
                                            </div>

                                            <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                                                Belum ada notifikasi
                                            </p>

                                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                                Aktivitas terbaru akan muncul di sini
                                            </p>

                                        </div>
                                    @endforelse

                                </div>


                                <div class="px-5 py-3 border-t bg-slate-50 dark:bg-slate-800/50">

                                    <a href="{{ route('admin.pesanan.index') }}"
                                        class="block text-center
                                               text-sm font-semibold
                                               text-witchen-600 dark:text-witchen-400
                                               hover:text-witchen-700">

                                        Lihat pesanan

                                    </a>

                                </div>

                            </div>

                        </div>

                        {{-- ================================================= --}}
                        {{-- ADMIN PROFILE + DROPDOWN LOGOUT --}}
                        {{-- ================================================= --}}
                        <div class="relative" x-data="{ openUser: false }">

                            {{-- BUTTON USER --}}
                            <button type="button" @click="openUser = !openUser"
                                class="flex items-center gap-3
                   px-3 py-2
                   rounded-xl
                   hover:bg-slate-50 dark:hover:bg-slate-800
                   transition">

                                {{-- Avatar --}}
                                

                                {{-- Name --}}
                                <div class="hidden lg:block text-left">

                                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 leading-tight">
                                        {{ Auth::user()->name ?? 'Admin' }}
                                    </p>

                                    <p class="text-[11px] text-slate-400 dark:text-slate-500">
                                        Administrator
                                    </p>

                                </div>

                                {{-- Chevron --}}
                                <svg class="w-4 h-4 text-slate-400 dark:text-slate-500
                       transition-transform duration-200"
                                    :class="{ 'rotate-180': openUser }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />

                                </svg>

                            </button>


                            {{-- ================================================= --}}
                            {{-- DROPDOWN USER --}}
                            {{-- ================================================= --}}
                            <div x-show="openUser" @click.outside="openUser = false" x-transition
                                class="absolute right-0 mt-3
                   w-64
                   bg-white dark:bg-slate-800
                   rounded-2xl
                   border border-slate-200 dark:border-slate-700
                   shadow-2xl
                   overflow-hidden
                   z-50"
                                style="display: none;">

                               


                                {{-- PROFILE --}}
                                <div class="p-2">

                                  


                                    {{-- LOGOUT --}}
                                    <button type="button"
                                        onclick="document.getElementById('confirm-logout-modal').classList.remove('hidden')"
                                        class="w-full
                               flex items-center gap-3
                               px-4 py-3
                               rounded-xl
                               text-sm font-medium
                               text-red-600 dark:text-red-400
                               hover:bg-red-50 dark:hover:bg-red-950/40
                               transition
                               text-left">

                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7
                                       m6 4v1a3 3 0 01-3 3H6
                                       a3 3 0 01-3-3V7
                                       a3 3 0 013-3h4
                                       a3 3 0 013 3v1" />

                                        </svg>

                                        Logout

                                    </button>

                                </div>

                            </div>

                        </div>

                        {{-- ================================================= --}}
                        {{-- PELANGGAN --}}
                        {{-- ================================================= --}}
                    @elseif (Auth::user()->role === 'pelanggan')
                        {{-- SEARCH --}}

                        <form action="{{ route('pelanggan.beranda') }}" method="GET"
                            class="hidden lg:flex items-center">

                            <div class="relative">

                                <input type="text" id="search" name="search" value="{{ request('search') }}"
                                    placeholder="Cari produk..."
                                    class="w-64
                                           pl-10 pr-4 py-2.5
                                           bg-slate-50 dark:bg-slate-800/50
                                           border border-slate-200 dark:border-slate-700
                                           rounded-xl
                                           text-sm
                                           text-slate-700 dark:text-slate-200
                                           placeholder-slate-400 dark:placeholder-slate-500
                                           focus:bg-white dark:focus:bg-slate-900
                                           focus:border-witchen-400
                                           focus:ring-2
                                           focus:ring-witchen-100 dark:focus:ring-witchen-950
                                           outline-none
                                           transition">

                                <svg class="absolute left-3 top-1/2
                                            -translate-y-1/2
                                            w-4 h-4
                                            text-slate-400 dark:text-slate-500"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-4.35-4.35m2.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />

                                </svg>


                                <div id="suggestions"
                                    class="absolute left-0 top-full mt-2
                                           bg-white dark:bg-slate-800
                                           border border-slate-200 dark:border-slate-700
                                           w-full
                                           rounded-xl
                                           shadow-xl
                                           hidden
                                           z-50">
                                </div>

                            </div>

                        </form>


                        {{-- CHAT --}}

                        <a href="{{ route('pelanggan.chat') }}"
                            class="w-10 h-10
                                   rounded-xl
                                   flex items-center
                                   justify-center
                                   text-slate-500 dark:text-slate-400
                                   hover:text-witchen-600 dark:hover:text-witchen-400
                                   hover:bg-witchen-50 dark:hover:bg-witchen-950
                                   transition"
                            title="Chat">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01
                                           M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-4 4v-4z" />

                            </svg>

                        </a>


                        {{-- CART --}}

                        <div class="relative group z-50">

                            <button type="button"
                                class="relative w-10 h-10
                                       rounded-xl
                                       flex items-center
                                       justify-center
                                       text-slate-500 dark:text-slate-400
                                       hover:text-witchen-600 dark:hover:text-witchen-400
                                       hover:bg-witchen-50 dark:hover:bg-witchen-950
                                       transition">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4h13
                                               m-1 0a2 2 0 11-4 0
                                               m-6 0a2 2 0 11-4 0" />

                                </svg>


                                @if ($cartItems->sum('qty') > 0)
                                    <span
                                        class="absolute
                                               -top-1 -right-1
                                               min-w-[18px]
                                               h-[18px]
                                               px-1
                                               rounded-full
                                               bg-witchen-600
                                               text-white
                                               text-[10px]
                                               font-bold
                                               flex items-center
                                               justify-center">

                                        {{ $cartItems->sum('qty') }}

                                    </span>
                                @endif

                            </button>


                            {{-- CART DROPDOWN --}}

                            <div
                                class="absolute right-0 top-full mt-2
                                       w-96
                                       bg-white dark:bg-slate-800
                                       rounded-2xl
                                       border border-slate-200 dark:border-slate-700
                                       shadow-2xl
                                       shadow-slate-300/30 dark:shadow-black/20
                                       invisible
                                       opacity-0
                                       group-hover:visible
                                       group-hover:opacity-100
                                       transition-all duration-200
                                       z-50">

                                <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800">

                                    <h3 class="font-bold text-slate-800 dark:text-slate-100">
                                        Keranjang
                                    </h3>

                                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                        Produk yang Anda pilih
                                    </p>

                                </div>


                                @forelse ($cartItems->take(5) as $item)
                                    <div
                                        class="flex p-4
                                               border-b border-slate-100 dark:border-slate-800
                                               hover:bg-slate-50 dark:hover:bg-slate-800">

                                        <img src="{{ asset('storage/' . $item->product->gambar) }}"
                                            class="w-14 h-14 rounded-xl object-cover"
                                            alt="{{ $item->product->nama_produk }}">

                                        <div class="ml-3 flex-1">

                                            <p class="font-semibold text-sm text-slate-800 dark:text-slate-100">

                                                {{ $item->product->nama_produk }}

                                            </p>

                                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">

                                                {{ $item->qty }} x

                                                Rp {{ number_format($item->harga, 0, ',', '.') }}

                                            </p>

                                        </div>

                                    </div>

                                @empty

                                    <div class="p-8 text-center">

                                        <div
                                            class="w-12 h-12
                                                   mx-auto
                                                   rounded-xl
                                                   bg-slate-100 dark:bg-slate-800
                                                   flex items-center
                                                   justify-center
                                                   mb-3">

                                            <svg class="w-6 h-6 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4h13
                                                           m-1 0a2 2 0 11-4 0
                                                           m-6 0a2 2 0 11-4 0" />

                                            </svg>

                                        </div>

                                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                            Keranjang masih kosong.
                                        </p>

                                    </div>
                                @endforelse


                                @if ($cartItems->count() > 0)
                                    <div class="p-4">

                                        <a href="{{ route('cart.index') }}"
                                            class="block text-center
                                                   bg-gradient-to-r
                                                   from-witchen-500
                                                   to-witchen-600
                                                   hover:from-witchen-600
                                                   hover:to-witchen-700
                                                   text-white
                                                   font-semibold
                                                   rounded-xl
                                                   py-2.5
                                                   transition">

                                            Tampilkan Semua

                                        </a>

                                    </div>
                                @endif

                            </div>

                        </div>


                        {{-- ================================================= --}}
                        {{-- PELANGGAN NOTIFICATION --}}
                        {{-- ================================================= --}}

                        <div class="relative" x-data="{ openNotif: false }">

                            <button type="button" @click="openNotif = !openNotif"
                                class="relative p-2.5 rounded-xl
                                       hover:bg-slate-100 dark:hover:bg-slate-800 transition">

                                <svg class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 17h5l-1.5-1.5V11a6.5 6.5 0 00-13 0v4.5L4 17h5m6 0a3 3 0 01-6 0" />

                                </svg>


                                @if (auth()->user()->unreadNotifications->count() > 0)
                                    <span
                                        class="absolute -top-0.5 -right-0.5
                                               min-w-5 h-5 px-1
                                               flex items-center justify-center
                                               bg-red-500 text-white
                                               text-xs font-bold
                                               rounded-full">

                                        {{ auth()->user()->unreadNotifications->count() }}

                                    </span>
                                @endif

                            </button>


                            {{-- NOTIFICATION DROPDOWN --}}

                            <div x-show="openNotif" @click.outside="openNotif = false" x-transition
                                class="absolute right-0 mt-3 w-80
                                       bg-white dark:bg-slate-800
                                       rounded-2xl
                                       shadow-xl
                                       border border-slate-200 dark:border-slate-700
                                       overflow-hidden z-50"
                                style="display: none;">

                                <div class="px-4 py-3 border-b">

                                    <div class="flex items-center justify-between">

                                        <h3 class="font-semibold text-slate-800 dark:text-slate-100">
                                            Notifikasi
                                        </h3>

                                        @if (auth()->user()->unreadNotifications->count() > 0)
                                            <div class="flex flex-col items-end gap-1">
                                                <span class="text-xs text-slate-400 dark:text-slate-500">
                                                    {{ auth()->user()->unreadNotifications->count() }} baru
                                                </span>
                                                <form action="{{ route('notifications.markAllAsRead') }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-[11px] text-witchen-600 dark:text-witchen-400 hover:underline font-medium">
                                                        Tandai semua dibaca
                                                    </button>
                                                </form>
                                            </div>
                                        @endif

                                    </div>

                                </div>


                                <div class="max-h-96 overflow-y-auto">

                                    @forelse (auth()->user()->notifications->take(5) as $notification)
                                        <form action="{{ route('notifications.markAsRead', $notification->id) }}"
                                            method="POST" @click="openNotif = false" class="block">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="w-full text-left px-4 py-3
                                                       hover:bg-slate-50 dark:hover:bg-slate-800
                                                       border-b transition
                                                       {{ $notification->read_at ? '' : 'bg-witchen-50/40 dark:bg-witchen-900/40' }}">

                                                <div class="flex gap-3">

                                                    <div
                                                        class="w-10 h-10 rounded-xl
                                                               bg-witchen-100 dark:bg-witchen-900
                                                               text-witchen-600 dark:text-witchen-400
                                                               flex items-center
                                                               justify-center
                                                               flex-shrink-0">

                                                        🔔

                                                    </div>


                                                    <div class="flex-1 min-w-0">

                                                        <div class="flex items-start justify-between gap-2">

                                                            <p class="text-sm font-medium text-slate-800 dark:text-slate-100">

                                                                {{ $notification->data['title'] ?? 'Notifikasi' }}

                                                            </p>

                                                            @if (is_null($notification->read_at))
                                                                <span
                                                                    class="w-2 h-2 mt-1
                                                                           bg-witchen-500
                                                                           rounded-full
                                                                           flex-shrink-0">
                                                                </span>
                                                            @endif

                                                        </div>


                                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">

                                                            {{ $notification->data['message'] ?? '' }}

                                                        </p>


                                                        @if (isset($notification->data['nama_pesanan']) || isset($notification->data['kode_transaksi']))
                                                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">

                                                                {{ $notification->data['nama_pesanan'] ?? $notification->data['kode_transaksi'] }}

                                                            </p>
                                                        @endif


                                                        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-1">

                                                            {{ $notification->created_at->diffForHumans() }}

                                                        </p>

                                                    </div>

                                                </div>

                                            </button>

                                        </form>

                                    @empty

                                        <div class="px-4 py-10 text-center">

                                            <div class="text-3xl mb-2">
                                                🔕
                                            </div>

                                            <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                                                Belum ada notifikasi
                                            </p>

                                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                                Notifikasi terbaru akan muncul di sini
                                            </p>

                                        </div>
                                    @endforelse

                                </div>


                                <div class="border-t px-4 py-3 text-center">

                                    <a href="{{ route('orders.index') }}"
                                        class="text-sm font-medium
                                               text-witchen-600 dark:text-witchen-400
                                               hover:text-witchen-700">

                                        Lihat semua Pesanan

                                    </a>

                                </div>

                            </div>

                        </div>


                        {{-- ================================================= --}}
                        {{-- PROFILE PELANGGAN --}}
                        {{-- DIPINDAHKAN DARI KIRI KE KANAN --}}
                        {{-- ================================================= --}}

                        <a href="{{ route('profile.show') }}"
                            class="inline-flex items-center gap-2
                                   px-4 py-2.5
                                   rounded-xl
                                   text-sm font-semibold
                                   transition-all duration-200
                                   {{ request()->routeIs('profile.*')
                                       ? 'bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 shadow-sm'
                                       : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-800' }}">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0z
                                           M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />

                            </svg>

                            Profile

                        </a>
                    @endif

                @endauth


                {{-- ================================================= --}}
                {{-- THEME TOGGLE --}}
                {{-- ================================================= --}}

                <x-theme-toggle />


                {{-- ================================================= --}}
                {{-- MOBILE HAMBURGER --}}
                {{-- ================================================= --}}

                <div class="-me-2 flex items-center sm:hidden">

                    <button @click="open = !open"
                        class="inline-flex items-center
                               justify-center
                               w-10 h-10
                               rounded-xl
                               text-slate-500 dark:text-slate-400
                               hover:text-witchen-600 dark:hover:text-witchen-400
                               hover:bg-witchen-50 dark:hover:bg-witchen-950
                               transition">

                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">

                            <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />

                            <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />

                        </svg>

                    </button>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- MOBILE NAVIGATION --}}
    {{-- ========================================================= --}}

    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden border-t border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900">

        <div class="px-4 pt-4 pb-3 space-y-2">

            @auth

                {{-- ADMIN MOBILE --}}

                @if (Auth::user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">

                        Dashboard

                    </x-responsive-nav-link>


                    <x-responsive-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">

                        Produk

                    </x-responsive-nav-link>


                    <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">

                        Kategori

                    </x-responsive-nav-link>


                    <x-responsive-nav-link :href="route('admin.pesanan.index')" :active="request()->routeIs('admin.pesanan.*')">

                        Pesanan

                    </x-responsive-nav-link>


                    <x-responsive-nav-link :href="route('admin.pelanggan.index')" :active="request()->routeIs('admin.pelanggan.*')">

                        Pelanggan

                    </x-responsive-nav-link>
                @endif


                {{-- PELANGGAN MOBILE --}}

                @if (Auth::user()->role === 'pelanggan')
                    <x-responsive-nav-link :href="route('pelanggan.beranda')" :active="request()->routeIs('pelanggan.beranda')">

                        Beranda

                    </x-responsive-nav-link>


                    {{-- Profile Mobile --}}

                    <x-responsive-nav-link :href="route('profile.show')" :active="request()->routeIs('profile.*')">

                        Profile

                    </x-responsive-nav-link>
                @endif

            @endauth


            {{-- THEME TOGGLE MOBILE --}}

            <button type="button" x-data="themeToggle" @click="toggle"
                class="flex items-center gap-3 w-full
                       px-4 py-3 rounded-xl
                       text-sm font-semibold
                       text-slate-500 hover:bg-slate-50 hover:text-slate-800
                       dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-100
                       transition text-left">

                <svg x-show="!dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>

                <svg x-show="dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>

                <span x-text="dark ? 'Mode Terang' : 'Mode Gelap'">Mode Gelap</span>

            </button>

        </div>


        {{-- ================================================= --}}
        {{-- MOBILE USER --}}
        {{-- ================================================= --}}

        @auth

            <div class="border-t border-slate-100 dark:border-slate-800 px-4 py-4">

                <div class="flex items-center gap-3 mb-4">

                    <div
                        class="w-10 h-10
                               rounded-xl
                               bg-gradient-to-br
                               from-witchen-400
                               to-witchen-600
                               flex items-center
                               justify-center">

                        <span class="font-bold text-white">

                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}

                        </span>

                    </div>


                    <div>

                        <p class="font-semibold text-slate-800 dark:text-slate-100">

                            {{ Auth::user()->name ?? 'User' }}

                        </p>

                        <p class="text-xs text-slate-400 dark:text-slate-500">

                            {{ Auth::user()->email }}

                        </p>

                    </div>

                </div>


                {{-- Logout --}}

                <button type="button"
                    onclick="document.getElementById('confirm-logout-modal').classList.remove('hidden')"
                    class="w-full
                           flex items-center gap-3
                           px-4 py-3
                           rounded-xl
                           text-red-600 dark:text-red-400
                           hover:bg-red-50 dark:hover:bg-red-950/40
                           transition
                           text-left">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />

                    </svg>

                    Logout

                </button>

            </div>

        @endauth

    </div>

    @auth
        {{-- ================================================= --}}
        {{-- KONFIRMASI LOGOUT MODAL (vanilla, tanpa Alpine) --}}
        {{-- ================================================= --}}
        <div id="confirm-logout-modal"
             class="hidden fixed inset-0 z-[60]">

            <div
                class="absolute inset-0 bg-black/40 backdrop-blur-sm"
                onclick="document.getElementById('confirm-logout-modal').classList.add('hidden')">
            </div>


            <div class="relative flex items-center justify-center min-h-screen px-4">

                <div class="bg-white dark:bg-slate-800 w-full max-w-md rounded-2xl shadow-2xl p-6">

                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                        Konfirmasi Logout
                    </h3>

                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                        Apakah Anda yakin ingin keluar dari akun ini?
                    </p>


                    <div class="flex justify-end gap-3 mt-7">

                        <button
                            type="button"
                            onclick="document.getElementById('confirm-logout-modal').classList.add('hidden')"
                            class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700
                                   text-sm font-medium text-gray-600 dark:text-gray-300
                                   hover:bg-gray-50 dark:hover:bg-slate-800">

                            Batal

                        </button>


                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <button
                                type="submit"
                                class="px-4 py-2.5 rounded-xl bg-red-600
                                       text-sm font-semibold text-white
                                       hover:bg-red-700">

                                Logout

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    @endauth

</nav>

