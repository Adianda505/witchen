<x-app-layout>
    ```blade
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">

        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Pembayaran</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Midtrans Sandbox --}}
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.clientKey') }}">
        </script>
    </head>

    <body class="min-h-screen bg-gray-50 dark:bg-slate-900">

        <div class="min-h-screen flex items-center justify-center px-4 py-10">

            <div class="w-full max-w-md">

                {{-- Header --}}
                <div class="text-center mb-6">

                    <div
                        class="inline-flex items-center justify-center
                            w-14 h-14
                            rounded-2xl
                            bg-witchen-100 dark:bg-witchen-900
                            text-witchen-600 dark:text-witchen-400
                            mb-4">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />

                        </svg>

                    </div>

                    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                        Pembayaran
                    </h1>

                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Selesaikan pembayaran pesananmu
                    </p>

                </div>


                {{-- Main Card --}}
                <div
                    class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700
                        shadow-sm overflow-hidden">

                    {{-- Order Header --}}
                    <div class="px-6 py-5 border-b border-gray-100 dark:border-slate-800">

                        <div class="flex items-center justify-between">

                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                    Nomor Pesanan
                                </p>

                                <p class="mt-1 font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $orderId }}
                                </p>
                            </div>

                            <span
                                class="px-3 py-1.5
                                     rounded-full
                                     bg-yellow-50 dark:bg-yellow-950/40
                                     text-yellow-700 dark:text-yellow-400
                                     text-xs
                                     font-medium">

                                Menunggu Pembayaran

                            </span>

                        </div>

                    </div>


                    {{-- Total --}}
                    <div class="px-6 py-6">

                        <div class="rounded-xl bg-gray-50 dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-5">

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Total Pembayaran
                            </p>

                            <div class="flex items-end justify-between mt-1">

                                <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </h2>

                            </div>

                        </div>

                    </div>


                    {{-- Payment Info --}}
                    <div class="px-6 pb-6">

                        <div class="flex gap-3 mb-5">

                            <div
                                class="w-10 h-10 shrink-0
                                    rounded-xl
                                    bg-witchen-50 dark:bg-witchen-950
                                    text-witchen-600 dark:text-witchen-400
                                    flex items-center justify-center">

                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M13 16h-1v-4h-1m1-4h.01M12 3a9 9 0 110 18 9 9 0 010-18z" />

                                </svg>

                            </div>

                            <div>

                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                    Pembayaran aman
                                </p>

                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 leading-relaxed">
                                    Pilih metode pembayaran melalui
                                    Midtrans setelah melanjutkan.
                                </p>

                            </div>

                        </div>


                        {{-- Pay Button --}}
                        <button id="pay-button" type="button"
                            class="w-full flex items-center justify-center gap-2
                               bg-gray-900
                               hover:bg-gray-800 dark:bg-witchen-600 dark:hover:bg-witchen-500
                               text-white
                               font-semibold
                               py-3.5
                               px-5
                               rounded-xl
                               transition
                               duration-200
                               shadow-sm
                               hover:shadow-md
                               active:scale-[0.98]">

                            <span>
                                Bayar Sekarang
                            </span>

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />

                            </svg>

                        </button>


                        {{-- Security --}}
                        <div
                            class="flex items-center justify-center
                                gap-1.5
                                mt-4
                                text-xs
                                text-gray-400 dark:text-gray-500">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 11c.552 0 1-.448 1-1s-.448-1-1-1-1 .448-1 1 .448 1 1 1z" />

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 10h14v10H5V10zm3 0V7a4 4 0 018 0v3" />

                            </svg>

                            Pembayaran diproses dengan aman

                        </div>

                    </div>

                </div>


                {{-- Back --}}
                <div class="text-center mt-5">

                    <a href="{{ route('checkout.index') }}"
                        class="text-sm text-gray-500 dark:text-gray-400
                           hover:text-gray-900 dark:hover:text-gray-100
                           transition">

                        ← Kembali ke checkout

                    </a>

                </div>

            </div>

        </div>


        {{-- Midtrans --}}
        <script>
            document.getElementById('pay-button').onclick = function() {

                const button = this;

                // Disable tombol sementara
                button.disabled = true;

                button.innerHTML = `
                <svg
                    class="animate-spin w-5 h-5"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24">

                    <circle
                        class="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        stroke-width="4">
                    </circle>

                    <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                    </path>

                </svg>

                <span>
                    Memuat pembayaran...
                </span>
            `;


                snap.pay('{{ $snapToken }}', {

                    onSuccess: function(result) {

                        console.log(
                            'Pembayaran berhasil',
                            result
                        );

                        window.location.href =
                            "{{ route('pelanggan.beranda') }}";

                    },


                    onPending: function(result) {

                        console.log(
                            'Pembayaran pending',
                            result
                        );

                        resetButton();

                    },


                    onError: function(result) {

                        console.log(
                            'Pembayaran gagal',
                            result
                        );

                        alert(
                            'Pembayaran gagal.\n' +
                            'Status: ' + (result.status_code ?? '-') + '\n' +
                            'Pesan: ' + (result.status_message ?? '-')
                        );

                        resetButton();

                    },


                    onClose: function() {

                        console.log(
                            'Popup pembayaran ditutup'
                        );

                        resetButton();

                    }

                });


                function resetButton() {

                    button.disabled = false;

                    button.innerHTML = `
                    <span>
                        Bayar Sekarang
                    </span>

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 5l7 7-7 7" />

                    </svg>
                `;

                }

            };
        </script>

    </body>

    </html>
    ```

</x-app-layout>
