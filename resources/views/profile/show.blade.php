<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 dark:from-slate-900 via-white to-gray-100 dark:to-slate-800">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <div class="flex flex-col lg:flex-row gap-8">

                {{-- ================= SIDEBAR ================= --}}
                <aside class="lg:w-64 shrink-0">

                    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800 p-3">

                        {{-- PROFIL (AKTIF) --}}
                        <a href="{{ route('profile.show') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl
                                  bg-witchen-50 dark:bg-witchen-950 text-witchen-600 dark:text-witchen-400 font-semibold">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M5.121 17.804A9 9 0 1118.88 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>

                            <span>Profil</span>
                        </a>

                        {{-- ALAMAT SAYA --}}
                        <a href="{{ route('addresses.index') }}"
                           class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                  text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800
                                  hover:text-witchen-600 dark:hover:text-witchen-400 transition">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>

                            <span>Alamat Saya</span>
                        </a>

                        {{-- PESANAN --}}
                        <a href="{{ route('orders.index') }}"
                           class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                  text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800
                                  hover:text-witchen-600 dark:hover:text-witchen-400 transition">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 016 0M9 5h6"/>
                            </svg>

                            <span>Pesanan</span>
                        </a>

                        {{-- EDIT AKUN --}}
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                  text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800
                                  hover:text-witchen-600 dark:hover:text-witchen-400 transition">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>

                            <span>Edit Akun</span>
                        </a>

                        {{-- HAPUS AKUN --}}
                        <button
                            type="button"
                            onclick="document.getElementById('delete-account-modal').classList.remove('hidden')"
                            class="w-full flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                   text-gray-600 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-red-950/40
                                   hover:text-red-600 dark:hover:text-red-400 transition text-left">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h12"/>
                            </svg>

                            <span>Hapus akun</span>
                        </button>


                        {{-- LOGOUT --}}
                        <button type="button"
                                onclick="document.getElementById('confirm-logout-modal').classList.remove('hidden')"
                                class="w-full flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                       text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800
                                       hover:text-gray-900 dark:hover:text-gray-100 transition text-left">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V5a2 2 0 012-2h5a2 2 0 012 2v1"/>
                            </svg>

                            <span>Keluar</span>

                        </button>

                    </div>

                </aside>


                {{-- ================= CONTENT ================= --}}
                <main class="flex-1">

                    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-800 overflow-hidden">

                        {{-- HEADER --}}
                        <div class="px-6 sm:px-8 py-6 border-b border-gray-100 dark:border-slate-800">

                            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                Profil Saya
                            </h1>

                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Lihat informasi akun dan alamat pengiriman kamu
                            </p>

                        </div>


                        {{-- CONTENT --}}
                        <div class="p-6 sm:p-10 space-y-8">

                            {{-- PROFILE HEADER --}}
                            <div class="flex flex-col sm:flex-row sm:items-center
                                        justify-between gap-6 pb-6 border-b border-gray-100 dark:border-slate-800">

                                <div class="flex items-center gap-5">

                                    {{-- AVATAR --}}
                                    <div class="w-20 h-20 rounded-full
                                                bg-gradient-to-br from-witchen-500 to-witchen-700
                                                flex items-center justify-center
                                                shadow-lg shadow-witchen-100 shrink-0">

                                        <svg class="w-11 h-11 text-white"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="1.5"
                                                  d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.25 8.25 0 0115 0"/>

                                        </svg>

                                    </div>


                                    <div>

                                        <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">
                                            {{ $user->name ?? $user->username }}
                                        </h2>

                                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                                            {{ $user->email }}
                                        </p>

                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 mt-2">
                                            Pelanggan
                                        </span>

                                    </div>

                                </div>


                                {{-- EDIT PROFILE --}}
                                <a href="{{ route('profile.edit') }}"
                                   class="inline-flex items-center justify-center gap-2
                                          px-5 py-3 rounded-xl
                                          bg-witchen-600 text-white
                                          text-sm font-semibold
                                          hover:bg-witchen-700 dark:hover:bg-witchen-500
                                          shadow-sm shadow-witchen-200
                                          transition">

                                    <svg class="w-4 h-4"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M16.862 3.487a2.25 2.25 0 013.182 3.182L8.25 18.463 4 19.5l1.037-4.25L16.862 3.487z"/>

                                    </svg>

                                    Edit Profil

                                </a>

                            </div>


                            {{-- INFORMATION GRID --}}
                            <div>
                                <h3 class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-4">
                                    Informasi Akun
                                </h3>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                                    {{-- NAMA --}}
                                    <div class="rounded-2xl border border-gray-100 dark:border-slate-800 bg-gray-50 dark:bg-slate-900/70 dark:bg-slate-900/70 p-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-witchen-100 dark:bg-witchen-900 flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-witchen-600 dark:text-witchen-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.25 8.25 0 0115 0"/>
                                                </svg>
                                            </div>
                                            <div class="overflow-hidden">
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Nama Pelanggan</p>
                                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">
                                                    {{ $user->name ?? $user->username }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- EMAIL --}}
                                    <div class="rounded-2xl border border-gray-100 dark:border-slate-800 bg-gray-50 dark:bg-slate-900/70 dark:bg-slate-900/70 p-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-witchen-100 dark:bg-witchen-900 flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-witchen-600 dark:text-witchen-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                                </svg>
                                            </div>
                                            <div class="overflow-hidden">
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Alamat Email</p>
                                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">
                                                    {{ $user->email }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- TELEPON --}}
                                    {{-- <div class="rounded-2xl border border-gray-100 dark:border-slate-800 bg-gray-50 dark:bg-slate-900/70 dark:bg-slate-900/70 p-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.09l-3.463-.866a1.125 1.125 0 00-1.173.417l-.97 1.293c-.03.04-.087.054-.132.03a12.035 12.035 0 01-6.089-6.089c-.024-.045-.01-.102.03-.132l1.293-.97c.364-.273.52-.74.417-1.173L10.01 6.12a1.125 1.125 0 00-1.09-.852H7.5A2.25 2.25 0 005.25 7.5v2.25"/>
                                                </svg>
                                            </div>
                                            <div class="overflow-hidden">
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Nomor Telepon</p>
                                                @php
                                                    $defaultPhone = $addresses->where('is_default', true)->first()?->phone ?? $addresses->first()?->phone;
                                                @endphp
                                                <p class="text-sm font-semibold {{ $defaultPhone ? 'text-gray-900 dark:text-gray-100' : 'text-gray-400 dark:text-gray-500' }} truncate">
                                                    {{ $defaultPhone ?: 'Belum diisi' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div> --}}

                                </div>
                            </div>


                            {{-- ALAMAT PELANGGAN SECTION --}}
                            <div class="pt-2">

                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                                            Alamat Pengiriman
                                        </h3>
                                        <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300">
                                            {{ $addresses->count() }}
                                        </span>
                                    </div>

                                    <a href="{{ route('addresses.index') }}"
                                       class="inline-flex items-center gap-1 text-xs font-bold text-witchen-600 dark:text-witchen-400 hover:text-witchen-700 dark:hover:text-witchen-300 transition">
                                        <span>Kelola Alamat</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>


                                @if ($addresses->isEmpty())

                                    {{-- EMPTY ADDRESS CARD --}}
                                    <div class="p-6 rounded-2xl border border-dashed border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-900/50 dark:bg-slate-900/50 text-center">
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">
                                            Kamu belum menambahkan alamat pengiriman.
                                        </p>
                                        <a href="{{ route('addresses.index') }}"
                                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-witchen-600 text-white text-xs font-bold hover:bg-witchen-700 dark:hover:bg-witchen-500 transition shadow-xs">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            Tambah Alamat
                                        </a>
                                    </div>

                                @else

                                    {{-- ADDRESS LIST CARDS --}}
                                    <div class="space-y-4">
                                        @foreach ($addresses as $address)
                                            <div class="p-5 rounded-2xl border {{ $address->is_default ? 'border-witchen-200 dark:border-witchen-800 bg-witchen-50 dark:bg-witchen-950/30 dark:bg-witchen-950/30' : 'border-gray-100 dark:border-slate-800 bg-gray-50 dark:bg-slate-900/50 dark:bg-slate-900/50' }} transition">

                                                <div class="flex items-start justify-between gap-4">
                                                    <div class="space-y-1.5">
                                                        <div class="flex items-center gap-2">
                                                            <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 text-gray-800 dark:text-gray-100 shadow-2xs">
                                                                {{ $address->label ?: 'Alamat' }}
                                                            </span>

                                                            @if ($address->is_default)
                                                                <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-witchen-600 text-white shadow-2xs">
                                                                    Alamat Utama
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <p class="text-sm font-bold text-gray-900 dark:text-gray-100 pt-1">
                                                            {{ $address->recipient_name }}
                                                            <span class="text-xs font-normal text-gray-500 dark:text-gray-400 ml-1">({{ $address->phone }})</span>
                                                        </p>

                                                        <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                                                            {{ $address->address }}
                                                        </p>
                                                    </div>
                                                </div>

                                            </div>
                                        @endforeach
                                    </div>

                                @endif

                            </div>


                            {{-- INFO BOX --}}
                            <div class="rounded-2xl border border-witchen-100 dark:border-witchen-900 bg-witchen-50 dark:bg-witchen-950/60 dark:bg-witchen-950/60 p-5">

                                <div class="flex gap-3">

                                    <svg class="w-5 h-5 text-witchen-600 dark:text-witchen-400 shrink-0 mt-0.5"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M13 16h-1v-4h-1m1-8h.01M12 22a10 10 0 100-20 10 10 0 000 20z"/>

                                    </svg>

                                    <p class="text-sm text-witchen-700 dark:text-witchen-300 leading-relaxed">
                                        Untuk mengubah akun atau memperbarui kata sandi, silakan klik tombol <strong>Edit Profil</strong>. Untuk menambah atau mengubah alamat pengiriman, gunakan menu <strong>Kelola Alamat</strong>.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </main>

            </div>

        </div>

    </div>


    {{-- ================= DELETE ACCOUNT MODAL ================= --}}
    <div id="delete-account-modal"
         class="hidden fixed inset-0 z-50">

        <div
            class="absolute inset-0 bg-black/40 backdrop-blur-sm"
            onclick="document.getElementById('delete-account-modal').classList.add('hidden')">
        </div>


        <div class="relative flex items-center justify-center min-h-screen px-4">

            <div class="bg-white dark:bg-slate-800 w-full max-w-md rounded-2xl shadow-2xl p-6">

                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                    Hapus akun?
                </h3>

                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    Semua data akun akan dihapus dan tindakan ini tidak dapat dibatalkan.
                </p>


                <div class="flex justify-end gap-3 mt-7">

                    <button
                        type="button"
                        onclick="document.getElementById('delete-account-modal').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700
                               text-sm font-medium text-gray-600 dark:text-gray-300
                               hover:bg-gray-50 dark:hover:bg-slate-800">

                        Batal

                    </button>


                    <form method="POST"
                          action="{{ route('profile.destroy') }}">

                        @csrf
                        @method('delete')

                        <button
                            type="submit"
                            class="px-4 py-2.5 rounded-xl bg-red-600
                                   text-sm font-semibold text-white
                                   hover:bg-red-700 dark:hover:bg-red-600">

                            Hapus Akun

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>