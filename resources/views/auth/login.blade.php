<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-[#FAF7F4] via-[#F3EFEA] to-[#E6DEC6]/30 dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 px-4 py-8">

        <div class="w-full max-w-5xl min-h-[640px] bg-white/95 dark:bg-slate-900/95 backdrop-blur-md rounded-[32px] shadow-2xl shadow-stone-200/50 dark:shadow-black/40 border border-white/80 dark:border-slate-800 overflow-hidden grid grid-cols-1 md:grid-cols-2 transition-all duration-300">

            {{-- ========================================================= --}}
            {{-- BAGIAN KIRI - BRANDING (PREMIUM MODERNISED) --}}
            {{-- ========================================================= --}}
            <div class="hidden md:flex bg-amber-900 text-white flex-col justify-between px-10 py-12 lg:px-16 relative overflow-hidden">
                
                {{-- Decorative Shapes --}}
                <div class="absolute -top-12 -left-12 w-48 h-48 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -right-12 w-80 h-80 bg-black/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute top-1/4 right-0 w-32 h-32 bg-white/5 rounded-full blur-xl pointer-events-none"></div>

                <div class="w-full max-w-sm mx-auto flex flex-col justify-center flex-grow text-center relative z-10">

                    {{-- Logo Container --}}
                    <div class="flex justify-center mb-8 relative">
                        <div class="w-28 h-28 flex items-center justify-center relativ">
                            <img
                                src="{{ asset('image/logo_witchen-modified.png') }}"
                                alt="Logo Witchen"
                                class="w-full h-full object-contain filter drop-shadow-md"
                            >
                        </div>
                    </div>

                    {{-- Brand Title --}}
                    <h1 class="text-4xl lg:text-5xl font-extrabold tracking-tight bg-gradient-to-b from-white to-white/90 bg-clip-text text-transparent mb-3">
                        Witchen
                    </h1>

                    <div class="w-12 h-1 bg-white/40 rounded-full mx-auto my-4"></div>

                    {{-- Description --}}
                    <p class="text-white/80 text-base lg:text-lg leading-relaxed font-light">
                        Temukan produk pilihan dengan
                        <br>
                        <span class="font-medium text-white">mudah dan nyaman</span>.
                    </p>

                </div>

            </div>


            {{-- ========================================================= --}}
            {{-- BAGIAN KANAN - FORM LOGIN --}}
            {{-- ========================================================= --}}
            <div class="px-8 py-12 sm:px-12 md:px-14 lg:px-16 flex flex-col justify-center bg-white dark:bg-slate-900">

                {{-- Header --}}
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 tracking-tight">
                        Selamat Datang
                    </h2>
                    <p class="mt-2 text-gray-500 dark:text-gray-400 text-sm">
                        Masuk ke akun Witchen Kamu
                    </p>
                </div>


                {{-- Session Status --}}
                <x-auth-session-status
                    class="mb-6"
                    :status="session('status')"
                />


                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf


                    {{-- ================================================= --}}
                    {{-- EMAIL / USERNAME --}}
                    {{-- ================================================= --}}
                    <div class="space-y-2">
                        <x-input-label
                            for="email"
                            :value="__('Email')"
                            class="text-gray-700 dark:text-gray-200 font-semibold text-sm block"
                        />

                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#8C5A3C] dark:group-focus-within:text-[#D3A67F] transition-colors duration-200 pointer-events-none">
                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                    />
                                </svg>
                            </span>

                            <x-text-input
                                id="email"
                                type="email"
                                name="email"
                                :value="old('email')"
                                required
                                oninvalid="this.setCustomValidity('Masukkan Email')"
                                oninput="this.setCustomValidity('')"
                                autofocus
                                autocomplete="username"
                                placeholder="nama@email.com"
                                class="block w-full pl-12 pr-4 py-3.5
                                       rounded-2xl
                                       bg-white dark:bg-slate-900
                                       border border-gray-200 dark:border-slate-700
                                       text-gray-900 dark:text-gray-100
                                       placeholder-gray-400 dark:placeholder-gray-500
                                       focus:border-[#8C5A3C]
                                       focus:ring-4
                                       focus:ring-[#8C5A3C]/10
                                       focus:shadow-sm
                                       transition-all duration-200"
                            />
                        </div>

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-1 text-sm text-red-600 dark:text-red-400"
                        />
                    </div>


                    {{-- ================================================= --}}
                    {{-- PASSWORD --}}
                    {{-- ================================================= --}}
                    <div class="space-y-2">
                        <x-input-label
                            for="password"
                            :value="__('Password')"
                            class="text-gray-700 dark:text-gray-200 font-semibold text-sm block"
                        />

                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#8C5A3C] dark:group-focus-within:text-[#D3A67F] transition-colors duration-200 pointer-events-none">
                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                    />
                                </svg>
                            </span>

                            <x-text-input
                                id="password"
                                type="password"
                                name="password"
                                required
                                oninvalid="this.setCustomValidity('Masukkan Password')"
                                oninput="this.setCustomValidity('')"
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="block w-full pl-12 pr-4 py-3.5
                                       rounded-2xl
                                       bg-white dark:bg-slate-900
                                       border border-gray-200 dark:border-slate-700
                                       text-gray-900 dark:text-gray-100
                                       placeholder-gray-400 dark:placeholder-gray-500
                                       focus:border-[#8C5A3C]
                                       focus:ring-4
                                       focus:ring-[#8C5A3C]/10
                                       focus:shadow-sm
                                       transition-all duration-200"
                            />
                        </div>

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-1 text-sm text-red-600 dark:text-red-400"
                        />
                    </div>


                    {{-- ================================================= --}}
                    {{-- REMEMBER + FORGOT --}}
                    {{-- ================================================= --}}
                    <div class="flex items-center justify-between pt-1">
                        <label
                            for="remember_me"
                            class="inline-flex items-center cursor-pointer group"
                        >
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded
                                       border-gray-300 dark:border-slate-600
                                       text-[#8C5A3C]
                                       focus:ring-[#8C5A3C]
                                       transition duration-150"
                            >
                            <span class="ms-2 text-sm text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-200 transition-colors">
                                {{ __('Ingat saya') }}
                            </span>
                        </label>

                        @if (Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                class="text-sm font-semibold
                                       text-[#8C5A3C]
                                       hover:text-[#70452F]
                                       dark:text-[#D3A67F]
                                       dark:hover:text-[#E3BE9C]
                                       relative after:absolute after:bottom-0 after:left-0 after:h-[1.5px] after:w-0 hover:after:w-full after:bg-[#70452F] dark:after:bg-[#D3A67F] after:transition-all after:duration-200"
                            >
                                Lupa password?
                            </a>
                        @endif
                    </div>


                    {{-- ================================================= --}}
                    {{-- BUTTON LOGIN --}}
                    {{-- ================================================= --}}
                    <button
                        type="submit"
                        class="w-full py-4 px-4
                               bg-amber-900
                               text-white
                               font-semibold
                               rounded-2xl
                               shadow-lg
                               shadow-[#8C5A3C]/10
                               hover:shadow-[#8C5A3C]/20
                               transition-all duration-200
                               active:scale-[0.98]"
                    >
                        Masuk ke Akun
                    </button>


                    {{-- ================================================= --}}
                    {{-- DIVIDER --}}
                    {{-- ================================================= --}}
                    <div class="relative flex items-center py-2">
                        <div class="flex-grow border-t border-gray-100 dark:border-slate-800"></div>
                        <span class="px-4 text-xs text-gray-400 uppercase tracking-wider font-semibold">
                            atau
                        </span>
                        <div class="flex-grow border-t border-gray-100 dark:border-slate-800"></div>
                    </div>


                    {{-- ================================================= --}}
                    {{-- GOOGLE - BUTTON W/ TEXT --}}
                    {{-- ================================================= --}}
                    <div class="flex justify-center">
                        <a
                            href="{{ route('google.redirect') }}"
                            class="w-full py-3.5 px-4
                                   flex items-center justify-center gap-3
                                   bg-white dark:bg-slate-900
                                   border border-gray-200 dark:border-slate-700
                                   rounded-2xl
                                   hover:border-[#8C5A3C]/30
                                   hover:bg-gray-50/50
                                   dark:hover:bg-slate-800
                                   text-gray-700 dark:text-gray-200
                                   font-medium
                                   text-sm
                                   transition-all duration-200
                                   active:scale-[0.98]"
                        >
                            <svg
                                class="w-5 h-5"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                    fill="#4285F4"
                                />
                                <path
                                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                    fill="#34A853"
                                />
                                <path
                                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
                                    fill="#FBBC05"
                                />
                                <path
                                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                                    fill="#EA4335"
                                />
                            </svg>
                            <span>Lanjutkan dengan Google</span>
                        </a>
                    </div>


                    {{-- ================================================= --}}
                    {{-- REGISTER --}}
                    {{-- ================================================= --}}
                    <div class="pt-2 text-center">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Belum punya akun?
                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="font-semibold
                                           text-[#8C5A3C]
                                           hover:text-[#70452F]
                                           relative after:absolute after:bottom-0 after:left-0 after:h-[1.5px] after:w-0 hover:after:w-full after:bg-[#70452F] after:transition-all after:duration-200"
                                >
                                    Daftar di sini
                                </a>
                            @endif
                        </p>
                    </div>

                </form>

            </div>

        </div>

    </div>
</x-guest-layout>

