<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 dark:from-slate-900 via-white to-gray-100 dark:to-slate-800">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <div class="flex flex-col lg:flex-row gap-8">

                {{-- ================= SIDEBAR ================= --}}
                <aside class="lg:w-64 shrink-0">

                    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800 p-3">

                        {{-- PROFIL --}}
                        <a href="{{ route('profile.show') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl
                                  text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800
                                  hover:text-witchen-600 dark:hover:text-witchen-400 transition">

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

                        {{-- EDIT AKUN (AKTIF) --}}
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                  bg-witchen-50 dark:bg-witchen-950 text-witchen-600 dark:text-witchen-400 font-semibold">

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
                                Update Profile
                            </h1>

                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Perbarui informasi akun dan keamanan kamu
                            </p>

                        </div>


                        <div class="p-6 sm:p-10">

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

                                {{-- ================= LEFT ================= --}}
                                <div>

                                    {{-- PROFILE ICON --}}
                                    <div class="mb-7">

                                        <div class="w-24 h-24 rounded-full
                                                    bg-gradient-to-br from-witchen-500 to-witchen-700
                                                    flex items-center justify-center
                                                    shadow-lg shadow-witchen-100">

                                            <svg class="w-14 h-14 text-white"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="1.5"
                                                      d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.25 8.25 0 0115 0"/>
                                            </svg>

                                        </div>

                                    </div>


                                    {{-- UPDATE PROFILE --}}
                                    <form method="POST"
                                          action="{{ route('profile.update') }}">

                                        @csrf
                                        @method('patch')


                                        {{-- USERNAME / NAMA --}}
                                        <div class="mb-5">

                                            <label for="username"
                                                   class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">
                                                Nama Lengkap / Username
                                            </label>

                                            <input
                                                id="username"
                                                name="username"
                                                type="text"
                                                value="{{ old('username', $user->username) }}"
                                                required
                                                autofocus
                                                class="w-full rounded-xl border-gray-200 dark:border-slate-700
                                                       bg-gray-50 dark:bg-slate-900 px-4 py-3
                                                       text-gray-800 dark:text-gray-100
                                                       focus:border-witchen-500
                                                       focus:ring-witchen-500
                                                       transition">

                                            @error('username')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                                    {{ $message }}
                                                </p>
                                            @enderror

                                        </div>


                                        {{-- TELEPON --}}
                                        {{-- <div class="mb-6">

                                            <label for="telepon"
                                                   class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">
                                                Telepon
                                            </label>

                                            <input
                                                id="telepon"
                                                name="telepon"
                                                type="text"
                                                value="{{ old('telepon', $user->telepon) }}"
                                                class="w-full rounded-xl border-gray-200 dark:border-slate-700
                                                       bg-gray-50 dark:bg-slate-900 px-4 py-3
                                                       text-gray-800 dark:text-gray-100
                                                       focus:border-witchen-500
                                                       focus:ring-witchen-500
                                                       transition">

                                            @error('telepon')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                                    {{ $message }}
                                                </p>
                                            @enderror

                                        </div> --}}


                                        {{-- BUTTON --}}
                                        <div class="flex items-center gap-3">

                                            <button
                                                type="submit"
                                                class="px-5 py-3 rounded-xl
                                                       bg-witchen-600 text-white
                                                       text-sm font-semibold
                                                       hover:bg-witchen-700 dark:hover:bg-witchen-500
                                                       shadow-sm
                                                       transition">

                                                Update Profile
                                            </button>

                                            @if (session('status') === 'profile-updated')
                                                <span class="text-sm text-green-600 dark:text-green-400 font-medium">
                                                    Profil berhasil diperbarui.
                                                </span>
                                            @endif

                                        </div>

                                    </form>

                                </div>


                                {{-- ================= RIGHT ================= --}}
                                {{-- <div class="space-y-8">

                                    {{-- PASSWORD --}}
                                    {{-- <div class="rounded-2xl border border-gray-100 dark:border-slate-800
                                                bg-gray-50 dark:bg-slate-900/70 dark:bg-slate-900/70 p-6">

                                        <div class="mb-5">

                                            <h2 class="text-base font-bold text-gray-900 dark:text-gray-100">
                                                Password
                                            </h2>

                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                Gunakan password yang kuat untuk menjaga keamanan akun.
                                            </p>

                                        </div>


                                        <form method="POST"
                                              action="{{ route('password.update') }}">

                                            @csrf
                                            @method('put') --}} 


                                            {{-- PASSWORD LAMA --}}
                                            {{-- <div class="mb-4">

                                                <label for="current_password"
                                                       class="block text-xs font-semibold text-gray-700 dark:text-gray-200 mb-2">
                                                    Masukkan Password Lama
                                                </label>

                                                <input
                                                    id="current_password"
                                                    name="current_password"
                                                    type="password"
                                                    autocomplete="current-password"
                                                    class="w-full rounded-xl border-gray-200 dark:border-slate-700
                                                           bg-white dark:bg-slate-800 px-4 py-3 text-sm
                                                           focus:border-witchen-500
                                                           focus:ring-witchen-500">

                                                @error('current_password', 'updatePassword')
                                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">
                                                        {{ $message }}
                                                    </p>
                                                @enderror

                                            </div> --}}


                                            {{-- PASSWORD BARU --}}
                                            {{-- <div class="mb-4">

                                                <label for="password"
                                                       class="block text-xs font-semibold text-gray-700 dark:text-gray-200 mb-2">
                                                    Masukkan Password Baru
                                                </label>

                                                <input
                                                    id="password"
                                                    name="password"
                                                    type="password"
                                                    autocomplete="new-password"
                                                    class="w-full rounded-xl border-gray-200 dark:border-slate-700
                                                           bg-white dark:bg-slate-800 px-4 py-3 text-sm
                                                           focus:border-witchen-500
                                                           focus:ring-witchen-500">

                                                @error('password', 'updatePassword')
                                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">
                                                        {{ $message }}
                                                    </p>
                                                @enderror

                                            </div> --}}


                                            {{-- KONFIRMASI --}}
                                            {{-- <div class="mb-5">

                                                <label for="password_confirmation"
                                                       class="block text-xs font-semibold text-gray-700 dark:text-gray-200 mb-2">
                                                    Konfirmasi Password Baru
                                                </label>

                                                <input
                                                    id="password_confirmation"
                                                    name="password_confirmation"
                                                    type="password"
                                                    autocomplete="new-password"
                                                    class="w-full rounded-xl border-gray-200 dark:border-slate-700
                                                           bg-white dark:bg-slate-800 px-4 py-3 text-sm
                                                           focus:border-witchen-500
                                                           focus:ring-witchen-500">

                                            </div>


                                            <button
                                                type="submit"
                                                class="px-4 py-2.5 rounded-xl
                                                       bg-gray-900 text-white
                                                       text-xs font-semibold
                                                       hover:bg-gray-800 dark:bg-witchen-600 dark:hover:bg-witchen-500 transition">

                                                Update Password
                                            </button>


                                            @if (session('status') === 'password-updated')
                                                <p class="mt-3 text-xs text-green-600 dark:text-green-400 font-medium">
                                                    Password berhasil diperbarui.
                                                </p>
                                            @endif

                                        </form>

                                    </div> --}}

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