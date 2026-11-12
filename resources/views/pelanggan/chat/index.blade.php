<x-app-layout>
    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4">

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow overflow-hidden">
                <div class="p-5 border-b">
                    <h1 class="text-xl font-bold text-gray-800 dark:text-gray-100">Chat Admin</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Silakan kirim pesan kepada admin.</p>
                </div>

                <div class="p-5 h-[250px] overflow-y-auto bg-gray-50 dark:bg-slate-900 space-y-3">
                    @forelse ($messages as $message)
                        @php
                            $isMe = $message->sender_id === Auth::id();
                        @endphp

                        <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-xs px-4 py-3 rounded-2xl 
                                {{ $isMe ? 'bg-witchen-600 text-white' : 'bg-white dark:bg-slate-800 text-gray-800 dark:text-gray-100 border' }}">
                                
                                <p class="text-sm">{{ $message->message }}</p>

                                <p class="text-[11px] mt-1 {{ $isMe ? 'text-witchen-100' : 'text-gray-400 dark:text-gray-500' }}">
                                    {{ $message->created_at->format('H:i') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 dark:text-gray-400">Belum ada pesan.</p>
                    @endforelse
                </div>

                <form action="{{ route('pelanggan.chat.store', $room->id) }}" method="POST" class="p-4 border-t flex gap-3">
                    @csrf

                    <input 
                        type="text" 
                        name="message" 
                        class="flex-1 rounded-xl border-gray-300 dark:border-slate-600 focus:border-witchen-500 focus:ring-witchen-500"
                        placeholder="Tulis pesan..."
                        autocomplete="off"
                    >

                    <button class="px-5 py-2 bg-witchen-600 text-white rounded-xl hover:bg-witchen-700 dark:hover:bg-witchen-500">
                        Kirim
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>