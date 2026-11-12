{{-- resources/views/auth/forgot-password.blade.php --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Lupa Password - Witchen</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 dark:bg-slate-950">

    <div class="relative min-h-screen overflow-hidden">

        {{-- Background Decoration --}}
        <div class="absolute -left-32 -top-32 h-80 w-80 rounded-full
                    bg-witchen-200/40 dark:bg-witchen-900/20 blur-3xl">
        </div>

        <div class="absolute -right-32 bottom-0 h-96 w-96 rounded-full
                    bg-witchen-100/40 dark:bg-witchen-900/10 blur-3xl">
        </div>

        <div class="relative flex min-h-screen items-center justify-center px-4 py-10">

            <div class="w-full max-w-md">

                {{-- Main Card --}}
                <div class="rounded-3xl border border-white/70 dark:border-slate-800
                            bg-white/90 dark:bg-slate-900/90
                            p-7 sm:p-8
                            shadow-2xl shadow-slate-300/40 dark:shadow-black/20
                            backdrop-blur-xl">

                    {{-- Icon --}}
                    <div class="mb-6 flex justify-center">

                        <div class="flex h-16 w-16 items-center justify-center
                                    rounded-2xl
                                    bg-witchen-50 dark:bg-witchen-950
                                    ring-8 ring-witchen-50/60 dark:ring-witchen-900/40">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-8 w-8 text-witchen-600 dark:text-witchen-400"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25H4.5a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.92l-7.5 4.615a2.25 2.25 0 01-2.36 0l-7.5-4.615a2.25 2.25 0 01-1.07-1.92V6.75" />

                            </svg>

                        </div>

                    </div>


                    {{-- Title --}}
                    <div class="text-center">

                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                            Lupa Password?
                        </h2>

                        <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500 dark:text-slate-400">
                            Tidak perlu khawatir. Masukkan email yang
                            terdaftar dan kami akan mengirimkan link
                            untuk membuat password baru.
                        </p>

                    </div>


                    {{-- Session Status --}}
                    <x-auth-session-status
                        class="mt-6"
                        :status="session('status')"
                    />


                    {{-- Form --}}
                    <form method="POST"
                          action="{{ route('password.email') }}"
                          class="mt-6">

                        @csrf


                        {{-- Email --}}
                        <div>

                            <label for="email"
                                   class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">

                                Alamat Email

                            </label>


                            <div class="group relative">

                                {{-- Icon --}}
                                <div class="pointer-events-none absolute inset-y-0 left-0
                                            flex items-center pl-4">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5 text-slate-400 dark:text-slate-500
                                                transition group-focus-within:text-witchen-500"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.8">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25H4.5a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.92l-7.5 4.615a2.25 2.25 0 01-2.36 0l-7.5-4.615a2.25 2.25 0 01-1.07-1.92V6.75" />

                                    </svg>

                                </div>


                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    placeholder="nama@email.com"

                                    class="w-full rounded-2xl
                                           border border-slate-200 dark:border-slate-700
                                           bg-slate-50 dark:bg-slate-800/50
                                           py-3.5
                                           pl-11
                                           pr-4

                                           text-sm
                                           text-slate-700 dark:text-slate-200

                                           placeholder:text-slate-400 dark:placeholder:text-slate-500

                                           outline-none
                                           transition-all
                                           duration-200

                                           hover:border-slate-300 dark:hover:border-slate-600

                                           focus:border-witchen-500
                                           focus:bg-white dark:focus:bg-slate-900
                                           focus:ring-4
                                           focus:ring-witchen-500/10"
                                >

                            </div>


                            {{-- Error --}}
                            @if ($errors->get('email'))

                                <p class="mt-2 flex items-center gap-1.5 text-xs font-medium text-red-500 dark:text-red-400">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-4 w-4"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="2">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M12 9v3.75m0 3h.008v.008H12z" />

                                        <circle cx="12"
                                                cy="12"
                                                r="9" />

                                    </svg>

                                    {{ $errors->first('email') }}

                                </p>

                            @endif

                        </div>


                        {{-- Info --}}
                        <div class="mt-5 rounded-2xl border border-witchen-100 dark:border-witchen-900
                                    bg-witchen-50/70 dark:bg-witchen-950/40 p-4">

                            <div class="flex gap-3">

                                <div class="flex h-8 w-8 shrink-0 items-center justify-center
                                            rounded-lg bg-white dark:bg-slate-900 shadow-sm">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-4 w-4 text-witchen-600 dark:text-witchen-400"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.8">

                                        <circle cx="12"
                                                cy="12"
                                                r="9" />

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M12 8v.01M11.25 11.25H12v4.5h.75" />

                                    </svg>

                                </div>

                                <p class="text-xs leading-5 text-witchen-700 dark:text-witchen-300">
                                    Link reset password akan dikirim ke
                                    email yang kamu masukkan. Periksa juga
                                    folder <strong>Spam</strong> jika email
                                    tidak ditemukan.
                                </p>

                            </div>

                        </div>


                        {{-- Submit --}}
                        <button
                            type="submit"

                            class="group mt-6 flex w-full items-center justify-center
                                   gap-2 rounded-2xl

                                   bg-gradient-to-r
                                   from-witchen-600
                                   to-witchen-700

                                   px-5 py-3.5

                                   text-sm font-semibold text-white

                                   shadow-lg shadow-witchen-200/70

                                   transition-all duration-200

                                   hover:-translate-y-0.5
                                   hover:shadow-xl
                                   hover:shadow-witchen-200

                                   active:translate-y-0

                                   focus:outline-none
                                   focus:ring-4
                                   focus:ring-witchen-500/20"
                        >

                            <span>
                                Kirim Link Reset Password
                            </span>

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4 transition-transform duration-200
                                        group-hover:translate-x-1"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />

                            </svg>

                        </button>

                    </form>


                    {{-- Back to Login --}}
                    <div class="mt-6 text-center">

                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2
                                  text-sm font-medium
                                  text-slate-500 dark:text-slate-400
                                  transition
                                  hover:text-witchen-600 dark:hover:text-witchen-400">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />

                            </svg>

                            Kembali ke Login

                        </a>

                    </div>

                </div>
            </div>

        </div>

    </div>

</body>
</html>