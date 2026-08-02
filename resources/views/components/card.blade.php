@props([
    'variant' => 'default',
    'edit' => false,
    'title' => ''
])

<div {{ $attributes->merge([
    'class' =>
        $variant == 'info' ? 'bg-card' :
        ($variant == 'success' ? 'bg-success text-white' :
        ($variant == 'danger' ? 'bg-danger text-white' :
        ($variant == 'warning' ? 'bg-warning text-white' :
        ($variant == 'light' ? 'bg-primary-light text-white' :
        ($variant == 'dark' ? 'bg-dark text-white' :
        ($variant == 'vintage' ? 'bg-white text-black' :
        'card bg-primary text-white my-5'))))))
]) }}>
    <div class='card-header mb-4'>
        <div class='card-icon'>
            {{ $icon ?? '' }}
        </div>
        <h2 class='card-title'>{{ $title }}</h2>
        @if ($edit == true)
            <div class="ml-auto">
                <a href=""><button class="btn btn-light">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </button></a>
            </div>
        @endif
    </div>
    <div {{ $attributes->merge([
    'class' =>
        $variant == 'vintage' ? 'card-body text-text' :
        'card-body text-white']) }}>
        {{ $slot }}
    </div>
</div>