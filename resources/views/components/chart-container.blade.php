@props([
    'title' => 'Chart Title'
])

<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
        {{ $title }}
    </h3>
    <div class="relative h-80">
        {{ $slot }}
    </div>
</div>