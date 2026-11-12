<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Logout') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Apakah Anda yakin ingin keluar dari akun ini?') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-logout')"
    >
        {{ __('Logout') }}
    </x-danger-button>

    <x-modal name="confirm-logout" focusable>
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Konfirmasi Logout') }}
            </h2>

            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Apakah Anda yakin ingin keluar dari akun ini?') }}
            </p>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Batal') }}
                </x-secondary-button>

                <form method="POST" action="{{ route('logout') }}" class="ms-3">
                    @csrf
                    <x-danger-button>
                        {{ __('Logout') }}
                    </x-danger-button>
                </form>
            </div>
        </div>
    </x-modal>
</section>