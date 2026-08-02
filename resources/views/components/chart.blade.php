@props([
    'id',
    'title',
    'variant' => 'default',
])

<x-card variant="{{ $variant }}" title="{{ $title }}" class="card">
    <div class="flex justify-between items-center mb-5">
        {{ $slot }}
    </div>
    <div class="h-80">
        <canvas id="{{ $id }}"></canvas>
    </div>
</x-card>