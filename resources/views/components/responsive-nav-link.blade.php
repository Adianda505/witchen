@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-witchen-400 dark:border-witchen-600 text-start text-base font-medium text-witchen-700 dark:text-witchen-300 bg-witchen-50 dark:bg-witchen-900/50 focus:outline-none focus:text-witchen-800 dark:focus:text-witchen-200 focus:bg-witchen-100 dark:focus:bg-witchen-900 focus:border-witchen-700 dark:focus:border-witchen-300 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-300 dark:hover:border-gray-600 focus:outline-none focus:text-gray-800 dark:focus:text-gray-200 focus:bg-gray-50 dark:focus:bg-gray-700 focus:border-gray-300 dark:focus:border-gray-600 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
