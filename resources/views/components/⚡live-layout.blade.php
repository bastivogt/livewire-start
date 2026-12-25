<?php

use Livewire\Component;
use Livewire\Attributes\On;

new class extends Component
{

    #[On('flash-refresh')]
    public function flashRefresh(string $message): void
    {
        //dd("flash-refresh received with message: $message");
        session()->flash('success', $message);
    }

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