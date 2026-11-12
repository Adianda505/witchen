<x-app-layout>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-800/50 py-6"
         x-data="{
                    decisionUrl: '',
                    decision: '',
                    jenisLabel: '',
                    namaPelanggan: '',
                    namaPesanan: '',
                    showDecisionModal: false,

                    openDecisionModal(url, decision, jenis, pelanggan, pesanan) {
                        this.decisionUrl = url;
                        this.decision = decision;
                        this.jenisLabel = jenis;
                        this.namaPelanggan = pelanggan;
                        this.namaPesanan = pesanan;
                        this.showDecisionModal = true;
                    },
                }"
         x-on:keydown.escape.window="showDecisionModal = false"
         x-effect="document.body.classList.toggle('overflow-y-hidden', showDecisionModal)">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- =========================================================
                HEADER
            ========================================================== --}}
            <div class="flex flex-col sm:flex-row
                        sm:items-center sm:justify-between
                        gap-4 mb-6">

                <div>
                    <div class="flex items-center gap-3">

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
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>

                            </svg>

                        </div>

                        <div>

                            <h1 class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                                Data Return
                            </h1>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                Kelola pengajuan return dari pelanggan
                            </p>

                        </div>

                    </div>
                </div>


                {{-- Export PDF --}}
                <a href="{{ route('admin.returns.pdf', request()->only('status')) }}"
                    target="_blank"
                    class="inline-flex items-center
                           justify-center gap-2
                           px-4 py-2.5
                           bg-rose-600
                           hover:bg-rose-700
                           dark:hover:bg-rose-600
                           text-white
                           text-sm font-medium
                           rounded-lg
                           transition-colors">

                    <svg class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                    </svg>

                    Export PDF

                </a>

            </div>


            {{-- =========================================================
                SUCCESS / ERROR MESSAGE
            ========================================================== --}}
            @if (session('success'))

                <div class="mb-5
                            bg-white dark:bg-slate-800
                            border border-emerald-200
                            rounded-lg">

                    <div class="flex items-center gap-3 px-4 py-3">

                        <div class="w-8 h-8
                                    bg-emerald-50
                                    rounded-md
                                    flex items-center justify-center">

                            <svg class="w-4 h-4 text-emerald-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"/>

                            </svg>

                        </div>

                        <div>

                            <p class="text-sm font-medium text-emerald-700">
                                Berhasil
                            </p>

                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                {{ session('success') }}
                            </p>

                        </div>

                    </div>

                </div>

            @endif


            @if (session('error'))

                <div class="mb-5
                            bg-white dark:bg-slate-800
                            border border-rose-200
                            rounded-lg">

                    <div class="flex items-center gap-3 px-4 py-3">

                        <div class="w-8 h-8
                                    bg-rose-50
                                    rounded-md
                                    flex items-center justify-center">

                            <svg class="w-4 h-4 text-rose-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"/>

                            </svg>

                        </div>

                        <div>

                            <p class="text-sm font-medium text-rose-700">
                                Gagal
                            </p>

                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                {{ session('error') }}
                            </p>

                        </div>

                    </div>

                </div>

            @endif


            {{-- =========================================================
                FILTER PANEL
            ========================================================== --}}
            <div class="bg-white dark:bg-slate-800
                        border border-slate-200 dark:border-slate-700
                        rounded-lg
                        p-5 mb-5">

                <form action="{{ route('admin.returns.index') }}" method="GET">

                    <div class="flex flex-col sm:flex-row sm:items-end gap-4">

                        <div class="flex-1">

                            <label class="block text-sm
                                         font-medium
                                         text-slate-700 dark:text-slate-200
                                         mb-2">
                                Status Return
                            </label>

                            <select name="status"
                                class="w-full
                                       rounded-lg
                                       border border-slate-300 dark:border-slate-600
                                       bg-white dark:bg-slate-800
                                       text-sm text-slate-700 dark:text-slate-200
                                       px-4 py-2.5
                                       focus:outline-none
                                       focus:ring-1
                                       focus:ring-emerald-500
                                       focus:border-emerald-500
                                       transition">

                                <option value="">
                                    Semua Status
                                </option>

                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                                    Menunggu Konfirmasi
                                </option>

                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                                    Disetujui
                                </option>

                                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                                    Ditolak
                                </option>

                            </select>

                        </div>


                        <div class="flex gap-2">

                            <a href="{{ route('admin.returns.index') }}"
                                class="inline-flex items-center
                                       justify-center gap-2
                                       px-4 py-2.5
                                       bg-slate-100 dark:bg-slate-800
                                       hover:bg-slate-200 dark:hover:bg-slate-600
                                       text-slate-600 dark:text-slate-300
                                       text-sm font-medium
                                       rounded-lg
                                       transition-colors">

                                Reset

                            </a>


                            <button type="submit"
                                class="inline-flex items-center
                                       justify-center gap-2
                                       px-4 py-2.5
                                       bg-slate-800
                                       hover:bg-slate-900
                                       dark:bg-slate-700
                                       dark:hover:bg-slate-600
                                       text-white
                                       text-sm font-medium
                                       rounded-lg
                                       transition-colors">

                                Terapkan Filter

                            </button>

                        </div>

                    </div>

                </form>

            </div>


            {{-- =========================================================
                TABLE CARD
            ========================================================== --}}
            <div class="bg-white dark:bg-slate-800
                        border border-slate-200 dark:border-slate-700
                        rounded-lg
                        overflow-hidden">

                <div class="px-5 py-4
                            border-b border-slate-200 dark:border-slate-700
                            flex flex-col sm:flex-row
                            sm:items-center
                            sm:justify-between
                            gap-2">

                    <div>

                        <h2 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Semua Pengajuan Return
                        </h2>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Deskripsi alasan, bukti foto, dan bentuk penyelesaian yang diminta pelanggan
                        </p>

                    </div>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1200px]">

                        <thead class="bg-slate-100 dark:bg-slate-800">

                            <tr>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    No
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Pesanan
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Pelanggan
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Jenis &amp; Alasan
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Bukti Foto
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Status
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Diputuskan
                                </th>

                                <th class="px-5 py-3 text-center text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                            @forelse ($returns as $return)

                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800 align-top">

                                    <td class="px-5 py-4">

                                        <span class="text-sm text-slate-500 dark:text-slate-400">
                                            {{ $returns->firstItem() + $loop->index }}
                                        </span>

                                    </td>


                                    <td class="px-5 py-4">

                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 text-sm font-medium">
                                            #{{ $return->transaction->kode_transaksi ?? '-' }}
                                        </span>

                                    </td>


                                    <td class="px-5 py-4">

                                        <div class="flex items-center gap-3">

                                            <div class="w-8 h-8 bg-slate-100 dark:bg-slate-800 rounded-md flex items-center justify-center">

                                                <svg class="w-4 h-4 text-slate-500 dark:text-slate-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>

                                            </div>

                                            <div>

                                                <span class="text-sm font-medium text-slate-800 dark:text-slate-100 block">
                                                    {{ $return->user->name ?? '-' }}
                                                </span>

                                                @if ($return->user && $return->user->email)
                                                    <span class="text-xs text-slate-400 dark:text-slate-500 block mt-0.5">
                                                        {{ $return->user->email }}
                                                    </span>
                                                @endif

                                            </div>

                                        </div>

                                    </td>


                                    <td class="px-5 py-4">

                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-md
                                                     {{ $return->isReplace()
                                                        ? 'bg-sky-50 dark:bg-sky-950/40 text-sky-700 dark:text-sky-300 border border-sky-200'
                                                        : 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200' }}">
                                            {{ $return->jenisLabel() }}
                                        </span>

                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1.5">
                                            Bayar: {{ strtoupper($return->transaction->payment_method ?? '-') }}
                                        </p>

                                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-2 leading-relaxed max-w-xs">
                                            {{ $return->alasan }}
                                        </p>

                                        @if ($return->isRefund())
                                            <div class="mt-2.5 rounded-lg border border-slate-200 dark:border-slate-700
                                                        bg-slate-50 dark:bg-slate-800/50 px-3 py-2">

                                                <p class="text-[11px] uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                                    Rekening / E-Wallet Tujuan
                                                </p>

                                                @if ($return->hasRefundAccount())
                                                    <p class="text-sm font-medium text-slate-800 dark:text-slate-100 mt-0.5">
                                                        {{ $return->refund_nama }}
                                                    </p>
                                                    <p class="text-sm text-slate-600 dark:text-slate-300">
                                                        {{ $return->refund_nomor }}
                                                    </p>
                                                @else
                                                    <p class="text-sm text-slate-600 dark:text-slate-300 mt-0.5">
                                                        Dikembalikan ke metode pembayaran asal
                                                        ({{ strtoupper($return->transaction->payment_method ?? '-') }})
                                                    </p>
                                                @endif

                                            </div>
                                        @endif

                                        @if ($return->needsReplacementConfirmation())
                                            <p class="text-[11px] text-sky-600 dark:text-sky-400 mt-1.5">
                                                Menunggu konfirmasi penerimaan produk pengganti.
                                            </p>
                                        @elseif ($return->replacementReceived())
                                            <p class="text-[11px] text-emerald-600 dark:text-emerald-400 mt-1.5">
                                                Produk pengganti sudah dikonfirmasi diterima.
                                            </p>
                                        @endif

                                    </td>


                                    <td class="px-5 py-4">

                                        <a href="{{ asset('storage/' . $return->bukti_foto) }}"
                                           target="_blank"
                                           class="block w-16 h-16 rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900">

                                            <img src="{{ asset('storage/' . $return->bukti_foto) }}"
                                                 alt="Bukti foto return"
                                                 class="w-full h-full object-cover">

                                        </a>

                                    </td>


                                    <td class="px-5 py-4">

                                        @php
                                            $statusClass = match($return->status) {
                                                'pending' => 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200',
                                                'approved' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                                'rejected' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                                default => 'bg-slate-50 dark:bg-slate-800/50 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700',
                                            };
                                        @endphp

                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-md {{ $statusClass }}">
                                            {{ $return->statusLabel() }}
                                        </span>

                                    </td>


                                    <td class="px-5 py-4 text-sm text-slate-600 dark:text-slate-300">

                                        @if ($return->decided_at)
                                            {{ $return->decided_at->format('d/m/Y H:i') }}
                                        @else
                                            <span class="text-slate-400 dark:text-slate-500">-</span>
                                        @endif

                                    </td>


                                    <td class="px-5 py-4">

                                        @if ($return->isPending())

                                            <div class="flex flex-col gap-2 justify-center">

                                                {{-- SETUJUI --}}
                                                <button type="button"
                                                    @click="openDecisionModal('{{ route('admin.returns.decision', $return->id) }}', 'approve', @js($return->jenisLabel()), @js($return->user->name ?? '-'), @js($return->transaction?->nama_pesanan ?? 'Pesanan'))"
                                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-medium rounded-md transition-colors
                                                           bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200">

                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>

                                                    Setujui

                                                </button>


                                                {{-- TOLAK --}}
                                                <button type="button"
                                                    @click="openDecisionModal('{{ route('admin.returns.decision', $return->id) }}', 'reject', @js($return->jenisLabel()), @js($return->user->name ?? '-'), @js($return->transaction?->nama_pesanan ?? 'Pesanan'))"
                                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-medium rounded-md transition-colors
                                                           bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200">

                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>

                                                    Tolak

                                                </button>

                                            </div>

                                        @else

                                            <span class="text-xs text-slate-400 dark:text-slate-500">
                                                Sudah diputuskan
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8" class="px-5 py-14 text-center">

                                        <div class="flex flex-col items-center">

                                            <div class="w-12 h-12 bg-slate-100 dark:bg-slate-800 rounded-lg flex items-center justify-center mb-3">

                                                <svg class="w-6 h-6 text-slate-400 dark:text-slate-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>

                                            </div>

                                            <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                                                Belum ada pengajuan return
                                            </p>

                                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                                Pengajuan return pelanggan akan muncul di sini.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                @if ($returns->hasPages())
                    <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                        {{ $returns->withQueryString()->links() }}
                    </div>
                @endif

            </div>

        </div>


        {{-- =========================================================
            MODAL KONFIRMASI KEPUTUSAN RETURN
        ========================================================== --}}
        <div x-cloak
             x-show="showDecisionModal"
             class="fixed inset-0 z-50
                    flex items-center justify-center
                    px-4">

            {{-- Overlay --}}
            <div class="absolute inset-0
                        bg-slate-900/60 dark:bg-slate-950/80"
                 x-show="showDecisionModal"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="showDecisionModal = false"></div>


            {{-- Box --}}
            <div class="relative w-full max-w-md
                        bg-white dark:bg-slate-800
                        rounded-lg
                        border border-slate-200 dark:border-slate-700
                        shadow-2xl
                        overflow-hidden"
                 x-show="showDecisionModal"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">

                <form :action="decisionUrl" method="POST">

                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="decision" :value="decision">


                    <div class="p-6 text-center">

                        {{-- IKON SETUJUI / TOLAK --}}
                        <div class="w-14 h-14
                                    mx-auto
                                    rounded-full
                                    flex items-center justify-center
                                    mb-4"
                             :class="decision === 'approve'
                                ? 'bg-emerald-50 dark:bg-emerald-950/40'
                                : 'bg-rose-50 dark:bg-rose-950/40'">

                            <svg class="w-7 h-7"
                                 :class="decision === 'approve'
                                    ? 'text-emerald-600 dark:text-emerald-400'
                                    : 'text-rose-600 dark:text-rose-400'"
                                 x-show="decision === 'approve'"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>

                            </svg>

                            <svg class="w-7 h-7"
                                 :class="decision === 'approve'
                                    ? 'text-emerald-600 dark:text-emerald-400'
                                    : 'text-rose-600 dark:text-rose-400'"
                                 x-show="decision === 'reject'"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M12 9v4
                                       M12 17h.01
                                       M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>

                            </svg>

                        </div>


                        <h3 class="text-base font-semibold text-slate-800 dark:text-slate-100"
                            x-text="decision === 'approve'
                                ? 'Setujui Pengajuan Return?'
                                : 'Tolak Pengajuan Return?'">
                        </h3>


                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 leading-relaxed">

                            Pengajuan return atas nama

                            <span class="font-medium text-slate-700 dark:text-slate-200"
                                  x-text="namaPelanggan"></span>

                            (<span x-text="jenisLabel"></span>)

                            untuk pesanan

                            <span class="font-medium text-slate-700 dark:text-slate-200"
                                  x-text="namaPesanan"></span>

                            akan

                            <span x-text="decision === 'approve'
                                ? ' disetujui dan diproses sesuai jenis return.'
                                : ' ditolak dan pembeli akan diberi tahu.'"></span>

                        </p>

                    </div>


                    <div class="px-6 pb-6
                                flex flex-col-reverse sm:flex-row
                                sm:justify-end
                                gap-2">

                        {{-- BATAL --}}
                        <button type="button"
                            @click="showDecisionModal = false"
                            class="inline-flex items-center
                                   justify-center
                                   px-4 py-2.5
                                   rounded-lg
                                   border border-slate-300 dark:border-slate-600
                                   bg-white dark:bg-slate-800
                                   text-sm font-medium
                                   text-slate-600 dark:text-slate-300
                                   hover:bg-slate-100 dark:hover:bg-slate-700
                                   transition-colors">

                            Batal

                        </button>


                        {{-- KONFIRMASI --}}
                        <button type="submit"
                            class="inline-flex items-center
                                   justify-center
                                   gap-2
                                   px-4 py-2.5
                                   rounded-lg
                                   text-white
                                   text-sm font-medium
                                   transition-colors"
                            :class="decision === 'approve'
                                ? 'bg-emerald-600 hover:bg-emerald-700'
                                : 'bg-rose-600 hover:bg-rose-700'">

                            <svg class="w-4 h-4"
                                 x-show="decision === 'approve'"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"/>

                            </svg>

                            <svg class="w-4 h-4"
                                 x-show="decision === 'reject'"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"/>

                            </svg>

                            <span x-text="decision === 'approve' ? 'Ya, Setujui' : 'Ya, Tolak'"></span>

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>