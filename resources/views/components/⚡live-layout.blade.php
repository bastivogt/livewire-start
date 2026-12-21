<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    @if(session()->has('success'))
        <div
            wire:key="message-{{ \Illuminate\Support\Str::uuid() }}"
            x-data="{ visible: true }"
            x-init="setTimeout(() => visible = false, 3000)"
            x-show="visible"
            x-transition
            role="status"
            class="alert alert-success rounded-none"
        >
            {{ session('success') }}
        </div>
    @endif
    @if(session()->has('error'))
        <div
            wire:key="message-{{ \Illuminate\Support\Str::uuid() }}"
            x-data="{ visible: true }"
            x-init="setTimeout(() => visible = false, 3000)"
            x-show="visible"
            x-transition
            role="status"
            class="alert alert-error rounded-none"
        >
            {{ session('error') }}
        </div>
    @endif
    <livewire:navbar />
    <div class="container mx-auto py-16 px-4">
        {{ $slot }}
    </div>
</div>