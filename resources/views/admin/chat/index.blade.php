<x-app-layout>
    <div class="min-h-screen bg-slate-50 dark:bg-slate-800/50 py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                            Daftar Chat
                        </h1>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Kelola percakapan dan balas pesan pelanggan.
                        </p>
                    </div>

                    {{-- Total Chat --}}
                    <div class="hidden sm:flex items-center gap-2 px-4 py-2
                                bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700
                                rounded-xl shadow-sm">
                        <div class="w-2.5 h-2.5 bg-emerald-500 rounded-full"></div>

                        <span class="text-sm font-medium text-slate-600 dark:text-slate-300">
                            {{ $rooms->count() }} Chat
                        </span>
                    </div>
                </div>
            </div>


            {{-- Chat Container --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700
                        shadow-sm overflow-hidden">

                {{-- Search Header --}}
                <div class="p-5 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-3">

                        {{-- Icon --}}
                        <div class="w-11 h-11 rounded-xl
                                    bg-witchen-50 dark:bg-witchen-950 text-witchen-600 dark:text-witchen-400
                                    flex items-center justify-center">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M8 10h.01M12 10h.01M16 10h.01M9 16h6m6-4a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-semibold text-slate-800 dark:text-slate-100">
                                Percakapan Pelanggan
                            </h2>

                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                Pilih pelanggan untuk membuka percakapan.
                            </p>
                        </div>
                    </div>
                </div>


                {{-- Chat List --}}
                <div class="divide-y divide-slate-100 dark:divide-slate-800">

                    @forelse ($rooms as $room)

                        @php
                            $customerName =
                                $room->pelanggan->username
                                ?? $room->pelanggan->name
                                ?? 'Pelanggan';

                            $initial =
                                strtoupper(substr($customerName, 0, 1));
                        @endphp

                        <a href="{{ route('admin.chat.show', $room->id) }}"
                           class="group block px-5 py-4
                                  hover:bg-slate-50 dark:hover:bg-slate-800
                                  transition-all duration-200">

                            <div class="flex items-center gap-4">

                                {{-- Avatar --}}
                                <div class="relative flex-shrink-0">

                                    <div class="w-12 h-12 rounded-full
                                                bg-gradient-to-br
                                                from-witchen-500 to-witchen-700
                                                text-white
                                                flex items-center justify-center
                                                font-bold text-lg
                                                shadow-sm">

                                        {{ $initial }}
                                    </div>

                                    {{-- Online indicator --}}
                                    <span class="absolute bottom-0 right-0
                                                 w-3.5 h-3.5
                                                 bg-emerald-500
                                                 border-2 border-white
                                                 rounded-full">
                                    </span>
                                </div>


                                {{-- Chat Information --}}
                                <div class="flex-1 min-w-0">

                                    <div class="flex items-center justify-between gap-3">

                                        <h3 class="font-semibold text-slate-800 dark:text-slate-100
                                                   truncate
                                                   group-hover:text-witchen-600 dark:group-hover:text-witchen-400
                                                   transition">

                                            {{ $customerName }}
                                        </h3>

                                        <span class="flex-shrink-0 text-xs text-slate-400 dark:text-slate-500">
                                            {{ $room->latestMessage?->created_at?->diffForHumans() }}
                                        </span>
                                    </div>


                                    <div class="flex items-center justify-between mt-1">

                                        <p class="text-sm text-slate-500 dark:text-slate-400
                                                  truncate max-w-[80%]">

                                            {{ $room->latestMessage->message ?? 'Belum ada pesan.' }}
                                        </p>


                                        {{-- Arrow --}}
                                        <div class="w-8 h-8 rounded-full
                                                    flex items-center justify-center
                                                    text-slate-300 dark:text-slate-600
                                                    group-hover:bg-witchen-100 dark:group-hover:bg-witchen-900
                                                    group-hover:text-witchen-600 dark:group-hover:text-witchen-400
                                                    transition">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="w-4 h-4"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="2">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M9 5l7 7-7 7"/>
                                            </svg>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </a>

                    @empty

                        {{-- Empty State --}}
                        <div class="px-6 py-16 text-center">

                            <div class="mx-auto w-16 h-16 rounded-2xl
                                        bg-slate-100 dark:bg-slate-800
                                        flex items-center justify-center">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-8 h-8 text-slate-400 dark:text-slate-500"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.7">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 10h.01M12 10h.01M16 10h.01
                                             M9 16h6
                                             m6-4a9 9 0 11-18 0 9 9 0 0118 0z"/>

                                </svg>

                            </div>

                            <h3 class="mt-4 text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Belum ada percakapan
                            </h3>

                            <p class="mt-1 text-sm text-slate-400 dark:text-slate-500">
                                Chat dari pelanggan akan muncul di sini.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>
    </div>
</x-app-layout>

