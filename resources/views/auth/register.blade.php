<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-witchen-50 dark:from-witchen-950 via-white dark:via-slate-900 to-witchen-100 dark:to-witchen-900 px-4 py-10">

        <div class="w-full max-w-5xl bg-white dark:bg-slate-900 rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

            <!-- ========================= -->
            <!-- BAGIAN KIRI / BRANDING -->
            <!-- ========================= -->
            <div class="hidden md:flex flex-col justify-between p-12 bg-amber-900 text-white flex-col justify-between px-10 py-12 lg:px-16 relative overflow-hidden">

                <!-- Background decorations -->
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-white/5 rounded-full blur-3xl animate-pulse"></div>

                <div
                    class="absolute -bottom-20 -left-20 w-80 h-80 bg-white/5 rounded-full blur-3xl animate-pulse"
                    style="animation-delay: 1s;">
                </div>

                <div class="absolute top-1/2 right-1/4 w-40 h-40 bg-witchen-500/10 rounded-full blur-3xl"></div>

                <!-- Content -->
                <div class="relative z-10">

                    <!-- Logo -->
                    <div class="mb-8">

                         <div class="w-12 h-12 flex items-center justify-center relativ">
                            <img
                                src="{{ asset('image/logo_witchen-modified.png') }}"
                                alt="Logo Witchen"
                                class="w-full h-full object-contain filter drop-shadow-md"
                            >
                        </div>

                        <h1 class="text-5xl font-bold mb-4 leading-tight">
                            Bergabung dengan<br>
                            <span class="bg-gradient-to-r from-witchen-400 to-witchen-400 bg-clip-text text-transparent">
                                Witchen
                            </span>
                        </h1>

                        <p class="text-gray-300 text-lg">
                            Bergabung dan nikmati berbagai produk makanan yang enak dan menggugah selera.
                        </p>
                    </div>

                </div>

            </div>


            <!-- ========================= -->
            <!-- BAGIAN KANAN / FORM -->
            <!-- ========================= -->
            <div class="p-8 md:p-12 flex flex-col justify-center">

                <!-- Header -->
                <div class="mb-8">

                    <h2 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                        Buat Akun
                    </h2>

                    <p class="text-gray-500 dark:text-gray-400 text-lg">
                        Daftarkan akun Witchen Kamu
                    </p>

                </div>

                <!-- Session Status -->
                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf


                    <!-- ========================= -->
                    <!-- USERNAME -->
                    <!-- ========================= -->
                    <div>

                        <x-input-label
                            for="username"
                            :value="__('Username')"
                            class="text-gray-700 dark:text-gray-200 font-semibold text-sm mb-2 block"
                        />

                        <div class="relative">

                            <!-- User Icon -->
                            <svg
                                class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />

                            </svg>

                            <x-text-input
                                id="username"
                                class="block w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition-all"
                                type="text"
                                name="username"
                                :value="old('username')"
                                required
                                oninvalid="this.setCustomValidity('Masukkan Username')"
                                oninput="this.setCustomValidity('')"
                                autofocus
                                autocomplete="username"
                                placeholder="Masukkan username"
                            />

                        </div>

                        <x-input-error
                            :messages="$errors->get('username')"
                            class="mt-2 text-sm"
                        />

                    </div>


                    <!-- ========================= -->
                    <!-- EMAIL -->
                    <!-- ========================= -->
                    <div>

                        <x-input-label
                            for="email"
                            :value="__('Email')"
                            class="text-gray-700 dark:text-gray-200 font-semibold text-sm mb-2 block"
                        />

                        <div class="relative">

                            <!-- Email Icon -->
                            <svg
                                class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />

                            </svg>

                            <x-text-input
                                id="email"
                                class="block w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition-all"
                                type="email"
                                name="email"
                                :value="old('email')"
                                required
                                oninvalid="this.setCustomValidity('Masukkan email')"
                                oninput="this.setCustomValidity('')"
                                autocomplete="email"
                                placeholder="nama@email.com"
                            />

                        </div>

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2 text-sm"
                        />

                    </div>


                    <!-- ========================= -->
                    <!-- PASSWORD -->
                    <!-- ========================= -->
                    <div>

                        <x-input-label
                            for="password"
                            :value="__('Password')"
                            class="text-gray-700 dark:text-gray-200 font-semibold text-sm mb-2 block"
                        />

                        <div class="relative">

                            <!-- Lock Icon -->
                            <svg
                                class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />

                            </svg>

                            <x-text-input
                                id="password"
                                class="block w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition-all"
                                type="password"
                                name="password"
                                required
                                oninvalid="this.setCustomValidity('Masukkan Password')"
                                oninput="this.setCustomValidity('')"
                                autocomplete="new-password"
                                placeholder="Masukkan password"
                            />

                        </div>

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2 text-sm"
                        />

                    </div>


                    <!-- ========================= -->
                    <!-- KONFIRMASI PASSWORD -->
                    <!-- ========================= -->
                    <div>

                        <x-input-label
                            for="password_confirmation"
                            :value="__('Konfirmasi Password')"
                            class="text-gray-700 dark:text-gray-200 font-semibold text-sm mb-2 block"
                        />

                        <div class="relative">

                            <!-- Lock Icon -->
                            <svg
                                class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />

                            </svg>

                            <x-text-input
                                id="password_confirmation"
                                class="block w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 dark:border-slate-700 focus:border-witchen-500 focus:ring-2 focus:ring-witchen-200 dark:focus:ring-witchen-900/40 transition-all"
                                type="password"
                                name="password_confirmation"
                                required
                                oninvalid="this.setCustomValidity('Masukkan Ulang Password')"
                                oninput="this.setCustomValidity('')"
                                autocomplete="new-password"
                                placeholder="Masukkan ulang password"
                            />

                        </div>

                        <x-input-error
                            :messages="$errors->get('password_confirmation')"
                            class="mt-2 text-sm"
                        />

                    </div>


                    <!-- ========================= -->
                    <!-- BUTTON REGISTER -->
                    <!-- ========================= -->
                    <div class="pt-2">

                        <button
                            type="submit"
                            class="w-full py-3.5 px-4  bg-gradient-to-r from-[#8C5A3C] to-[#A36C4C]
                               hover:from-[#764C32] hover:to-[#8C5A3C]
                               text-white
                               font-semibold
                               rounded-2xl
                               shadow-lg
                               shadow-[#8C5A3C]/10
                               hover:shadow-[#8C5A3C]/20
                               transition-all duration-200
                               active:scale-[0.98]">

                            Buat Akun

                        </button>

                    </div>


                    <!-- ========================= -->
                    <!-- DIVIDER -->
                    <!-- ========================= -->
                    <div class="relative flex items-center justify-center pt-3 pb-2">

                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200 dark:border-slate-700"></div>
                        </div>

                        <div class="relative bg-white dark:bg-slate-900 px-3 text-sm text-gray-500 dark:text-gray-400 font-medium">
                            atau
                        </div>

                    </div>


                    <!-- ========================= -->
                    <!-- GOOGLE -->
                    <!-- ========================= -->
                    <div>

                        <a
                            href="{{ route('google.redirect') }}"
                            class="w-full flex items-center justify-center gap-3 bg-white dark:bg-slate-900 hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-gray-200 font-semibold text-sm py-3 px-4 rounded-xl border-2 border-gray-200 dark:border-slate-700 hover:border-gray-300 dark:hover:border-slate-600 transition-all duration-200 active:scale-95">

                            <!-- Google Logo -->
                            <svg
                                class="w-5 h-5"
                                viewBox="0 0 24 24"
                                fill="currentColor">

                                <path
                                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                    fill="#4285F4" />

                                <path
                                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                    fill="#34A853" />

                                <path
                                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
                                    fill="#FBBC05" />

                                <path
                                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                                    fill="#EA4335" />

                            </svg>

                            <span>
                                Lanjutkan dengan Google
                            </span>

                        </a>

                    </div>


                    <!-- ========================= -->
                    <!-- LINK LOGIN -->
                    <!-- ========================= -->
                    <div class="pt-4 text-center border-t border-gray-100 dark:border-slate-800">

                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-4">

                            Sudah punya akun?

                            <a
                                href="{{ route('login') }}"
                                class="font-bold text-witchen-600 dark:text-witchen-400 hover:text-witchen-700 transition-colors">

                                Masuk di sini

                            </a>

                        </p>

                    </div>

                </form>

            </div>

        </div>

    </div>
</x-guest-layout>

