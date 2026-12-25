<?php

use Livewire\Component;
use Livewire\Attributes\On;

new class extends Component
{

    #[On('flash-message')]
    public function showFlashMessage(array $message): void
    {
        $message = validator($message, [
            'type' => 'required|in:success,error',
            'text' => 'required|string',
        ])->validate();

        session()->now($message['type'], $message['text']);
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
</div>