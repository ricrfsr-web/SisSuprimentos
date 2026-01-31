@props([
    'title' => null,
    'actions' => null,
    'footer' => null,
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 ' . $class]) }}>
    @if($title || $actions)
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 flex justify-between items-center">
            @if($title)
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 flex items-center">
                    {{ $title }}
                </h3>
            @endif
            @if($actions)
                <div class="flex items-center space-x-2">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif

    <div class="p-6">
        {{ $slot }}
    </div>

    @if($footer)
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-700">
            {{ $footer }}
        </div>
    @endif
</div>
