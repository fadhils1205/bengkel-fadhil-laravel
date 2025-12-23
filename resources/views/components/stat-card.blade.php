@props([
    'title' => 'Title',
    'value' => '0',
    'icon' => '📊',
    'bgColor' => 'bg-blue-50 dark:bg-blue-900',
    'borderColor' => 'border-blue-200 dark:border-blue-700'
])

<div class="{{ $bgColor }} {{ $borderColor }} border rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow duration-300">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">{{ $title }}</p>
            <p class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-2">{{ $value }}</p>
        </div>
        <div class="text-4xl">
            {{ $icon }}
        </div>
    </div>
</div>