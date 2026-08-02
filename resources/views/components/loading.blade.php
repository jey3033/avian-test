@props([
    'id' => 'loadingSpinner'
])

<div id="{{ $id }}" class="fixed inset-0 bg-black/30 backdrop-blur-sm items-center justify-center z-[9999] hidden">
    <div class="bg-white rounded-xl shadow-xl p-8 flex flex-col items-center gap-4">
        <div class="loader"></div>
        <p class="text-gray-700 font-medium">Loading dashboard...</p>
    </div>
</div>