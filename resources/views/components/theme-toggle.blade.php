@props(['class' => ''])

<button
    type="button"
    x-data="themeToggle"
    @click="toggle"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center w-10 h-10 rounded-xl text-slate-500 hover:text-witchen-600 hover:bg-witchen-50 dark:text-slate-400 dark:hover:text-witchen-400 dark:hover:bg-witchen-950 transition ' . $class]) }}
    title="Ganti tema"
    aria-label="Ganti tema"
>
    <svg x-cloak x-show="!dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
    <svg x-cloak x-show="dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
    </svg>
</button>