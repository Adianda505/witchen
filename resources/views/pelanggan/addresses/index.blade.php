<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 dark:from-slate-900 via-white to-gray-100 dark:to-slate-800">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            {{-- ALERT SUCCESS --}}
            @if (session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            {{-- ALERT ERRORS --}}
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-8 h-8 rounded-xl bg-rose-100 flex items-center justify-center text-rose-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-bold">Terjadi kesalahan pada input data:</p>
                    </div>
                    <ul class="list-disc list-inside text-xs text-rose-700 space-y-1 pl-11">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-col lg:flex-row gap-8">

                {{-- ================= SIDEBAR ================= --}}
                <aside class="lg:w-64 shrink-0">

                    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800 p-3">

                        {{-- PROFIL --}}
                        <a href="{{ route('profile.show') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl
                                  text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-witchen-600 dark:hover:text-witchen-400 transition">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5.121 17.804A9 9 0 1118.88 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>

                            <span>Profil</span>
                        </a>

                        {{-- ALAMAT SAYA (AKTIF) --}}
                        <a href="{{ route('addresses.index') }}"
                           class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                  bg-witchen-50 dark:bg-witchen-950 text-witchen-600 dark:text-witchen-400 font-semibold">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>

                            <span>Alamat Saya</span>
                        </a>

                        {{-- PESANAN --}}
                        <a href="{{ route('orders.index') }}"
                           class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                  text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-witchen-600 dark:hover:text-witchen-400 transition">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 016 0M9 5h6"/>
                            </svg>

                            <span>Pesanan</span>
                        </a>

                        {{-- EDIT PROFIL --}}
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                  text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-witchen-600 dark:hover:text-witchen-400 transition">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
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
                                       text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-gray-100 transition text-left">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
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
                        <div class="px-6 sm:px-8 py-6 border-b border-gray-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                            <div>
                                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                    Alamat Pengiriman Saya
                                </h1>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    Kelola daftar alamat yang kamu gunakan untuk transaksi
                                </p>
                            </div>

                            <button type="button"
                                    onclick="document.getElementById('add-address-modal').classList.remove('hidden')"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-witchen-600 text-white text-sm font-semibold hover:bg-witchen-700 dark:hover:bg-witchen-500 shadow-sm shadow-witchen-200 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Alamat Baru
                            </button>

                        </div>

                        {{-- CONTENT LIST --}}
                        <div class="p-6 sm:p-8">

                            @if ($addresses->isEmpty())

                                {{-- EMPTY STATE --}}
                                <div class="text-center py-12 px-4 rounded-2xl border-2 border-dashed border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-900/50 dark:bg-slate-900/50">
                                    <div class="w-16 h-16 rounded-2xl bg-witchen-50 dark:bg-witchen-950 text-witchen-500 flex items-center justify-center mx-auto mb-4 shadow-sm">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-base font-bold text-gray-900 dark:text-gray-100">Belum Ada Alamat Tersimpan</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 max-w-sm mx-auto mt-1 mb-6">
                                        Kamu belum menambahkan alamat pengiriman. Tambahkan alamat pertama kamu sekarang untuk memudahkan pengiriman pesanan.
                                    </p>
                                    <button type="button"
                                            onclick="document.getElementById('add-address-modal').classList.remove('hidden')"
                                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-witchen-600 text-white text-sm font-semibold hover:bg-witchen-700 dark:hover:bg-witchen-500 transition shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Tambah Alamat
                                    </button>
                                </div>

                            @else

                                {{-- ADDRESS GRID --}}
                                <div class="grid grid-cols-1 gap-5">
                                    @foreach ($addresses as $address)
                                        <div class="relative rounded-2xl border transition duration-200 p-6 {{ $address->is_default ? 'border-witchen-500 bg-witchen-50 dark:bg-witchen-950/20 shadow-sm' : 'border-gray-200 dark:border-slate-700 hover:border-gray-300 dark:hover:border-slate-600 bg-white dark:bg-slate-800' }}">

                                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">

                                                <div class="space-y-2">
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-gray-100 dark:bg-slate-800 text-gray-800 dark:text-gray-100">
                                                            {{ $address->label ?: 'Alamat' }}
                                                        </span>

                                                        @if ($address->is_default)
                                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-bold bg-witchen-600 text-white shadow-xs">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                                </svg>
                                                                Alamat Utama
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <h3 class="text-base font-bold text-gray-900 dark:text-gray-100 pt-1">
                                                        {{ $address->recipient_name }}
                                                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400 ml-2">({{ $address->phone }})</span>
                                                    </h3>

                                                    <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed max-w-2xl">
                                                        {{ $address->address }}
                                                    </p>
                                                </div>

                                                {{-- ACTIONS --}}
                                                <div class="flex items-center gap-3 shrink-0 pt-2 sm:pt-0">
                                                    @if (!$address->is_default)
                                                        <form method="POST" action="{{ route('addresses.default', $address->id) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit"
                                                                    class="px-3.5 py-2 rounded-xl border border-witchen-200 dark:border-witchen-800 bg-white dark:bg-slate-800 text-xs font-bold text-witchen-600 dark:text-witchen-400 hover:bg-witchen-50 dark:hover:bg-witchen-950 transition shadow-xs">
                                                                Jadikan Utama
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <button type="button"
                                                            onclick="document.getElementById('edit-address-modal-{{ $address->id }}').classList.remove('hidden')"
                                                            class="p-2 rounded-xl text-gray-400 dark:text-gray-500 hover:text-witchen-600 dark:hover:text-witchen-400 hover:bg-witchen-50 dark:hover:bg-witchen-950 transition">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                    </button>

                                                    <form method="POST" action="{{ route('addresses.destroy', $address->id) }}"
                                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus alamat ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="p-2 rounded-xl text-gray-400 dark:text-gray-500 hover:text-rose-600 hover:bg-rose-50 transition">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h12"/>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>

                                            </div>

                                        </div>
                                    @endforeach
                                </div>

                            @endif

                        </div>

                    </div>

                </main>

            </div>

        </div>

    </div>


    {{-- ================= MODAL TAMBAH ALAMAT ================= --}}
    <div id="add-address-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs"
             onclick="document.getElementById('add-address-modal').classList.add('hidden')"></div>

        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="relative bg-white dark:bg-slate-800 w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden p-6 sm:p-8">

                <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-4 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">
                        Tambah Alamat Baru
                    </h3>
                    <button type="button"
                            onclick="document.getElementById('add-address-modal').classList.add('hidden')"
                            class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 p-1.5 rounded-xl hover:bg-gray-100 dark:hover:bg-slate-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('addresses.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="label" class="block text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider mb-1">
                            Label Alamat (Opsional)
                        </label>
                        <input type="text" name="label" id="label" placeholder="Contoh: Rumah, Kantor, Kos"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 text-sm focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="recipient_name" class="block text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider mb-1">
                                Nama Penerima <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="recipient_name" id="recipient_name" required placeholder="Nama lengkap penerima"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 text-sm focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition">
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider mb-1">
                                Nomor HP/Telepon <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="phone" id="phone" required placeholder="08xxxxxxxxxx"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 text-sm focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition">
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider mb-1">
                            Alamat Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="address" id="address" rows="3" required placeholder="Jalan, Nomor Rumah, RT/RW, Kecamatan, Kota/Kabupaten"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 text-sm focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-800">
                        <button type="button"
                                onclick="document.getElementById('add-address-modal').classList.add('hidden')"
                                class="px-5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 text-sm font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800 transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl bg-witchen-600 text-sm font-semibold text-white hover:bg-witchen-700 dark:hover:bg-witchen-500 shadow-sm shadow-witchen-200 transition">
                            Simpan Alamat
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- ================= MODAL EDIT ALAMAT ================= --}}
    @foreach ($addresses as $address)
        <div id="edit-address-modal-{{ $address->id }}" class="hidden fixed inset-0 z-50 overflow-y-auto">
            <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs"
                 onclick="document.getElementById('edit-address-modal-{{ $address->id }}').classList.add('hidden')"></div>

            <div class="relative min-h-screen flex items-center justify-center p-4">
                <div class="relative bg-white dark:bg-slate-800 w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden p-6 sm:p-8">

                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-4 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">
                            Edit Alamat
                        </h3>
                        <button type="button"
                                onclick="document.getElementById('edit-address-modal-{{ $address->id }}').classList.add('hidden')"
                                class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 p-1.5 rounded-xl hover:bg-gray-100 dark:hover:bg-slate-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('addresses.update', $address->id) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="edit-label-{{ $address->id }}" class="block text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider mb-1">
                                Label Alamat (Opsional)
                            </label>
                            <input type="text" name="label" id="edit-label-{{ $address->id }}" placeholder="Contoh: Rumah, Kantor, Kos"
                                   value="{{ old('label', $address->label) }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 text-sm focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="edit-recipient_name-{{ $address->id }}" class="block text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider mb-1">
                                    Nama Penerima <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="recipient_name" id="edit-recipient_name-{{ $address->id }}" required placeholder="Nama lengkap penerima"
                                       value="{{ old('recipient_name', $address->recipient_name) }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 text-sm focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition">
                            </div>

                            <div>
                                <label for="edit-phone-{{ $address->id }}" class="block text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider mb-1">
                                    Nomor HP/Telepon <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="phone" id="edit-phone-{{ $address->id }}" required placeholder="08xxxxxxxxxx"
                                       value="{{ old('phone', $address->phone) }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 text-sm focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition">
                            </div>
                        </div>

                        <div>
                            <label for="edit-address-{{ $address->id }}" class="block text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider mb-1">
                                Alamat Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="address" id="edit-address-{{ $address->id }}" rows="3" required placeholder="Jalan, Nomor Rumah, RT/RW, Kecamatan, Kota/Kabupaten"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 text-sm focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition">{{ old('address', $address->address) }}</textarea>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-800">
                            <button type="button"
                                    onclick="document.getElementById('edit-address-modal-{{ $address->id }}').classList.add('hidden')"
                                    class="px-5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 text-sm font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-6 py-2.5 rounded-xl bg-witchen-600 text-sm font-semibold text-white hover:bg-witchen-700 dark:hover:bg-witchen-500 shadow-sm shadow-witchen-200 transition">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    @endforeach

</x-app-layout>
