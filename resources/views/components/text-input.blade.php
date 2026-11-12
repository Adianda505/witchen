@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-witchen-500 dark:focus:border-witchen-600 focus:ring-witchen-500 dark:focus:ring-witchen-600 rounded-md shadow-sm']) }}>
