<div>
    @if(session()->has('message'))
    <div
        wire:key="message-{{ \Illuminate\Support\Str::uuid() }}"
        x-data="{ visible: true }"
        x-init="setTimeout(() => visible = false, 3000)"
        x-show="visible"
        x-transition
        role="status"
        class="alert alert-success rounded-none"
    >
        {{ session('message') }}
    </div>
    @endif
    <x-navbar />

    <div class="container mx-auto py-4">
        {{ $slot }}
    </div>
</div>