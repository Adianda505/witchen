<x-app-layout>
    <div class="min-h-screen bg-slate-50 dark:bg-slate-800/50 py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Back --}}
            <div class="mb-4">
                <a href="{{ route('admin.chat.index') }}"
                   class="inline-flex items-center gap-2
                          text-sm font-medium text-slate-500 dark:text-slate-400
                          hover:text-witchen-600 dark:hover:text-witchen-400 transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-4 h-4"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M15 19l-7-7 7-7"/>
                    </svg>

                    Kembali ke daftar chat
                </a>
            </div>


            {{-- Chat Room --}}
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700
                        shadow-sm overflow-hidden">

                {{-- Header --}}
                <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800
                            flex items-center gap-4">

                    {{-- Avatar --}}
                    @php
                        $customerName =
                            $room->pelanggan->username
                            ?? $room->pelanggan->name
                            ?? 'Pelanggan';

                        $initial = strtoupper(substr($customerName, 0, 1));
                    @endphp

                    <div class="relative flex-shrink-0">

                        <div class="w-12 h-12 rounded-full
                                    bg-gradient-to-br
                                    from-witchen-500 to-witchen-700
                                    text-white
                                    flex items-center justify-center
                                    font-bold text-lg shadow-sm">

                            {{ $initial }}

                        </div>

                        {{-- Online Indicator --}}
                        <span class="absolute bottom-0 right-0
                                     w-3.5 h-3.5
                                     bg-emerald-500
                                     border-2 border-white
                                     rounded-full">
                        </span>

                    </div>


                    {{-- Customer Info --}}
                    <div class="flex-1 min-w-0">

                        <h1 class="font-bold text-slate-800 dark:text-slate-100 truncate">
                            {{ $customerName }}
                        </h1>

                        <div class="flex items-center gap-1.5 mt-0.5">

                            <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>

                            <span class="text-xs text-slate-500 dark:text-slate-400">
                                Pelanggan
                            </span>

                        </div>

                    </div>

                </div>


                {{-- Message Area --}}
                <div id="chat-container"
                     class="h-[250px] overflow-y-auto
                            bg-slate-50 dark:bg-slate-800/50 px-4 sm:px-6 py-6">

                    <div class="space-y-4">

                        @forelse ($messages as $message)

                            @php
                                $isMe = $message->sender_id === Auth::id();

                                $senderName =
                                    $message->sender->username
                                    ?? $message->sender->name
                                    ?? 'User';

                                $senderInitial =
                                    strtoupper(substr($senderName, 0, 1));
                            @endphp


                            <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">

                                <div class="flex items-end gap-2
                                            {{ $isMe ? 'flex-row-reverse' : '' }}">

                                    {{-- Avatar --}}
                                    <div class="w-8 h-8 rounded-full
                                                flex-shrink-0
                                                {{ $isMe
                                                    ? 'bg-witchen-100 dark:bg-witchen-900 text-witchen-600 dark:text-witchen-400'
                                                    : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300' }}
                                                flex items-center justify-center
                                                text-xs font-bold">

                                        {{ $senderInitial }}

                                    </div>


                                    {{-- Bubble --}}
                                    <div class="max-w-[75%] sm:max-w-md">

                                        <div class="px-4 py-3 rounded-2xl shadow-sm
                                            {{ $isMe
                                                ? 'bg-witchen-600 text-white rounded-br-md'
                                                : 'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-bl-md' }}">

                                            <p class="text-sm leading-relaxed break-words">
                                                {{ $message->message }}
                                            </p>

                                        </div>


                                        {{-- Message Info --}}
                                        <div class="flex items-center gap-1 mt-1 px-1
                                                    {{ $isMe ? 'justify-end' : 'justify-start' }}">

                                            <span class="text-[10px] text-slate-400 dark:text-slate-500">
                                                {{ $message->created_at->format('H:i') }}
                                            </span>

                                            @if ($isMe)
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     class="w-3.5 h-3.5 text-witchen-500"
                                                     fill="none"
                                                     viewBox="0 0 24 24"
                                                     stroke="currentColor"
                                                     stroke-width="2">

                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          d="M5 13l4 4L19 7"/>

                                                </svg>
                                            @endif

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @empty

                            {{-- Empty Chat --}}
                            <div class="h-full flex items-center justify-center">

                                <div class="text-center">

                                    <div class="w-16 h-16 mx-auto
                                                rounded-2xl bg-white dark:bg-slate-800
                                                border border-slate-200 dark:border-slate-700
                                                flex items-center justify-center
                                                shadow-sm">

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
                                        Belum ada pesan
                                    </h3>

                                    <p class="mt-1 text-xs text-slate-400 dark:text-slate-500">
                                        Mulai percakapan dengan pelanggan.
                                    </p>

                                </div>

                            </div>

                        @endforelse

                    </div>

                </div>


                {{-- Message Input --}}
                <form action="{{ route('admin.chat.store', $room->id) }}"
                      method="POST"
                      class="p-4 bg-white dark:bg-slate-800 border-t border-slate-100 dark:border-slate-800">

                    @csrf

                    <div class="flex items-center gap-3
                                bg-slate-50 dark:bg-slate-800/50
                                border border-slate-200 dark:border-slate-700
                                rounded-2xl
                                p-2
                                focus-within:border-witchen-400
                                focus-within:ring-4
                                focus-within:ring-witchen-50
                                transition">

                        {{-- Input --}}
                        <input
                            type="text"
                            name="message"
                            class="flex-1 border-0 bg-transparent
                                   focus:ring-0 focus:outline-none
                                   text-sm text-slate-700 dark:text-slate-200
                                   placeholder:text-slate-400 dark:placeholder:text-slate-500"
                            placeholder="Tulis balasan..."
                            autocomplete="off"
                        >

                        {{-- Send Button --}}
                        <button
                            type="submit"
                            class="w-11 h-11 flex-shrink-0
                                   rounded-xl
                                   bg-witchen-600
                                   text-white
                                   flex items-center justify-center
                                   hover:bg-witchen-700 dark:hover:bg-witchen-500
                                   active:scale-95
                                   transition-all
                                   shadow-sm">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M22 2L11 13"/>

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M22 2l-7 20-4-9-9-4 20-7z"/>

                            </svg>

                        </button>

                    </div>

                    <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-2 text-center">
                        Tekan tombol kirim untuk mengirim pesan kepada pelanggan
                    </p>

                </form>

            </div>

        </div>
    </div>


    {{-- Auto Scroll ke Pesan Terakhir --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chatContainer = document.getElementById('chat-container');

            if (chatContainer) {
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        });
    </script>

</x-app-layout>

