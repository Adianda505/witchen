<x-app-layout>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-800/50 py-6">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- =========================================
                HEADER
            ========================================= --}}
            <div class="flex flex-col sm:flex-row
                        sm:items-center sm:justify-between
                        gap-4 mb-6">

                <div>
                    <div class="flex items-center gap-3">

                        {{-- Icon --}}
                        <div class="w-10 h-10
                                    bg-slate-800
                                    rounded-lg
                                    flex items-center justify-center">

                            <svg class="w-5 h-5 text-white"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />

                            </svg>

                        </div>

                        <div>

                            <h1 class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                                Data Pelanggan
                            </h1>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                Daftar pelanggan yang terdaftar pada sistem
                            </p>

                        </div>

                    </div>
                </div>

                {{-- Export PDF --}}
                <a href="{{ route('admin.pelanggan.pdf') }}" target="_blank"
                    class="inline-flex items-center justify-center gap-2
                           px-4 py-2.5
                           bg-rose-600
                           hover:bg-rose-700
                           text-white
                           text-sm font-medium
                           rounded-lg
                           transition-colors">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export PDF

                </a>

            </div>


            {{-- =========================================
                TABLE CARD
            ========================================= --}}
            <div class="bg-white dark:bg-slate-800
                        border border-slate-200 dark:border-slate-700
                        rounded-lg
                        overflow-hidden">

                {{-- Card Header --}}
                <div class="px-5 py-4
                            border-b border-slate-200 dark:border-slate-700
                            flex flex-col sm:flex-row
                            sm:items-center
                            sm:justify-between
                            gap-2">

                    <div>

                        <h2 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Daftar Pelanggan
                        </h2>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Informasi akun pelanggan yang terdaftar
                        </p>

                    </div>


                    {{-- Total Pelanggan --}}
                    <span class="text-xs text-slate-400 dark:text-slate-500">
                        Total: {{ $pelanggans->count() }} Pelanggan
                    </span>

                </div>


                {{-- =========================================
                    TABLE
                ========================================= --}}
                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead class="bg-slate-100 dark:bg-slate-800">

                            <tr>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    No
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Username
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Email
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Tanggal Daftar
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                            @forelse ($pelanggans as $pelanggan)

                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">

                                    {{-- No --}}
                                    <td class="px-5 py-4">

                                        <span class="text-sm text-slate-500 dark:text-slate-400">
                                            {{ $loop->iteration }}
                                        </span>

                                    </td>


                                    {{-- Username --}}
                                    <td class="px-5 py-4">

                                        <div class="flex items-center gap-3">

                                            <div class="w-8 h-8
                                                        rounded-md
                                                        bg-slate-100 dark:bg-slate-800
                                                        flex items-center
                                                        justify-center
                                                        flex-shrink-0">

                                                <svg class="w-4 h-4 text-slate-500 dark:text-slate-400"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24">

                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.8"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />

                                                </svg>

                                            </div>

                                            <div>

                                                <p class="text-sm font-medium text-slate-800 dark:text-slate-100">
                                                    {{ $pelanggan->username }}
                                                </p>

                                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                                                    Pelanggan
                                                </p>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- Email --}}
                                    <td class="px-5 py-4">

                                        <div class="flex items-center gap-2">

                                            <svg class="w-4 h-4 text-slate-400 dark:text-slate-500 flex-shrink-0"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />

                                            </svg>

                                            <span class="text-sm text-slate-600 dark:text-slate-300">
                                                {{ $pelanggan->email }}
                                            </span>

                                        </div>

                                    </td>


                                    {{-- Tanggal --}}
                                    <td class="px-5 py-4">

                                        <div class="flex items-center gap-2">

                                            <div class="w-8 h-8
                                                        rounded-md
                                                        bg-slate-100 dark:bg-slate-800
                                                        flex items-center
                                                        justify-center">

                                                <svg class="w-4 h-4 text-slate-400 dark:text-slate-500"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24">

                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.8"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                                                </svg>

                                            </div>

                                            <span class="text-sm text-slate-600 dark:text-slate-300">
                                                {{ $pelanggan->created_at->format('d-m-Y') }}
                                            </span>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="px-5 py-14 text-center">

                                        <div class="flex flex-col items-center">

                                            <div class="w-12 h-12 bg-slate-100 dark:bg-slate-800 rounded-lg flex items-center justify-center mb-3">

                                                <svg class="w-6 h-6 text-slate-400 dark:text-slate-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>

                                            </div>

                                            <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                                                Belum ada data pelanggan
                                            </p>

                                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                                Data pelanggan yang terdaftar akan muncul di sini.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
